<?php

namespace TeamPE\Argus\Services;

use TeamPE\Argus\Models\WpOptionsModel;
use TeamPE\Argus\Services\Contracts\Bootable;
use TeamPE\Argus\Services\Contracts\HasAdminMenu;
use TeamPE\Argus\Utils\WebShellDetector\ShellDetector;
use TeamPE\Argus\Utils\Notification\Flock;
use TeamPE\Argus\Utils\Notification\Notification;
use TeamPE\Argus\Services\Monitoring;

class IntegrityCheck implements Bootable, HasAdminMenu
{
    const CRON_HOOK          = 'argus_integrity_check_cron';
    const OPTION_PREFIX      = 'argus_checksums_';
    const OPTION_RESULTS     = 'argus_integrity_results';
    const CHECKSUMS_API      = 'https://api.wordpress.org/core/checksums/1.0/';
    const CHECK_MISSING_FILES = false;

    const SKIP_PATHS = [
        'wp-config.php',
        '.git/',
        '.cursor/',
        'vendor/',
        'wp-content/',
    ];

    private function log(string $msg): void
    {
        $timestamp = date('Y-m-d H:i:s');
        error_log("[Argus {$timestamp}] {$msg}");
    }

    public function boot()
    {
        add_action(self::CRON_HOOK, [$this, 'run']);

        // scheduled at the exact second that this code first runs and finds no existing event
        // It becomes “now” at plugin boot, then repeats every 24 hours from that initial timestamp.
        // This is done so that integrity check runs at differet times for different sites on the same server. 
        // Withoug causing stress
        if (!wp_next_scheduled(self::CRON_HOOK)) {
            wp_schedule_event(time(), 'daily', self::CRON_HOOK);
        }
    }

    public function renderSubMenuPage()
    {
        $results = WpOptionsModel::getOption(self::OPTION_RESULTS);
        include __DIR__ . '/../Views/integrity-check-results.php';
    }

    public static function getLastResults(): ?array
    {
        return WpOptionsModel::getOption(self::OPTION_RESULTS);
    }

    public function run()
    {
        $this->log('=== Integrity Check Started ===');
        $version    = get_bloginfo('version');
        $checksums  = $this->getChecksumsFromDbOrApi($version);

        if (empty($checksums)) {
            $this->notifyChecksumFetchFailure($version);
            return;
        }

        $modified     = [];
        $extra        = [];
        $checksumIndex = array_filter($checksums, function (string $hash, string $path) {
            return !$this->shouldSkip($path);
        }, ARRAY_FILTER_USE_BOTH); // exclude skipped paths from verification
        $matched      = [];          // tracks which checksum entries were found on disk

        // Walk the entire WordPress root directory and classify every file
        $absRoot  = rtrim(realpath(ABSPATH), DIRECTORY_SEPARATOR);
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($absRoot, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }

            // Normalise to a forward-slash path relative to ABSPATH
            $rel = str_replace('\\', '/', substr($file->getRealPath(), strlen($absRoot) + 1));

            if ($this->shouldSkip($rel)) {
                // Intentionally skip — these paths are always expected to differ or be absent.
                continue;
            }

            if (isset($checksumIndex[$rel])) {
                // File is a known core file — verify its hash
                $matched[$rel] = true;
                $actualHash    = md5_file($file->getRealPath());
                if ($actualHash !== $checksumIndex[$rel]) {
                    $modified[] = $rel;
                }
            } else {
                // File exists on disk but is not in the official checksums
                $extra[] = $rel;
            }
        }

        // Any checksum entry never matched means the file is absent on disk
        $missing = self::CHECK_MISSING_FILES
            ? array_values(array_diff(array_keys($checksumIndex), array_keys($matched)))
            : [];

        $filesToScan = [];
        foreach (array_merge($modified, $extra) as $relPath) {
            if (strtolower(pathinfo($relPath, PATHINFO_EXTENSION)) !== 'php') {
                continue;
            }
            $absPath = $absRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relPath);
            if (file_exists($absPath)) {
                $filesToScan[] = $absPath;
            }
        }

        $suspiciousFiles = [];
        if (!empty($filesToScan)) {
            $detector = new ShellDetector();
            $suspiciousFiles = $detector->scan($filesToScan);
        }

        $this->notify($missing, $suspiciousFiles);

        // Persist results for admin dashboard display
        $this->saveResults($modified, $extra, $missing, $suspiciousFiles, $absRoot);

        $this->log(sprintf(
            '=== Integrity Check Finished === Modified: %d, Extra: %d, Missing: %d, Suspicious: %d',
            count($modified),
            count($extra),
            count($missing),
            count($suspiciousFiles)
        ));
    }

    private function saveResults(array $modified, array $extra, array $missing, array $suspiciousFiles, string $absRoot): void
    {
        $suspicious = [];
        foreach ($suspiciousFiles as $absPath => $info) {
            $relPath = ltrim(str_replace($absRoot, '', $absPath), DIRECTORY_SEPARATOR);
            $relPath = str_replace('\\', '/', $relPath);
            $suspicious[$relPath] = $info;
        }

        WpOptionsModel::updateOption(self::OPTION_RESULTS, [
            'timestamp'   => current_time('mysql'),
            'version'     => get_bloginfo('version'),
            'passed'      => empty($missing) && empty($suspiciousFiles),
            'modified'    => $modified,
            'extra'       => $extra,
            'missing'     => $missing,
            'suspicious'  => $suspicious,
        ]);
    }

    private function getChecksumsFromDbOrApi(string $version): array
    {
        $optionKey = self::OPTION_PREFIX . $version;
        $cached    = WpOptionsModel::getOption($optionKey);

        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }

        $checksums = $this->fetchChecksumsFromApi($version);

        if (!empty($checksums)) {
            WpOptionsModel::updateOption($optionKey, $checksums);
        }

        return $checksums;
    }

    private function fetchChecksumsFromApi(string $version): array
    {
        $url = add_query_arg(
            ['version' => $version],
            self::CHECKSUMS_API
        );

        $response = wp_remote_get($url, ['timeout' => 30]);

        if (is_wp_error($response)) {
            error_log('[Argus] IntegrityCheck: API request failed — ' . $response->get_error_message());
            return [];
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE || empty($data['checksums']) || !is_array($data['checksums'])) {
            error_log('[Argus] IntegrityCheck: unexpected API response for version ' . $version);
            return [];
        }

        if (isset($data['checksums'][$version]) && is_array($data['checksums'][$version])) {
            return $data['checksums'][$version];
        }

        return $data['checksums'];
    }

    private function notify(array $missing, array $suspiciousFiles)
    {
        $flockConfig = Monitoring::getFlockConfig();
        $webhookUrl  = $flockConfig['webhook_url'];

        $settings  = Monitoring::getSettings();
        $site      = get_bloginfo('name');
        $version   = get_bloginfo('version');
        $hasFailed = !empty($missing) || !empty($suspiciousFiles);

        if (!$hasFailed) {
            return;
        }

        $mentions = !empty($settings['poc_user_id']) ? [$settings['poc_user_id']] : [];
        $absRoot  = rtrim(realpath(ABSPATH), DIRECTORY_SEPARATOR);

        $siteUrl  = home_url();
        $message  = "🚨 <b>WordPress File Integrity Check Failed</b> on <b>{$site}</b><br>";
        $message .= "WP Version: <b>{$version}</b><br>";
        $message .= 'Site URL: <a href="' . esc_url($siteUrl) . '">' . esc_html($siteUrl) . '</a><br><br>';

        if (!empty($suspiciousFiles)) {
            $message .= "<b>Suspicious files:</b> " . count($suspiciousFiles) . " (see attachment)<br>";
        }
        if (!empty($missing)) {
            $message .= "<b>Missing files:</b> " . count($missing) . " (see attachment)<br>";
        }

        $notification = new Notification('WP Integrity Check Failed', $message, 'alert', $mentions);

        // Build a detailed report as a Flock attachment to stay within the 15 KB message limit
        $attachments = $this->buildReportAttachments($suspiciousFiles, $missing, $absRoot);
        if (!empty($attachments)) {
            $notification->setAttachments($attachments);
        }

        $flock = new Flock($webhookUrl ?: null);
        $flock->send($notification);
        
    }

    /**
     * Build Flock message attachments with the detailed file report.
     */
    private function buildReportAttachments(array $suspiciousFiles, array $missing, string $absRoot): array
    {
        $attachments = [];

        if (!empty($suspiciousFiles)) {
            $lines = [];
            foreach ($suspiciousFiles as $absPath => $info) {
                $relPath = ltrim(str_replace($absRoot, '', $absPath), DIRECTORY_SEPARATOR);
                $relPath = str_replace('\\', '/', $relPath);
                $entry   = $relPath;
                if (!empty($info['funcs'])) {
                    $funcs = implode(', ', array_unique($info['funcs']));
                    $funcs = mb_convert_encoding($funcs, 'UTF-8', 'UTF-8');
                    $line  = isset($info['line']) ? " (line {$info['line']})" : '';
                    $entry .= "  |  Functions: {$funcs}{$line}";
                }
                if (!empty($info['fingerprints'])) {
                    $fps    = implode(', ', $info['fingerprints']);
                    $fps    = mb_convert_encoding($fps, 'UTF-8', 'UTF-8');
                    $entry .= "  |  Fingerprint: {$fps}";
                }
                $lines[] = $entry;
            }

            $attachments[] = [
                'title'   => 'Suspicious Files (' . count($suspiciousFiles) . ')',
                'description' => implode("\n", $lines),
                'color'   => '#cc0000',
            ];
        }

        if (!empty($missing)) {
            $attachments[] = [
                'title'   => 'Missing Core Files (' . count($missing) . ')',
                'description' => implode("\n", $missing),
                'color'   => '#ff8800',
            ];
        }

        return $attachments;
    }

    /**
     * Check whether a relative path should be skipped.
     * Supports exact file matches and directory prefixes (paths ending with /).
     */
    private function shouldSkip(string $relPath): bool
    {
        foreach (self::SKIP_PATHS as $skip) {
            if ($skip === $relPath) {
                return true;
            }
            // Treat entries ending with '/' as directory segments that can appear anywhere in the path
            if (str_ends_with($skip, '/') && (str_starts_with($relPath, $skip) || str_contains($relPath, '/' . $skip))) {
                return true;
            }
        }
        return false;
    }

    private function notifyChecksumFetchFailure(string $version): void
    {
        $flockConfig = Monitoring::getFlockConfig();
        $webhookUrl  = $flockConfig['webhook_url'];
        $allUsers    = !empty($flockConfig['users']) && is_array($flockConfig['users'])
            ? array_values($flockConfig['users'])
            : [];

        $site    = get_bloginfo('name');
        $siteUrl = home_url();
        $message = "🚨 <b>WordPress File Integrity Check Failed</b> on <b>{$site}</b><br>"
                 . "WP Version: <b>{$version}</b><br>"
                 . 'Site URL: <a href="' . esc_url($siteUrl) . '">' . esc_html($siteUrl) . '</a><br><br>'
                 . "Integrity check has failed because checksums couldn't be retrieved from WordPress.org.";

        $notification = new Notification(
            'WP Integrity Check Failed',
            $message,
            'alert',
            $allUsers
        );

        $flock = new Flock($webhookUrl ?: null);
        $flock->send($notification);
    }

    public function getMenuSettings()
    {
        return [
            'name' => 'Integrity Check Results',
            'class' => $this,
        ];
    }
}

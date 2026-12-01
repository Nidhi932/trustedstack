<?php

namespace TeamPE\Argus\Services;

use TeamPE\Argus\Services\Contracts\Bootable;
use TeamPE\Argus\Services\Contracts\HasAdminMenu;
use TeamPE\Argus\Utils\Notification\Flock;
use TeamPE\Argus\Utils\Notification\Notification;

class Monitoring implements Bootable, HasAdminMenu
{
    const OPTION_KEY = 'argus_monitoring_settings';

    /**
     * Default settings structure.
     */
    private static $defaults = [
        'trusted_usernames' => ['10404pwpadmin'], // By default consider admin/editor users from both sites as trusted
        'webhook_url'       => 'https://api.flock.com/hooks/sendMessage/e1119cca-c313-4af4-ac67-4ebca84999c4',
    ];

    public function boot()
    {
        $this->registerMonitoringHooks();
    }

    // ──────────────────────────────────────────────
    //  Settings helpers
    // ──────────────────────────────────────────────

    /**
     * Get saved settings merged with defaults.
     */
    public static function getSettings(): array
    {
        $saved = get_option(self::OPTION_KEY, []);
        return wp_parse_args($saved, self::getDefaults());
    }

    /**
     * Return Flock config (users, webhook, default POC).
     */
    public static function getFlockConfig(): array
    {
        static $config;

        if ($config === null) {
            $config = require __DIR__ . '/../Config/Flock.php';
        }

        return $config;
    }

    /**
     * Resolve the default POC Flock user ID from config.
     */
    public static function getDefaultPocUserId(): string
    {
        $config = self::getFlockConfig();
        $name   = $config['default_poc'] ?? '';

        if ($name && isset($config['users'][$name])) {
            return $config['users'][$name];
        }

        return '';
    }

    /**
     * Get default settings merged with Flock config values.
     */
    private static function getDefaults(): array
    {
        return array_merge(self::$defaults, [
            'poc_user_id' => self::getDefaultPocUserId(),
        ]);
    }

    /**
     * Return the hardcoded POC users list from config.
     */
    public static function getPocUsers(): array
    {
        $config = self::getFlockConfig();
        return $config['users'] ?? [];
    }

    // ──────────────────────────────────────────────
    //  Admin settings page
    // ──────────────────────────────────────────────

    /**
     * Render the admin settings page and handle form submission.
     */
    public function renderSubMenuPage()
    {
        // Handle save
        if (isset($_POST['argus_save_settings']) && check_admin_referer('argus_monitoring_nonce')) {
            $this->saveSettings();
            echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
        }

        // Prepare variables for the view template
        $settings  = self::getSettings();
        $pocUsers  = self::getPocUsers();
        $trusted   = implode("\n", (array) $settings['trusted_usernames']);

        include __DIR__ . '/../Views/monitoring-settings.php';
    }

    /**
     * Sanitize and persist settings from POST.
     */
    private function saveSettings()
    {
        $rawUsernames = isset($_POST['argus_trusted_usernames']) ? sanitize_textarea_field($_POST['argus_trusted_usernames']) : '';
        $trustedUsernames = array_filter(array_map('trim', explode("\n", $rawUsernames)));

        $pocUserId    = isset($_POST['argus_poc_user']) ? sanitize_text_field($_POST['argus_poc_user']) : '';
        $webhookUrl   = isset($_POST['argus_webhook_url']) ? sanitize_text_field($_POST['argus_webhook_url']) : '';

        update_option(self::OPTION_KEY, [
            'trusted_usernames' => $trustedUsernames,
            'poc_user_id'       => $pocUserId,
            'webhook_url'       => $webhookUrl,
        ]);
    }

    // ──────────────────────────────────────────────
    //  Hook registration
    // ──────────────────────────────────────────────

    private function registerMonitoringHooks()
    {
        add_action('switch_theme', [$this, 'onThemeChange'], 10, 3);
        add_action('user_register', [$this, 'onUserCreation'], 10, 1);
        add_action('activated_plugin', [$this, 'onPluginActivated'], 10, 1);
        add_action('deactivated_plugin', [$this, 'onPluginDeactivated'], 10, 1);
        add_action('upgrader_process_complete', [$this, 'onPluginInstalled'], 10, 2);
        add_action('wp_login', [$this, 'onUserLogin'], 10, 2);
    }

    // ──────────────────────────────────────────────
    //  Notification helper
    // ──────────────────────────────────────────────

    /**
     * Build a Flock notifier with channel from settings and send a notification.
     */
    private function notify(string $title, string $flockmlBody, array $mentions = [])
    {
        $settings   = self::getSettings();
        $webhookUrl = $settings['webhook_url'];

        if (empty($webhookUrl)) {
            $config     = Monitoring::getFlockConfig();
            $webhookUrl = $config['webhook_url'] ?? '';
        }

        $notification = new Notification($title, $flockmlBody, 'alert', $mentions);
        $flock = new Flock($webhookUrl ?: null);
        $flock->send($notification);
    }

    /**
     * Get the current WordPress username (or 'Unknown' if not logged in).
     */
    private function getCurrentUsername(): string
    {
        $user = wp_get_current_user();
        return $user->ID ? $user->user_login : 'Unknown';
    }

    /**
     * Get the blog/site name.
     */
    private function getSiteName(): string
    {
        return get_bloginfo('name');
    }

    /**
     * Get the public site URL.
     */
    private function getSiteUrl(): string
    {
        return home_url();
    }

    /**
     * Return the POC user ID from settings (if set).
     */
    private function getPocMentions(): array
    {
        $settings = self::getSettings();
        return !empty($settings['poc_user_id']) ? [$settings['poc_user_id']] : [];
    }

    /**
     * Get the client IP address.
     */
    private function getClientIp(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                // X-Forwarded-For may contain a comma-separated list; take the first.
                $ip = explode(',', $_SERVER[$header])[0];
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return 'Unknown';
    }

    /**
     * Get the client User-Agent string.
     */
    private function getUserAgent(): string
    {
        return isset($_SERVER['HTTP_USER_AGENT'])
            ? sanitize_text_field($_SERVER['HTTP_USER_AGENT'])
            : 'Unknown';
    }

    /**
     * Build a consistent FlockML body for all monitoring alerts.
     */
    private function buildAlertMessage(string $emoji, string $header, array $details, array $mentions = []): string
    {
        $message = $emoji . ' <b>' . esc_html($header) . '</b> <br /><br />';
        $message .= '<b>Details:</b><br />';

        $siteUrl = $this->getSiteUrl();
        $message .= 'Site URL: <a href="' . esc_url($siteUrl) . '">' . esc_html($siteUrl) . '</a><br />';

        foreach ($details as $label => $value) {
            $message .= esc_html($label) . ': ' . esc_html((string) $value) . '<br />';
        }

        $message .= 'IP: ' . esc_html($this->getClientIp()) . '<br />';
        $message .= 'UA: ' . esc_html($this->getUserAgent()) . '<br /><br />';

        if (!empty($mentions)) {
            // Keep the label only; Flock mention tags are appended by the notifier.
            $message .= '<b>POC:</b> ';
        } else {
            $message .= '<b>POC:</b> -';
        }

        return $message;
    }

    // ──────────────────────────────────────────────
    //  Event callbacks
    // ──────────────────────────────────────────────

    /**
     * Fired on switch_theme.
     *
     * @param string    $newName  New theme name.
     * @param \WP_Theme $newTheme New theme object.
     * @param \WP_Theme $oldTheme Old theme object.
     */
    public function onThemeChange($newName, $newTheme, $oldTheme)
    {
        $oldName  = $oldTheme instanceof \WP_Theme ? $oldTheme->get('Name') : 'Unknown';
        $user     = $this->getCurrentUsername();
        $site     = $this->getSiteName();
        $mentions = $this->getPocMentions();

        $message = $this->buildAlertMessage(
            '⚠️',
            "Theme Changed on {$site}",
            [
                'Old Theme' => $oldName,
                'New Theme' => $newName,
                'Changed By' => $user,
            ],
            $mentions
        );

        $this->notify('Theme Changed', $message, $mentions);
    }

    /**
     * Fired on user_register.
     *
     * @param int $userId Newly created user ID.
     */
    public function onUserCreation($userId)
    {
        $newUser  = get_userdata($userId);
        $username = $newUser ? $newUser->user_login : 'Unknown';
        $email    = $newUser ? $newUser->user_email : '';
        $role     = $newUser && !empty($newUser->roles) ? implode(', ', $newUser->roles) : 'none';
        $actor    = $this->getCurrentUsername();
        $site     = $this->getSiteName();
        $mentions = $this->getPocMentions();

        $message = $this->buildAlertMessage(
            '👤',
            "New User Created on {$site}",
            [
                'Username' => $username,
                'Email' => $email,
                'Role' => $role,
                'Created By' => $actor,
            ],
            $mentions
        );

        $this->notify('New User Created', $message, $mentions);
    }

    /**
     * Fired on activated_plugin.
     *
     * @param string $plugin Plugin file path relative to plugins directory.
     */
    public function onPluginActivated($plugin)
    {
        $pluginData = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin);
        $pluginName = !empty($pluginData['Name']) ? $pluginData['Name'] : $plugin;
        $user       = $this->getCurrentUsername();
        $site       = $this->getSiteName();
        $mentions   = $this->getPocMentions();

        $message = $this->buildAlertMessage(
            '🔌',
            "Plugin Activated on {$site}",
            [
                'Plugin' => $pluginName,
                'Activated By' => $user,
            ],
            $mentions
        );

        $this->notify('Plugin Activated', $message, $mentions);
    }

    /**
     * Fired on deactivated_plugin.
     *
     * @param string $plugin Plugin file path relative to plugins directory.
     */
    public function onPluginDeactivated($plugin)
    {
        $pluginData = get_plugin_data(WP_PLUGIN_DIR . '/' . $plugin);
        $pluginName = !empty($pluginData['Name']) ? $pluginData['Name'] : $plugin;
        $user       = $this->getCurrentUsername();
        $site       = $this->getSiteName();
        $mentions   = $this->getPocMentions();

        $message = $this->buildAlertMessage(
            '🔌',
            "Plugin Deactivated on {$site}",
            [
                'Plugin' => $pluginName,
                'Deactivated By' => $user,
            ],
            $mentions
        );

        $this->notify('Plugin Deactivated', $message, $mentions);
    }

    /**
     * Fired on upgrader_process_complete — filtered to plugin installs only.
     *
     * @param \WP_Upgrader $upgrader
     * @param array        $options
     */
    public function onPluginInstalled($upgrader, $options)
    {
        if (!isset($options['type'], $options['action'])
            || $options['type'] !== 'plugin'
            || $options['action'] !== 'install'
        ) {
            return;
        }

        $pluginName = 'Unknown';
        if ($upgrader->result && !empty($upgrader->result['destination_name'])) {
            $pluginName = $upgrader->result['destination_name'];
        }

        $user = $this->getCurrentUsername();
        $site = $this->getSiteName();
        $mentions = $this->getPocMentions();

        $message = $this->buildAlertMessage(
            '📦',
            "New Plugin Installed on {$site}",
            [
                'Plugin' => $pluginName,
                'Installed By' => $user,
            ],
            $mentions
        );

        $this->notify('Plugin Installed', $message, $mentions);
    }

    /**
     * Fired on wp_login.
     * Tags the POC only when the login username is NOT in the trusted list.
     *
     * @param string   $userLogin Username.
     * @param \WP_User $user      User object.
     */
    public function onUserLogin($userLogin, $user)
    {
        $settings = self::getSettings();
        $site     = $this->getSiteName();
        $isTrusted = in_array($userLogin, (array) $settings['trusted_usernames'], true);

        if ($isTrusted) {
            $message = $this->buildAlertMessage(
                '✅',
                "Login on {$site}",
                [
                    'Username' => $userLogin,
                ],
                []
            );
            $this->notify('User Login', $message, []);
        } else {
            $mentions = $this->getPocMentions();
            $message = $this->buildAlertMessage(
                '🚨',
                "Unrecognized Login on {$site}",
                [
                    'Username' => $userLogin,
                ],
                $mentions
            );
            $this->notify('Unrecognized Login', $message, $mentions);
        }
    }

    public function getMenuSettings()
    {
        return [
            'name' => 'Monitoring Settings',
            'class' => $this,
        ];
    }

}

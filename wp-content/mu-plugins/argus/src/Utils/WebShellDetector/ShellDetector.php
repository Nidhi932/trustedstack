<?php

namespace TeamPE\Argus\Utils\WebShellDetector;

class ShellDetector
{
    // ── Configuration 
    // Add the absolute path to every PHP file you want to inspect.

    public string $scriptDir;

    private string $suspiciousRegex = '%(?si)(preg_replace\s*\(.*?/e'
        . '|`.*?\$.*?`'
        . '|\bpassthru\s*\('
        . '|\bshell_exec\s*\('
        . '|\bexec\s*\('
        . '|\bbase64_decode\s*\('
        . '|\beval\s*\('
        . '|\bsystem\s*\('
        . '|\bproc_open\s*\('
        . '|\bpopen\s*\('
        . '|\bcurl_exec\s*\('
        . '|\bcurl_multi_exec\s*\('
        . '|\bparse_ini_file\s*\('
        . '|\bshow_source\s*\('
        . ')%';

    public function __construct()
    {
        $this->scriptDir   = __DIR__;
    }

    // ── Private helpers 
    private function sizeFormat(int $bytes): string
    {
        foreach (['bytes', 'KB', 'MB', 'GB', 'TB'] as $unit) {
            if ($bytes < 1024) {
                return sprintf('%3.1f %s', $bytes, $unit);
            }
            $bytes /= 1024;
        }
        return (string)$bytes;
    }

    private function loadFingerprints(string $dbPath): array
    {
        if (!is_file($dbPath)) {
            return [];
        }
        $raw = @file_get_contents($dbPath);
        if ($raw === false) {
            return [];
        }
        $decoded = @base64_decode($raw, true);
        if ($decoded === false) {
            return [];
        }
        $data = @unserialize($decoded);
        if (!is_array($data)) {
            return [];
        }

        $fingerprints = [];
        foreach ($data as $fp => $name) {
            if ($fp === 'version') {
                continue;
            }
            if (strpos($fp, 'bb:') !== false) {
                $fp = base64_decode(str_replace('bb:', '', $fp));
            }
            // Store as literal string; we match against base64 of file content
            $fingerprints[$fp] = (string)$name;
        }
        return $fingerprints;
    }

    private function tryUnpack(string $content): string
    {
        $limit   = 8; // max unpacking iterations
        $current = $content;
        for ($i = 0; $i < $limit; $i++) {
            // Match: eval(gzinflate(base64_decode('...')))
            if (preg_match(
                '/eval\s*\(\s*gzinflate\s*\(\s*(?:str_rot13\s*\(\s*)?(?:base64_decode\s*\(\s*)?[\'"]([A-Za-z0-9+\/=\s]+)[\'"]\s*\)[\s\)]*\)/s',
                $current, $m
            )) {
                $attempt = @gzinflate(@base64_decode(str_replace(["\r", "\n", " ", "\t"], '', $m[1])));
                if ($attempt !== false && strlen($attempt) > 0) {
                    $current = $attempt;
                    continue;
                }
            }
            // Match: eval(base64_decode('...'))
            if (preg_match(
                '/eval\s*\(\s*base64_decode\s*\(\s*[\'"]([A-Za-z0-9+\/=\s]+)[\'"]\s*\)\s*\)/s',
                $current, $m
            )) {
                $attempt = @base64_decode(str_replace(["\r", "\n", " ", "\t"], '', $m[1]));
                if ($attempt !== false && strlen($attempt) > 0) {
                    $current = $attempt;
                    continue;
                }
            }
            // Match: eval(str_rot13('...'))
            if (preg_match(
                '/eval\s*\(\s*str_rot13\s*\(\s*[\'"]([^\'\"]+)[\'"]\s*\)\s*\)/s',
                $current, $m
            )) {
                $current = str_rot13($m[1]);
                continue;
            }
            break; // nothing matched, done
        }
        return $current;
    }
    // ── Public entry point
    
    private function scanFile($fileContent, $suspiciousFiles = [], $filePath){
        preg_match_all($this->suspiciousRegex, $fileContent, $allMatches);
        if (!empty($allMatches[0])) {
            $lines = explode("\n", $fileContent);
            $lineCount = count($lines);
            for ($ln = 1; $ln <= $lineCount; $ln++) {
                preg_match_all($this->suspiciousRegex, $lines[$ln - 1], $lineMatches);
                if (!empty($lineMatches[0])) {
                    $funcs = array_unique($lineMatches[0]);
                    if (!isset($suspiciousFiles[$filePath])) {
                        $suspiciousFiles[$filePath] = [
                            'filePath' => $filePath,
                            'matches' => [],
                        ];
                    }
                    $suspiciousFiles[$filePath]['matches'][] = [
                        'funcs' => $funcs,
                        'line' => $ln,
                    ];
                }
            }
        }
        return $suspiciousFiles;
    }

    private function scanFileByFingerprints($rawContent, $fingerprints, $suspiciousFiles, $filePath){
        $b64Content = base64_encode($rawContent);
        foreach ($fingerprints as $fp => $shellName) {
            if (strpos($b64Content, $fp) !== false) {
                $flag = $shellName;
                $note = '';
                if (preg_match('/^(.+?)\[(.+?)\]\[(.+?)\]\[(.+?)\]$/', $shellName, $m)) {
                    $flag = $m[1] . '(' . $m[4] . ')';
                    if ((int)$m[3] === 1) {
                        $note = 'malicious file';
                    } elseif ((int)$m[3] === 2) {
                        $note = 'potentially dangerous (legit but may be abused)';
                    }
                }

                if (!isset($suspiciousFiles[$filePath])) {
                    $suspiciousFiles[$filePath] = [
                        'filePath' => $filePath,
                    ];
                }
                $suspiciousFiles[$filePath]['fingerprints'][] = [
                    'shellName' => $shellName,
                    'flag' => $flag,
                    'note' => $note,
                ];
                break;
            }
        }
        return $suspiciousFiles;
    }
    
    public function scan($filesToScan)
    {
        // Validate file paths 
        $files = [];
        foreach ($filesToScan as $path) {
            $real = realpath($path);
            if ($real !== false && is_file($real)) {
                $files[] = $real;
            }
        }
        $fileCount = count($files);

        if ($fileCount === 0) {
            return [];
        }

        // Load fingerprints 
        $fingerprints = $this->loadFingerprints($this->scriptDir . '/shelldetect.db');
        $fpCount      = count($fingerprints);

        // Scan each file 
        $suspiciousFiles = [];
        foreach ($files as $filePath) {
            $rawContent = @file_get_contents($filePath);
            if ($rawContent === false) {
                continue;
            }

            $content = $this->tryUnpack($rawContent);

            $suspiciousFiles = $this->scanFile($content, $suspiciousFiles, $filePath);

            // 2. Fingerprint matching (uses raw on-disk content, not unpacked)
            if ($fpCount > 0) {
                $suspiciousFiles = $this->scanFileByFingerprints($rawContent, $fingerprints, $suspiciousFiles, $filePath);
            }
        }

        return $suspiciousFiles;
    }
}
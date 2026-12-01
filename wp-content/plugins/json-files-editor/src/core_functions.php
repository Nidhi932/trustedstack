<?php

if (!function_exists('config')) {
    function config($key) {
        // Split the key into filename and key components
        $parts = explode('.', $key);
        $filename = __DIR__ . '/config/' . $parts[0] . '.php';
    
        if (!file_exists($filename)) {
            return null;
        }
    
        $config = include($filename);
    
        // Traverse the key components to access the desired value
        for ($i = 1; $i < count($parts); $i++) {
            if (!isset($config[$parts[$i]])) {
                return null;
            }
    
            $config = $config[$parts[$i]];
        }
        return $config;
    }
}

if (!function_exists('parseIniFile')) {
    function parseIniFile($fileNameIdentifier = '') {
        if(empty($fileNameIdentifier)) {
            return;
        }

        $filePath = FILE_EDITOR_PLUGIN_PATH . '/src/config/' . $fileNameIdentifier . '.ini';
        if (file_exists($filePath)) {
            return parse_ini_file($filePath, true);
        }
    }
}

if (!function_exists('json_validate')) {
    function json_validate(string $json, int $depth = 512, int $flags = 0): bool {
      if ($flags !== 0 && $flags !== \JSON_INVALID_UTF8_IGNORE) {
        throw new \ValueError('json_validate(): Argument #3 ($flags) must be a valid flag (allowed flags: JSON_INVALID_UTF8_IGNORE)');  
      }
  
      if ($depth <= 0 ) {
        throw new \ValueError('json_validate(): Argument #2 ($depth) must be greater than 0');
      }
  
      \json_decode($json, null, $depth, $flags);
  
      return \json_last_error() === \JSON_ERROR_NONE;
    }
}

if(!function_exists('detectProductionEnvironment')){
    /**
     * Check if production environment
     * @return bool
     */
    function detectProductionEnvironment()
    {
        return preg_replace("(^https?://)", "", get_site_url()) === 'trustedstack.com';
    }
}

<?php

namespace WPLogSiteHealthInGSheets;

use Exception;

class EnvReader
{

    static $env = null;
    
    public static function get($key, $default = '')
    {
        $env = static::readEnvFile();

        if (array_key_exists($key, $env)) {
            return $env[$key];
        }

        return $default;
    }

    protected static function readEnvFile()
    {
        if (static::$env !== null) {
            return static::$env;
        }

        if (! file_exists(dirname(__DIR__) . '/.env.ini')) {
            throw new Exception('
            <p style="line-height:2"> 
                ERROR → Not Found: <code>' . dirname(__DIR__) . '/.env.ini</code> 
                <br /> 
                Refer <code>' . dirname(__DIR__) . '/.env.example.ini</code> to create <code>.env.ini</code>. 
                <br />
                Or Simply create blank <code>.env.ini</code> file.
            </p>');
        }

        static::$env = parse_ini_file(dirname(__DIR__) . '/.env.ini');

        return static::$env;
    }
}

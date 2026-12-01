<?php

namespace WPLogSiteHealthInGSheets;

class GoogleSDKClientBuilder
{

    protected static $instances = [];
    public $client;

    public static function build(array $scopes)
    {

        $scopesHash = static::getScopesHash($scopes);

        if (!isset(self::$instances[ $scopesHash ])) {
            self::$instances[ $scopesHash ] = new static($scopes);
        }

         return self::$instances[ $scopesHash ];
    }

    protected static function getScopesHash($scopes)
    {
        return hash('sha256', serialize($scopes));
    }

    public static function getServiceAccountConfigFile()
    {
        if (! file_exists(dirname(__DIR__) . '/.google.client.json')) {
            throw new \Exception('
            <p style="line-height:2"> 
                ERROR → Not Found: <code>' . dirname(__DIR__) . '/.google.client.json</code> 
                <br /> 
                Refer <code>' . dirname(__DIR__) . '/.google.client.example.json</code> to create <code>.google.client.json</code>. 
                <br /> 
                Watch <a href="https://drive.google.com/file/d/1EjzMVhhQjaklrY8ZSwjWBRWTiS3dl3Fb/view?usp=drive_link" target="_blank">this video</a> to know how to setup <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Project for the plugin.</a>
            </p> ');
        }

        return dirname(__DIR__) . '/.google.client.json';
    }

    public static function serviceAccountConfig()
    {
        static $config = null;

        if ($config === null) {
            $config = json_decode(file_get_contents(static::getServiceAccountConfigFile()), true);
        }

        return $config;
    }

    protected function __construct(array $scopes)
    {
        $this->client = new \Google_Client();
        $this->client->setScopes($scopes);

        $this->client->setAuthConfig(static::getServiceAccountConfigFile());
    }
}

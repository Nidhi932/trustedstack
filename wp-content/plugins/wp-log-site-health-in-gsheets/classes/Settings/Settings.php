<?php

namespace WPLogSiteHealthInGSheets\Settings;

use WPLogSiteHealthInGSheets\EnvReader;

class Settings
{

    public const OPTION_NAME = 'wp_log_site_health_in_gsheets_settings';

    protected static $settings = null;

    public const IDENTIFIERS = [
        'sheet_name' => 'sheet_name',
        'spreadsheet_id' => 'spreadsheet_id',
        'cron_freqeuency' => 'cron_freqeuency'
    ];

    public static function getAllSettings()
    {
        if (is_null(static::$settings)) {
            static::$settings = get_option(static::OPTION_NAME, []);
        }

        return static::$settings;
    }

    public static function get($settingId, $default = '')
    {

        // Only allow to get whitelisted settings.
        if (! isset(static::IDENTIFIERS[$settingId])) {
            return $default;
        }

        $settings = static::getAllSettings();

        if (! is_array($settings)) {
            return $default;
        }

        if (! isset($settings[$settingId])) {
            return $default;
        }

        return $settings[$settingId];
    }

    public static function update($settingId, $settingValue)
    {
        if (! isset(static::IDENTIFIERS[$settingId])) {
            return;
        }

        $settings = static::getAllSettings();

        
        $settings[ $settingId ] = $settingValue;


        update_option(static::OPTION_NAME, $settings);
    }

    public static function spreadsheetId()
    {
        $spreadsheetId = EnvReader::get('SPREADSHEET_ID');

        if (empty(trim($spreadsheetId))) {
            $spreadsheetId = static::get('spreadsheet_id', '');
        }


        return $spreadsheetId;
    }

    public static function sheetName()
    {
        $spreadsheetName = EnvReader::get('SHEET_NAME');

        if (empty(trim($spreadsheetName))) {
            $spreadsheetName = static::get('sheet_name', '');
        }

        return $spreadsheetName;
    }

    public static function cronFrequency()
    {
        return static::get('cron_freqeuency', 'never');
    }
}

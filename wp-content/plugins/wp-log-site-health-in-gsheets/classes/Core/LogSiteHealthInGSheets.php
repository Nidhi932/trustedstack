<?php

namespace WPLogSiteHealthInGSheets\Core;

use WPLogSiteHealthInGSheets\GoogleSpreadsheetsServiceWrapper;
use WPLogSiteHealthInGSheets\Settings\Settings;

class LogSiteHealthInGSheets
{
    public static function log()
    {

        $spreadsheetId = Settings::spreadsheetId();

        $sheetName = Settings::sheetName();

        if (empty($spreadsheetId)) {
            throw new \Exception('Spreadsheet ID is blank. Either set Spreadsheet ID in .env.ini or set it in Settings.');
        }

        if (empty($sheetName)) {
            throw new \Exception('Sheet Name is blank. Either set Sheet Name in .env.ini or set it in Settings.');
        }

        $gsheetsService = new GoogleSpreadsheetsServiceWrapper($spreadsheetId);

        // If Sheet already exists, Make it blank. If it doesn't exist, then create it.
        if ($gsheetsService->sheetExists($sheetName)) {
            $gsheetsService->clearSheet($sheetName);
        } else {
            $gsheetsService->createSheet($sheetName);
        }

        $gsheetsService->writeDataInSheet(
            $sheetName,
            static::getGSheetCompatibleSiteHealth(),
            true,
            true
        );

        return sprintf(
            'Site Health saved into <a href="https://docs.google.com/spreadsheets/d/%s/edit#gid=%s" target="_blank">Google Sheet Successfully</a>!',
            $spreadsheetId,
            $gsheetsService->getSheetIdBySheetName($sheetName)
        );
    }

    public static function getSiteHealth()
    {

        require_once ABSPATH . 'wp-admin/includes/plugin.php';

        if (! class_exists('WP_Debug_Data')) {
            require_once ABSPATH . 'wp-admin/includes/class-wp-debug-data.php';
        }

        require_once ABSPATH . 'wp-admin/includes/update.php';
        require_once ABSPATH . 'wp-admin/includes/misc.php';

        return \WP_Debug_Data::debug_data();
    }

    protected static function getGSheetCompatibleSiteHealth()
    {
        $siteHealth = static::getSiteHealth();


        $header = [
            [
                'Software/Component',
                'Version'
            ]
        ];

        $wordPressDetails = function ($siteHealth) {
            return [
                [
                    'WordPress',
                    static::cleanupVersionDetails($siteHealth['wp-core']['fields']['version']['value'])
                ]
            ];
        };

        $serverDetails = function ($siteHealth) {
            return [
                // Server Architecture
                [
                    $siteHealth['wp-server']['fields']['server_architecture']['label'],
                    static::cleanupVersionDetails($siteHealth['wp-server']['fields']['server_architecture']['value']),
                ],

                // Apache
                [
                    $siteHealth['wp-server']['fields']['httpd_software']['label'],
                    static::cleanupVersionDetails($siteHealth['wp-server']['fields']['httpd_software']['value']),
                ],

                // PHP
                [
                    $siteHealth['wp-server']['fields']['php_version']['label'],
                    static::cleanupVersionDetails($siteHealth['wp-server']['fields']['php_version']['value']),
                ],

                // Curl
                [
                    $siteHealth['wp-server']['fields']['curl_version']['label'],
                    static::cleanupVersionDetails($siteHealth['wp-server']['fields']['curl_version']['value']),
                ],

                // Database
                [
                    'Database ' . $siteHealth['wp-database']['fields']['extension']['label'] . ': ' . $siteHealth['wp-database']['fields']['extension']['value'],
                    static::cleanupVersionDetails($siteHealth['wp-database']['fields']['server_version']['value']),
                ],
            ];
        };

        $activePluginDetails = function ($siteHealth) {
            $plugins = [];

            // Active Plugin Details
            foreach ($siteHealth['wp-plugins-active']['fields'] as $pluginDetails) {
                $plugins[] = [
                    '[PLUGIN] ' . $pluginDetails['label'],
                    static::cleanupVersionDetails($pluginDetails['value'])
                ];
            }

            // Must Use Plugin Details
            foreach ($siteHealth['wp-mu-plugins']['fields'] as $pluginDetails) {
                $plugins[] = [
                    '[MUST-USE PLUGIN] ' . $pluginDetails['label'],
                    static::cleanupVersionDetails($pluginDetails['value'])
                ];
            }

            return $plugins;
        };

        $activeThemeDetails = function ($siteHealth) {
            return [
                [
                    '[THEME] ' . $siteHealth['wp-active-theme']['fields']['name']['value'],
                    static::cleanupVersionDetails($siteHealth['wp-active-theme']['fields']['version']['value']),
                ]
            ];
        };

        $currentTimeInIST = (new \DateTime("now", new \DateTimeZone('Asia/Kolkata') ))->format('d-M-Y H:i:s A') . " IST";

        return array_merge(
            $header,
            [GoogleSpreadsheetsServiceWrapper::BLANK_ROW],
            [['SITE: ' . get_site_url(), 'LAST UPDATED DATE TIME: ' . $currentTimeInIST]],
            [GoogleSpreadsheetsServiceWrapper::BLANK_ROW],
            $wordPressDetails($siteHealth),
            [GoogleSpreadsheetsServiceWrapper::BLANK_ROW],
            $serverDetails($siteHealth),
            [GoogleSpreadsheetsServiceWrapper::BLANK_ROW],
            $activePluginDetails($siteHealth),
            [GoogleSpreadsheetsServiceWrapper::BLANK_ROW],
            $activeThemeDetails($siteHealth),
        );
    }

    protected static function cleanupVersionDetails($versionDetails)
    {
        $versionDetails = str_replace('| Auto-updates disabled', '', $versionDetails);
        $versionDetails = str_replace('No version or author information is available.', 'No version information available', $versionDetails);
        $versionDetails = preg_replace('/\(Latest Version: [^\)]+\)/i', '', $versionDetails);
        $versionDetails = preg_replace('/Version (\d)/', '$1', $versionDetails);
        $versionDetails = preg_replace('/ by (.*)/', '', $versionDetails);
        return $versionDetails;
    }
}

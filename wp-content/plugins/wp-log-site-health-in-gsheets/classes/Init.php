<?php

namespace WPLogSiteHealthInGSheets;

use Exception;
use WPLogSiteHealthInGSheets\API\LogSiteHealthInGSheetsApi;
use WPLogSiteHealthInGSheets\Settings\SettingsPage;

class Init
{

    public function __construct()
    {
        try {
            // Logger
            ErrorLogger::getInstance();

            // Register API
            LogSiteHealthInGSheetsApi::registerApiEndpoint();
        
            // Settings Page
            SettingsPage::registerPage();

            // Register Cron
            Cron::registerCron();
        } catch (Exception $e) {
            (ErrorLogger::getInstance())->critical($e->getMessage());
        }
    }
}

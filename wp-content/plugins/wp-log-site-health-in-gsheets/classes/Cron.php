<?php

namespace WPLogSiteHealthInGSheets;

use WPLogSiteHealthInGSheets\Core\LogSiteHealthInGSheets;
use WPLogSiteHealthInGSheets\Settings\Settings;

class Cron
{

    static $cronAction = 'log_site_health_in_gsheets';

    public static function registerCron()
    {

        add_action(static::$cronAction, [LogSiteHealthInGSheets::class, 'log']);

        add_action('update_option_' . Settings::OPTION_NAME, function () {

            $cronFrequency = Settings::cronFrequency();
    
            // Unschedule previous event.
            if (wp_next_scheduled(static::$cronAction)) {
                wp_unschedule_event(wp_next_scheduled(static::$cronAction), static::$cronAction);
            }

            if ($cronFrequency !== 'never') {
                wp_schedule_event(time(), $cronFrequency, static::$cronAction);
            }
            
        }, PHP_INT_MAX);
    }
}

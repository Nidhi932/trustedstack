<?php

namespace WPLogSiteHealthInGSheets\API;

use WPLogSiteHealthInGSheets\Constants;
use WPLogSiteHealthInGSheets\Core\LogSiteHealthInGSheets;

class LogSiteHealthInGSheetsApi
{

    public static function registerApiEndpoint()
    {
        $instance = new self;
        add_action('rest_api_init', function () use ($instance) {
           
            if (! current_user_can(Constants::AUTHORIZED_CAPABILITY)) {
                return;
            }

            register_rest_route('wlshg/v1', '/log', [
                'methods' => 'POST',
                'callback' => [$instance, 'processRequest'],
                'permission_callback' => [$instance, 'validatePermissions']
            ]);
        });
    }

    public function validatePermissions()
    {
        if (! current_user_can(Constants::AUTHORIZED_CAPABILITY)) {
            return new \WP_Error('rest_forbidden', 'You are not allowed to make this request. ' . var_export(wp_get_current_user(), true), array( 'status' => 403 ));
        }
    
        return true;
    }

    public function processRequest($request)
    {
           
        $logStatus = LogSiteHealthInGSheets::log();

        $response = [
            'message' => $logStatus,
            'new_nonce' => wp_create_nonce('wp_rest'),
        ];
        
        return new \WP_REST_Response($response, 200);
    }
}

<?php

namespace PE\FileEditor;

final class Init {

    public function __construct(){
        if(!is_admin()) {
            return;
        }
        $this->defineConstants();
        $this->registerServices();
    }

    public function registerServices()
	{
        $services = config('app.services');
		foreach ( $services as $class) {
			$service = self::instantiate( $class );
			if( method_exists($service, 'register')){
				$service->register();
			}
		}
	}

    private static function instantiate( $class ){
		$service = new $class(); 
		return $service;
	}

    public function defineConstants(){
        if(!defined('FILE_EDITOR_PLUGIN_PATH')){
            define('FILE_EDITOR_PLUGIN_PATH', plugin_dir_path(dirname(__FILE__)));
        }
        if(!defined('FILE_EDITOR_PLUGIN_CSS_URL')){
            define('FILE_EDITOR_PLUGIN_CSS_URL', plugin_dir_url(__FILE__).'assets/css/');
        }
        if(!defined('FILE_EDITOR_PLUGIN_JS_URL')){
            define('FILE_EDITOR_PLUGIN_JS_URL', plugin_dir_url(__FILE__).'assets/js/');
        }
    }
}
<?php

namespace PE\FileEditor\Services;

use PE\FileEditor\Admin\AdminCallbacks;

class CustomMenuService {

    public $customMenus = [];

    public $customSubMenus = [];

    public $adminCallbacks = null;

    public $ajaxCallbacks = array(
        \PE\FileEditor\Ajax\JsonFilesEditorRequestHandler::class,
        \PE\FileEditor\Ajax\CreateNewJSONFileAjaxHandler::class,
    );

    public function __construct() {
        $this->adminCallbacks = new AdminCallbacks();
        $this->customMenus = config("menus.customMenus");
        $this->customSubMenus = config("menus.customSubMenus");
    }

    public function register(){
        add_action('admin_menu', [$this, 'addMenu']);
        $this->registerAjaxCallbacks();
    }

    public function registerAjaxCallbacks(){
        if(!empty($this->ajaxCallbacks)){
            foreach($this->ajaxCallbacks as $ajaxCallback){
                $ajaxObj = new $ajaxCallback();
                if( method_exists($ajaxObj, 'register')){
                    $ajaxObj->register();
                }
            }
        }
    }

    public function addMenu(){
        if(!empty($this->customMenus)){
            foreach ( $this->customMenus as $page ) {
                add_menu_page( $page['page_title'], $page['menu_title'], $page['capability'], $page['menu_slug'], array($this->adminCallbacks, $page['callback']), $page['icon_url'], $page['position'] );
            }
            
        }

        if(!empty($this->customSubMenus)){
            foreach ( $this->customSubMenus as $page ) {
                add_submenu_page($page['parent_slug'], $page['page_title'] , $page['menu_title'], $page['capability'], $page['menu_slug'], array($this->adminCallbacks, $page['callback']));
            }
        }
    }
}
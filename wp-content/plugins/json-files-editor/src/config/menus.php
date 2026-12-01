<?php

return [
    "customMenus" => array(
        array(
            'page_title' => 'JSON Files Editor', 
            'menu_title' => 'JSON Files Editor', 
            'capability' => 'publish_pages', 
            'menu_slug' => 'json_files_editor', 
            'callback' => 'renderJSONFileEditorDashboard',
            'icon_url' => 'dashicons-media-code', 
            'position' => 110,
        )
    ),
    "customSubMenus" => array(
        array(
            'parent_slug' => 'json_files_editor', 
            'page_title' => 'Add New JSON File', 
            'menu_title' => 'Add New JSON File', 
            'capability' => 'manage_options', 
            'menu_slug' => 'json_file_add_new', 
            'callback' => 'renderAddNewJSONFileDashboard'
        )
    )
];
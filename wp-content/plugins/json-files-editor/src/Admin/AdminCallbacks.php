<?php

namespace PE\FileEditor\Admin;

class AdminCallbacks {

    public function renderJSONFileEditorDashboard(){
        $editableFilePath = parseIniFile('editable-json-files');
        $lastModifiedFilesInfo = [];
        foreach($editableFilePath as $file){
            $lastModifiedDBInfo = get_option('PE_FE_last_edited_json_file_' . md5($file['fileName']));
            if($lastModifiedDBInfo !== false){
                $lastModifiedFilesInfo[$file["fileName"]] = [
                    "lastModifiedOn" => $lastModifiedDBInfo["last_modified_on"],
                    "lastModifiedBy"=> get_user_by('id',$lastModifiedDBInfo['last_modified_by'])->user_nicename,
                ];
            }
        }
        wp_enqueue_style('file-editor-style',FILE_EDITOR_PLUGIN_CSS_URL.'form.css', [],filemtime(FILE_EDITOR_PLUGIN_PATH.'src/assets/css/form.css'));
        wp_enqueue_script('file-editor-script',FILE_EDITOR_PLUGIN_JS_URL.'custom-menu.js', [],filemtime(FILE_EDITOR_PLUGIN_PATH.'src/assets/js/custom-menu.js'),true);
        wp_localize_script('file-editor-script', 'jewp_globals', array(
            'admin_url' => admin_url('admin-ajax.php'),
            'json_files_editor_nonce' => wp_create_nonce('json-files-editor')
        ));
        ob_start();
        load_template( FILE_EDITOR_PLUGIN_PATH . '/src/template-parts/custom-menu/custom-menu-json-editor.php', true, array(
            'json_files_config' => $editableFilePath,
            'file_last_edited_info' => $lastModifiedFilesInfo,
        ));
        $ret = ob_get_contents();
        ob_end_clean();
        echo $ret;
    }

    public function renderAddNewJSONFileDashboard(){
        wp_enqueue_style('file-editor-style', FILE_EDITOR_PLUGIN_CSS_URL.'form.css', [], filemtime(FILE_EDITOR_PLUGIN_PATH.'src/assets/css/form.css'));
        wp_enqueue_script('file-editor-script', FILE_EDITOR_PLUGIN_JS_URL.'custom-menu.js', [],  filemtime(FILE_EDITOR_PLUGIN_PATH.'src/assets/js/custom-menu.js'),true);
        wp_localize_script('file-editor-script', 'jewp_globals', array(
            'admin_url' => admin_url('admin-ajax.php'),
            'json_files_editor_nonce' => wp_create_nonce('json-files-editor')
        ));
        $editableFilePath = parseIniFile('editable-json-files');
        ob_start();
        load_template( FILE_EDITOR_PLUGIN_PATH . '/src/template-parts/custom-menu/custom-menu-create-new-json-file.php', false, array(
            'json_files_config' => $editableFilePath
        ));
        $ret = ob_get_contents();
        ob_end_clean();
        echo $ret;
    }
}
<?php

namespace PE\FileEditor\Ajax;

use PE\FileEditor\Integration\FlockHandler;
use PE\FileEditor\Integration\MailHandler;

class CreateNewJSONFileAjaxHandler{

    public $currentDateTime = '';

    public function register(){
        add_action('wp_ajax_handle_create_new_json_file', [$this,'handle_create_new_json_file']);
    }

    public function handle_create_new_json_file(){
        if (!isset($_POST['json_file_editor_nonce']) || !check_admin_referer('json-files-editor', 'json_file_editor_nonce') || !current_user_can('manage_options')) {
            wp_send_json_error([
                'message' => 'Unauthorised User!'
            ]);
            die("Sorry, you are not allowed to submit this form.");
        }
        $isDataValid = $this->validateFileInfo(fileName: $_POST['file-name'],filePath: $_POST['file-path'],jsonData: $_POST['json-data']);
        if($isDataValid !== true){
            wp_send_json_error([
                'message' => $isDataValid
            ]);
        }
        $configFilePath = FILE_EDITOR_PLUGIN_PATH . '/src/config/editable-json-files.ini';
        $isFileSavedInDirectory = isset($_POST['is-in-directory']);
        $validPath = $isFileSavedInDirectory ? '/' . trim($_POST['file-path'], '/') . '/' : '/';
        $validCompleteFileName = $validPath.$_POST['file-name'];
        $validDomId = uniqid();
        $now = new \DateTime(null, new \DateTimeZone("Asia/Kolkata"));
        $this->currentDateTime = $now->format('d-m-Y H:i:s');

        $newJSONFiles = "\n[{$validCompleteFileName}]\nfileName='{$_POST['file-name']}'\npath='{$validPath}'\ndomId='{$validDomId}'\nisFileInDirectory='{$isFileSavedInDirectory}'\n";
        if(file_exists(ABSPATH . $validCompleteFileName)){
            wp_send_json_error([
                'message' => 'File Already Exists'
            ]);
            exit;
        }
        if($isFileSavedInDirectory && !is_dir(ABSPATH . $validPath)){
            wp_mkdir_p(ABSPATH . $validPath);
        }
        file_put_contents(ABSPATH . $validCompleteFileName,json_decode(json_encode(stripslashes($_POST['json-data'])),JSON_PRETTY_PRINT));
        $existingJSONFiles = file_get_contents($configFilePath);
        file_put_contents($configFilePath, $existingJSONFiles.$newJSONFiles);
        update_option('PE_FE_last_edited_json_file_' . md5($_POST['file-name']), array(
            'last_modified_by' => get_current_user_id(),
            'last_modified_on' => $this->currentDateTime
        ));
        $this->createBackupFile($_POST['file-name'], $_POST['json-data']);
        $this->sendActionEmail(filePath: $validCompleteFileName);
        $this->postBackupFilesOnFlock(currentFilePath: $validCompleteFileName);
        wp_send_json_success([
            'message' => 'File Created Successfully!'
        ]);
        exit;
    }

    protected function validateFileInfo($fileName,$filePath,$jsonData){
        /**
         * RegEx: /^_*[a-zA-Z0-9]+([_\-.]*[a-zA-Z0-9]+_*)*\.json$/
         * It can start with underscore(s) and with Alpha numeric characters
         * In between the String it can contain (_-.) followed by atlease one character(s)
         * String should end with '.json'
         */
        if(empty($fileName) || preg_match('/^_*[a-zA-Z0-9]+([_\-.]*[a-zA-Z0-9]+_*)*\.json$/', $fileName) == '0'){
            return 'Invalid File Name';
        }

        /**
         * RegEx: /^(\/{0,1}[a-zA-Z0-9]+)+([a-zA-Z0-9]*[_\-]*[a-zA-Z0-9]+\/{0,1})+$/
         * It can start with forwar slash, maximum once, followed by character(S)
         * If underscore or hyphen is used it should be preceeded and followed by alpha numberic character
         * It can end with forward slash, maximum once.
         */
        if(!empty($_POST['is-in-directory']) && !empty($filePath) && preg_match('/^(\/{0,1}[a-zA-Z0-9]+)+([a-zA-Z0-9]*[_\-]*[a-zA-Z0-9]+\/{0,1})+$/',$filePath) == '0'){
            return 'Invalid File Path';
        }

        if(!json_validate(stripslashes($jsonData))){
            return 'Invalid JSON Data';
        }
        return true;
    }

    protected function createBackupFile($fileName, $fileData){
        if(!is_dir(ABSPATH . '/json-files-editor-plugin-backup')){
            wp_mkdir_p(ABSPATH . '/json-files-editor-plugin-backup');
        }
        $backupFilePath = ABSPATH . '/json-files-editor-plugin-backup/' . explode('.',$fileName)[0] . '.backup.json';
        return file_put_contents($backupFilePath, json_decode(json_encode(stripslashes($fileData)),JSON_PRETTY_PRINT));
    }

    protected function sendActionEmail($filePath){
        $currentUserName = wp_get_current_user()->user_nicename;
        $subject = "[ACTION NEEDED]: " . $filePath . ' has been created on ' . get_site_url() . ' ' . $this->currentDateTime . ' by ' . $currentUserName;
        $body = "Hey Team,<br/><br/><p>A new file is created on " . get_site_url() . ":<br/><br/><b>File Path: </b>" . $filePath . "<br/><b>File Created by: </b>" . $currentUserName . "<br/><br/><b>The above mentioned file path needs to be added in '.pagely/.pagelyignore' file.</b>";
        $attachments = array(
            ABSPATH . $filePath
        );
        $mailHandlerObj = new MailHandler();
        $mailHandlerObj->setSubject($subject)->setAttachment($attachments)->sendWpEmail(body: $body);
    }

    protected function postBackupFilesOnFlock($currentFilePath){
        $flockHandler = new FlockHandler();
        $currentUserName = wp_get_current_user()->user_nicename;
        $message = "<b>[ACTION NEEDED]: </b>" . $currentFilePath . ' has been created on ' . get_site_url() . ' ' . $this->currentDateTime . ' by ' . $currentUserName . '<br/><br/>Hey Team,<br/><br/>A new file is created on ' . get_site_url() . "<br/><br/><b>File Path: </b>" . $currentFilePath . "<br/><b>File Created by: </b>" . $currentUserName . "<br/><br/><b>The above mentioned file path needs to be added in '.pagely/.pagelyignore' file.</b>";
        $flockHandler->setFlockMlMessage($message);
        $flockHandler->sendMessage();
    }
}
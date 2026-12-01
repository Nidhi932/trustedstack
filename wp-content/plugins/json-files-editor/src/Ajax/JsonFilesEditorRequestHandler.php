<?php

namespace PE\FileEditor\Ajax;

use PE\FileEditor\Integration\FlockHandler;
use PE\FileEditor\Integration\MailHandler;

class JsonFilesEditorRequestHandler {

    public $currentDateTime = '';

    public function register(){
        add_action('wp_ajax_handle_json_file_update', [$this,'handle_json_file_update']);
        add_action('wp_ajax_handle_json_file_rollback', [$this,'handle_json_file_rollback']);
    }

    public function handle_json_file_update(){
        if (!isset($_POST['json_file_editor_nonce']) || !check_admin_referer('json-files-editor', 'json_file_editor_nonce') || !current_user_can('publish_pages')) {
            wp_die("Sorry, you are not allowed to submit this form.");
        }
        $now = new \DateTime(null, new \DateTimeZone("Asia/Kolkata"));
        $config = parseIniFile('editable-json-files')[$_POST['file-name-dropdown']];
        $currentFileName = $config['fileName'];
        $this->currentDateTime = $now->format('d-m-Y H:i:s');
        if(!file_exists(ABSPATH . $_POST['file-name-dropdown'])){
            wp_send_json_error([
                'message' => "File Doesn't Exist"
            ]);
        }
        if(!json_validate(stripslashes($_POST['json-data']))){
            wp_send_json_error([
                'message' => 'Invalid JSON Data.'
            ]);
        }
        $isDataBackedUp = $this->createBackupFile($currentFileName,ABSPATH . $_POST['file-name-dropdown']);
        if($isDataBackedUp === false){
            wp_send_json_error([
                'message' => "Failed to Backup the File"
            ]);
        }
        file_put_contents(ABSPATH . $_POST['file-name-dropdown'],json_decode(json_encode(stripslashes($_POST['json-data'])),JSON_PRETTY_PRINT));
        update_option('PE_FE_last_edited_json_file_' . md5($currentFileName), array(
            'last_modified_by' => get_current_user_id(),
            'last_modified_on' => $this->currentDateTime
        ));
        $this->sendEmail($_POST['file-name-dropdown'], array(
            ABSPATH . '/json-files-editor-plugin-backup/' . explode('.',$currentFileName)[0] . '.backup.json',
            ABSPATH . $_POST['file-name-dropdown']
        ));
        $this->postBackupFilesOnFlock(currentFileName: $currentFileName,currentFilePath: $_POST['file-name-dropdown']);
        wp_send_json_success([
            'message' => 'File Updated Successfully!'
        ]);
        exit;
    }


    public function handle_json_file_rollback(){
        if (!isset($_POST['json_file_editor_nonce']) || !check_admin_referer('json-files-editor', 'json_file_editor_nonce') || !current_user_can('publish_pages')) {
            wp_die("Sorry, you are not allowed to submit this form.");
        }

        if(!isset($_POST['file-name-dropdown'])){
            wp_send_json_error([
                'message' => "File Doesn't Exist"
            ]);
        }    
        $config = parseIniFile('editable-json-files');
        if(!array_key_exists($_POST['file-name-dropdown'],$config)){
            wp_send_json_error([
                'message' => "File Doesn't Exist"
            ]);
        }
        
        $backupFileData = $this->getBackupFileContent($config[$_POST['file-name-dropdown']]['fileName']);
        
        wp_send_json_success([
            'message' => 'Content Rolled Back! Please verify and save the changes.',
            'fileData' => $backupFileData
        ]);
        exit;
    }

    protected function getBackupFileContent($fileName){
        if(!is_string($fileName)){
            return '';
        }
        if(!str_contains($fileName,'.')){
            return '';
        }
        $backupFilePath = ABSPATH . '/json-files-editor-plugin-backup/' . explode('.',$fileName)[0] . '.backup.json';
        if(file_exists($backupFilePath)){
            $content = file_get_contents($backupFilePath);
            return $content === false ? '' : $content;
        }
        return '';
    }


    protected function createBackupFile($fileName,$filePath){
        $backupFilePath = ABSPATH . '/json-files-editor-plugin-backup/' . explode('.',$fileName)[0] . '.backup.json';
        if(!is_dir(ABSPATH . '/json-files-editor-plugin-backup')){
            wp_mkdir_p(ABSPATH . '/json-files-editor-plugin-backup');
        }
        
        if(file_exists($filePath)){
            $existingFileData = file_get_contents($filePath);
            return ($existingFileData !== false) && (file_put_contents($backupFilePath, $existingFileData) !== false);
        }

        return false;
    }

    protected function sendEmail($fileName,$attachments) {
        $currentUserName = wp_get_current_user()->user_nicename;
        $subject = "[PE JSON Files Editor]: " . $fileName . ' has been updated on ' . get_site_url() . ' ' . $this->currentDateTime . ' by ' . $currentUserName;
        $body = '<b>File Modified:</b> ' . $fileName . '<br/><br/> <b>Modified by:</b> ' . $currentUserName . '<br/><br/> <b>Modified On:</b> ' . get_site_url();
        $mailHandlerObj = new MailHandler();
        $mailHandlerObj->setSubject($subject)->setAttachment($attachments)->sendWpEmail(body: $body);
    }

    protected function postBackupFilesOnFlock($currentFileName,$currentFilePath){
        $flockHandler = new FlockHandler();
        $currentFileURL = get_site_url() . $currentFilePath;
        $lastEditedByUserName = '';
        $latModifiedByInfo = get_option('PE_FE_last_edited_json_file_' . md5($currentFileName));
        if($latModifiedByInfo !== false){
            $lastEditedByUserName  = get_user_by('id',$latModifiedByInfo['last_modified_by'])->user_nicename;
        }
        $message = '';
        $messageHeading = "Backup of " . $currentFilePath;
        $backupFilePath = ABSPATH . 'json-files-editor-plugin-backup/' . explode('.',$currentFileName)[0] . '.backup.json';
        $message .= "<h2>".$currentFilePath . ' updated on <a target="_blank" class="update-file-link" href=' . $currentFileURL . ">".$currentFileURL.'</a> by ' . $lastEditedByUserName ."</h2>";
        $flockHandler->setFlockMlMessage($message);
        $flockHandler->createNewJSONMessage(messageHeading: $messageHeading,filePathToJSON: $backupFilePath);
        $flockHandler->sendMessage();
    }
}
<?php

namespace PE\FileEditor\Integration;

class MailHandler {

    public $mailConfig = [];

    public $mailSubject = [];

    public $mailAttachment = [];

    public function __construct(){
        if(detectProductionEnvironment()){
            $this->mailConfig = config('app.production-email-config');
        } else {
            $this->mailConfig = config('app.staging-email-config');
        }
    }

    public function setAttachment($attachment){
        $this->mailAttachment = $attachment;

        return $this;
    }

    public function setSubject($subject){
        $this->mailSubject = $subject;

        return $this;
    }

    public function getMailHeaders(){
        $headers = 'From: ' . $this->mailConfig['from'] .  "\r\n";
        $headers .= "Content-Type: text/html;";
        return $headers;
    }

    public function sendWpEmail($body){
        if(empty($this->mailConfig) || empty($this->mailSubject)){
            return;
        }
        $to = $this->mailConfig['to'];
        $headers = $this->getMailHeaders();
        $subject = $this->mailSubject;
        $attachments = $this->mailAttachment;
        wp_mail($to,$subject,$body,$headers,$attachments);
    }
}
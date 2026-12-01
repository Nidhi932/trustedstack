<?php

namespace PE\FileEditor\Integration;

class FlockHandler {

    public $webHookURL = '';

    public $flockMessage = '';

    public $customHTMLMessage = NULL;

    public function __construct(){
        if(detectProductionEnvironment()){
            $this->webHookURL = config('app.production-flock-webhook-url');
        } else {
            $this->webHookURL = config('app.staging-flock-webhook-url');
        }
    }

    /**
     * Constructs a CURL request
     */
    public function sendMessage(){
        if(empty($this->webHookURL)){
            throw new \Exception(printf('Web Hook URL not specified'));
        }

        $attachments = $this->customHTMLMessage ? array(
            [
                "views" => [
                    "html" => [
                        "inline" => $this->customHTMLMessage,
                        "height" => 250
                    ]
                ],
            ]
        ) : [];

        $request_body = json_encode(array(
            "flockml" => $this->flockMessage,
            "attachments" => $attachments,
        ));

        wp_remote_post(
            $this->webHookURL,
            array(
                'body' => $request_body,
                'headers' => array('Content-Type' => 'application/json'),
                'timeout' => 300,
            )
        );
    }

    public function setFlockMlMessage($message){
        $this->flockMessage = '<flockml>'.$message.'</flockml>';
    }

    public function createNewJSONMessage($messageHeading,$filePathToJSON){
        $jsonContent = "<div class='msg-wrapper'><h4>".$messageHeading."</h4><pre class='json-msg'>".file_get_contents($filePathToJSON)."</pre></div>";
        $jsonStyling = '<style>.msg-wrapper{background-color:#2f3136;padding:10px}pre{color: white;}h2,p,h4{color:white; font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Ubuntu,Helvetica,Arial,sans-serif;font-size:16px;}.update-file-link{color:#4593e2;font-weight:700;text-decoration:underline;}</style>';
        $jsonLogic = '<script>const jsonSpan = document.querySelector("pre.json-msg");let jsonObject = JSON.parse(jsonSpan.innerText); let formattedJson = JSON.stringify(jsonObject, null, 2);jsonSpan.innerText = formattedJson;)</script>';
        $jsonFinal = $jsonStyling.$jsonContent.$jsonLogic;
        $this->customHTMLMessage = $jsonFinal;
    }
}
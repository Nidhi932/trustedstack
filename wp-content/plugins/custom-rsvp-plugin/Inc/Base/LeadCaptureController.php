<?php

namespace IncRsvp\Base;

class LeadCaptureController
{

    private $curlUrl;
    public function __construct() {
        if (isProductionEnvironment()) {
            $this->curlUrl = 'https://cntct.trustedstack.com/api/submit-lead/contact';
        } else {
            $this->curlUrl = 'https://rlstg-cntct.trustedstack.com/api/submit-lead/contact';
        }
    }

    public function sendToLeadCapture($data)
    {
        $ch = curl_init($this->curlUrl);

        $postFields = [
            'fulll-email-adddress'   => '',
            'first-name'             => $data['firstname'],
            'last-name'              => $data['lastname'],
            'company-name'           => $data['company'],
            'email-address'          => $data['emailaddress'],
            'message'                => $data['yourmessage'],
        ];

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            return ['success' => false, 'error' => $error];
        }

        return json_decode($response, true);
    }
}

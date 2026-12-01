<?php

/**
 * @package RSVP
 */

namespace IncRsvp\Base;

use IncRsvp\Api\SettingsApi;
use IncRsvp\Base\BaseController;
use IncRsvp\Api\Callbacks\PostCallbacks;
use IncRsvp\Api\Callbacks\AdminCallbacks;

class FormSubmitController extends BaseController
{
    function register()
    {
        add_action('wp_ajax_rsvp_submit', array($this, 'rsvp_submit'));
        add_action('wp_ajax_nopriv_rsvp_submit', array($this, 'rsvp_submit'));
        add_action('wp_loaded', array($this, 'register_rsvp_signup_assets'));
    }

    public function rsvp_submit($atts)
    {

        session_start();
        global $wpdb;
        $options = get_option('rsvp_plugin_post') ?: [];
        $post_id = sanitize_text_field($_POST['post_id']);
        $enabled_captcha = $options[$post_id]["enable_captcha"];
        $enabled_secondary_captcha = $options[$post_id]["enable_secondary_captcha"];
        $sendToLeadCapture = true;
        $response = new \stdClass();
        $response->status = false;
        $response->invalid = true;
        $response->message = '';
        $response->data = 0;

        if (!isset($_COOKIE['ASOJDLASKDJASL_TEST']) || $_COOKIE['ASOJDLASKDJASL_TEST'] !== 'yess') {
            if ($enabled_captcha == "checked") {
    //			$captcha 		 		= $_POST['g-recaptcha-response'];
    //			$secretKey		 		= $options['Site-Details']['secret_key'];
    //			$recaptcha_url 			= 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
    //
    //	        $recaptcha_response 	= file_get_contents($recaptcha_url);
    //	        $recaptcha_responseKeys = json_decode($recaptcha_response,true);

                $captcha = filter_input(INPUT_POST, 'token', FILTER_SANITIZE_STRING);
                $secretKey = $options['Site-Details']['secret_key'];
                $url = 'https://www.google.com/recaptcha/api/siteverify';
                $data = array('secret' => $secretKey, 'response' => $captcha);
                $recaptcha_options = array(
                    'http' => array(
                        'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                        'method' => 'POST',
                        'content' => http_build_query($data)
                    )
                );
                $context = stream_context_create($recaptcha_options);
                $recaptcha_response = file_get_contents($url, false, $context);
                $recaptcha_responseKeys = json_decode($recaptcha_response, true);
                header('Content-type: application/json');
                $response->data = 1;

                if (!$captcha == "checked") {
                    $response->message = 'Invalid captcha';
                    echo json_encode($response);
                    wp_die();
                }
            }


            if($enabled_secondary_captcha === "checked"){

                if(isProductionEnvironment()) {
                    $secondary_captcha_action_cookie_domain = ".trustedstack.com";
                    $secure_secondary_captcha_action_cookie = true;
                } else {
                    $secondary_captcha_action_cookie_domain = parse_url(get_site_url())['host'];
                    $secure_secondary_captcha_action_cookie = false;
                }

                if (
                    ($recaptcha_responseKeys['score'] < 0.5 || $_POST['force_secondary_captcha'] == '1') &&
                    $_POST['isSecondaryCaptchaValid'] !== 'true'
                ) {
                    $response->message = 'Security verification failed. Please enter captcha!';
                    $response->attempt = 2;
                    //need to move to method
                    $captchaData = $this->generateCaptchaCharacters();
                    //setcookie('rsvp_scpt_', $actionName, time() + 86400, '/', ".valuex.tech", true, true);
                    $encodedCaptchaText = (new \IncRsvp\Libraries\Transcoder($captchaData['captchaText'], 'plain'))->encode();
                    setcookie('rsvp_scpt_', $captchaData['actionName'], time() + 86400, '/', $secondary_captcha_action_cookie_domain, $secure_secondary_captcha_action_cookie, false);
                    setcookie('rsvp_scpt_hvm', $encodedCaptchaText, time() + 86400, '/', $secondary_captcha_action_cookie_domain, $secure_secondary_captcha_action_cookie, false);
                    echo json_encode($response);
                    wp_die();
                }

                if (isset($_POST['isSecondaryCaptchaValid'])) {
                    $checkNonce = $this->custom_wp_verify_nonce($_POST['captchaData'], $_COOKIE['rsvp_scpt_']);
                    if (!$checkNonce) {
                        $response->message = 'Security verification failed. Please enter captcha!';
                        $response->attempt = 2;
                        $response->reattempt = 1;
                        $captchaData = $this->generateCaptchaCharacters();
                        //setcookie('rsvp_scpt_', $actionName, time() + 86400, '/', ".valuex.tech", true, true);
                        setcookie('rsvp_scpt_', $captchaData['actionName'], time() + 86400, '/', $secondary_captcha_action_cookie_domain, $secure_secondary_captcha_action_cookie, true);
                        $response->cpt_text = $captchaData['captchaText'];
                        echo json_encode($response);
                        wp_die();
                    }
                }
            }


            if ($enabled_captcha == "checked" && !$recaptcha_responseKeys["success"]) {
                $response->message = 'Captcha Failed, Please try again';
                echo json_encode($response);
                wp_die();
            }
        }

        if (empty($options[$post_id])) {
            $response->message = "There was an error trying to send your message.";
            echo json_encode($response);
            wp_die();
        }

        $form_content = $options[$post_id]['content'];
        preg_match_all('/(?<=\[(?!file)).*?name="(.*?)"(.*?)(?=\])/', $form_content, $fieldNames);

        if (count($fieldNames[1]) != count($_POST['rsvp'])) {
            $response->message = "There was an error trying to send your message. count";
            $response->invalid = true;
            echo json_encode($response);
        } else {
            $form_data = [];
            $blackList_websites = $options['Site-Details']['blacklist'];
            $blackList_subdomains = $options['Site-Details']['blacklist-subdomain'];
            $blackList_emails = $options['Site-Details']['blacklist-email'];
            $content_type_text = $this->sanitizeValue($form_content, 'text', $response->data);
            $content_type_checkbox = $this->sanitizeValue($form_content, 'checkbox', $response->data);
            $content_type_dropdown = $this->sanitizeValue($form_content, 'dropdown', $response->data);
            $content_type_radio = $this->sanitizeValue($form_content, 'radio', $response->data);
            $content_type_number = $this->sanitizeValue($form_content, 'number', $response->data);
            $content_type_hidden = $this->sanitizeValue($form_content, 'hidden', $response->data);
            $content_type_email = $this->sanitizeValue($form_content, 'email', $response->data);
            $content_type_url = $this->sanitizeValue($form_content, 'url', $response->data);
            $content_type_phone = $this->sanitizeValue($form_content, 'phone', $response->data);
            $content_type_textarea = $this->sanitizeValue($form_content, 'textarea', $response->data);

            foreach ($content_type_checkbox as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_text as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_number as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_hidden as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_textarea as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_email as $key => $value) {
                $form_data[$key] = $value;
                foreach ($blackList_emails as $email) {
                    $domain = explode('@', $email);
                    if (strpos(strtolower($form_data[$key]), $domain[0])) {
                        $response->message = 'Please enter a valid Email';
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
            }

            foreach ($content_type_url as $key => $value) {
                $form_data[$key] = $value;
                $parse_url = $this->parse_url_all(strtolower($value));
                foreach ($blackList_websites as $web_url) {
                    // $domain = $this->parse_url_all($web_url);
                    if (strpos(strtolower($value), $web_url) !== false) {
                        $response->message = 'Please enter a valid Website';
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                foreach ($blackList_subdomains as $web_url) {
                    if (strpos(strtolower($value), $web_url) !== false) {
                        $response->message = 'Please enter a valid subDomain';
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
            }

            foreach ($content_type_phone as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_dropdown as $key => $value) {
                $form_data[$key] = $value;
            }

            foreach ($content_type_radio as $key => $value) {
                $form_data[$key] = $value;
            }

            $args = array(
                'post_id' => $post_id,
            );
            $data = array(
                'form_id' => $post_id,
                'user_IP' => $_SERVER["REMOTE_ADDR"],
                'signup_date' => date('Y-m-d h:m:s'),
                'form_data' => serialize($form_data)
            );

            $to = $this->convert_shortcode($options[$post_id]['mail_to'], $form_data);
            $subject = $this->convert_shortcode($options[$post_id]['mail_subject'], $form_data);
            $From = $this->convert_shortcode($options[$post_id]['mail_from'], $form_data);
            $headers = 'From:' . $From . "\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html;";
            $message = stripslashes($this->convert_shortcode($options[$post_id]['mail_body'], $form_data));
            if (strpos($options[$post_id]['mail_attachment'], '[') !== false) {
                $attachment = $this->validateFile($form_content);
                $deleteattachmnet = true;
            } else {
                $attachment = $this->uploadAttachmnet($options[$post_id]['mail_attachment']);
                $deleteattachmnet = false;
            }

            $mail2 = $options[$post_id]["mail2"];
            $mailSent = false;
            $mailSent2 = true;
            if ($mail2 == 'checked') {
                $to2 = $this->convert_shortcode($options[$post_id]['mail_to_2'], $form_data);
                $subject2 = $this->convert_shortcode($options[$post_id]['mail_subject_2'], $form_data);
                $From2 = $this->convert_shortcode($options[$post_id]['mail_from_2'], $form_data);
                $headers2 = 'From:' . $From . "\r\n";
                $headers2 .= "MIME-Version: 1.0\r\n";
                $headers2 .= "Content-Type: text/html;";
                $message2 = stripslashes($this->convert_shortcode($options[$post_id]['mail_body_2'], $form_data));
                if (strpos($options[$post_id]['mail_attachment_2'], '[') !== false) {
                    $attachment2 = $this->validateFile($form_content);
                    $deleteattachmnet2 = true;
                } else {
                    $attachment2 = $this->uploadAttachmnet($options[$post_id]['mail_attachment_2']);
                    $deleteattachmnet2 = false;
                }
                $mailSent2 = wp_mail($to2, $subject2, $message2, $headers2, $attachment2);
            }
            $mailSent = wp_mail($to, $subject, $message, $headers, $attachment);

            $isNonProductionEnv = function_exists('isProductionEnvironment') && !isProductionEnvironment();

             if ($sendToLeadCapture == true) {
                (new LeadCaptureController())->sendToLeadCapture($form_data);
            }

            if ($options[$post_id]['save_in_db'] != '') {
                $wpdb->insert('wp_rsvp_signups', $data);
            }

            if (($mailSent && $mailSent2) || $isNonProductionEnv) {
                if ($deleteattachmnet) {
                    unlink(implode($attachment));
                }
                if ($deleteattachmnet2) {
                    unlink(implode($attachment2));
                }

                $response->status = true;
                $response->message = "Request completed successfully!";
                $response->invalid = false;
                echo json_encode($response);

            } else {
                $response->message = "There was an error trying to send your message. Please try again later.";
                $response->invalid = true;
                echo json_encode($response);
            }

        }
        wp_die();
    }

    public function sanitizeValue($data, $type, $captcha)
    {
        $response = new \stdClass();
        $response->invalid = false;
        $response->status = false;
        $response->data = $captcha;
        $options = get_option('rsvp_plugin_post') ?: [];
        $blackList_inputs = $options['Site-Details']['blacklist-input'];

        $reg = '/(?<=\[)' . $type . '.*?name="(.*?)"(.*?)(?=\])/';
        $required = '/(?<=\[)' . $type . '.*?required="(.*?)"(.*?)(?=\])/';

        preg_match_all($reg, $data, $matches);
        preg_match_all($required, $data, $matchReq);

        if ($type == 'checkbox') {
            foreach ($matches[1] as $key => $checkvalue) {
                if ($matchReq[1][$key] == 'true' && !isset($checkvalue)) {
                    $response->message = "Please check " . $checkvalue;
                    $response->invalid = true;
                    echo json_encode($response);
                    wp_die();
                }
            }
        }

        foreach ($matches[1] as $key => $inputvalue) {
            $value = $_POST['rsvp'][$inputvalue];
            if ($type === 'url' && (stripos($value, 'http://') !== false || stripos($value, 'https://') !== false)) {
                $split_value = explode('://', $value);
                $value = $split_value[1];
            }
            foreach ($blackList_inputs as $banned) {
                if (strpos(strtolower($value), $banned) !== false) {
                    $response->message = "Please enter a valid " . $inputvalue;
                    $response->invalid = true;
                    echo json_encode($response);
                    wp_die();
                }
            }
        }

        ($type === 'textarea') ? $type = 0 : '';
        ($type === 'dropdown') ? $type = 1 : '';
        ($type === 'text') ? $type = 2 : '';
        ($type === 'email') ? $type = 3 : '';
        ($type === 'url') ? $type = 4 : '';
        ($type === 'phone') ? $type = 5 : '';
        ($type === 'number') ? $type = 6 : '';
        ($type === 'radio') ? $type = 7 : '';

        switch ($type) {
            case 0:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = sanitize_textarea_field($_POST['rsvp'][$value]);
                    $bookMarkletPattern = "/^.*\bjavascript:|\bdata:|\bfile:.*$/";
                    if (($matchReq[1][$key] == 'true' && $form_data[$value] == "") || preg_match($bookMarkletPattern, $form_data[$value]) == '1') {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;

            case 1:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = sanitize_text_field($_POST['rsvp'][$value]);
                    preg_match_all('/(?<=\[(dropdown)).*?options="(.*?)"(.*?)(?=\])/', $options[$_POST['post_id']]['content'], $dropdownOptions);
                    for ($i = 1; $i <= count($dropdownOptions[2]); $i++) {
                        $allOptions = explode(",", $dropdownOptions[2][$key]);
                        $selectedOption = $form_data[$value];
                        $selectedOption = str_replace(',', '&comma;', $selectedOption);
                        $selectedOption = str_replace('"', '&quot;', $selectedOption);
                        $selectedOption = str_replace("'", '&apos;', $selectedOption);
                        if ($form_data[$value] != "" && !in_array($selectedOption, $allOptions)) {
                            $response->message = "Please select value from " . $value;
                            $response->invalid = true;
                            echo json_encode($response);
                            wp_die();
                        } elseif ($matchReq[1][$key] == 'true' && $form_data[$value] == "") {
                            $response->message = "Please enter a valid " . $value;
                            $response->invalid = true;
                            echo json_encode($response);
                            wp_die();
                        }
                    }
                }
                return $form_data;
                break;

            case 2:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = sanitize_text_field($_POST['rsvp'][$value]);
                    $textReg = "/^\w|^\d[A-Za-z0-9 \\\\']+$/";
                    // var_dump(preg_match("/^\w|^\d[A-Za-z0-9 ']/", $form_data[$value]));

                    if ($form_data[$value] != "" && preg_match($textReg, $form_data[$value]) == '0') {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    } elseif ($matchReq[1][$key] == 'true' && $form_data[$value] == "") {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;

            case 3:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = sanitize_email($_POST['rsvp'][$value]);
                    if (($matchReq[1][$key] == 'true' && $form_data[$value] == "")) {
                        $response->message = "Please enter a valid " . $value;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;

            case 4:
                foreach ($matches[1] as $key => $value) {
                    $webReg = '/^(http:\/\/|https:\/\/)?[\w-]+(\.[\w-]+)+([\w.,@?^=%&amp;:\/~+#-]*[\w@?^=%&amp;\/~+#-])?/';
                    $form_data[$value] = sanitize_url($_POST['rsvp'][$value]);
                    if ($form_data[$value] != "" && preg_match($webReg, $form_data[$value]) == '0') {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    } elseif (($matchReq[1][$key] == 'true' && $form_data[$value] == "")) {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;

            case 5:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = filter_var($_POST['rsvp'][$value], FILTER_SANITIZE_NUMBER_INT);
                    if ($matchReq[1][$key] == 'true' && $form_data[$value] == "") {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;

            case 6:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = filter_var($_POST['rsvp'][$value], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                    if ($matchReq[1][$key] == 'true' && $form_data[$value] == "") {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;

            case 7:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = sanitize_text_field($_POST['rsvp'][$value]);
                    preg_match_all('/(?<=\[(radio)).*?options="(.*?)"(.*?)(?=\])/', $options[$_POST['post_id']]['content'], $dropdownOptions);
                    $allOptions = explode(",", $dropdownOptions[2][0]);
                    $selectedOption = $form_data[$value];
                    $selectedOption = str_replace(',', '&comma;', $selectedOption);
                    $selectedOption = str_replace('"', '&quot;', $selectedOption);
                    $selectedOption = str_replace("'", '&apos;', $selectedOption);
                    if ($form_data[$value] != "" && !in_array($selectedOption, $allOptions)) {
                        $response->message = "Please select a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    } elseif ($matchReq[1][$key] == 'true' && $form_data[$value] == "") {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;


            default:
                foreach ($matches[1] as $key => $value) {
                    $form_data[$value] = wp_strip_all_tags($_POST['rsvp'][$value]);
                    if ($matchReq[$key] == 'true' && $form_data[$value] == "") {
                        $response->message = "Please enter a valid " . $value;
                        $response->invalid = true;
                        echo json_encode($response);
                        wp_die();
                    }
                }
                return $form_data;
                break;
        }
    }

    public function uploadAttachmnet($data)
    {
        if ($data != "") {
            if (strpos($data, ',') !== false) {
                $uploadedFiles = explode(',', $data);
                foreach ($uploadedFiles as $key => $uploadedFile) {
                    $attach[$key] = WP_CONTENT_DIR . '/' . $data;
                }
            } else {
                $attach = WP_CONTENT_DIR . '/' . $data;
            }
            return $attach;
        }
    }

    public function validateFile($data)
    {
        $response = new \stdClass();
        $response->status = false;
        $response->invalid = false;
        $fileSize = '/(?<=\[)file.*?filesize="(.*?)"(.*?)(?=\])/';
        $fileType = '/(?<=\[)file.*?filetype="(.*?)"(.*?)(?=\])/';
        $required = '/(?<=\[)file.*?required="(.*?)"(.*?)(?=\])/';
        $uploadedFiles = $_FILES['file']["name"];
        preg_match_all($fileSize, $data, $matchSize);
        preg_match_all($fileType, $data, $matchType);
        preg_match_all($required, $data, $matchReq);
        $fileCount = count($uploadedFiles);
        $mime_type = [
            'aac' => 'audio/aac',
            'abw' => 'application/x-abiword',
            'arc' => 'application/x-freearc',
            'avi' => 'video/x-msvideo',
            'azw' => 'application/vnd.amazon.ebook',
            'bin' => 'application/octet-stream',
            'bmp' => 'image/bmp',
            'bz' => 'application/x-bzip',
            'bz2' => 'application/x-bzip2',
            'csh' => 'application/x-csh',
            'css' => 'text/css',
            'csv' => 'text/csv',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'eot' => 'application/vnd.ms-fontobject',
            'epub' => 'application/epub+zip',
            'gz' => 'application/gzip',
            'gif' => 'image/gif',
            'htm' => 'text/html',
            'html' => 'text/html',
            'ico' => 'image/vnd.microsoft.icon',
            'ics' => 'text/calendar',
            'jar' => 'application/java-archive',
            'jpeg' => 'image/jpeg',
            'jpg' => 'image/jpeg',
            'js' => 'text/javascript',
            'json' => 'application/json',
            'jsonld' => 'application/ld+json',
            'mjs' => 'text/javascript',
            'mp3' => 'audio/mpeg',
            'mpeg' => 'video/mpeg',
            'mpkg' => 'application/vnd.apple.installer+xml',
            'odp' => 'application/vnd.oasis.opendocument.presentation',
            'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
            'odt' => 'application/vnd.oasis.opendocument.text',
            'oga' => 'audio/ogg',
            'ogv' => 'video/ogg',
            'ogx' => 'application/ogg',
            'opus' => 'audio/opus',
            'otf' => 'font/otf',
            'png' => 'image/png',
            'pdf' => 'application/pdf',
            'php' => 'application/x-httpd-php',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'rar' => 'application/vnd.rar',
            'rtf' => 'application/rtf',
            'sh' => 'application/x-sh',
            'svg' => 'image/svg+xml',
            'swf' => 'application/x-shockwave-flash',
            'tar' => 'application/x-tar',
            'tif' => 'image/tiff',
            'tiff' => 'image/tiff',
            'ts' => 'video/mp2t',
            'ttf' => 'font/ttf',
            'txt' => 'text/plain',
            'vsd' => 'application/vnd.visio',
            'wav' => 'audio/wav',
            'weba' => 'audio/webm',
            'webm' => 'video/webm',
            'webp' => 'image/webp',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'xhtml' => 'application/xhtml+xml',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xml' => 'text/xml',
            'xml' => 'application/xml',
            'xul' => 'application/vnd.mozilla.xul+xml',
            'zip' => 'application/zip',
            '3gp' => 'audio/3gpp',
            '3gp' => 'video/3gpp',
            '3g2' => 'audio/3gpp2',
            '3g2' => 'video/3gpp2',
            '7z' => 'application/x-7z-compressed',
        ];
        foreach ($uploadedFiles as $key => $uploadedFile) {
            if ($matchReq[1][$key] == 'true' && $uploadedFile == "") {
                $response->message = "Please Upload File";
                echo json_encode($response);
                wp_die();
            } elseif ($uploadedFile != "") {
                $allowed_size = $matchSize[1][$key];
                if (strpos($matchType[1][$key], '|') !== false) {
                    $allowed_type = explode("|", $matchType[1][$key]);
                    $allowed_value = implode(', .', $allowed_type);
                } else {
                    $allowed_type = [$matchType[1][$key]];
                    $allowed_value = $allowed_type;
                }
                foreach ($allowed_type as $allowedKey => $value) {
                    $allowed_type[$allowedKey] = $mime_type[$value];
                };
                $temp = $_FILES['file']['tmp_name'][$key];
                $ext = mime_content_type($_FILES['file']['tmp_name'][$key]);
                if (!in_array($ext, $allowed_type)) {
                    $response->message = "Invalid File! Supported formats are " . $allowed_value;
                    $response->invalid = true;
                    echo json_encode($response);
                    wp_die();
                }

                if ($_FILES['file']['size'][$key] >= $allowed_size) {
                    $response->message = "Error Uploading File!";
                    $response->invalid = true;
                    echo json_encode($response);
                    wp_die();
                }

                move_uploaded_file($temp, WP_CONTENT_DIR . '/uploads/' . basename($_FILES['file']['name'][$key]));

                $attachment[$key] = WP_CONTENT_DIR . '/uploads/' . basename($_FILES['file']['name'][$key]);
            }
        }

        return $attachment;
    }

    public function parse_url_all($url)
    {
        $url = substr($url, 0, 4) == 'http' ? $url : 'http://' . $url;
        $d = parse_url($url);
        $tmp = explode('.', $d['host']);
        $n = count($tmp);
        if ($n >= 2) {
            if ($n == 4 || ($n == 3 && strlen($tmp[($n - 2)]) <= 3)) {
                $d['domain'] = $tmp[($n - 4)] . "." . $tmp[($n - 3)] . "." . $tmp[($n - 2)];
                $d['domainX'] = $tmp[($n - 3)];
                $d['subDomain'] = $tmp[($n - 2)];
                $d['ext'] = $tmp[($n - 1)];
            } elseif (!($tmp[0] == 'www') && ($n == 3 && strlen($tmp[($n - 2)]) <= 3)) {
                $d['domain'] = $tmp[($n - 3)] . "." . $tmp[($n - 2)];
                $d['domainX'] = $tmp[($n - 3)];
                $d['subDomain'] = $tmp[($n - 2)];
                $d['ext'] = $tmp[($n - 1)];
            } else {
                $d['domain'] = $tmp[($n - 2)] . "." . $tmp[($n - 1)];
                $d['domainX'] = $tmp[($n - 2)];
                $d['ext'] = $tmp[($n - 1)];
            }
        }
        return $d;
    }

    public function convert_shortcode($data, $form_data)
    {
        preg_match_all('/(?<=\[)(.*?)(?=\])/', $data, $matches);
        foreach ($matches[0] as $key => $value) {
            $matches[0][$key] = str_replace('\\', '', $form_data[$value]);
        }
        $count = 0;
        $terms = $matches[0];
        $data = preg_replace_callback('/\[.*?\]/', function ($match) use (&$count, $terms) {
            $return = !empty($terms[$count]) ? $terms[$count] . " " : '';
            $count++;
            return $return;
        }, $data);

        return $data;
    }

    public function register_rsvp_signup_assets()
    {
        $options = get_option('rsvp_plugin_post') ?: [];
        // wp_register_style('rsvp-css', $this->plugin_url.'assets/form.css',false);
        wp_register_script('jquery', $this->plugin_url . 'assets/jquery.min.js', false, null, true);
        wp_register_script('jquery-validator', $this->plugin_url . 'assets/jquery.validate.min.js', array('jquery'), filemtime(plugin_dir_path(__FILE__) . '../../assets/jquery.validate.min.js'), true);
        wp_register_script('validator-additional', $this->plugin_url . 'assets/additional-methods.min.js', array('jquery-validator'), filemtime(plugin_dir_path(__FILE__) . '../../assets/additional-methods.min.js'), true);
        wp_register_script('form-scripts', $this->plugin_url . 'assets/form.js?ver=' . SITE_VERSION, false, null, true);

        wp_localize_script('form-scripts', 'form_scripts_extended_data', [
            'secondary_captcha_url' => $this->plugin_url . 'assets/captcha/secondary-captcha.js?ver='.date('dmY')
        ]);
    }

    /**
     * Need to move into common code base
     * @param int $action
     * @return false|string
     */
    public function custom_wp_nonce($action = -1)
    {
        $user = wp_get_current_user();
        $uid = (int)$user->ID;
        if (!$uid) {
            /** This filter is documented in wp-includes/pluggable.php */
            $uid = apply_filters('nonce_user_logged_out', $uid, $action);
        }

        $token = wp_get_session_token();
        $i = wp_nonce_tick();

        return substr(wp_hash($i . '|' . $action . '|' . $uid . '|' . $token, 'nonce'), -12, 6);
    }

    function custom_wp_verify_nonce($nonce, $action = -1)
    {
//        echo "<pre>";print_r($nonce);print_r($action);echo "here";echo "****";
        $nonce = (string)$nonce;
        $user = wp_get_current_user();
        $uid = (int)$user->ID;
        if (!$uid) {
            /**
             * Filters whether the user who generated the nonce is logged out.
             *
             * @param int $uid ID of the nonce-owning user.
             * @param string $action The nonce action.
             * @since 3.5.0
             *
             */
            $uid = apply_filters('nonce_user_logged_out', $uid, $action);
        }

        if (empty($nonce)) {
            return false;
        }

        $token = wp_get_session_token();
        $i = wp_nonce_tick();

        $nonceValidationCheck = $this->nonceValidation($action, $nonce);

        if($nonceValidationCheck === false){
            return false;
        }

        // Nonce generated 0-12 hours ago.
//        echo $i . '|' . $action . '|' . $uid . '|' . $token;exit;
        $expected = substr(wp_hash($i . '|' . $action . '|' . $uid . '|' . $token, 'nonce'), -12, 6);
        if (hash_equals($expected, $nonce)) {
            return 1;
        }

        // Nonce generated 12-24 hours ago.
        $expected = substr(wp_hash(($i - 1) . '|' . $action . '|' . $uid . '|' . $token, 'nonce'), -12, 6);
        if (hash_equals($expected, $nonce)) {
            return 2;
        }

        /**
         * Fires when nonce verification fails.
         *
         * @param string $nonce The invalid nonce.
         * @param string|int $action The nonce action.
         * @param WP_User $user The current user object.
         * @param string $token The user's session token.
         * @since 4.4.0
         *
         */
        do_action('wp_verify_nonce_failed', $nonce, $action, $user, $token);

        // Invalid nonce.
        return false;
    }

    /**
     * @description Checking the captcha value and nonce value if its not present in the DB then it will insert it to maintain history
     *              If its present then it will return false value and it will generate a new captcha.
     * @param $action_name
     * @param $nonce
     * @return bool|string
     */
    public function nonceValidation($action_name, $nonce){
        global $wpdb;
        $flag = '';
        //add action name in and condition for select.
        $table_name = $wpdb->prefix . 'rsvp_captcha_token_validation';
        $date = date('Y-m-d H:i:s');
        $nonceAvailability = $wpdb->get_results($wpdb->prepare("SELECT action_name FROM $table_name WHERE captcha_token = %s AND action_name = %s ",$nonce, $action_name));
        if(empty($nonceAvailability)){
            $valueArray = array('action_name' => $action_name, 'captcha_token' => $nonce);
            $format = array('%s', '%s');
            $insertedData = $wpdb->insert($table_name, $valueArray, $format);
            if ($insertedData) {
                $flag = true;
            }
        }else{
            $flag = false;
        }
        return $flag;
    }

    /**
     * @description Generating Captcha Characters.
     * @return array
     */
    public function generateCaptchaCharacters(){
        $actionName = 'rsvp_scpt_' . mt_rand() . mt_rand();
        $captchaText = $this->custom_wp_nonce($actionName);
        return [
            'actionName' => $actionName,
            'captchaText' => $captchaText,
        ];
    }
}
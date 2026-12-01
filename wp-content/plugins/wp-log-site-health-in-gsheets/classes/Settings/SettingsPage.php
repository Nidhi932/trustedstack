<?php

namespace WPLogSiteHealthInGSheets\Settings;

use WPLogSiteHealthInGSheets\Constants;
use WPLogSiteHealthInGSheets\EnvReader;
use WPLogSiteHealthInGSheets\GoogleSDKClientBuilder;

class SettingsPage
{

    protected $settings;

    public static function registerPage()
    {
        $instance = new self;
        add_action('admin_menu', array($instance, 'addPageInDashboardMenu'));
        add_action('admin_init', array($instance, 'setupFields'));
    }

    public function addPageInDashboardMenu()
    {
        $pageTitle = 'Log Site Health in GSheets';
        $menuTitle = 'Site Health in GSheets';
        $capability = Constants::AUTHORIZED_CAPABILITY;
        $slug = 'wp_log_site_health_in_gsheets';
        $callback = array($this, 'settingsPageContent');
        add_options_page($pageTitle, $menuTitle, $capability, $slug, $callback);
    }

    public function settingsPageContent()
    {
        ?>
        <style>
            .form-table td {
                vertical-align: top;
                padding-top: 20px;
            }

            .form-table th {
                width: 250px;
            }

            .buttons-group {
                display: flex;
                flex-direction: row;
                align-items: baseline;
            }

            .text-input {
                width: 30%;
            }

            .wp-core-ui .button-secondary.log-current-site-health-btn {
                margin-left: 10px;
            }

            .log-current-site-health-btn .dashicons-update-alt {
                vertical-align: middle;
                line-height: 1;
                height: 20px;
                margin: 0 4px 0 -2px;
                font-size: 20px;
                width: 20px;
            }

            .dashicons.spin {
                animation: dashicons-spin 1s infinite;
                animation-timing-function: linear;
            }

            .select-dropdown{
                width: 180px;
            }
            @keyframes dashicons-spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }
        </style>
        <div class="wrap">
            <h2>Log Site Health in GSheets</h2>

            <form method="POST" action="options.php">

                <?php
                try {
                        settings_fields('wp_log_site_health_in_gsheets_settings_group');
                        do_settings_sections('wp_log_site_health_in_gsheets_settings_sections');
                    ?>
                            
                            <div class="buttons-group">
                                <?php submit_button(); ?>
                                <a href="#" class="button button-secondary log-current-site-health-btn"><span class="dashicons dashicons-update-alt"></span> Log Current Site Health</a>
                            </div>

                <?php   } catch (\Exception $e) {
                            echo $e->getMessage();
                }
                ?>

            </form>
            <pre id="site-health-save-api-response"></pre>
            <script>
                window.wlshg_log_site_health_in_gsheets_nonce = "<?php echo wp_create_nonce('wp_rest'); ?>"
                window.wlshg_api_endpoint = "<?php echo esc_url_raw(rest_url()) . "wlshg/v1/log"; ?>"
                const siteHealthLogBtn = document.querySelector('.log-current-site-health-btn');
                const dashiconSpinnerIcon = document.querySelector('.dashicons-update-alt');

                const sendRequestToSaveSiteHealthInGSheets = () => {
                    const $el = document.getElementById('site-health-save-api-response');
                    $el.innerText = '';

                    fetch(window.wlshg_api_endpoint, {
                        method: "POST",
                        credentials: 'include',
                        headers: {
                            "X-WP-Nonce": wlshg_log_site_health_in_gsheets_nonce,
                        }
                    })
                    .then((response) => response.json())
                    .then((data) => {
                        if (data) {
                            $el.innerHTML = data.message;
                            wlshg_log_site_health_in_gsheets_nonce = data.new_nonce;
                        }
                    })
                    .catch((error) => {
                        console.error(error);
                    })
                    .finally(() => {
                        dashiconSpinnerIcon.classList.remove('spin');
                    });
                }

                siteHealthLogBtn.addEventListener('click', (event) => {
                    event.preventDefault();

                    const listOfChangedElements = document.querySelectorAll('[data-js-observe-change]');

                    for(let element of listOfChangedElements) {
                        const originalValue = element.getAttribute('data-original-value');
                        const currentValue = element.value;

                        if(originalValue !== currentValue) {
                            alert('Settings are changed. Please save Settings first!');
                            return;
                        }
                    }

                    dashiconSpinnerIcon.classList.add('spin');
                    sendRequestToSaveSiteHealthInGSheets();
                });
               
            </script>
        </div> <?php
    }


    public function setupFields()
    {
        register_setting('wp_log_site_health_in_gsheets_settings_group', Settings::OPTION_NAME, ['sanitize_callback' => [$this, 'updateMissingFieldsAndSanitizeInput']]);

        add_settings_section('wp_log_site_health_in_gsheets_settings_section', '', [], 'wp_log_site_health_in_gsheets_settings_sections');

        $fields = array(
            array(
                'section' => 'wp_log_site_health_in_gsheets_settings_section',
                'label' => 'Spreadsheet ID to Log Site Health',
                'name' => Settings::OPTION_NAME . "[" . Settings::IDENTIFIERS['spreadsheet_id'] . "]", // wp_log_site_health_in_gsheets_settings[spreadsheet_id][]
                'id' => Settings::IDENTIFIERS['spreadsheet_id'],
                'desc' => '',
                'type' => 'text',
                'callback' => array($this, 'renderSpreadsheetIdField')
            ),
            array(
                'section' => 'wp_log_site_health_in_gsheets_settings_section',
                'label' => 'Sheet Name',
                'name' => Settings::OPTION_NAME . "[" . Settings::IDENTIFIERS['sheet_name'] . "]", // wp_log_site_health_in_gsheets_settings[sheet_name][]
                'id' => Settings::IDENTIFIERS['sheet_name'],
                'desc' => '',
                'type' => 'text',
                'callback' => array($this, 'renderSheetNameField')
            ),
            array(
                'section' => 'wp_log_site_health_in_gsheets_settings_section',
                'label' => 'Site Health Logging Frequency',
                'name' => Settings::OPTION_NAME . "[" . Settings::IDENTIFIERS['cron_freqeuency'] . "]",
                'id' => Settings::IDENTIFIERS['cron_freqeuency'],
                'desc' => '',
                'type' => 'select',
                'callback' => array($this, 'renderCronFrequencyField')
            )
        );

        foreach ($fields as $field) {
            add_settings_field(
                $field['id'],
                $field['label'] . '<br /><p style="margin-top:5px" class="description">' . $field['desc'] . '</p>',
                $field['callback'],
                'wp_log_site_health_in_gsheets_settings_sections',
                $field['section'],
                $field
            );
        }
    }


    public function renderSpreadsheetIdField($field)
    {
        $spreadsheetId = Settings::spreadsheetId();

        $isSpreadsheetIdComingFromConfigFile = ! empty(trim(EnvReader::get('SPREADSHEET_ID'))) ? true : false;

        printf(
            '<div style="%s">
                <input class="text-input" data-js-observe-change id="%s" %s type="%s" name="%s" value="%s" data-original-value="%s"> <a href="%s" target="_blank">How to find Spreadsheet ID?</a> <br />Make sure to give access of this Spreadsheet to <strong>%s</strong> email.
            </div>',
            "margin-bottom:15px;",
            $field['id'],
            $isSpreadsheetIdComingFromConfigFile ? "disabled" : "",
            $field['type'],
            $field['name'],
            $spreadsheetId,
            $spreadsheetId,
            "https://developers.google.com/sheets/api/guides/concepts#:~:text=You%20can%20find,spreadsheetId/edit%23gid%3D0",
            GoogleSDKClientBuilder::serviceAccountConfig()['client_email']
        );
    }

    public function renderSheetNameField($field)
    {
        $sheetName = Settings::sheetName();

        $isSheetNameComingFromConfigFile = ! empty(trim(EnvReader::get('SHEET_NAME'))) ? true : false;


        printf(
            '<div style="%s">
                <input class="text-input" data-js-observe-change id="%s" %s type="%s" name="%s" value="%s" data-original-value="%s"><br />%s
            </div>',
            "margin-bottom:15px;",
            $field['id'],
            $isSheetNameComingFromConfigFile ? "disabled" : "",
            $field['type'],
            $field['name'],
            $sheetName,
            $sheetName,
            'Site health of ' . get_site_url() . ' will be stored under this Sheet Name inside above Spreadsheet!'
        );
    }

    public function renderCronFrequencyField($field)
    {
        $cronFrequency = Settings::cronFrequency();
        printf(
            '<div>
                <select class="select-dropdown" id="%s" name="%s">
                <option %s value="never">Never</option>
                <option %s value="weekly">Weekly</option>
                <option %s value="daily">Daily</option>
                </select>
                <br />%s
            </div>',
            $field['id'],
            $field['name'],
            $cronFrequency === 'never' ? 'selected' : '',
            $cronFrequency === 'weekly' ? 'selected' : '',
            $cronFrequency === 'daily' ? 'selected' : '',
            'Site Health will be logged automatically in Google Sheet as per above frequency.'
        );
    }

    /**
     * Sanitization Callback
     *
     * Interesting Things:
     * 1. This callback can be used to sanitize and validate input data.
     * 2. This callback can be used to save data that is not part of the settings page form. (e.g. settings_last_saved_timestamp and listener_registered are not part of the settings form)
     * 3. WordPress calls this callback when you save settings Page and also when you manually call update_option for `wp_log_site_health_in_gsheets_settings` key in the code.
     */
    public function updateMissingFieldsAndSanitizeInput($input)
    {
        return $input;
    }
}

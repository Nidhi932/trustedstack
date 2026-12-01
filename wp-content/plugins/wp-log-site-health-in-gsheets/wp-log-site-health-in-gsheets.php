<?php
/*
  Plugin Name: Log Site Health in GSheets
  Version: 1.0.0
  Author: Media.net Publisher Solutions Team
*/

use WPLogSiteHealthInGSheets\Init;

require_once('vendor/autoload.php');

add_action('init', function () {
    new Init();
});

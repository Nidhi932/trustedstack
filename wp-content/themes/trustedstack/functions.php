<?php
include_once('inc/theme-constants.php');
include_once('inc/security.php');
include_once(__DIR__ . '/shortcodes/OptInOutShortcode.php');
include_once('inc/acf/acf-fields-config.php');
include_once('inc/acf/acf-methods.php');
include_once(__DIR__ . '/inc/homepage-by-shivam/bootstrap.php');

// adding css files in footer
add_action('wp_footer', function () {

    if (!isset($_COOKIE['ASOJDLASKDJASL_TEST']) || $_COOKIE['ASOJDLASKDJASL_TEST'] !== 'yess') {
        if(is_home() || is_front_page()){
            $options 	= get_option('rsvp_plugin_post') ?: [];
            $site_key 	= $options['Site-Details']['site_key'];
            echo '<script id="recaptcha_source" data-skey= "'. $site_key .'" src = "https://www.google.com/recaptcha/api.js?render='.$site_key.'" async></script>';
        }
        $options 	= get_option('rsvp_plugin_post') ?: [];
        $site_key 	= $options['Site-Details']['site_key'];
        echo '<script id="recaptcha_source" data-skey= "'. $site_key .'" src = "https://www.google.com/recaptcha/api.js?render='.$site_key.'" async></script>';
    }
    do_action('app_css_deferred');
});

add_action('wp_print_styles', 'wps_deregister_styles', 100);
function wps_deregister_styles()
{
    wp_dequeue_style('wp-block-library');
}

// font function
function fn_register_font($font_family, $font_style, $font_weight, $woff_font_url, $font_display) {
    $args = ["font-family: '$font_family'", "font-style: $font_style", "font-weight: $font_weight", "src: url('{$woff_font_url}') format('woff')", "font-display: $font_display", ];
    echo '@font-face{' . implode(';', $args) . '}';
}

/**
 * Check if production environment
 * @return bool
 */
 function isProductionEnvironment()
 {
     return preg_replace("(^https?://)", "", get_site_url()) === 'trustedstack.com';
 }

/**
 * Disable Users and Taxonomy Sitemap
 */
add_filter('wp_sitemaps_add_provider', function ($provider, $providerName) {

    if (get_class($provider) === 'WP_Sitemaps_Users' || $providerName === 'users') {
        return false;
    }

    if (get_class($provider) === 'WP_Sitemaps_Taxonomies' || $providerName === 'taxonomies') {
        return false;
    }

    return $provider;
}, 10, 2);


function theme_assets()
{
    wp_register_script('jquery-cus', THEME_ROOT . '/assets/js/lib/jquery.min.js', false, filemtime(THEME_DIR . '/assets/js/lib/jquery.min.js'), true);
    wp_register_script('app-js', THEME_ROOT . '/assets/dist/js/app.js', false, null, true);
    wp_enqueue_script('jquery-cus');
    wp_enqueue_script('app-js');

    if (is_home() || is_front_page()) {
        wp_register_script('signup', THEME_ROOT . '/assets/dist/js/form.js', array('jquery-validator'), filemtime(THEME_DIR . '/assets/dist/js/form.js'), true);
        wp_enqueue_script('signup');
    }
    if (is_page_template('page-templates/opt-in-out.php')) {
        wp_register_script('consent', THEME_ROOT . '/assets/js/consent.js', false, null, true);
        wp_enqueue_script('consent');
    }
    if(is_page_template( 'page-templates/page-preferences.php' )){
        wp_enqueue_script('webform-iframe-resizer','https://privacyrequest.net/iframeResizer.min.js',[], '1.0', true);
    }
}
add_action('wp_enqueue_scripts', 'theme_assets');

// to redirect search link pages to 404
function getRequestType() {
	if (defined('DOING_AJAX')) {
		return 'ajax';
	}
	if (defined('DOING_CRON')) {
		return 'cron';
	}
	if (is_admin()) {
		return 'admin';
	}
	return 'frontEnd';
}
if (getRequestType() === "frontEnd") {
	add_action( 'parse_query', function ($obj){
        if ( $obj->is_search && $obj->is_main_query() ) {
            unset( $_GET['s'] );
            unset( $_POST['s'] );
            unset( $_REQUEST['s'] );
            unset( $obj->query['s'] );
            $obj->set( 's', '' );
            $obj->is_search = false;
            $obj->set_404();
            status_header( 404 );
            nocache_headers();
        }
    }, 5 );
}

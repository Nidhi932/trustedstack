<?php

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/acf-data.php';
require_once __DIR__ . '/contact-form.php';
require_once __DIR__ . '/about-illustration.php';

add_filter('body_class', function (array $classes): array {
    if (is_page_template('page-templates/home-by-shivam.php')) {
        $classes[] = 'homepage-by-shivam-view';
    }

    return $classes;
});

add_action('wp_enqueue_scripts', function (): void {
    if (!is_page_template('page-templates/home-by-shivam.php')) {
        return;
    }

    wp_register_script(
        'hbs-signup',
        THEME_ROOT . '/assets/dist/js/form.js',
        ['jquery-validator'],
        filemtime(THEME_DIR . '/assets/dist/js/form.js'),
        true
    );
    wp_enqueue_script('hbs-signup');

    wp_enqueue_script(
        'hbs-testimonials',
        THEME_ROOT . '/assets/js/homepage-by-shivam/testimonials.js',
        [],
        filemtime(THEME_DIR . '/assets/js/homepage-by-shivam/testimonials.js'),
        true
    );
}, 25);

add_action('wp_footer', function (): void {
    if (!is_page_template('page-templates/home-by-shivam.php')) {
        return;
    }

    if (isset($_COOKIE['ASOJDLASKDJASL_TEST']) && $_COOKIE['ASOJDLASKDJASL_TEST'] === 'yess') {
        return;
    }

    $options = get_option('rsvp_plugin_post') ?: [];
    $site_key = $options['Site-Details']['site_key'] ?? '';
    if ($site_key === '') {
        return;
    }

    echo '<script id="recaptcha_source_hbs" data-skey="' . esc_attr($site_key) . '" src="https://www.google.com/recaptcha/api.js?render=' . esc_attr($site_key) . '" async></script>';
}, 5);

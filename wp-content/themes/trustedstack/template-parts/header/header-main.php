<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if (is_home() || is_front_page()) : ?>
        <title>Advertising Technology Company</title>
    <?php elseif (is_404()) : ?>
        <title>Page not found - TrustedStack</title>
    <?php else : ?>
        <title><?php wp_title(' | ', 'echo', 'left'); ?></title>
    <?php endif; ?>
    <link rel="shortcut icon" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/favicon.png">
    <link rel="apple-touch-icon" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/apple-touch-icon.png">
    <meta name="description" content="Advertising Technology Company" />
    <meta name="keywords" content="TrustedStack, Trusted, Stack">
    <meta itemprop="name" content="TrustedStack" />
    <meta itemprop="description" content="Advertising Technology Company">
    <meta property="og:image" content="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo.png" />
    <meta name="theme-color" content="#FFFFFF"/>
    <?php
    if(is_home() || is_front_page()){
        echo '<link rel="stylesheet" href="' . THEME_ROOT . '/assets/dist/css/home/home.css?ver=' .SITE_VERSION . '" media="print" onload="this.media=\'all\'"/>';
    }
    include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
    add_action('wp_enqueue_scripts', function () {
        EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/base.css');
        EnqueueAssetsInline::css('header', THEME_DIR . '/assets/dist/css/header/header-common.css');
        EnqueueAssetsInline::css('supporting-members', THEME_DIR . '/assets/dist/css/supporting-members.css');
        EnqueueAssetsInline::js('scroll-script', THEME_DIR . '/assets/dist/js/scroll-to-top.js', [], true);
    }, 9);
    wp_head(); ?>

    <style>
        <?php
        fn_register_font('DM Sans', 'normal', 400, get_theme_file_uri('assets/fonts/DMSans-Regular.woff'), 'swap');
        fn_register_font('DM Sans', 'medium', 500, get_theme_file_uri('assets/fonts/DMSans-Medium.woff'), 'swap');
        fn_register_font('DM Sans', 'bold', 700, get_theme_file_uri('assets/fonts/DMSans-Bold.woff'), 'swap');
        ?>
    </style>
    <?php include_once(THEME_DIR . '/inc/globalObj.php'); ?>
    <script type="text/javascript" data-cmp-ab="1" data-cmp-gpc-consent-mode="1" src="https://eu-us-apac-cdn.consentmanager.net/delivery/js/semiautomatic.min.js" data-cmp-cdid="baee5e4291183" data-cmp-host="eu-us-apac.consentmanager.net" data-cmp-cdn="eu-us-apac-cdn.consentmanager.net" data-cmp-codesrc="0"></script>
</head>

<body<?php echo is_page_template('page-templates/careers.php') ? ' class="page-careers"' : ''; ?>>

    <div class="main">
        <div class="inner-wrap">
            <header class="header">
                <div class="header-wrap">
                    <div class="container flex justify-between items-center">
                        <div class="logo">
                            <a href="<?php echo site_url('/'); ?>" title="TrustedStack">
                                <?php get_template_part( '/template-parts/logo/logo', 'header' );  ?>
                            </a>
                        </div>
                        <div class="nav-wrap">
                            <?php $nav_home = (is_front_page() || is_home()) ? '' : esc_url(home_url('/')); ?>
                            <ul class="page-links-wrap flex justify-between items-center">
                                <li class="page-links">
                                    <a href="<?php echo site_url('/'); ?>" title="TrustedStack" class="">Home</a>
                                </li>
                                <li class="page-links">
                                    <a href="<?php echo $nav_home; ?>#services" title="TrustedStack - Services">Services</a>
                                </li>
                                <li class="page-links">
                                    <a href="<?php echo $nav_home; ?>#partners-publishers" title="TrustedStack - Partners & Publishers">Partners & Publishers</a>
                                </li>
                                <li class="page-links">
                                    <a href="<?php echo $nav_home; ?>#contact-us" title="TrustedStack - Contact Us">Contact Us</a>
                                </li>
                                <li class="login-link-wrap">
                                    <a href="https://pub.trustedstack.com/login" class="login-link" target="_blank" title="TrustedStack - Publisher Login">Login</a>
                                </li>
                            </ul>
                        </div>
                        <div class="hamburger" id="hamburger">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="menu-overlay"></div>
                <div class="mob-navbar-wrap">
                        <ul class="page-links-wrap">
                            <li class="page-links">
                                <a href="<?php echo site_url('/'); ?>" title="TrustedStack" class="">Home</a>
                            </li>
                            <li class="page-links">
                                <a href="<?php echo $nav_home; ?>#services" title="TrustedStack - Services">Services</a>
                            </li>
                            <li class="page-links">
                                <a href="<?php echo $nav_home; ?>#partners-publishers" title="TrustedStack - Partners & Publishers">Partners & Publishers</a>
                            </li>
                        </ul>
                        <div class="flex items-stretch hamburger-bottom-links">
                            <a href="<?php echo $nav_home; ?>#contact-us" class="nav-contact">Contact Us <svg xmlns="http://www.w3.org/2000/svg" width="33" height="32" viewBox="0 0 33 32" fill="none">
                            <path d="M25.1667 16L17.1667 24M8.5 16H25.1667H8.5ZM25.1667 16L17.1667 8L25.1667 16Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg></a>
                            <a href="https://pub.trustedstack.com/login" class="login-link" target="_blank" title="TrustedStack - Publisher Login">Login</a>
                        </div>
                    </div>
                
                <?php get_template_part('template-parts/components/scroll-to-top'); ?>
            </header>
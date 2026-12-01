<?php
/*
   *Template Name: Home Re-design
   *Template Post Type: page
   *Description:
   */

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/home/home-critical.css');
    EnqueueAssetsInline::css('animation', THEME_DIR . '/assets/dist/css/generic/animation.css');
    EnqueueAssetsInline::js( 'animation', THEME_DIR . '/assets/dist/js/animation.js', [], true );
});
get_header();
?>

<?php 
    get_template_part('template-parts/homepage/banner'); 
    get_template_part('template-parts/homepage/services'); 
    get_template_part('template-parts/homepage/monetization'); 
    get_template_part('template-parts/homepage/partners'); 
    get_template_part('template-parts/homepage/provide'); 
    get_template_part('template-parts/homepage/form'); 
?>

<?php get_footer(); ?>

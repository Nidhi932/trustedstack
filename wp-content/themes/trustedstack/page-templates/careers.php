<?php
/*
   *Template Name: Careers
   *Template Post Type: page
   *Description: Careers landing page
   */

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
    EnqueueAssetsInline::css('careers', THEME_DIR . '/assets/dist/css/careers/careers.css');
    EnqueueAssetsInline::js('careers', THEME_DIR . '/assets/dist/js/careers.js', [], true);
});
get_header();
?>


<?php
    get_template_part('template-parts/careers/hero');
    get_template_part('template-parts/careers/about');
    get_template_part('template-parts/careers/partners');
    get_template_part('template-parts/careers/jobs');
?>

<?php get_footer('careers'); ?>

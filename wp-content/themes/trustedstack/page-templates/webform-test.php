<?php
/*
   *Template Name: Webform test
   *Template Post Type: page
   *Description:
   */

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/home/home-critical.css');
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/thank-you/thank-you-critical.css');
});
get_header();
?>
<section class="contact-form thank-you">
<iframe id="pr-iframe" title="WebForm" src="https://privacyrequest.net/privacy-request/?flavor=fe99d5493f87cdbc2b1c8d7c561549d1" width="100%" height="310"></iframe> 
<script src="https://privacyrequest.net/iframeResizer.min.js"></script>
</section>
</div>
<?php get_footer(); ?>
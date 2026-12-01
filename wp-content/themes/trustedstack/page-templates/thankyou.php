<?php
/*
   *Template Name: Thank you
   *Template Post Type: page
   *Description:
   */

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/thank-you/thank-you-critical.css');
});
?>
<?php get_template_part('template-parts/header/header', 'general'); ?>
<section class="contact-form thank-you">
    <div class="container">
        <div class="form-wrap">
            <div class="success-image-wrap">
                <img src="<?php echo THEME_ROOT ?>/assets/thank-you.gif" alt="Thank you">
            </div>
            <div class="success-message">
                <h3 class="success-title">Thank You!</h3>
                <p class="success-description">
                    We have received your request and will get back to you shortly.
                </p>
            </div>
        </div>
    </div>
</section>
</div>
<?php get_footer(); ?>
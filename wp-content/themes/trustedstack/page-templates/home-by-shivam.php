<?php
/*
 * Template Name: Home — Figma V1 (Shivam)
 * Template Post Type: page
 */

include_once THEME_DIR . '/app/Support/EnqueueAssetsInline.php';

add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
    EnqueueAssetsInline::css('hbs-critical', THEME_DIR . '/assets/dist/css/homepage-by-shivam/critical.css');
    EnqueueAssetsInline::css('hbs-main', THEME_DIR . '/assets/dist/css/homepage-by-shivam/main.css');
}, 5);

get_header();
?>

<main class="homepage-by-shivam" id="homepage-by-shivam">
    <?php
    foreach (ts_hbs_get_section_slugs() as $sectionSlug) {
        get_template_part('template-parts/homepage-by-shivam/' . $sectionSlug);
    }
    ?>
</main>

<?php get_footer(); ?>

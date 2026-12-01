<?php
/*
   *Template Name: About Us
   *Template Post Type: page
   *Description: About Us page - mission, editorial team, testimonial and contact.
*/

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('header-about', THEME_DIR . '/assets/dist/css/header/header-about.css');
    EnqueueAssetsInline::css('about', THEME_DIR . '/assets/dist/css/about/about.css');
    EnqueueAssetsInline::js('about', THEME_DIR . '/assets/dist/js/about.js', [], true);
});

require_once THEME_DIR . '/inc/about.php';
$about = trustedstack_about_content(get_queried_object_id());
?>
<?php get_template_part('template-parts/header/header', 'about'); ?>

<main class="about-page" id="about-us-page">
    <?php get_template_part('template-parts/about/hero', null, ['hero' => $about['hero']]); ?>

    <section class="about-body">
        <div class="container">
            <div class="about-layout">
                <?php get_template_part('template-parts/about/toc', null, ['nav' => $about['nav']]); ?>

                <div class="about-main">
                    <?php
                        get_template_part('template-parts/about/sections', null, ['sections' => $about['sections']]);
                        get_template_part('template-parts/about/team', null, ['team' => $about['team']]);
                        get_template_part('template-parts/about/testimonial', null, ['testimonial' => $about['testimonial']]);
                        get_template_part('template-parts/about/contact', null, ['contact' => $about['contact']]);
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_template_part('template-parts/footer/footer', 'about'); ?>

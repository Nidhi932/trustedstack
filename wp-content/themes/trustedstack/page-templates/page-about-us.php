<?php
/*
   *Template Name: About TrustedStack
   *Template Post Type: page
   *Description:
   */

include_once(THEME_DIR . '/app/Support/EnqueueAssetsInline.php');
add_action('wp_enqueue_scripts', function () {
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/wysiwyg-content.css');
    EnqueueAssetsInline::css('base', THEME_DIR . '/assets/dist/css/header/header-common.css');
});
?>
<?php get_template_part('template-parts/header/header', 'general'); ?>
<section class="privacy-wrapper" id="about-us-page">
    <div class="title-wrap">
        <div class="container">
            <h2 class="page-title"><?php the_title(); ?></h2>
            <?php get_template_part('template-parts/components/animated-dots'); ?>
        </div>
	</div>
    <div class="privacy-content-wrapper">
        <div class="container privacy-container">
			<div class="illustration">
				<img width="478" height="237" src="<?php echo THEME_ROOT ?>/assets/images/about_us_illustration.png" alt="">
			</div>
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
            ?>
                    <div class="content">
                        <?php the_content(); ?>
                    </div>
                    <?php wp_reset_postdata(); ?>
            <?php
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>
<?php function privacy_scripts()
{ ?>
        <script type="text/javascript">
			function animateDots() {
                document.querySelectorAll('.icon').forEach(elem => {
                    elem.classList.toggle('active')
                })
            }
            setInterval(animateDots,1500);
		</script>
<?php }
add_action('wp_footer', 'privacy_scripts', 20, 3);
?>
<?php get_footer(); ?>
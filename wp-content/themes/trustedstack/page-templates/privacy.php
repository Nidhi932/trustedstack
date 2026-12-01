<?php
/*
   *Template Name: Privacy Policy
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
<section class="privacy-wrapper">
	<div class="title-wrap">
		<div class="container">
            <h2 class="page-title"><?php the_title(); ?></h2>
            <?php get_template_part('template-parts/components/animated-dots'); ?>
        </div>
	</div>
    <div class="privacy-content-wrapper">
        <div class="container privacy-container">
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
			window.addEventListener('load', () => {
				let $root = $('html, body');
				let scrollTriggers = document.querySelectorAll('[href^="#"]');
				let offset = 30;
				for (let i = 0; i < scrollTriggers.length; i++) {
					scrollTriggers[i].addEventListener('click', function(e) {
						let targetEle = e.target.closest('a').getAttribute('href');
						let ele = document.querySelector(`${targetEle}`)
						$root.animate({
							scrollTop: $($.attr(this, 'href')).offset().top - offset
						}, 500);
						return false;
					})
				}
				if (window.location.hash) {
					var hash = window.location.hash;
					if (hash.length) {
						if (document.querySelector(`${hash}`)) {
							let ele = document.querySelector(`${hash}`)
							window.scrollTo({
								top: `${ele.offsetTop - offset}`,
								behavior: 'smooth'
							});
						}
					}
				}
			})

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
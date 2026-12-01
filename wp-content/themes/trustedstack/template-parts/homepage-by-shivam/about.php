<?php
$about = ts_hbs_section('about');
$cta = $about['cta'] ?? [];
?>
<section class="hbs-about" id="hbs-about">
    <div class="container hbs-about__card">
        <div class="hbs-about__decor hbs-about__decor--tl" aria-hidden="true"></div>
        <div class="hbs-about__decor hbs-about__decor--tr" aria-hidden="true"></div>
        <div class="hbs-about__layout flex justify-between items-center">
            <div class="hbs-about__visual">
                <?php ts_hbs_render_about_illustration($about); ?>
            </div>
            <div class="hbs-about__copy">
                <p class="hbs-eyebrow"><?php echo esc_html($about['eyebrow'] ?? ''); ?></p>
                <h2 class="hbs-about__heading"><?php echo esc_html($about['heading'] ?? ''); ?></h2>
                <p class="hbs-about__body"><?php echo esc_html($about['body'] ?? ''); ?></p>
                <a class="hbs-btn hbs-btn--secondary" href="<?php echo esc_url(ts_hbs_href((string) ($cta['href'] ?? '#'))); ?>" title="<?php echo esc_attr($cta['title'] ?? ''); ?>">
                    <span><?php echo esc_html($cta['label'] ?? 'Read More'); ?></span>
                    <?php echo ts_hbs_read_more_arrow_svg(); ?>
                </a>
            </div>
        </div>
    </div>
</section>

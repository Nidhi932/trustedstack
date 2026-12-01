<?php
$banner = ts_hbs_section('banner');
$cta = $banner['cta'] ?? [];
$imageUrl = ts_hbs_resolve_media_url((string) ($banner['image'] ?? ''));
?>
<section class="hbs-banner" id="hbs-banner">
    <div class="hbs-banner__glow" aria-hidden="true"></div>
    <div class="hbs-banner__dots hbs-banner__dots--left" aria-hidden="true"></div>
    <div class="hbs-banner__dots hbs-banner__dots--right" aria-hidden="true"></div>
    <div class="container hbs-banner__inner flex justify-between items-center">
        <div class="hbs-banner__content">
            <h1 class="hbs-banner__heading"><?php echo esc_html($banner['heading'] ?? ''); ?></h1>
            <div class="hbs-banner__subtext-box">
                <p class="hbs-banner__subtext"><?php echo esc_html($banner['subtext'] ?? ''); ?></p>
            </div>
            <a class="hbs-btn hbs-btn--primary" href="<?php echo esc_url(ts_hbs_href((string) ($cta['href'] ?? '#hbs-about'))); ?>" title="<?php echo esc_attr($cta['title'] ?? 'Read More'); ?>">
                <span><?php echo esc_html($cta['label'] ?? 'Read More'); ?></span>
                <?php echo ts_hbs_read_more_arrow_svg(); ?>
            </a>
        </div>
        <div class="hbs-banner__media">
            <?php if ($imageUrl !== '') : ?>
                <img src="<?php echo esc_url($imageUrl); ?>" alt="<?php echo esc_attr($banner['image_alt'] ?? ''); ?>" width="366" height="332" />
            <?php endif; ?>
        </div>
    </div>
    <div class="hbs-banner__strip" aria-hidden="true">
        <div class="hbs-banner__strip-inner"></div>
    </div>
</section>

<?php
$partners = ts_hbs_section('partners');
$cta = $partners['cta'] ?? [];
$logos = $partners['logos'] ?? [];
?>
<section class="hbs-partners" id="hbs-partners">
    <div class="container hbs-partners__layout flex justify-between">
        <div class="hbs-partners__copy">
            <p class="hbs-eyebrow"><?php echo esc_html($partners['eyebrow'] ?? ''); ?></p>
            <h2 class="hbs-partners__heading"><?php echo esc_html($partners['heading'] ?? ''); ?></h2>
            <p class="hbs-partners__body"><?php echo esc_html($partners['body'] ?? ''); ?></p>
            <a class="hbs-btn hbs-btn--secondary" href="<?php echo esc_url(ts_hbs_href((string) ($cta['href'] ?? '#hbs-contact'))); ?>" title="<?php echo esc_attr($cta['title'] ?? ''); ?>">
                <span><?php echo esc_html($cta['label'] ?? 'Read More'); ?></span>
                <?php echo ts_hbs_read_more_arrow_svg(); ?>
            </a>
        </div>
        <div class="hbs-partners__grid" aria-label="Partners and publishers">
            <?php foreach ($logos as $logo) :
                $src = ts_hbs_resolve_media_url((string) ($logo['src'] ?? ''));
                ?>
                <div class="hbs-partners__tile">
                    <?php if ($src !== '') : ?>
                        <img src="<?php echo esc_url($src); ?>" alt="<?php echo esc_attr($logo['alt'] ?? 'Partner'); ?>" loading="lazy" />
                    <?php else : ?>
                        <span class="hbs-partners__placeholder"><?php echo esc_html($logo['alt'] ?? 'Partner'); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="hbs-partners__fade" aria-hidden="true"></div>
</section>

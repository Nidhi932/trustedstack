<?php
$hero = $args['hero'] ?? [];
if (empty($hero['heading'])) {
    return;
}
?>
<section class="about-hero">
    <div class="container">
        <div class="about-hero__inner">
            <div class="about-hero__content">
                <?php if (!empty($hero['eyebrow'])) : ?>
                    <span class="about-hero__eyebrow"><?php echo esc_html($hero['eyebrow']); ?></span>
                <?php endif; ?>
                <h1 class="about-hero__heading"><?php echo esc_html($hero['heading']); ?></h1>
            </div>
            <?php if (!empty($hero['image'])) : ?>
                <div class="about-hero__media">
                    <img
                        src="<?php echo esc_url($hero['image']); ?>"
                        alt="<?php echo esc_attr($hero['image_alt'] ?? ''); ?>"
                        loading="eager" />
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

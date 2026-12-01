<?php

function ts_hbs_render_about_illustration(array $about): void
{
    $baseUrl = ts_hbs_resolve_media_url((string) ($about['image'] ?? ''));
    $overlayUrl = ts_hbs_resolve_media_url((string) ($about['image_overlay'] ?? ''));
    ?>
    <div class="hbs-about__art" aria-hidden="true">
        <?php if ($baseUrl !== '') : ?>
            <img class="hbs-about__art-base" src="<?php echo esc_url($baseUrl); ?>" alt="" loading="lazy" />
        <?php endif; ?>
        <?php if ($overlayUrl !== '') : ?>
            <img class="hbs-about__art-overlay" src="<?php echo esc_url($overlayUrl); ?>" alt="" loading="lazy" />
        <?php endif; ?>
    </div>
    <?php
}

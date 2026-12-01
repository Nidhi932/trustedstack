<?php
$testimonials = ts_hbs_section('testimonials');
$items = $testimonials['items'] ?? [];
if ($items === []) {
    return;
}
?>
<section class="hbs-testimonials" id="hbs-testimonials">
    <div class="hbs-testimonials__slant" aria-hidden="true"></div>
    <div class="container hbs-testimonials__header">
        <p class="hbs-eyebrow hbs-eyebrow--light"><?php echo esc_html($testimonials['eyebrow'] ?? ''); ?></p>
        <h2 class="hbs-testimonials__heading"><?php echo esc_html($testimonials['heading'] ?? ''); ?></h2>
    </div>
    <div class="hbs-testimonials__carousel" data-hbs-carousel>
        <div class="hbs-testimonials__track">
            <?php foreach ($items as $index => $item) : ?>
                <article class="hbs-testimonials__slide<?php echo $index === 0 ? ' is-active' : ''; ?>" data-slide="<?php echo (int) $index; ?>">
                    <span class="hbs-testimonials__quote-mark" aria-hidden="true">“</span>
                    <blockquote class="hbs-testimonials__quote"><?php echo esc_html($item['quote'] ?? ''); ?></blockquote>
                    <footer class="hbs-testimonials__author flex items-center">
                        <?php
                        $avatarUrl = ts_hbs_resolve_media_url((string) ($item['avatar'] ?? ''));
                        if ($avatarUrl !== '') :
                            ?>
                            <img class="hbs-testimonials__avatar hbs-testimonials__avatar--img" src="<?php echo esc_url($avatarUrl); ?>" alt="" width="40" height="40" loading="lazy" />
                        <?php else : ?>
                            <span class="hbs-testimonials__avatar" aria-hidden="true"></span>
                        <?php endif; ?>
                        <div>
                            <cite class="hbs-testimonials__name"><?php echo esc_html($item['name'] ?? ''); ?></cite>
                            <p class="hbs-testimonials__role"><?php echo esc_html($item['role'] ?? ''); ?></p>
                        </div>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="hbs-testimonials__dots" role="tablist" aria-label="Testimonials">
            <?php foreach ($items as $index => $item) : ?>
                <button type="button" class="hbs-testimonials__dot<?php echo $index === 0 ? ' is-active' : ''; ?>" data-goto="<?php echo (int) $index; ?>" aria-label="<?php echo esc_attr(sprintf('Show testimonial %d', $index + 1)); ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

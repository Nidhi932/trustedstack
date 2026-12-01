<?php
$testimonial = $args['testimonial'] ?? [];
if (empty($testimonial['quote'])) {
    return;
}

?>
<section class="about-testimonial">
    <figure class="about-testimonial__figure">
        <span class="about-testimonial__mark about-testimonial__mark--open" aria-hidden="true">&ldquo;</span>
        <blockquote class="about-testimonial__quote">
            <?php echo esc_html($testimonial['quote']); ?>
        </blockquote>
        <span class="about-testimonial__mark about-testimonial__mark--close" aria-hidden="true">&rdquo;</span>
        <figcaption class="about-testimonial__author">
            <span class="about-testimonial__avatar">
                <?php if (!empty($testimonial['image'])) : ?>
                    <img src="<?php echo esc_url($testimonial['image']); ?>" alt="<?php echo esc_attr(($testimonial['author'] ?? '')); ?>" width="58" height="58" loading="lazy" />
                <?php else : ?>
                    <span class="about-testimonial__initials"><?php echo esc_html(trustedstack_member_initials($testimonial['author'])); ?></span>
                <?php endif; ?>
            </span>
            <span class="about-testimonial__name"><?php echo esc_html($testimonial['author']); ?></span>
            <?php if (!empty($testimonial['role'])) : ?>
                <span class="about-testimonial__role"><?php echo esc_html($testimonial['role']); ?></span>
            <?php endif; ?>
        </figcaption>
    </figure>
</section>

<?php
$sections = $args['sections'] ?? [];
if (empty($sections)) {
    return;
}
?>
<?php foreach ($sections as $section) : ?>
    <?php if (!empty($section['is_card'])) : ?>
        <section class="about-section about-section--card" id="<?php echo esc_attr($section['id']); ?>">
            <div class="about-card">
                <span class="about-card__accent" aria-hidden="true"></span>
                <h2 class="about-card__title"><?php echo esc_html($section['title']); ?></h2>
                <?php foreach ($section['body'] as $index => $paragraph) : ?>
                    <p class="about-card__body">
                        <?php echo esc_html($paragraph); ?>
                        <?php if ($index === count($section['body']) - 1 && !empty($section['link_text']) && !empty($section['link_url'])) : ?>
                            <a class="about-card__link" href="<?php echo esc_url($section['link_url']); ?>"><?php echo esc_html($section['link_text']); ?></a>.
                        <?php endif; ?>
                    </p>
                <?php endforeach; ?>
            </div>
        </section>
    <?php else : ?>
        <section class="about-section" id="<?php echo esc_attr($section['id']); ?>">
            <h2 class="about-section__title"><?php echo esc_html($section['title']); ?></h2>
            <?php if (!empty($section['subtitle'])) : ?>
                <p class="about-section__subtitle"><?php echo esc_html($section['subtitle']); ?></p>
            <?php endif; ?>
            <?php foreach ((array) ($section['body'] ?? []) as $paragraph) : ?>
                <p class="about-section__body"><?php echo esc_html($paragraph); ?></p>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
<?php endforeach; ?>

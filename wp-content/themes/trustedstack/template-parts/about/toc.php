<?php
$nav = $args['nav'] ?? [];
if (empty($nav)) {
    return;
}
?>
<aside class="about-toc" aria-label="Table of contents">
    <div class="about-toc__sticky">
        <p class="about-toc__title">Table of Contents</p>
        <ul class="about-toc__list">
            <?php foreach ($nav as $index => $item) : ?>
                <li>
                    <a
                        href="#<?php echo esc_attr($item['anchor']); ?>"
                        class="about-toc__link<?php echo $index === 0 ? ' is-active' : ''; ?>"
                        data-target="<?php echo esc_attr($item['anchor']); ?>">
                        <?php echo esc_html($item['label']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</aside>

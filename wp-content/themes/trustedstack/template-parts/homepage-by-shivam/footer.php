<?php
$footer = ts_hbs_section('footer');
$columns = $footer['columns'] ?? [];
?>
<footer class="hbs-footer" id="hbs-footer">
    <div class="hbs-footer__slant" aria-hidden="true"></div>
    <div class="container hbs-footer__inner">
        <div class="hbs-footer__top flex justify-between items-start">
            <div class="hbs-footer__logo">
                <a href="<?php echo esc_url(site_url('/')); ?>" title="TrustedStack">
                    <?php get_template_part('/template-parts/logo/logo', 'footer'); ?>
                </a>
            </div>
            <div class="hbs-footer__links flex">
                <?php foreach ($columns as $column) : ?>
                    <ul class="hbs-footer__col">
                        <?php foreach ($column as $link) : ?>
                            <li>
                                <a href="<?php echo esc_url(ts_hbs_href((string) ($link['href'] ?? '#'))); ?>" title="<?php echo esc_attr($link['label'] ?? ''); ?>">
                                    <?php echo esc_html($link['label'] ?? ''); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="hbs-footer__divider" aria-hidden="true"></div>
        <p class="hbs-footer__copy"><?php echo esc_html($footer['copyright'] ?? ''); ?></p>
    </div>
</footer>

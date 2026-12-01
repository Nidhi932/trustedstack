<?php
$contact = ts_hbs_section('contact');
$lines = $contact['contact_lines'] ?? [];
?>
<section class="hbs-contact contact-section" id="hbs-contact">
    <div class="hbs-contact__glow" aria-hidden="true"></div>
    <div class="container hbs-contact__layout flex justify-between">
        <div class="hbs-contact__info">
            <p class="hbs-eyebrow"><?php echo esc_html($contact['eyebrow'] ?? ''); ?></p>
            <h2 class="hbs-contact__heading"><?php echo esc_html($contact['heading'] ?? ''); ?></h2>
            <ul class="hbs-contact__list">
                <?php if ($lines !== []) : ?>
                    <?php foreach ($lines as $line) :
                        $icon = (string) ($line['icon'] ?? 'map');
                        $value = (string) ($line['value'] ?? '');
                        if ($value === '') {
                            continue;
                        }
                        ?>
                        <li class="flex items-center">
                            <span class="hbs-contact__icon" aria-hidden="true">
                                <?php if ($icon === 'phone') : ?>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6.5 4h3l1.5 5-2 1.5a11 11 0 0 0 5 5L17.5 13l5 1.5v3a2 2 0 0 1-2.2 2 17 17 0 0 1-12.3-5.5A17 17 0 0 1 4.5 6.2 2 2 0 0 1 6.5 4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                                <?php elseif ($icon === 'mail') : ?>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/><path d="m5 7 7 5 7-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <?php else : ?>
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                                <?php endif; ?>
                            </span>
                            <span>
                                <?php
                                if ($icon === 'mail' && str_contains($value, '@')) {
                                    echo '<a href="mailto:' . esc_attr($value) . '">' . esc_html($value) . '</a>';
                                } elseif ($icon === 'phone') {
                                    echo 'Phone: ' . esc_html($value);
                                } else {
                                    echo esc_html($value);
                                }
                                ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                <?php else : ?>
                    <li class="flex items-center">
                        <span class="hbs-contact__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5"/></svg>
                        </span>
                        <span><?php echo esc_html($contact['address'] ?? ''); ?></span>
                    </li>
                    <li class="flex items-center">
                        <span class="hbs-contact__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6.5 4h3l1.5 5-2 1.5a11 11 0 0 0 5 5L17.5 13l5 1.5v3a2 2 0 0 1-2.2 2 17 17 0 0 1-12.3-5.5A17 17 0 0 1 4.5 6.2 2 2 0 0 1 6.5 4Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Phone: <?php echo esc_html($contact['phone'] ?? ''); ?></span>
                    </li>
                    <li class="flex items-center">
                        <span class="hbs-contact__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11A2.5 2.5 0 0 1 17.5 20h-11A2.5 2.5 0 0 1 4 17.5v-11Z" stroke="currentColor" stroke-width="1.5"/><path d="m5 7 7 5 7-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Mail: <a href="mailto:<?php echo esc_attr($contact['email'] ?? ''); ?>"><?php echo esc_html($contact['email'] ?? ''); ?></a></span>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="hbs-contact__form-card">
            <h3 class="hbs-contact__form-title"><?php echo esc_html($contact['form_title'] ?? ''); ?></h3>
            <div class="hbs-contact__form-wrap form-wrap">
                <?php
                if (ts_hbs_page_has_rsvp_content()) {
                    ts_hbs_enqueue_contact_form_assets();
                    ts_hbs_render_page_rsvp_content();
                } else {
                    echo ts_hbs_render_contact_form();
                }
                ?>
            </div>
        </div>
    </div>
</section>

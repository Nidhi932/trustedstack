<?php
$contact = $args['contact'] ?? [];
$columns = $contact['columns'] ?? [];
if (empty($columns)) {
    return;
}
?>
<section class="about-contact" id="contact-us">
    <h2 class="about-contact__title"><?php echo esc_html($contact['title'] ?? 'Contact Us'); ?></h2>
    <div class="about-contact__grid">
        <?php foreach ($columns as $column) : ?>
            <div class="about-contact__col">
                <p class="about-contact__col-title"><?php echo esc_html(($column['title'] ?? '')); ?></p>
                <?php foreach (($column['emails'] ?? []) as $email) : ?>
                    <p class="about-contact__line">
                        <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

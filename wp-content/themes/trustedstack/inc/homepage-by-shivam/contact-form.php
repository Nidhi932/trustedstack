<?php

/**
 * Accepts a numeric ID or a pasted [signupform id="8381"] shortcode from ACF.
 */
function ts_hbs_normalize_rsvp_form_id(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '') {
        return '';
    }

    if (preg_match('/^\d+$/', $raw)) {
        return $raw;
    }

    if (preg_match('/\[signupform[^\]]*?\bid\s*=\s*[\'"]?(\d+)/i', $raw, $matches)) {
        return $matches[1];
    }

    if (preg_match('/\bid\s*=\s*[\'"]?(\d+)/i', $raw, $matches)) {
        return $matches[1];
    }

    return '';
}

function ts_hbs_get_contact_form_id(): string
{
    $contact = ts_hbs_section('contact');
    $configured = ts_hbs_normalize_rsvp_form_id((string) ($contact['form_id'] ?? ''));
    if ($configured !== '') {
        return $configured;
    }

    $options = get_option('rsvp_plugin_post') ?: [];
    foreach ($options as $key => $value) {
        if (is_numeric($key) && is_array($value) && !empty($value['content'])) {
            return (string) $key;
        }
    }

    return '1';
}

function ts_hbs_enqueue_contact_form_assets(): void
{
    if (!wp_script_is('jquery-validator', 'registered')) {
        return;
    }

    wp_enqueue_script('jquery-validator');
    wp_enqueue_script('validator-additional');
    wp_enqueue_script('form-scripts');
}

function ts_hbs_build_contact_form_inner(): string
{
    if (!shortcode_exists('text')) {
        return '';
    }

    $shortcodes = <<<'SC'
<div class="element-wrapper">
<div class="element"><label class="label" for="hbs-contact-name">Name</label>[text id="hbs-contact-name" name="firstname" class="firstname" placeholder="John" required="true"]</div>
<div class="element"><label class="label" for="hbs-contact-mobile">Mobile</label>[phone id="hbs-contact-mobile" name="phone" class="__csrvp_phonefield" required="true"]</div>
</div>
<div class="element-wrapper">
<div class="element"><label class="label" for="hbs-contact-city">City</label>[text id="hbs-contact-city" name="city" class="generalvalidation" required="true"]</div>
<div class="element"><label class="label" for="hbs-contact-email">Email</label>[email id="hbs-contact-email" name="email" class="contact-email" required="true"]</div>
</div>
<div class="message-element">
<label class="label" for="hbs-contact-message">Message (Optional)</label>[textarea id="hbs-contact-message" name="message" class="text-area" required="false"]</div>
<div class="submit-wrap">[submit class="submit-btn" value="Submit &rarr;" disabled="true"]</div>
SC;

    return do_shortcode($shortcodes);
}

function ts_hbs_page_has_rsvp_content(): bool
{
    $post = get_post(ts_hbs_acf_post_id());
    if (!$post instanceof WP_Post) {
        return false;
    }

    $content = (string) $post->post_content;
    if ($content === '') {
        return false;
    }

    if (has_shortcode($content, 'signupform')) {
        return true;
    }

    return str_contains($content, 'rsvp-form') || str_contains($content, '[text');
}

function ts_hbs_render_page_rsvp_content(): void
{
    if (!have_posts()) {
        return;
    }

    while (have_posts()) {
        the_post();
        echo '<div class="content hbs-contact__page-form">';
        the_content();
        echo '</div>';
    }

    wp_reset_postdata();
}

function ts_hbs_render_contact_form(): string
{
    $inner = ts_hbs_build_contact_form_inner();
    if ($inner === '') {
        return '';
    }

    ts_hbs_enqueue_contact_form_assets();
    $formId = ts_hbs_get_contact_form_id();

    return sprintf(
        '<form id="rsvp-form" class="rsvp-form" name="rsvp-form" action="" method="post" data-url="%1$s" enctype="multipart/form-data">%2$s<input type="hidden" name="post_id" id="hbs-rsvp-post-id" value="%3$s"/><input type="hidden" name="action" id="%3$s" value="rsvp_submit"/><p class="server_resp"></p></form>',
        esc_url(admin_url('admin-ajax.php')),
        $inner,
        esc_attr($formId)
    );
}

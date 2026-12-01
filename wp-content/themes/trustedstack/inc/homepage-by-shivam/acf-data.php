<?php

function ts_hbs_acf_post_id(): int
{
    if (is_page_template('page-templates/home-by-shivam.php')) {
        return (int) get_queried_object_id();
    }

    return 0;
}

function ts_hbs_acf_image_url(mixed $image): string
{
    if (is_string($image) && $image !== '') {
        return $image;
    }

    if (is_array($image)) {
        if (!empty($image['url'])) {
            return (string) $image['url'];
        }
        if (!empty($image['ID'])) {
            $url = wp_get_attachment_image_url((int) $image['ID'], 'full');

            return is_string($url) ? $url : '';
        }
    }

    if (is_numeric($image)) {
        $url = wp_get_attachment_image_url((int) $image, 'full');

        return is_string($url) ? $url : '';
    }

    return '';
}

function ts_hbs_map_cta_fields(array $group): array
{
    $cta = [];

    if (!empty($group['cta_label'])) {
        $cta['label'] = (string) $group['cta_label'];
    }
    if (!empty($group['cta_url'])) {
        $cta['href'] = (string) $group['cta_url'];
        $cta['title'] = (string) ($group['cta_label'] ?? $group['cta_url']);
    }

    return $cta;
}

function ts_hbs_strip_empty(array $data): array
{
    $out = [];

    foreach ($data as $key => $value) {
        if (is_array($value)) {
            $nested = ts_hbs_strip_empty($value);
            if ($nested !== []) {
                $out[$key] = $nested;
            }
            continue;
        }

        if ($value !== null && $value !== '') {
            $out[$key] = $value;
        }
    }

    return $out;
}

function ts_hbs_get_acf_section(string $key): ?array
{
    if (!function_exists('get_field') || !is_page_template('page-templates/home-by-shivam.php')) {
        return null;
    }

    $postId = ts_hbs_acf_post_id();
    if ($postId <= 0) {
        return null;
    }

    $acfKey = 'hbs_' . $key;
    $group = get_field($acfKey, $postId);

    if (!is_array($group) || $group === []) {
        return null;
    }

    switch ($key) {
        case 'banner':
            $mapped = [
                'heading' => $group['heading'] ?? '',
                'subtext' => $group['subtext'] ?? '',
                'cta' => ts_hbs_map_cta_fields($group),
                'image' => ts_hbs_acf_image_url($group['image'] ?? ''),
                'image_alt' => $group['image_alt'] ?? '',
            ];
            break;

        case 'about':
            $mapped = [
                'eyebrow' => $group['eyebrow'] ?? '',
                'heading' => $group['heading'] ?? '',
                'body' => $group['body'] ?? '',
                'cta' => ts_hbs_map_cta_fields($group),
                'image' => ts_hbs_acf_image_url($group['image'] ?? ''),
                'image_overlay' => ts_hbs_acf_image_url($group['image_overlay'] ?? ''),
            ];
            break;

        case 'partners':
            $logos = [];
            if (!empty($group['logos']) && is_array($group['logos'])) {
                foreach ($group['logos'] as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $src = ts_hbs_acf_image_url($row['src'] ?? '');
                    if ($src === '') {
                        continue;
                    }
                    $logos[] = [
                        'src' => $src,
                        'alt' => (string) ($row['alt'] ?? 'Partner'),
                    ];
                }
            }
            $mapped = [
                'eyebrow' => $group['eyebrow'] ?? '',
                'heading' => $group['heading'] ?? '',
                'body' => $group['body'] ?? '',
                'cta' => ts_hbs_map_cta_fields($group),
                'logos' => $logos,
            ];
            break;

        case 'testimonials':
            $items = [];
            if (!empty($group['items']) && is_array($group['items'])) {
                foreach ($group['items'] as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $items[] = [
                        'quote' => (string) ($row['quote'] ?? ''),
                        'name' => (string) ($row['name'] ?? ''),
                        'role' => (string) ($row['role'] ?? ''),
                        'avatar' => ts_hbs_acf_image_url($row['avatar'] ?? ''),
                    ];
                }
            }
            $mapped = [
                'eyebrow' => $group['eyebrow'] ?? '',
                'heading' => $group['heading'] ?? '',
                'items' => $items,
            ];
            break;

        case 'contact':
            $lines = [];
            if (!empty($group['contact_lines']) && is_array($group['contact_lines'])) {
                foreach ($group['contact_lines'] as $row) {
                    if (!is_array($row) || empty($row['value'])) {
                        continue;
                    }
                    $lines[] = [
                        'icon' => (string) ($row['icon'] ?? 'map'),
                        'value' => (string) $row['value'],
                    ];
                }
            }
            $mapped = [
                'eyebrow' => $group['eyebrow'] ?? '',
                'heading' => $group['heading'] ?? '',
                'form_title' => $group['form_title'] ?? '',
                'form_id' => (string) ($group['rsvp_form_id'] ?? ''),
                'address' => $group['address'] ?? '',
                'phone' => $group['phone'] ?? '',
                'email' => $group['email'] ?? '',
                'contact_lines' => $lines,
            ];
            break;

        case 'footer':
            $mapped = [
                'copyright' => $group['copyright'] ?? '',
            ];
            break;

        default:
            return null;
    }

    $mapped = ts_hbs_strip_empty($mapped);

    return $mapped === [] ? null : $mapped;
}

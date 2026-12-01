<?php

function ts_hbs_json_path(): string
{
    return THEME_DIR . '/app/data/homepage-by-shivam.json';
}

function ts_hbs_get_data(): array
{
    static $cache = null;

    if ($cache !== null) {
        return $cache;
    }

    $path = ts_hbs_json_path();
    if (!is_readable($path)) {
        $cache = [];
        return $cache;
    }

    $decoded = json_decode((string) file_get_contents($path), true);
    $cache = is_array($decoded) ? $decoded : [];

    return $cache;
}

function ts_hbs_json_section(string $key): array
{
    $data = ts_hbs_get_data();
    $section = isset($data[$key]) && is_array($data[$key]) ? $data[$key] : [];

    return $section;
}

function ts_hbs_section(string $key): array
{
    $defaults = ts_hbs_json_section($key);
    $acf = ts_hbs_get_acf_section($key);

    if ($acf === null) {
        return $defaults;
    }

    return array_replace_recursive($defaults, $acf);
}

function ts_hbs_get_section_slugs(): array
{
    $data = ts_hbs_get_data();
    $slugs = $data['sections'] ?? [];

    return is_array($slugs) ? $slugs : [];
}

function ts_hbs_href(string $href): string
{
    if ($href === '' || str_starts_with($href, '#') || preg_match('#^https?://#', $href)) {
        return $href;
    }

    return site_url($href);
}

function ts_hbs_image_url(string $relative): string
{
    $relative = ltrim($relative, '/');
    if ($relative === '') {
        return '';
    }

    if (preg_match('#^https?://#', $relative)) {
        return $relative;
    }

    if (!is_file(THEME_DIR . '/' . $relative)) {
        return '';
    }

    return THEME_ROOT . '/' . $relative;
}

function ts_hbs_resolve_media_url(string $value): string
{
    if ($value === '') {
        return '';
    }

    if (preg_match('#^https?://#', $value)) {
        return $value;
    }

    return ts_hbs_image_url($value);
}

function ts_hbs_read_more_arrow_svg(): string
{
    return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

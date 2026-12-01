<?php
/** About page data preparation. Loaded only by the About page template. */
if (!defined('ABSPATH')) {
    exit;
}

function trustedstack_member_initials($name)
{
    $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
    if (!$parts) {
        return '';
    }
    $initials = mb_substr($parts[0], 0, 1);
    if (count($parts) > 1) {
        $initials .= mb_substr(end($parts), 0, 1);
    }
    return mb_strtoupper($initials);
}

function trustedstack_about_content($postId)
{
    $about = ['sections' => [], 'nav' => []];
    // Section order, anchors and presentation are owned by the template.
    foreach (['our-mission', 'our-experts', 'editorial-policies', 'our-business'] as $id) {
        $section = getField('about_' . str_replace('-', '_', $id), $postId) ?: [];
        if (empty($section['title'])) {
            continue;
        }
        $section['id'] = $id;
        $section['is_card'] = $id === 'our-business';
        $section['body'] = array_values(array_filter(
            array_column(($section['paragraphs'] ?? []) ?: [], 'text'),
            function ($paragraph) { return trim($paragraph) !== ''; }
        ));
        $about['sections'][] = $section;
        $about['nav'][] = ['anchor' => $id, 'label' => $section['title']];
    }

    foreach (['hero', 'team', 'testimonial', 'contact'] as $name) {
        $about[$name] = getField('about_' . $name, $postId) ?: [];
    }

    $tabs = [];
    foreach (($about['team']['tabs'] ?? []) ?: [] as $tab) {
        if (empty($tab['label'])) {
            continue;
        }
        $tab['id'] = 'about-team-' . count($tabs);
        $tab['members'] = array_values(array_filter(($tab['members'] ?? []) ?: [], function ($member) {
            return !empty($member['name']);
        }));
        $tabs[] = $tab;
    }
    $about['team']['tabs'] = $tabs;
    if ($tabs) {
        $about['team']['title'] = !empty($about['team']['title']) ? $about['team']['title'] : 'Editorial Team';
        $about['nav'][] = ['anchor' => 'editorial-team', 'label' => $about['team']['title']];
    }

    $columns = [];
    foreach (($about['contact']['columns'] ?? []) ?: [] as $column) {
        $column['emails'] = array_values(array_filter(
            array_column(($column['emails'] ?? []) ?: [], 'email'), 'is_email'
        ));
        if (!empty($column['title']) || $column['emails']) {
            $columns[] = $column;
        }
    }
    $about['contact']['columns'] = $columns;
    if ($columns) {
        $about['contact']['title'] = !empty($about['contact']['title']) ? $about['contact']['title'] : 'Contact Us';
        $about['nav'][] = ['anchor' => 'contact-us', 'label' => $about['contact']['title']];
    }
    return $about;
}

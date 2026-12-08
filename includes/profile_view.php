<?php
require_once __DIR__ . '/profile_fields.php';
require_once __DIR__ . '/profile_stats.php';

/** About me, tag groups (interests, languages), lock stats and badges. All output is escaped. */
function profileRenderExtras(array $row, array $stats): string
{
    $e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    $h = '';
    $tagGroups = [];

    if (!empty($row['about_me'])) {
        $h .= '<div class="pv-about">' . nl2br($e($row['about_me'])) . '</div>';
    }

    foreach (profileFieldDefs() as $key => $def) {
        if ($def['type'] !== 'multiselect') continue;
        $labels = profileValueList($key, $row[$key] ?? null);
        if (!$labels) continue;
        $block = '<div class="pv-tags-block"><span class="pv-tags-title">' . $e($def['label']) . '</span><div class="pv-tags">';
        foreach ($labels as $l) $block .= '<span class="pv-tag">' . $e($l) . '</span>';
        $tagGroups[] = $block . '</div></div>';
    }

    if ($tagGroups) $h .= '<div class="pv-tags-groups">' . implode('', $tagGroups) . '</div>';

    return $h;
}

function profileRenderChips(array $facts): string
{
    $e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    if (!$facts) return '';

    $groups = [];
    foreach ($facts as $f) {
        $groups[$f['group'] ?? 'Profile'][] = $f;
    }

    $h = '<div class="pv-fact-groups">';
    foreach ($groups as $title => $items) {
        $h .= '<section class="pv-fact-group"><h3 class="pv-fact-group-title">' . $e($title) . '</h3><div class="pv-chips">';
        foreach ($items as $f) {
            $h .= '<span class="pv-chip"><small>' . $e($f['label']) . '</small>' . $e($f['value']) . '</span>';
        }
        $h .= '</div></section>';
    }
    return $h . '</div>';
}
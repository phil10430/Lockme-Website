<?php
require_once __DIR__ . '/profile_fields.php';
require_once __DIR__ . '/profile_interest_icons.php';
require_once __DIR__ . '/profile_stats.php';

/** About me and multiselect tag groups for profile views. */
function profileRenderExtras(array $row, array $stats): string
{
    $e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    $interestIcons = profileInterestIconDefinitions();
    $h = '';
    $tagGroups = [];

    if (!empty($row['about_me'])) {
        $h .= '<div class="pv-about">' . nl2br($e($row['about_me'])) . '</div>';
    }

    foreach (profileFieldDefs() as $key => $def) {
        if ($def['type'] !== 'multiselect') continue;
        $labels = profileValueList($key, $row[$key] ?? null);
        if (!$labels) continue;
        $blockClass = $key === 'interests' ? ' pv-tags-block-interests' : '';
        $block = '<div class="pv-tags-block' . $blockClass . '"><span class="pv-tags-title">' . $e($def['label']) . '</span><div class="pv-tags">';
        if ($key === 'interests') {
            $selected = array_fill_keys(explode(',', (string)($row[$key] ?? '')), true);
            foreach ($def['options'] as $optionKey => $label) {
                if (!isset($selected[$optionKey])) continue;
                $iconDefinition = $interestIcons[$optionKey] ?? null;
                $iconMarkup = '';
                if (is_array($iconDefinition) && isset($iconDefinition['image'])) {
                    $iconMarkup = '<img class="pv-tag-icon" src="' . $e($iconDefinition['image']) . '" alt="" aria-hidden="true">';
                } elseif (is_array($iconDefinition) && !empty($iconDefinition['paths'])) {
                    $iconMarkup = '<svg class="pv-tag-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $iconDefinition['paths'] . '</svg>';
                }
                $block .= '<span class="pv-tag">' . $iconMarkup . $e($label) . '</span>';
            }
        } else {
            foreach ($labels as $label) $block .= '<span class="pv-tag">' . $e($label) . '</span>';
        }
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
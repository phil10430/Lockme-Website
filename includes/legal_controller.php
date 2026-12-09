<?php
/** Single source of truth for the data controller. Used by privacy policy, imprint, terms. */
const LEGAL_CONTROLLER = [
    'name'    => 'Philipp Freiburger',        // or company name incl. legal form
    'street'  => 'Heerstr. 32',
    'zip'     => '70563',
    'city'    => 'Stuttgart',
    'country' => 'Germany',
    'email'   => 'info@lockmebox.com',
    'phone'   => '',                      // optional
];

const LEGAL_POLICY_DATE = '2026-12-09';   // update on every change

const LEGAL_AUTHORITY = [
    'name' => 'Berliner Beauftragte für Datenschutz und Informationsfreiheit',
    'url'  => 'https://www.datenschutz-berlin.de',
];

function legalControllerAddressHtml(): string
{
    $c = LEGAL_CONTROLLER;
    $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    $lines = [$e($c['name']), $e($c['street']), $e($c['zip'] . ' ' . $c['city']), $e($c['country'])];
    return implode("<br>\n", $lines);
}

function legalContactEmailLink(): string
{
    $m = htmlspecialchars(LEGAL_CONTROLLER['email'], ENT_QUOTES, 'UTF-8');
    return '<a href="mailto:' . $m . '">' . $m . '</a>';
}


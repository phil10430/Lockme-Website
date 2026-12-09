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

const LEGAL_IMPRINT = [
    'site'            => 'lockmebox.com',
    'legal_form'      => '',   // e.g. "Einzelunternehmen", "GmbH" (leave empty for sole traders)
    'represented_by'  => '',   // only for companies: managing director(s)
    'register_court'  => '',   // only if registered, e.g. "Amtsgericht Berlin (Charlottenburg)"
    'register_number' => '',   // e.g. "HRB 123456"
    'vat_id'          => '',   // USt-IdNr. (only if you have one)
    'phone'           => '',   // optional, but a second fast contact channel besides e-mail is required
    'responsible_content' => '', // § 18 Abs. 2 MStV: only if you publish journalistic-editorial content
];

const LEGAL_POLICY_DATE = '2026-12-09';   // update on every change
const LEGAL_TERMS_DATE = '2026-12-09';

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


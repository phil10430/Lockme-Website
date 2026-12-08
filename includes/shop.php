<?php
const SHOP_URL = 'https://kinkystuffmade.com/product/lockmebox';

/** Shop link with tracking. $source = where the click came from. */
function shopUrl(string $source): string
{
    return SHOP_URL . '?utm_source=lockmebox_site&utm_medium=' . rawurlencode($source) . '&utm_campaign=community';
}
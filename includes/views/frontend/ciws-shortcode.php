<?php
defined('ABSPATH') || exit;

$ciws_settings = get_option('ciws_main_settings');
$ciws_contact = CIWS_Library::contact($account_row, $ciws_settings);
if (!$ciws_contact) {
    return;
}

$ciws_preview = false;
$ciws_online = !empty($ciws_contact['links']);
require CIWS_PATH . '/includes/views/frontend/ciws-inline-button.php';

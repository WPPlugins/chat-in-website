<?php

defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('CIWS_Account_Ajax')) {
    class CIWS_Account_Ajax
    {
        function __construct()
        {

            add_action('wp_ajax_search_accounts', [$this, 'ciws_search_accounts']);
        }

        function ciws_search_accounts()
        {
            if (!current_user_can('manage_options') || !check_ajax_referer('ciws_account_search', 'nonce', false)) {
                wp_send_json_error(array('message' => __('Permission denied.', 'chat-in-website')), 403);
            }
            $search_term = isset($_POST['search']) ? sanitize_text_field(wp_unslash($_POST['search'])) : '';
            if ($search_term === '') {
                wp_send_json_success(array());
            }

            wp_send_json_success(CIWS_Library::accounts()->names($search_term));
        }
    }

    new CIWS_Account_Ajax();
}

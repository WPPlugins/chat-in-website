<?php
defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('CIWS_Shortcode')) {
    class CIWS_Shortcode extends CIWS_Library
    {
        function __construct()
        {

            add_shortcode('ciws', array($this, 'ciws_shortcode'));
        }

        function ciws_shortcode($atts)
        {
            $account_row = self::get_account_row_by_id($atts['id'] ?? '');
            if (!$account_row) {
                return '';
            }
            ob_start();
            require CIWS_PATH . '/includes/views/frontend/ciws-shortcode.php';
            return ob_get_clean();
        }
    }
        
    new CIWS_Shortcode();
}

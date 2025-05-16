<?php 
defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('CIWS_Library')) {

    class CIWS_Library
    {

        /**
         * Exit for unauthorized access
         *
         * @since 1.0.0
         */
        function permission_denied()
        {
            die('No script kiddies please!!');
        }

       

        /**
         * Fetches the account row from account table
         *
         * @global object $wpdb
         * @param int $account_id
         * @return object
         */
        public static function get_account_row_by_id($account_id)
        {
            global $wpdb;

            $account_row = $wpdb->get_row($wpdb->prepare("select * from %i where account_id = %d", CIWS_TABLE, $account_id));

            return $account_row;
        }

       
    }

    // Initialize the class as a global variable
    $GLOBALS['ciws_library'] = new CIWS_Library();
}

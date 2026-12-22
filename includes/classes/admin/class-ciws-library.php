<?php
defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('CIWS_Library')) {

    class CIWS_Library
    {
        /** Read-only admin navigation. No form submission or write is authorized by these values. */
        public static function query_key($key)
        {
            $value = filter_input(INPUT_GET, $key, FILTER_DEFAULT, FILTER_REQUIRE_SCALAR);
            if (null === $value) {
                // Integrations embedding an admin screen can provide a default when no URL parameter exists.
                $value = apply_filters('ciws_admin_screen_default', '', $key);
            }
            return is_string($value) && preg_match('/^[a-z0-9_-]+$/D', $value) ? $value : '';
        }

        public static function query_id($key)
        {
            $id = self::query_key($key);
            return preg_match('/^[1-9][0-9]*$/D', $id) && (string) (int) $id === $id ? (int) $id : 0;
        }


        /**
         * Exit for unauthorized access
         *
         * @since 1.0.0
         */
        function permission_denied()
        {
            die('No script kiddies please!!');
        }



        /** One cache per request, shared by the editor, admin screens and storefront. */
        public static function accounts()
        {
            global $wpdb;
            static $store;
            if (!$store) {
                require_once __DIR__ . '/../class-ciws-account-store.php';
                $store = new CIWS_Account_Store($wpdb, CIWS_TABLE);
            }
            return $store;
        }

        public static function get_account_row_by_id($account_id)
        {
            return self::accounts()->get($account_id);
        }

        public static function get_account_rows_by_ids($selection)
        {
            return self::accounts()->team($selection);
        }

        public static function normalize_number($number)
        {
            if (!is_scalar($number)) {
                return '';
            }
            $number = preg_replace('/[\s().-]+/u', '', (string) $number);
            return preg_match('/^\+?([1-9][0-9]{4,14})$/D', (string) $number, $match) ? $match[1] : '';
        }

        public static function is_online($account)
        {
            // Old accounts may predate the availability setting. An explicit false must win.
            return is_array($account) && (!array_key_exists('online', $account) || !empty($account['online']));
        }

        /** Resolve a partially selected palette without replacing an explicit colour pair. */
        public static function button_colors($settings)
        {
            $fill = sanitize_hex_color($settings['button_fill_color'] ?? '');
            $text = sanitize_hex_color($settings['button_title_color'] ?? '');
            if (!$fill && !$text) {
                return array('', '', false);
            }
            if (!$fill) {
                $brightness = self::luminance($text);
                $fill = '#087847';
                if (($brightness + 0.05) / (self::luminance($fill) + 0.05) < 4.5) {
                    $fill = $brightness > 0.179 ? '#000000' : '#ffffff';
                }
            }
            $brightness = self::luminance($fill);
            // Pick the higher-contrast text and keep the white glyph wherever it reaches 3:1.
            return array($fill, $text ?: ($brightness > 0.179 ? '#000000' : '#ffffff'), $brightness > 0.3);
        }

        private static function luminance($hex)
        {
            $channels = str_split(substr($hex, 1), strlen($hex) === 4 ? 1 : 2);
            $linear = array_map(static function ($channel) {
                $v = hexdec(strlen($channel) === 1 ? $channel . $channel : $channel) / 255;
                return $v <= 0.04045 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4);
            }, $channels);
            return 0.2126 * $linear[0] + 0.7152 * $linear[1] + 0.0722 * $linear[2];
        }

        /**
         * Return raw, fixed-host links. Escape with esc_attr at output because
         * esc_url strips encoded line breaks from prefilled WhatsApp messages.
         */
        public static function chat_urls($number, $message, $desktop = 'web', $mobile = 'api')
        {
            $number = self::normalize_number($number);
            if ('' === $number) {
                return array('desktop' => '', 'mobile' => '');
            }
            $query = 'phone=' . $number;
            if (is_string($message) && '' !== $message) {
                $query .= '&text=' . rawurlencode($message);
            }
            $web = 'https://web.whatsapp.com/send?' . $query;
            $api = 'https://api.whatsapp.com/send?' . $query . '&type=phone_number&app_absent=0';
            return array(
                'desktop' => 'api' === $desktop ? $api : $web,
                // The legacy mobile setting called the Web destination "protocol".
                'mobile' => 'protocol' === $mobile ? $web : $api,
            );
        }

        /**
         * Substitute only explicit tokens. Use the queried page, not a loop's current item
         * or a visitor's request URL. A preview may supply its own public post.
         */
        public static function expand_message($message, $post = null)
        {
            if (!is_string($message) || (false === strpos($message, '{title}') && false === strpos($message, '{url}'))) {
                return $message;
            }

            $title = get_option('blogname');
            $home = preg_split('/[?#]/', home_url('/'), 2)[0];
            $url = $home;
            if (null === $post && !is_admin() && is_singular() && !is_preview()) {
                $post = get_queried_object();
            }
            if ($post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password
                && is_post_publicly_viewable($post) && !self::is_customer_page($post)) {
                if ('' !== trim($post->post_title)) {
                    $title = $post->post_title;
                }
                $url = self::public_message_url($post, $home);
            }
            $title = html_entity_decode(wp_strip_all_tags($title, true), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return strtr($message, array('{title}' => $title, '{url}' => $url));
        }

        private static function is_customer_page($post)
        {
            return 'page' === $post->post_type && function_exists('wc_get_page_id') && in_array(
                (int) $post->ID,
                array(wc_get_page_id('cart'), wc_get_page_id('checkout'), wc_get_page_id('myaccount')),
                true
            );
        }

        private static function public_message_url($post, $home)
        {
            $link = get_permalink($post);
            $base = preg_split('/[?#]/', (string) $link, 2)[0];
            if (!in_array(wp_parse_url($base, PHP_URL_SCHEME), array('http', 'https'), true)
                || wp_parse_url($base, PHP_URL_HOST) !== wp_parse_url($home, PHP_URL_HOST)
                || null !== wp_parse_url($base, PHP_URL_USER)) {
                return $home;
            }
            // Plain permalinks require a route. Rebuild only public routing keys from
            // the post itself, never copy query parameters or fragments from a URL.
            if (untrailingslashit($base) === untrailingslashit($home) && !get_option('permalink_structure')
                && false !== strpos($link, '?')) {
                if ('product' === $post->post_type && '' !== $post->post_name) {
                    return add_query_arg('product', $post->post_name, $home);
                }
                if ('page' === $post->post_type) {
                    return add_query_arg('page_id', $post->ID, $home);
                }
                $args = array('p' => $post->ID);
                if ('post' !== $post->post_type) {
                    $args['post_type'] = $post->post_type;
                }
                return add_query_arg($args, $home);
            }
            return $base;
        }

        /** Prepare one validated contact for all PHP renderers, including WooCommerce. */
        public static function contact($row, $settings)
        {
            if (empty($row->ciws_account_details)) {
                return null;
            }
            $details = maybe_unserialize($row->ciws_account_details);
            $account = $details['account'] ?? null;
            if (!is_array($account)) {
                return null;
            }
            $links = self::chat_urls(
                $account['account_number'] ?? '',
                self::expand_message($account['default_msg'] ?? ''),
                $settings['url']['url_for_desktop'] ?? 'web',
                $settings['url']['url_for_mobile'] ?? 'api'
            );
            if ('' === $links['desktop']) {
                return null;
            }
            return array(
                'name' => $row->account_name,
                'account' => $account,
                'shortcode' => $details['shortcode'] ?? array(),
                'links' => self::is_online($account) ? $links : array(),
            );
        }

        /**
         * 
         * to show in specific page
         * @param mixed $main_settings
         * @return bool
         */
        function ciws_should_show_floating_icon($main_settings)
        {
            if (empty($main_settings['display']))
                return true;

            $display = $main_settings['display'];


            if (is_front_page() && !empty($display['home_page']))
                return false;
            if (is_archive() && !empty($display['archive_page']))
                return false;


            return true;
        }


    }

    // Initialize the class as a global variable
    $GLOBALS['ciws_library'] = new CIWS_Library();
}

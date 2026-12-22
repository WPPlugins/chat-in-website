<?php
defined('ABSPATH') || exit;

if (!class_exists('CIWS_WooCommerce')) {
    class CIWS_WooCommerce extends CIWS_Library
    {
        private $block_product_id = 0;

        private const BLOCK_POSITIONS = array(
            'core/post-title' => array('ciws-before-title', 'ciws-after-title'),
            'woocommerce/product-title' => array('ciws-before-title', 'ciws-after-title'),
            'woocommerce/add-to-cart-form' => array('ciws-before-cart', 'ciws-after-cart'),
            'woocommerce/add-to-cart-with-options' => array('ciws-before-cart', 'ciws-after-cart'),
            'woocommerce/product-details' => array('ciws-after-description'),
        );

        public function __construct()
        {
            // In classic templates title, cart and tabs run at 5, 30 and 10 respectively.
            // The summary actions still fire when an unpriced item has no cart form.
            add_action('woocommerce_single_product_summary', array($this, 'ciws_add_button_before_title'), 4);
            add_action('woocommerce_single_product_summary', array($this, 'ciws_add_button_after_title'), 6);
            add_action('woocommerce_single_product_summary', array($this, 'ciws_add_button_before_cart'), 29);
            add_action('woocommerce_single_product_summary', array($this, 'ciws_add_button_after_cart'), 31);
            add_action('woocommerce_after_single_product_summary', array($this, 'ciws_add_button_after_long_description'), 11);
            foreach (array_keys(self::BLOCK_POSITIONS) as $block_name) {
                add_filter('render_block_' . $block_name, array($this, 'place_in_product_block'), 10, 3);
            }
        }

        /** Pick a public example with a cart without changing the global product or running its template. */
        public static function preview_product()
        {
            $products = wc_get_products(array(
                'status' => 'publish',
                'type' => 'simple',
                'visibility' => 'visible',
                'stock_status' => 'instock',
                'has_password' => false,
                'orderby' => 'ID',
                'order' => 'ASC',
                'limit' => 6,
            ));
            $fallback = null;
            foreach ($products as $item) {
                if ('' !== get_post_field('post_password', $item->get_id(), 'raw') || '' === $item->get_price()) {
                    continue;
                }
                if ($item->get_image_id()) {
                    return $item;
                }
                $fallback = $fallback ?: $item;
            }
            return $fallback;
        }

        /** Return only the display fields needed to switch accounts locally in Settings. */
        public static function preview_account($row)
        {
            $details = maybe_unserialize($row->ciws_account_details);
            $account = $details['account'] ?? array();
            if (!self::normalize_number($account['account_number'] ?? '')) {
                return null;
            }
            $button = $details['shortcode'] ?? array();
            list($fill, $text, $light) = self::button_colors(!empty($button['shortcode_customize_status']) ? $button : array());
            return array(
                'online' => self::is_online($account),
                'template' => $button['shortcode_template'] ?? 'ciws-template-1',
                'heading' => $button['button_heading'] ?? '',
                'fill' => $fill,
                'text' => $text,
                'light' => $light,
            );
        }

        private function render_button($position)
        {
            // WooCommerce replays the entire classic summary before the excerpt in block templates.
            if (doing_filter('render_block')) {
                return;
            }
            $settings = get_option('ciws_main_settings');
            $woo = $settings['woocommerce'] ?? array();
            if (empty($woo['button_status']) || $position !== ($woo['button_position'] ?? 'ciws-before-title')) {
                return;
            }
            $this->output_inquiry($woo);
        }

        public function place_in_product_block($html, $block, $instance)
        {
            if (!function_exists('is_product') || !is_product() || is_admin() || isset($instance->context['queryId'])) {
                return $html;
            }
            $id = get_queried_object_id();
            $name = $block['blockName'];
            $attrs = $block['attrs'] ?? array();
            if (!$id || $this->block_product_id === $id || (int) ($instance->context['postId'] ?? get_the_ID()) !== $id) {
                return $html;
            }
            if ('core/post-title' === $name && 'woocommerce/product-title' !== ($attrs['__woocommerceNamespace'] ?? '')
                && 1 !== ($attrs['level'] ?? 2)) {
                return $html;
            }
            $woo = get_option('ciws_main_settings')['woocommerce'] ?? array();
            $position = $woo['button_position'] ?? 'ciws-before-title';
            if (empty($woo['button_status']) || !in_array($position, self::BLOCK_POSITIONS[$name], true)) {
                return $html;
            }

            // The cart slot may be empty for quote-only products. Preserve the inquiry in that case.
            $this->block_product_id = $id;
            ob_start();
            $this->output_inquiry($woo, $attrs['align'] ?? '');
            $button = ob_get_clean();
            return in_array($position, array('ciws-before-title', 'ciws-before-cart'), true)
                ? $button . $html : $html . $button;
        }

        private function output_inquiry($woo, $align = '')
        {
            $account_row = self::get_account_row_by_id($woo['woo_button_account'] ?? '');
            if (!$account_row) {
                return;
            }
            do_action('ciws_before_woo_button');
            $ciws_product_class = 'ciws-product-inquiry';
            if (in_array($align, array('wide', 'full'), true)) {
                $ciws_product_class .= ' align' . $align;
            }
            require CIWS_PATH . '/includes/views/frontend/ciws-shortcode.php';
        }

        public function ciws_add_button_before_title()
        {
            $this->render_button('ciws-before-title');
        }

        public function ciws_add_button_after_title()
        {
            $this->render_button('ciws-after-title');
        }

        public function ciws_add_button_before_cart()
        {
            $this->render_button('ciws-before-cart');
        }

        public function ciws_add_button_after_cart()
        {
            $this->render_button('ciws-after-cart');
        }

        public function ciws_add_button_after_long_description()
        {
            $this->render_button('ciws-after-description');
        }
    }

    new CIWS_WooCommerce();
}

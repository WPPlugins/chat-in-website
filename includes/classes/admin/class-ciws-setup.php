<?php
defined('ABSPATH') || exit;

/** A draft is an ordinary account. Placement changes require a separate, explicit action. */
class CIWS_Setup {
    public function __construct() {
        add_action('admin_menu', array($this, 'menu'));
        add_action('admin_post_ciws_publish', array($this, 'publish'));
        add_action('admin_post_ciws_undo', array($this, 'undo'));
        add_filter('plugin_action_links_' . plugin_basename(CIWS_PATH . '/chat-in-website.php'), array($this, 'links'));
    }

    public static function url($id = 0) {
        $url = admin_url('admin.php?page=ciws-setup');
        return $id ? add_query_arg('account_id', $id, $url) : $url;
    }

    public function links($links) {
        if (current_user_can('manage_options')) {
            array_unshift($links, '<a href="' . esc_url(self::url()) . '">' . esc_html__('Quick setup', 'chat-in-website') . '</a>');
        }
        return $links;
    }

    public function menu() {
        $hook = add_submenu_page('chat-in-website', __('Set up a button', 'chat-in-website'),
            __('Quick setup', 'chat-in-website'), 'manage_options', 'ciws-setup', array($this, 'screen'));
        add_action('admin_print_styles-' . $hook, array($this, 'assets'));
    }

    public function assets() {
        wp_enqueue_style('ciws-setup', CIWS_URL . '/assets/css/ciws-setup.css', array(), filemtime(CIWS_PATH . '/assets/css/ciws-setup.css'));
        wp_enqueue_script('ciws-setup', CIWS_URL . '/assets/js/ciws-setup.js', array(), filemtime(CIWS_PATH . '/assets/js/ciws-setup.js'), true);
    }

    private function undo_key() {
        return 'ciws_setup_undo_' . get_current_user_id();
    }

    private function authorize() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Only administrators can publish this button.', 'chat-in-website'), '', array('response' => 403));
        }
    }

    private function publish_action($row) {
        // A stale tab must not replace settings or publish a number changed since preview.
        return 'ciws_publish_' . wp_hash(wp_json_encode(array(
            $row, get_option('ciws_main_settings'), get_option('ciws_floating_settings'),
        )));
    }

    public function publish() {
        $this->authorize();
        $id = filter_var(wp_unslash($_POST['account_id'] ?? ''), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        $row = CIWS_Library::get_account_row_by_id($id);
        $nonce = sanitize_text_field(wp_unslash($_POST['_wpnonce'] ?? ''));
        if (!wp_verify_nonce($nonce, $this->publish_action($row))) {
            wp_safe_redirect(add_query_arg('result', 'refresh', self::url($row ? (int) $row->account_id : 0)));
            exit;
        }
        $settings = get_option('ciws_main_settings', array());
        $contact = CIWS_Library::contact($row, $settings);
        if (empty($contact['links'])) {
            wp_die(esc_html__('Choose an available account with a valid number.', 'chat-in-website'));
        }
        $id = (int) $row->account_id;
        $placement = sanitize_key(wp_unslash($_POST['placement'] ?? ''));
        if ('product' === $placement && class_exists('WooCommerce')) {
            $option = 'ciws_main_settings';
            $value = $settings;
            $value['woocommerce']['button_status'] = 1;
            $value['woocommerce']['button_position'] = 'ciws-after-title';
            $value['woocommerce']['woo_button_account'] = $id;
        } elseif (in_array($placement, array('left', 'right'), true)) {
            if (!empty($settings['display']['desktop']) && !empty($settings['display']['mobile'])) {
                wp_die(esc_html__('Enable at least one device in Display Settings before publishing.', 'chat-in-website'));
            }
            $option = 'ciws_floating_settings';
            $value = get_option($option, array());
            $value['select_account']['ciws_floating_account_id'] = $id;
            $value['select_account']['box_status'] = 'none';
            $value['layout']['box_status'] = 'none';
            $value['layout']['floating_position'] = 'ciws-floating-' . $placement;
            if (empty($value['layout']['button_heading'])) {
                $value['layout']['button_heading'] = __('Chat with us', 'chat-in-website');
            }
        } else {
            wp_die(esc_html__('Select an available placement.', 'chat-in-website'));
        }

        $previous = get_option($option);
        $result = 'unchanged';
        if ($previous !== $value) {
            if (!update_option($option, $value)) {
                wp_die(esc_html__('The button could not be saved. Check your settings and try again.', 'chat-in-website'));
            }
            set_transient($this->undo_key(), array(
                'option' => $option, 'before' => $previous, 'after' => $value, 'id' => $id,
            ), HOUR_IN_SECONDS);
            $result = 'published';
        }
        wp_safe_redirect(add_query_arg('result', $result, self::url($id)));
        exit;
    }

    public function undo() {
        $this->authorize();
        $record = get_transient($this->undo_key());
        $nonce = sanitize_text_field(wp_unslash($_POST['_wpnonce'] ?? ''));
        if (!$record || !wp_verify_nonce($nonce, 'ciws_undo_' . wp_hash(wp_json_encode($record))) || get_option($record['option']) !== $record['after']) {
            $id = filter_var(wp_unslash($_POST['account_id'] ?? ''), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            $account = CIWS_Library::get_account_row_by_id($id);
            wp_safe_redirect(add_query_arg('result', 'undo-unavailable', self::url($account ? (int) $account->account_id : 0)));
            exit;
        }
        $ok = false === $record['before'] ? delete_option($record['option']) : update_option($record['option'], $record['before']);
        if (!$ok) {
            wp_die(esc_html__('The previous settings could not be restored.', 'chat-in-website'));
        }
        delete_transient($this->undo_key());
        wp_safe_redirect(add_query_arg('result', 'restored', self::url($record['id'])));
        exit;
    }

    public function screen() {
        $this->authorize();
        $rows = CIWS_Library::accounts()->names();
        $row = CIWS_Library::get_account_row_by_id(CIWS_Library::query_id('account_id'));
        $id = $row ? (int) $row->account_id : 0;
        $main = get_option('ciws_main_settings', array());
        $floating = get_option('ciws_floating_settings', array());
        $contact = CIWS_Library::contact($row, $main);
        $undo = get_transient($this->undo_key());
        $has_woo = class_exists('WooCommerce');
        $display = $main['display'] ?? array();
        $hidden = !empty($display['mobile']) && !empty($display['desktop']);
        $product = $has_woo && !empty($main['woocommerce']['button_status']) && $id && $id === (int) ($main['woocommerce']['woo_button_account'] ?? 0);
        $visibility = array();
        $direct = false;
        $product_url = '';
        $sample = null;
        $floating_account = (int) ($floating['select_account']['ciws_floating_account_id'] ?? 0);
        $product_account = (int) ($main['woocommerce']['woo_button_account'] ?? 0);
        $names = array_column((array) $rows, 'account_name', 'account_id');
        $mode = $floating['layout']['box_status'] ?? 'none';
        $floating_summary = __('Publish a direct floating button for this account.', 'chat-in-website');
        if ('floating' === $mode && !empty($floating['select_account']['ciws_floating_account_ids'])) {
            $floating_summary = __('Replace the current team picker with a direct button for this account.', 'chat-in-website');
        } elseif (isset($names[$floating_account])) {
            $floating_summary = 'greeting' === $mode
                /* translators: %s: Name of the account currently assigned to the greeting. */
                ? sprintf(__('Replace the %s greeting with a direct button for this account.', 'chat-in-website'), $names[$floating_account])
                /* translators: %s: Name of the account currently assigned to the floating button. */
                : sprintf(__('Update the floating button currently assigned to %s.', 'chat-in-website'), $names[$floating_account]);
        }
        $product_summary = !empty($main['woocommerce']['button_status']) && isset($names[$product_account])
            /* translators: %s: Name of the account currently assigned to the product inquiry button. */
            ? sprintf(__('Update the product button currently assigned to %s and place it after the product title.', 'chat-in-website'), $names[$product_account])
            : __('Add the inquiry button after the product title.', 'chat-in-website');
        if ($contact) {
            $query = array('post_status' => 'publish', 'numberposts' => 1, 'has_password' => false);
            if ($has_woo) {
                $products = get_posts(array('post_type' => 'product') + $query);
                if ($products) {
                    $sample = $products[0];
                    $product_url = get_permalink($sample);
                }
            }
            if (!$sample) {
                $examples = get_posts(array('post_type' => array('post', 'page')) + $query);
                $sample = $examples[0] ?? null;
            }
            $draft = CIWS_Library::expand_message($contact['account']['default_msg'] ?? '', $sample);
            $number = CIWS_Library::normalize_number($contact['account']['account_number']);
            $links = CIWS_Library::chat_urls($number, $draft, $main['url']['url_for_desktop'] ?? 'web', $main['url']['url_for_mobile'] ?? 'api');
        }
        if ($id) {
            $direct = $id === (int) ($floating['select_account']['ciws_floating_account_id'] ?? 0)
                && 'floating' !== ($floating['layout']['box_status'] ?? 'none');
            $team = 'floating' === ($floating['layout']['box_status'] ?? 'none')
                && in_array((string) $id, array_map('trim', explode(',', $floating['select_account']['ciws_floating_account_ids'] ?? '')), true);
            if ($direct || $team) {
                $visibility[] = $direct ? __('Assigned to the floating button.', 'chat-in-website') : __('Included in the team picker.', 'chat-in-website');
            } else {
                $visibility[] = __('This number is not assigned to the floating button.', 'chat-in-website');
            }
            if ($product) {
                $visibility[] = __('Enabled on WooCommerce product pages.', 'chat-in-website');
            }
            $reasons = array(
                'mobile' => __('Floating button hidden on mobile.', 'chat-in-website'),
                'desktop' => __('Floating button hidden on desktop.', 'chat-in-website'),
                'archive_page' => __('Floating button hidden on archives.', 'chat-in-website'),
                'home_page' => __('Floating button hidden on the homepage.', 'chat-in-website'),
            );
            foreach ($reasons as $key => $reason) {
                if (!empty($display[$key])) {
                    $visibility[] = $reason;
                }
            }
        }
        include CIWS_PATH . '/includes/views/backend/ciws-setup.php';
    }
}

new CIWS_Setup();

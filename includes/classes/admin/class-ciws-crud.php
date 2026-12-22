<?php
defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('CIWS_CRUD')) {
    class CIWS_CRUD
    {
        function __construct()
        {
            /**
             * CIWP ACCOUNT CRUD
             */
            add_action('admin_post_ciws_create_account_action', array($this, 'ciws_account_create'));
            add_action('admin_post_ciws_edit_account_action', array($this, 'ciws_account_edit'));
            add_action('admin_post_ciws_delete_account_action', array($this, 'delete_account_action'));

            /**
             * CIWP Floating Icon CRUD
             */
            add_action('admin_post_ciws_floating_icon_action', array($this, 'ciws_create_floating_icon'));
            add_action('wp_ajax_ciws_floating_preview', array($this, 'floating_preview'));
            add_action('admin_post_ciws_main_action', array($this, 'ciws_create_main_settings'));
        }

        private function require_permission($verified)
        {
            if (!$verified || !current_user_can('manage_options')) {
                wp_die(
                    esc_html__('Invalid request or session expired. Please try again.', 'chat-in-website'),
                    esc_html__('Permission Denied', 'chat-in-website'),
                    array('response' => 403)
                );
            }
        }

        private function save_error($message)
        {
            wp_die(esc_html($message), esc_html__('Error', 'chat-in-website'), array('back_link' => true));
        }

        // Dropdown values and toggles must match the options offered in the form.
        private function choice($value, $choices, $default = '')
        {
            return in_array($value, $choices, true) ? $value : $default;
        }

        private function account_id($value)
        {
            return is_scalar($value) && preg_match('/^[1-9][0-9]*$/D', (string) $value) ? (int) $value : 0;
        }

        private function account_submission($action)
        {
            $field = $action . '_field';
            $nonce = sanitize_text_field(wp_unslash($_POST[$field] ?? ''));
            $this->require_permission(wp_verify_nonce($nonce, $action));

            $name = sanitize_text_field(wp_unslash($_POST['account_name'] ?? ''));
            $number = filter_var(
                wp_unslash($_POST['ciws_settings']['account']['account_number'] ?? ''),
                FILTER_CALLBACK,
                array('options' => array('CIWS_Library', 'normalize_number'))
            );
            if ($name === '' || !is_string($number) || $number === '') {
                $this->save_error(__('Enter an account name and a valid WhatsApp number with its country code.', 'chat-in-website'));
            }

            // Preserve newlines and literal percent sequences in plain-text drafts.
            $message = is_string($_POST['ciws_settings']['account']['default_msg'] ?? null)
                ? wp_strip_all_tags(wp_unslash($_POST['ciws_settings']['account']['default_msg'])) : '';
            $photo = is_string($_POST['ciws_settings']['account']['profile_photo'] ?? null)
                ? esc_url_raw(wp_unslash($_POST['ciws_settings']['account']['profile_photo']), array('http', 'https')) : '';
            $shortcode = array_map('sanitize_text_field', (array) wp_unslash($_POST['ciws_settings']['shortcode'] ?? array()));
            $details = array(
                'account' => array(
                    'account_number' => '+' . $number,
                    'profile_photo' => $photo,
                    'title' => sanitize_text_field(wp_unslash($_POST['ciws_settings']['account']['title'] ?? '')),
                    'default_msg' => wp_check_invalid_utf8($message),
                    'online' => sanitize_text_field(wp_unslash($_POST['ciws_settings']['account']['online'] ?? '')) === '1' ? 1 : 0,
                ),
                'shortcode' => array(
                    'button_heading' => $shortcode['button_heading'] ?? '',
                    'shortcode_template' => $this->choice(
                        $shortcode['shortcode_template'] ?? '',
                        array('ciws-template-1', 'ciws-template-2', 'ciws-template-3'),
                        'ciws-template-1'
                    ),
                    'shortcode_customize_status' => ($shortcode['shortcode_customize_status'] ?? '') === '1' ? 1 : 0,
                    'button_fill_color' => sanitize_hex_color($shortcode['button_fill_color'] ?? '') ?: '',
                    'button_title_color' => sanitize_hex_color($shortcode['button_title_color'] ?? '') ?: '',
                ),
            );

            return array(
                'fields' => array('account_name' => $name, 'ciws_account_details' => maybe_serialize($details)),
                'id' => filter_var(wp_unslash($_POST['account_id'] ?? ''), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1))),
                'quick_setup' => '1' === sanitize_text_field(wp_unslash($_POST['ciws_quick_setup'] ?? '')),
            );
        }

        function ciws_account_create()
        {
            $submission = $this->account_submission('ciws_settings_nonce');
            $id = CIWS_Library::accounts()->create($submission['fields']);
            if (!$id) {
                $this->save_error(__('Something went wrong while saving the account!', 'chat-in-website'));
            }
            if ($submission['quick_setup']) {
                wp_safe_redirect(CIWS_Setup::url($id));
                exit;
            }
            wp_safe_redirect(admin_url('admin.php?page=chat-in-website&message=5'));
            exit;
        }

        function ciws_account_edit()
        {
            $submission = $this->account_submission('ciws_edit_settings_nonce');
            $account_id = $submission['id'];
            if (!$account_id || !CIWS_Library::get_account_row_by_id($account_id)) {
                $this->save_error(__('The selected account could not be found.', 'chat-in-website'));
            }

            $updated = CIWS_Library::accounts()->update($account_id, $submission['fields']);
            if ($updated === false) {
                $this->save_error(__('Something went wrong while saving the account!', 'chat-in-website'));
            }
            wp_safe_redirect(admin_url('admin.php?page=chat-in-website&account_id=' . $account_id . '&action=edit_account&message=2'));
            exit;
        }

        function delete_account_action()
        {
            $account_id = filter_var(wp_unslash($_GET['account_id'] ?? ''), FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            if (!$account_id || !current_user_can('manage_options') || empty($_GET['_wpnonce']) ||
                !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'ciws_delete_account_' . $account_id)) {
                wp_die(esc_html__('Permission denied.', 'chat-in-website'), '', array('response' => 403));
            }
            if (!CIWS_Library::accounts()->delete($account_id)) {
                $this->save_error(__('The selected account could not be deleted.', 'chat-in-website'));
            }
            wp_safe_redirect(admin_url('admin.php?page=chat-in-website&message=3'));
            exit;
        }

        function ciws_create_floating_icon()
        {
            update_option('ciws_floating_settings', $this->floating_settings_from_post());
            wp_safe_redirect(admin_url('admin.php?page=ciws-floating-icon&message=1'));
            exit;
        }

        public function floating_preview()
        {
            $settings = $this->floating_settings_from_post();
            ob_start();
            CIWS_Floating_Icon::render($settings, array(), null, true);
            wp_send_json_success(array('html' => ob_get_clean()));
        }

        private function floating_settings_from_post()
        {
            $nonce = sanitize_text_field(wp_unslash($_POST['ciws_floating_icon_settings_nonce_field'] ?? ''));
            $this->require_permission(wp_verify_nonce($nonce, 'ciws_floating_icon_settings_nonce'));
            $selection = array_map('sanitize_text_field', (array) wp_unslash($_POST['ciws_floating_settings']['select_account'] ?? array()));
            $layout = array_map('sanitize_text_field', (array) wp_unslash($_POST['ciws_floating_settings']['layout'] ?? array()));
            $box_status = $this->choice($layout['box_status'] ?? '', array('none', 'floating', 'greeting'), 'none');

            $ids = array();
            $selected_ids = $selection['ciws_floating_account_ids'] ?? '';
            foreach (explode(',', is_string($selected_ids) ? $selected_ids : '') as $value) {
                $id = $this->account_id(trim($value));
                if ($id) {
                    $ids[$id] = $id;
                }
            }
            $data = array(
                'select_account' => array(
                    'ciws_floating_account_id' => $this->account_id($selection['ciws_floating_account_id'] ?? ''),
                    'ciws_floating_account_ids' => implode(',', $ids),
                    'box_status' => $box_status,
                ),
                'layout' => array(
                    'icon_img' => $this->choice($layout['icon_img'] ?? '', array('ciws-whatsapp', 'chat-1'), 'ciws-whatsapp'),
                    'button_heading' => $layout['button_heading'] ?? '',
                    'floating_template' => $this->choice(
                        $layout['floating_template'] ?? '',
                        array('ciws-floating-template-1', 'ciws-floating-template-2', 'ciws-floating-template-3',
                            'ciws-floating-template-4', 'ciws-floating-template-5', 'ciws-floating-template-6'),
                        'ciws-floating-template-1'
                    ),
                    'customize_status' => ($layout['customize_status'] ?? '') === '1' ? 1 : 0,
                    'button_fill_color' => sanitize_hex_color($layout['button_fill_color'] ?? '') ?: '',
                    'button_title_color' => sanitize_hex_color($layout['button_title_color'] ?? '') ?: '',
                    'floating_position' => $this->choice($layout['floating_position'] ?? '', array('ciws-floating-left', 'ciws-floating-right'), 'ciws-floating-right'),
                    'box_status' => $box_status,
                    'floating_title_text' => $layout['floating_title_text'] ?? '',
                    'floating_sub_title_text' => $layout['floating_sub_title_text'] ?? '',
                    'floating_reply_info_text' => $layout['floating_reply_info_text'] ?? '',
                    'floating_box_template' => $this->choice($layout['floating_box_template'] ?? '', array('ciws-box-template-1', 'ciws-box-template-2'), 'ciws-box-template-1'),
                    'greeting_button_text' => $layout['greeting_button_text'] ?? '',
                ),
            );
            // Rich text is read from the original editor input to retain permitted markup.
            foreach (array('greeting_header_text', 'greeting_message_text', 'greeting_footer_text') as $field) {
                $data['layout'][$field] = is_string($_POST['ciws_floating_settings']['layout'][$field] ?? null)
                    ? wp_kses_post(wp_unslash($_POST['ciws_floating_settings']['layout'][$field])) : '';
            }

            return $data;
        }

        function ciws_create_main_settings()
        {
            $nonce = sanitize_text_field(wp_unslash($_POST['ciws_main_settings_nonce_field'] ?? ''));
            $this->require_permission(wp_verify_nonce($nonce, 'ciws_main_settings_nonce'));
            $settings = map_deep(wp_unslash($_POST['ciws_main_settings'] ?? array()), 'sanitize_text_field');
            $url = $settings['url'] ?? array();
            $woo = $settings['woocommerce'] ?? array();
            $data = array(
                'url' => array(
                    'open_in_new_tab' => ($url['open_in_new_tab'] ?? '') === '1' ? 1 : 0,
                    'url_for_desktop' => $this->choice($url['url_for_desktop'] ?? '', array('api', 'web'), 'web'),
                    'url_for_mobile' => $this->choice($url['url_for_mobile'] ?? '', array('api', 'protocol'), 'api'),
                ),
                'display' => array(),
                'woocommerce' => array(
                    'button_status' => ($woo['button_status'] ?? '') === '1' ? 1 : 0,
                    'button_position' => $this->choice(
                        $woo['button_position'] ?? '',
                        array('ciws-before-title', 'ciws-after-title', 'ciws-before-cart', 'ciws-after-cart', 'ciws-after-description'),
                        'ciws-before-title'
                    ),
                    'woo_button_account' => $this->account_id($woo['woo_button_account'] ?? ''),
                ),
            );
            foreach (array('home_page', 'archive_page', 'desktop', 'mobile') as $field) {
                $data['display'][$field] = ($settings['display'][$field] ?? '') === '1' ? 1 : 0;
            }

            // Keep store settings when the WooCommerce section is absent.
            if (!isset($settings['woocommerce'])) {
                $existing = get_option('ciws_main_settings', array());
                if (isset($existing['woocommerce'])) {
                    $data['woocommerce'] = $existing['woocommerce'];
                }
            }
            update_option('ciws_main_settings', $data);
            $tab = $this->choice(sanitize_key(wp_unslash($_POST['ciws_active_tab'] ?? '')), array('display', 'woocommerce'));
            wp_safe_redirect(admin_url('admin.php?page=ciws-settings&message=1' . ($tab ? '&tab=' . $tab : '')));
            exit;
        }
    }

    new CIWS_CRUD();
}

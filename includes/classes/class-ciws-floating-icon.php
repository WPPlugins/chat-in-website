<?php
defined('ABSPATH') || exit;

if (!class_exists('CIWS_Floating_Icon')) {
    class CIWS_Floating_Icon extends CIWS_Library {
        private $prepared;

        public function __construct() {
            add_action('wp_enqueue_scripts', array($this, 'prepare_public_icon'));
            add_action('wp_footer', array($this, 'ciws_floating_icon'));
        }

        /** Decide before wp_head prints styles, reusing the same contacts at wp_footer. */
        public function prepare_public_icon() {
            $this->prepared = array();
            $floating = get_option('ciws_floating_settings');
            $settings = get_option('ciws_main_settings');
            if (empty($floating) || !$this->ciws_should_show_floating_icon($settings)
                || (!empty($settings['display']['desktop']) && !empty($settings['display']['mobile']))) {
                return;
            }

            $contacts = self::get_contacts($floating, $settings);
            if ($contacts) {
                $this->prepared = array($floating, $settings, $contacts);
                do_action('ciws_floating_assets', $floating['layout']['box_status'] ?? 'none');
            }
        }

        public function ciws_floating_icon() {
            if (null === $this->prepared) {
                $this->prepare_public_icon();
            }
            if ($this->prepared) {
                self::render(...$this->prepared);
            }
            $this->prepared = null;
        }

        private static function get_contacts($floating, $settings) {
            $selection = $floating['select_account'] ?? array();
            if ('floating' !== ($floating['layout']['box_status'] ?? 'none')) {
                $row = self::get_account_row_by_id($selection['ciws_floating_account_id'] ?? '');
                $contact = self::contact($row, $settings);
                return !empty($contact['links']) ? array($contact) : array();
            }

            $contacts = array();
            foreach (self::get_account_rows_by_ids($selection['ciws_floating_account_ids'] ?? '') as $row) {
                $member = self::contact($row, $settings);
                if ($member) {
                    $contacts[] = $member;
                }
            }
            return $contacts;
        }

        /** Resolve partially configured layouts the same way in the form and on the site. */
        public static function launcher_layout($layout) {
            $position = $layout['floating_position'] ?? '';
            $template = $layout['floating_template'] ?? '';
            return array(
                'floating_position' => in_array($position, array('left', 'ciws-floating-left'), true)
                    ? 'ciws-floating-left' : 'ciws-floating-right',
                'floating_template' => is_string($template) && preg_match('/^ciws-floating-template-[1-6]$/D', $template)
                    ? $template : 'ciws-floating-template-1',
            );
        }

        public static function render($floating, $settings, $contacts = null, $preview = false) {
            $contacts = $contacts ?? self::get_contacts($floating, $settings);
            if (!$contacts) {
                return;
            }
            $contact = $contacts[0];
            $layout = $floating['layout'] ?? array();
            $mode = $layout['box_status'] ?? 'none';

            $new_tab = !empty($settings['url']['open_in_new_tab']);
            $classes = array_merge(array('ciws-floating-button-wrapper'), self::launcher_layout($layout));
            if (!$preview && !empty($settings['display']['desktop'])) {
                $classes[] = 'ciws-desktop-hide';
            }
            if (!$preview && !empty($settings['display']['mobile'])) {
                $classes[] = 'ciws-mob-hide';
            }

            $icon = 'chat-1' === ($layout['icon_img'] ?? '') ? 'chat-1' : 'ciws-whatsapp';
            $icon_url = CIWS_IMG_DIR . '/' . $icon . '.svg';
            $heading = !empty($layout['button_heading']) ? $layout['button_heading'] : __('Need Help? Chat with us', 'chat-in-website');
            list($fill, $color, $light) = self::button_colors(!empty($layout['customize_status']) ? $layout : array());
            if ($light) {
                $classes[] = 'ciws-light-fill';
            }
            $background = $fill ? 'background-color:' . $fill : '';
            $foreground = $color ? 'color:' . $color : '';
            include CIWS_PATH . '/includes/views/frontend/ciws-floating-icon.php';
        }
    }

    new CIWS_Floating_Icon();
}

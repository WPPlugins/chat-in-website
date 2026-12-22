<?php

defined('ABSPATH') or die('No script kiddies please!!');
if (!class_exists('CIWS_Enqueue')) {
    class CIWS_Enqueue
    {
        public function __construct()
        {
            add_action('wp_enqueue_scripts', [$this, 'enqueue_post_styles']);
            add_action('ciws_floating_assets', [$this, 'enqueue_floating_assets']);
            add_action('ciws_before_woo_button', [$this, 'enqueue_button_style']);
            add_filter('do_shortcode_tag', [$this, 'style_shortcode'], 10, 2);
            add_filter('render_block_ciwp/whatsapp-icon', [$this, 'style_embed'], 20);
            add_action('admin_enqueue_scripts', [$this, 'register_ciws_admin_assets']);
            add_action('enqueue_block_assets', [$this, 'enqueue_editor_styles']);
            add_action('enqueue_block_editor_assets', [$this, 'ciws_register_whatsapp_block']);
        }

        public function register_ciws_admin_assets($hook)
        {
            // Submenu hook prefixes depend on the translated parent menu title.
            $accounts = 'toplevel_page_chat-in-website' === $hook;
            if (!$accounts && !preg_match('/_page_(ciws-add-new-account|ciws-floating-icon|ciws-settings)$/D', $hook, $matches)) {
                return;
            }

            $page = $accounts ? 'chat-in-website' : $matches[1];
            $edit = 'ciws-add-new-account' === $page || ($accounts && 'edit_account' === CIWS_Library::query_key('action'));
            $floating = 'ciws-floating-icon' === $page;
            $dependencies = array('jquery');
            if ($edit) {
                wp_enqueue_media();
            }
            if ($edit || $floating) {
                wp_enqueue_style('wp-color-picker');
                $dependencies[] = 'wp-color-picker';
            }
            if ($floating) {
                $dependencies[] = 'jquery-ui-sortable';
                $this->enqueue_floating_script();
            }
            wp_enqueue_style('ciws-backend-style', CIWS_URL . '/assets/css/ciws-backend.css', array(), filemtime(CIWS_PATH . '/assets/css/ciws-backend.css'));
            $styles = array('ciws-backend-style');
            if ($edit || $floating || ('ciws-settings' === $page && class_exists('WooCommerce'))) {
                $this->enqueue_button_style();
                $styles[] = 'ciws-frontend-style';
            }
            wp_enqueue_style('ciws-admin-ui', CIWS_URL . '/assets/css/ciws-admin-ui.css', $styles, filemtime(CIWS_PATH . '/assets/css/ciws-admin-ui.css'));
            wp_enqueue_script('ciws-backend-script', CIWS_URL . '/assets/js/ciws-backend.js', $dependencies, filemtime(CIWS_PATH . '/assets/js/ciws-backend.js'), true);
            wp_localize_script('ciws-backend-script', 'ciwsAdmin', array(
                'copied' => __('Shortcode copied.', 'chat-in-website'),
                'copyFailed' => __('Could not copy. Select the shortcode to copy it manually.', 'chat-in-website'),
                'searching' => __('Searching accounts…', 'chat-in-website'),
                'searchFailed' => __('Unable to load accounts. Try searching again.', 'chat-in-website'),
                'noResults' => __('No matching accounts.', 'chat-in-website'),
                'allSelected' => __('Matching accounts are already selected.', 'chat-in-website'),
                'added' => __('Account added.', 'chat-in-website'),
                'removed' => __('Account removed.', 'chat-in-website'),
                'reordered' => __('Team order updated.', 'chat-in-website'),
            ));
        }

        public function enqueue_post_styles()
        {
            if (!is_singular()) {
                return;
            }
            $content = get_queried_object()->post_content ?? '';
            if (has_block('ciwp/whatsapp-icon', $content) || has_shortcode($content, 'ciws')) {
                $this->enqueue_button_style();
            }
        }

        public function enqueue_editor_styles()
        {
            if (is_admin()) {
                $this->enqueue_button_style();
            }
        }

        public function enqueue_button_style()
        {
            wp_enqueue_style('ciws-frontend-style', CIWS_URL . '/assets/css/ciws-frontend.css', array(), filemtime(CIWS_PATH . '/assets/css/ciws-frontend.css'));
        }

        public function enqueue_floating_assets()
        {
            $this->enqueue_button_style();
            // Direct links need the same clearance above fixed bottom bars as panels.
            $this->enqueue_floating_script();
        }

        private function enqueue_floating_script()
        {
            wp_enqueue_script('ciws-frontend-script', CIWS_URL . '/assets/js/ciws-frontend.js', array(), CIWS_VERSION, true);
        }

        public function style_shortcode($html, $tag)
        {
            return 'ciws' === $tag ? $this->style_embed($html) : $html;
        }

        // Catch template parts, widgets and dynamic shortcodes outside the main post.
        public function style_embed($html)
        {
            if ('' === $html || is_admin()) {
                return $html;
            }
            $this->enqueue_button_style();
            // Core prints late styles at wp_footer priority 20. Later callbacks
            // can still render a button, so return its missing stylesheet once.
            if (did_action('wp_print_footer_scripts') && !wp_style_is('ciws-frontend-style', 'done')) {
                ob_start();
                wp_print_styles('ciws-frontend-style');
                $html = ob_get_clean() . $html;
            }
            return $html;
        }

        public function ciws_register_whatsapp_block()
        {
            wp_enqueue_script(
                'ciws-whatsapp-block',
                CIWS_URL . '/assets/js/ciws-whatsapp-block.js',
                array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-api-fetch', 'wp-components'),
                filemtime(CIWS_PATH . '/assets/js/ciws-whatsapp-block.js'),
                true
            );


            wp_localize_script('ciws-whatsapp-block', 'ciwsData', array(
                'pluginURL' => CIWS_URL,
                'imageUrl' => CIWS_IMG_DIR,
                'offline' => __('Currently offline. Please try again later.', 'chat-in-website'),
                'messageHelp' => __('Use {title} or {url} for the public page or product. Private pages use the site name and home URL.', 'chat-in-website'),
            ));
        }
    }

    new CIWS_Enqueue();
}

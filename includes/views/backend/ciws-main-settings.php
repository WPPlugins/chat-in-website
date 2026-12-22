<?php defined('ABSPATH') || exit;
$ciws_main_settings = get_option('ciws_main_settings');
$ciws_page_title = __('Settings', 'chat-in-website');
?>

<div class="wrap ciws-wrap ciws-form-page">

    <?php include CIWS_PATH . '/includes/views/backend/account-boxes/account-header.php'; ?>
    <?php
    if (1 === CIWS_Library::query_id('message')) {
        ?>
        <div class="notice notice-info is-dismissible inline">
            <p>
                <?php esc_html_e('Settings saved successfully.', 'chat-in-website'); ?>
            </p>
        </div>
        <?php
    }
    ?>
    <?php
    $ciws_tabs = array('url' => __('Destinations', 'chat-in-website'), 'display' => __('Display rules', 'chat-in-website'));
    if (class_exists('WooCommerce')) {
        $ciws_tabs['woocommerce'] = __('WooCommerce', 'chat-in-website');
    }
    $ciws_requested_tab = CIWS_Library::query_key('tab');
    $ciws_current_tab = isset($ciws_tabs[$ciws_requested_tab]) ? $ciws_requested_tab : 'url';
    include CIWS_PATH . '/includes/views/backend/ciws-tabs.php';
    ?>
    <div class="ciws-settings-wrap">

        <form method="post" class="ciws-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('ciws_main_settings_nonce', 'ciws_main_settings_nonce_field'); ?>
            <input type="hidden" name="action" value="ciws_main_action" />
            <input type="hidden" name="ciws_active_tab" value="<?php echo esc_attr($ciws_current_tab); ?>">
            <?php

            include(CIWS_PATH . '/includes/views/backend/settings-boxes/ciws-url-settings.php');
            include(CIWS_PATH . '/includes/views/backend/settings-boxes/ciws-display-settings.php');
            include(CIWS_PATH . '/includes/views/backend/settings-boxes/ciws-woocommerce-settings.php');

            ?>
            <div class="ciws-settings-action">
                <button type="submit" class="button button-primary"><?php esc_html_e('Save changes', 'chat-in-website'); ?></button>
            </div>
        </form>

    </div>
</div>

<?php defined('ABSPATH') || exit;
$ciws_page_title = __('Add account', 'chat-in-website');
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
    <?php include(CIWS_PATH . '/includes/views/backend/account-boxes/account-nav.php'); ?>

    <div class="ciws-settings-wrap">

        <form method="post" class="ciws-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('ciws_settings_nonce', 'ciws_settings_nonce_field'); ?>
            <input type="hidden" name="action" value="ciws_create_account_action" />
            <?php
            include(CIWS_PATH . '/includes/views/backend/account-boxes/account-general-settings.php');
            
            include(CIWS_PATH . '/includes/views/backend/account-boxes/account-shortcode-settings.php');

            ?>
            <div class="ciws-settings-action">
                <button type="submit" class="button button-primary"><?php esc_html_e('Save account', 'chat-in-website'); ?></button>
            </div>
        </form>

    </div>
</div>

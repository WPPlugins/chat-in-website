<?php defined('ABSPATH') || exit;
$ciws_account_settings = $account_details;
$ciws_page_title = __('Edit account', 'chat-in-website');
?>

<div class="wrap ciws-wrap ciws-form-page">

    <?php include CIWS_PATH . '/includes/views/backend/account-boxes/account-header.php'; ?>
    <?php
    $ciws_message = CIWS_Library::query_id('message');
    if (1 === $ciws_message) {
        ?>
        <div class="notice notice-info is-dismissible inline">
            <p>
                <?php esc_html_e('Account saved successfully.', 'chat-in-website'); ?>
            </p>
        </div>
        <?php
    }
    ?>
     <?php
    if (2 === $ciws_message) {
        ?>
        <div class="notice notice-info is-dismissible inline">
            <p>
                <?php esc_html_e('Account updated successfully.', 'chat-in-website'); ?>
            </p>
        </div>
        <?php
    }
    ?>
    <?php include(CIWS_PATH . '/includes/views/backend/account-boxes/account-nav.php'); ?>

    <div class="ciws-settings-wrap">

        <form method="post" class="ciws-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="account_id" value="<?php echo intval($account_id); ?>" />
            <?php wp_nonce_field('ciws_edit_settings_nonce', 'ciws_edit_settings_nonce_field'); ?>
            <input type="hidden" name="action" value="ciws_edit_account_action" />
            <?php
            include(CIWS_PATH . '/includes/views/backend/account-boxes/account-general-settings.php');
            include(CIWS_PATH . '/includes/views/backend/account-boxes/account-shortcode-settings.php');

            ?>
            <div class="ciws-settings-action">
                <button type="submit" class="button button-primary"><?php esc_html_e('Update account', 'chat-in-website'); ?></button>
            </div>
        </form>

    </div>
</div>

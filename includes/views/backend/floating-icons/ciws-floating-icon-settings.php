<?php defined('ABSPATH') || exit;
$ciws_floating_settings = get_option('ciws_floating_settings');
$ciws_main_settings = get_option('ciws_main_settings');
$ciws_page_title = __('Floating button', 'chat-in-website');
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
    <?php include(CIWS_PATH . '/includes/views/backend/floating-icon-boxes/floating-icon-nav.php'); ?>

    <div class="ciws-settings-wrap ciws-form-preview-layout">

        <form method="post" class="ciws-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('ciws_floating_icon_settings_nonce', 'ciws_floating_icon_settings_nonce_field'); ?>
            <input type="hidden" name="action" value="ciws_floating_icon_action" />
            <?php
          
            include(CIWS_PATH . '/includes/views/backend/floating-icon-boxes/floating-select-account.php');
            include(CIWS_PATH . '/includes/views/backend/floating-icon-boxes/floating-layout-settings.php');

            ?>
            <div class="ciws-settings-action">
                <button type="submit" class="button button-primary"><?php esc_html_e('Save changes', 'chat-in-website'); ?></button>
            </div>
        </form>
        <section class="ciws-preview-card ciws-floating-preview" aria-labelledby="ciws-floating-preview-title">
            <div class="ciws-preview-heading">
                <h2 id="ciws-floating-preview-title"><?php esc_html_e('Preview', 'chat-in-website'); ?></h2>
                <div class="ciws-preview-devices" role="group" aria-label="<?php esc_attr_e('Preview size', 'chat-in-website'); ?>">
                    <button type="button" aria-pressed="true" aria-controls="ciws-floating-preview-stage">
                        <span class="dashicons dashicons-desktop" aria-hidden="true"></span>
                        <span><?php esc_html_e('Desktop', 'chat-in-website'); ?></span>
                    </button>
                    <button type="button" id="ciws-phone-preview" aria-pressed="false" aria-controls="ciws-floating-preview-stage">
                        <span class="dashicons dashicons-smartphone" aria-hidden="true"></span>
                        <span><?php esc_html_e('Phone', 'chat-in-website'); ?></span>
                    </button>
                </div>
            </div>
            <div id="ciws-floating-preview-stage" class="ciws-preview-stage">
                <?php CIWS_Floating_Icon::render($ciws_floating_settings, array(), null, true); ?>
            </div>
            <p id="ciws-panel-hint" class="description" hidden><?php esc_html_e('Select the button to try the chat panel.', 'chat-in-website'); ?></p>
            <p id="ciws-floating-preview-empty" role="status" hidden
                data-team="<?php esc_attr_e('Add a team account to preview the team picker.', 'chat-in-website'); ?>"
                data-single="<?php esc_attr_e('Choose an account that is available for chat to preview the button.', 'chat-in-website'); ?>"></p>
            <p id="ciws-floating-preview-error" role="status" hidden><?php esc_html_e('Could not refresh the preview. Change a setting to try again.', 'chat-in-website'); ?></p>
            <p class="ciws-preview-warning" role="status" hidden><?php esc_html_e('These colors may be hard to read. Choose a darker background or a higher-contrast text color.', 'chat-in-website'); ?></p>
        </section>
    </div>
</div>

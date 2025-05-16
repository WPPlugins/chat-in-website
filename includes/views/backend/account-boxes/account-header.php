<?php defined('ABSPATH') or die('No script kiddies please!!'); ?>
<div class="ciws-header-relative">
    <div class="ciws-header">
        <h1 class="ciws-floatLeft">
            <img src="<?php echo esc_url(CIWS_IMG_DIR . '/ciws-bknd-logo.png'); ?>" class="ciws-plugin-logo">
        </h1>

        <div class="aftm-header-btn-wrap">
            <input type="submit" class="ciws-save-btn ciws-btn-primary"
                value="<?php esc_html_e('Save', 'chat-in-website'); ?>" />

            <a class="ciws-preview-btn ciws-btn-secondary"
                href="<?php echo esc_url(admin_url('admin.php?page=chat-in-website')); ?>"
                target="_blank"><?php esc_html_e('Account Lists', 'chat-in-website'); ?></a>

        </div>
    </div>
</div>
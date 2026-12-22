<?php defined('ABSPATH') || exit; ?>
<header class="ciws-page-header">
    <?php include CIWS_PATH . '/includes/views/backend/account-boxes/ciws-page-identity.php'; ?>
    <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=chat-in-website')); ?>"><?php esc_html_e('All accounts', 'chat-in-website'); ?></a>
</header>

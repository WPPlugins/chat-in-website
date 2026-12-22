<?php
defined('ABSPATH') || exit;
$ciws_account_rows = CIWS_Library::accounts()->all();
$ciws_page_title = __('Accounts', 'chat-in-website');
?>
<div class="wrap ciws-wrap ciws-accounts">
    <header class="ciws-page-header">
        <?php include CIWS_PATH . '/includes/views/backend/account-boxes/ciws-page-identity.php'; ?>
        <div class="ciws-header-actions">
            <a class="button" href="<?php echo esc_url(admin_url('admin.php?page=ciws-add-new-account')); ?>"><?php esc_html_e('Add account', 'chat-in-website'); ?></a>
            <a class="button button-primary" href="<?php echo esc_url(CIWS_Setup::url()); ?>"><?php esc_html_e('Quick setup', 'chat-in-website'); ?></a>
        </div>
    </header>
    <?php
    $ciws_message = CIWS_Library::query_id('message');
    if (in_array($ciws_message, array(3, 5), true)) :
        ?>
        <div class="notice notice-success is-dismissible inline"><p>
            <?php echo 5 === $ciws_message ? esc_html__('Account created.', 'chat-in-website') : esc_html__('Account deleted.', 'chat-in-website'); ?>
        </p></div>
    <?php endif; ?>
    <?php if (!$ciws_account_rows) : ?>
        <div class="ciws-accounts-empty">
            <h2><?php esc_html_e('No accounts yet', 'chat-in-website'); ?></h2>
            <p><?php esc_html_e('Add a WhatsApp number to create your first button.', 'chat-in-website'); ?></p>
        </div>
    <?php else : ?>
        <table class="ciws-accounts-table" role="table" aria-label="<?php esc_attr_e('WhatsApp accounts', 'chat-in-website'); ?>">
            <thead role="rowgroup">
                <tr role="row">
                    <th scope="col" role="columnheader"><?php esc_html_e('Account', 'chat-in-website'); ?></th>
                    <th scope="col" role="columnheader"><?php esc_html_e('Status', 'chat-in-website'); ?></th>
                    <th scope="col" role="columnheader"><?php esc_html_e('Shortcode', 'chat-in-website'); ?></th>
                    <th scope="col" role="columnheader"><?php esc_html_e('Actions', 'chat-in-website'); ?></th>
                </tr>
            </thead>
            <tbody role="rowgroup">
            <?php foreach ($ciws_account_rows as $ciws_account_row) :
                $ciws_details = maybe_unserialize($ciws_account_row->ciws_account_details);
                $ciws_id = (int) $ciws_account_row->account_id;
                $ciws_name = $ciws_account_row->account_name;
                $ciws_edit_url = admin_url('admin.php?page=chat-in-website&action=edit_account&account_id=' . $ciws_id);
                $ciws_delete_url = add_query_arg(array('action' => 'ciws_delete_account_action', 'account_id' => $ciws_id,
                    '_wpnonce' => wp_create_nonce('ciws_delete_account_' . $ciws_id)), admin_url('admin-post.php'));
                $ciws_number_valid = '' !== CIWS_Library::normalize_number($ciws_details['account']['account_number'] ?? '');
                $ciws_online = $ciws_number_valid && CIWS_Library::is_online($ciws_details['account'] ?? array());
                $ciws_status = $ciws_online ? __('Available', 'chat-in-website') : __('Offline', 'chat-in-website');
                if (!$ciws_number_valid) {
                    $ciws_status = __('Check number', 'chat-in-website');
                }
                ?>
                <tr role="row">
                    <th scope="row" role="rowheader" class="ciws-account-cell-name"><?php echo esc_html($ciws_name); ?></th>
                    <td role="cell" class="ciws-account-availability">
                        <span class="ciws-account-state<?php echo $ciws_online ? ' is-online' : ''; ?>"><?php echo esc_html($ciws_status); ?></span>
                    </td>
                    <td role="cell" class="ciws-account-shortcode">
                        <div class="ciws-copy-field">
                            <div class="ciws-copy-group">
                                <code class="ciws-shortcode-preview">[ciws id="<?php echo esc_attr($ciws_id); ?>"]</code>
                                <button type="button" class="button ciws-clipboard-copy"
                                    aria-label="<?php /* translators: %s: account name. */ echo esc_attr(sprintf(__('Copy shortcode for %s', 'chat-in-website'), $ciws_name)); ?>"
                                    aria-describedby="ciws-copy-status-<?php echo esc_attr($ciws_id); ?>">
                                    <span class="ciws-copy-label"><?php esc_html_e('Copy', 'chat-in-website'); ?></span>
                                    <span class="ciws-copied-label" aria-hidden="true"><?php esc_html_e('Copied', 'chat-in-website'); ?></span>
                                </button>
                            </div>
                            <small class="ciws-copy-status screen-reader-text" id="ciws-copy-status-<?php echo esc_attr($ciws_id); ?>" role="status"></small>
                        </div>
                    </td>
                    <td role="cell" class="ciws-account-management">
                        <div class="ciws-account-actions">
                            <a class="button ciws-test-account" href="<?php echo esc_url(CIWS_Setup::url($ciws_id)); ?>"
                                aria-label="<?php /* translators: %s: account name. */ echo esc_attr(sprintf(__('Test and publish %s', 'chat-in-website'), $ciws_name)); ?>"><?php esc_html_e('Test and publish', 'chat-in-website'); ?></a>
                            <a class="ciws-edit-link" href="<?php echo esc_url($ciws_edit_url); ?>"
                                aria-label="<?php /* translators: %s: account name. */ echo esc_attr(sprintf(__('Edit %s', 'chat-in-website'), $ciws_name)); ?>"><?php esc_html_e('Edit', 'chat-in-website'); ?></a>
                            <a class="ciws-remove-link" href="<?php echo esc_url($ciws_delete_url); ?>"
                                aria-label="<?php /* translators: %s: account name. */ echo esc_attr(sprintf(__('Delete %s', 'chat-in-website'), $ciws_name)); ?>"
                                data-confirm="<?php /* translators: %s: account name. */ echo esc_attr(sprintf(__('Delete %s? Any placements that use this account will stop working.', 'chat-in-website'), $ciws_name)); ?>"><?php esc_html_e('Delete', 'chat-in-website'); ?></a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

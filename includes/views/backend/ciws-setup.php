<?php
defined('ABSPATH') || exit;
$ciws_admin_post = admin_url('admin-post.php');
$ciws_result = CIWS_Library::query_key('result');
$ciws_live = !empty($direct) || $product;
$ciws_no_placement = $hidden && !$has_woo;
$ciws_select_product = $has_woo && ($hidden || ($product && !$direct));
$ciws_floating_summary = $ciws_no_placement
    ? __('In Settings, open Display rules and allow the floating button on desktop or mobile before publishing.', 'chat-in-website')
    : $floating_summary;
$ciws_page_title = $id ? __('Test and publish', 'chat-in-website') : __('Set up a WhatsApp button', 'chat-in-website');
?>
<div class="wrap ciws-setup">
    <?php include CIWS_PATH . '/includes/views/backend/account-boxes/ciws-page-identity.php'; ?>
    <?php if ($undo && $id === $undo['id'] && get_option($undo['option']) === $undo['after']) : ?>
        <form method="post" action="<?php echo esc_url($ciws_admin_post); ?>" class="ciws-result">
            <input type="hidden" name="action" value="ciws_undo">
            <input type="hidden" name="account_id" value="<?php echo esc_attr($id); ?>">
            <?php wp_nonce_field('ciws_undo_' . wp_hash(wp_json_encode($undo))); ?>
            <strong><?php esc_html_e('Button published.', 'chat-in-website'); ?></strong>
            <a href="<?php echo esc_url('ciws_main_settings' === $undo['option'] && $product_url ? $product_url : home_url('/')); ?>" target="_blank" rel="noopener"><?php esc_html_e('Check your site', 'chat-in-website'); ?></a>
            <button type="submit" class="button-link"><?php esc_html_e('Undo publication', 'chat-in-website'); ?></button>
        </form>
    <?php elseif ('restored' === $ciws_result) : ?>
        <p class="ciws-result"><?php esc_html_e('Previous placement restored. Your saved number is still available.', 'chat-in-website'); ?></p>
    <?php elseif ('unchanged' === $ciws_result && $ciws_live) : ?>
        <p class="ciws-result"><?php esc_html_e('This button is already configured here.', 'chat-in-website'); ?></p>
    <?php endif; ?>
    <?php if ('refresh' === $ciws_result) : ?>
        <p class="ciws-result ciws-attention" role="status"><?php esc_html_e('Your preview expired or its settings changed. Review the current destination and placement before publishing.', 'chat-in-website'); ?></p>
    <?php elseif ('undo-unavailable' === $ciws_result) : ?>
        <p class="ciws-result ciws-attention" role="status"><?php esc_html_e('Undo is no longer available. Review the current placement below.', 'chat-in-website'); ?></p>
    <?php endif; ?>
    <?php if ($id && empty($contact['links'])) : ?>
        <p class="ciws-result ciws-attention" role="status"><?php echo $contact
            ? esc_html__('This account is offline. Open Edit account and enable availability to test or publish.', 'chat-in-website')
            : esc_html__('This account has an invalid number. Open Edit account to check the number and country code.', 'chat-in-website'); ?></p>
    <?php elseif (!$id && CIWS_Library::query_id('account_id')) : ?>
        <p class="ciws-result"><?php esc_html_e('Account unavailable. Select another account.', 'chat-in-website'); ?></p>
    <?php endif; ?>
    <div class="ciws-grid<?php echo $id ? ' ciws-grid-saved' : ''; ?>">
        <?php if ($id) include CIWS_PATH . '/includes/views/backend/account-boxes/ciws-message-preview.php'; ?>
        <section class="ciws-fields">
            <?php if (!$id) : ?>
                <?php if ($rows) : ?>
                    <form method="get" action="<?php echo esc_url(admin_url('admin.php')); ?>" class="ciws-choose">
                        <input type="hidden" name="page" value="ciws-setup">
                        <label for="ciws-existing"><?php esc_html_e('Use a saved account', 'chat-in-website'); ?></label>
                        <div><select id="ciws-existing" name="account_id">
                            <?php foreach ($rows as $ciws_item) : ?>
                                <option value="<?php echo esc_attr($ciws_item->account_id); ?>"><?php echo esc_html($ciws_item->account_name); ?></option>
                            <?php endforeach; ?>
                        </select><button class="button"><?php esc_html_e('Preview', 'chat-in-website'); ?></button></div>
                    </form>
                <?php endif; ?>
                <h2><?php esc_html_e('Add a number', 'chat-in-website'); ?></h2>
                <form action="<?php echo esc_url($ciws_admin_post); ?>" method="post" id="ciws-draft">
                    <?php wp_nonce_field('ciws_settings_nonce', 'ciws_settings_nonce_field'); ?>
                    <input type="hidden" name="action" value="ciws_create_account_action">
                    <input type="hidden" name="ciws_quick_setup" value="1">
                    <input type="hidden" name="ciws_settings[account][online]" value="1">
                    <label for="ciws-name"><?php esc_html_e('Public name', 'chat-in-website'); ?></label>
                    <input id="ciws-name" name="account_name" required maxlength="255" pattern=".*\S.*" aria-describedby="ciws-name-error" placeholder="<?php esc_attr_e('Sales team', 'chat-in-website'); ?>">
                    <p id="ciws-name-error" class="ciws-field-error" role="status" hidden><?php esc_html_e('Enter a public name.', 'chat-in-website'); ?></p>
                    <label for="ciws-number"><?php esc_html_e('WhatsApp number with country code', 'chat-in-website'); ?></label>
                    <input id="ciws-number" type="tel" name="ciws_settings[account][account_number]" required placeholder="+1 202 555 0123" aria-describedby="ciws-number-help ciws-phone-error" data-error="<?php esc_attr_e('Include the country code and 5 to 15 digits, starting with a nonzero digit.', 'chat-in-website'); ?>">
                    <p id="ciws-number-help"><?php esc_html_e('This number will be public once you publish.', 'chat-in-website'); ?></p>
                    <p id="ciws-phone-error" class="ciws-field-error" role="status" hidden></p>
                    <label for="ciws-text"><?php esc_html_e('Message for visitors to send (optional)', 'chat-in-website'); ?></label>
                    <textarea id="ciws-text" name="ciws_settings[account][default_msg]" rows="3" aria-describedby="ciws-context"><?php echo esc_textarea(__('Hi, can you help me with {title}?', 'chat-in-website')); ?></textarea>
                    <p id="ciws-context"><?php esc_html_e('Use {title} or {url} for the current public page or product.', 'chat-in-website'); ?></p>
                    <button class="ciws-primary"><?php esc_html_e('Save and preview', 'chat-in-website'); ?></button>
                    <p><?php esc_html_e('Saving an account leaves your site layout unchanged.', 'chat-in-website'); ?></p>
                </form>
            <?php else : ?>
                <h2><?php echo esc_html($row->account_name); ?></h2>
                <p><a href="<?php echo esc_url(admin_url('admin.php?page=chat-in-website&action=edit_account&account_id=' . $id)); ?>"><?php esc_html_e('Edit account', 'chat-in-website'); ?></a>
                    &nbsp; <a href="<?php echo esc_url(self::url()); ?>"><?php esc_html_e('Switch account', 'chat-in-website'); ?></a></p>
                <?php if (!empty($contact['links'])) : ?>
                    <form method="post" action="<?php echo esc_url($ciws_admin_post); ?>" id="ciws-publish">
                        <input type="hidden" name="action" value="ciws_publish">
                        <input type="hidden" name="account_id" value="<?php echo esc_attr($id); ?>">
                        <?php wp_nonce_field($this->publish_action($row)); ?>
                        <label for="ciws-place"><?php esc_html_e('Button placement', 'chat-in-website'); ?></label>
                        <select name="placement" id="ciws-place" required <?php disabled($ciws_no_placement); ?>>
                            <?php if ($ciws_no_placement) : ?>
                                <option value="" selected><?php esc_html_e('Hidden on all devices', 'chat-in-website'); ?></option>
                            <?php endif; ?>
                            <option value="right" <?php disabled($hidden); ?>><?php esc_html_e('Floating — bottom right', 'chat-in-website'); ?></option>
                            <option value="left" <?php disabled($hidden); ?> <?php selected(!$hidden && !$ciws_select_product && in_array($floating['layout']['floating_position'] ?? '', array('left', 'ciws-floating-left'), true)); ?>><?php esc_html_e('Floating — bottom left', 'chat-in-website'); ?></option>
                            <?php if ($has_woo) : ?>
                                <option value="product" <?php selected($ciws_select_product); ?>><?php esc_html_e('WooCommerce — after product title', 'chat-in-website'); ?></option>
                            <?php endif; ?>
                        </select>
                        <p id="ciws-floating-impact"><?php echo esc_html($ciws_floating_summary); ?></p>
                        <?php if ($has_woo) : ?><p id="ciws-product-impact"><?php echo esc_html($product_summary); ?></p><?php endif; ?>
                        <?php if (!$has_woo) : ?>
                            <p><?php esc_html_e('Activate WooCommerce for product placements.', 'chat-in-website'); ?></p>
                        <?php endif; ?>
                        <button type="submit" class="ciws-primary" <?php disabled($ciws_no_placement); ?>><?php esc_html_e('Publish button', 'chat-in-website'); ?></button>
                    </form>
                    <h3><?php esc_html_e('Other ways to display this account', 'chat-in-website'); ?></h3>
                    <p><?php esc_html_e('Paste this shortcode in a page or product template.', 'chat-in-website'); ?></p>
                    <code>[ciws id="<?php echo esc_attr($id); ?>"]</code>
                    <p><a href="<?php echo esc_url(admin_url('admin.php?page=ciws-floating-icon')); ?>"><?php esc_html_e('Set up a team picker or greeting', 'chat-in-website'); ?></a></p>
                <?php endif; ?>
                <h3><?php esc_html_e('Current visibility', 'chat-in-website'); ?></h3>
                <p><?php echo esc_html(implode(' ', $visibility)); ?></p>
                <a href="<?php echo esc_url(admin_url('admin.php?page=ciws-settings')); ?>"><?php esc_html_e('Check display and URL settings', 'chat-in-website'); ?></a>
            <?php endif; ?>
        </section>
        <?php if (!$id) include CIWS_PATH . '/includes/views/backend/account-boxes/ciws-message-preview.php'; ?>
    </div>
</div>

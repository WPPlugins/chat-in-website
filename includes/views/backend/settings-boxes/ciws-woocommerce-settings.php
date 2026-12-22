<?php
defined('ABSPATH') || exit;

if (!class_exists('WooCommerce')) {
    return;
}

$ciws_woo = $ciws_main_settings['woocommerce'] ?? array();
$ciws_button_position = $ciws_woo['button_position'] ?? 'ciws-before-title';
$ciws_selected_account = $ciws_woo['woo_button_account'] ?? '';
$ciws_positions = array(
    'ciws-before-title' => __('Before title', 'chat-in-website'),
    'ciws-after-title' => __('After title', 'chat-in-website'),
    'ciws-before-cart' => __('Before Add to cart', 'chat-in-website'),
    'ciws-after-cart' => __('After Add to cart', 'chat-in-website'),
    'ciws-after-description' => __('After product tabs', 'chat-in-website'),
);
?>
<div class="ciws-settings-section" id="ciws-panel-woocommerce" role="tabpanel" aria-labelledby="ciws-tab-woocommerce" data-settings-ref="woocommerce" <?php if ('woocommerce' !== ($ciws_current_tab ?? 'url')) echo 'style="display:none;"'; ?>>
    <div class="ciws-form-preview-layout ciws-woo-layout">
        <div class="ciws-form-controls">
            <div class="ciws-field-wrap">
                <label for="ciws-woo-enabled"><?php esc_html_e('Show a product inquiry button', 'chat-in-website'); ?></label>
                <div class="ciws-field ciws-checkbox-toggle">
                    <input id="ciws-woo-enabled" type="checkbox" name="ciws_main_settings[woocommerce][button_status]"
                        value="1" <?php checked(!empty($ciws_woo['button_status'])); ?>>
                    <label for="ciws-woo-enabled" aria-hidden="true"></label>
                </div>
            </div>
            <div class="ciws-field-wrap">
                <label for="ciws-woo-account"><?php esc_html_e('WhatsApp account', 'chat-in-website'); ?></label>
                <div class="ciws-field">
                    <select id="ciws-woo-account" name="ciws_main_settings[woocommerce][woo_button_account]"
                        aria-describedby="ciws-woo-account-error" <?php if (!empty($ciws_woo['button_status'])) echo 'required'; ?>>
                        <option value=""><?php esc_html_e('Select an account', 'chat-in-website'); ?></option>
                        <?php
                        $ciws_account_rows = CIWS_Library::accounts()->all();
                        foreach ($ciws_account_rows as $ciws_account_row) :
                            ?>
                            <option value="<?php echo esc_attr($ciws_account_row->account_id); ?>"
                                data-preview="<?php echo esc_attr(wp_json_encode(CIWS_WooCommerce::preview_account($ciws_account_row), JSON_HEX_AMP)); ?>" <?php selected($ciws_selected_account, $ciws_account_row->account_id); ?>>
                                <?php echo esc_html($ciws_account_row->account_name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="ciws-woo-account-error" class="ciws-error-mesg" role="alert" hidden><?php esc_html_e('Choose an account or turn off the product inquiry button.', 'chat-in-website'); ?></div>
                    <?php if (!$ciws_account_rows) : ?>
                        <a class="description" href="<?php echo esc_url(admin_url('admin.php?page=ciws-add-new-account')); ?>"><?php esc_html_e('Add a WhatsApp account', 'chat-in-website'); ?></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="ciws-field-wrap">
                <label for="ciws-woo-position"><?php esc_html_e('Button position', 'chat-in-website'); ?></label>
                <div class="ciws-field ciws-woo-positions">
                    <select id="ciws-woo-position" name="ciws_main_settings[woocommerce][button_position]"
                        aria-describedby="ciws-woo-position-help">
                        <?php foreach ($ciws_positions as $ciws_key => $ciws_label) : ?>
                            <option value="<?php echo esc_attr($ciws_key); ?>" <?php selected($ciws_button_position, $ciws_key); ?>><?php echo esc_html($ciws_label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="ciws-woo-choices">
            <div class="ciws-position-grid" role="group" aria-label="<?php esc_attr_e('Placement examples', 'chat-in-website'); ?>">
                <?php foreach ($ciws_positions as $ciws_key => $ciws_label) : ?>
                    <button type="button" class="ciws-position-choice" title="<?php echo esc_attr($ciws_label); ?>"
                        aria-pressed="<?php echo $ciws_button_position === $ciws_key ? 'true' : 'false'; ?>" data-position="<?php echo esc_attr($ciws_key); ?>">
                        <span class="ciws-position-diagram" aria-hidden="true">
                            <span class="ciws-example-image dashicons dashicons-format-image"></span>
                            <span class="ciws-example-title"></span>
                            <span class="ciws-example-text"></span>
                            <span class="ciws-example-cart"></span>
                            <span class="ciws-example-tabs"></span>
                            <span class="ciws-example-inquiry"></span>
                        </span>
                        <span class="ciws-position-label"><?php echo esc_html($ciws_label); ?></span>
                        <span aria-hidden="true" class="ciws-choice-check dashicons dashicons-yes-alt"></span>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php require CIWS_PATH . '/includes/views/backend/settings-boxes/ciws-woocommerce-preview.php'; ?>
        <p id="ciws-woo-position-help"><?php esc_html_e('Try a position in the preview. Your store stays the same until you save changes.', 'chat-in-website'); ?></p>
    </div>
    <details class="ciws-form-note ciws-woo-manual">
        <summary><?php esc_html_e('Using a custom product template?', 'chat-in-website'); ?></summary>
        <p><?php esc_html_e('If your template omits the selected section, turn off automatic placement above. Add the CIWS WhatsApp Icon block or paste the account shortcode into a Shortcode block in your Single Product template.', 'chat-in-website'); ?></p>
        <?php $ciws_has_account = !empty($ciws_selected_account) && in_array((string) $ciws_selected_account, array_map('strval', wp_list_pluck($ciws_account_rows, 'account_id')), true); ?>
        <code id="ciws-woo-shortcode"<?php if (!$ciws_has_account) echo ' hidden'; ?>><?php echo $ciws_has_account ? esc_html(sprintf('[ciws id="%d"]', $ciws_selected_account)) : ''; ?></code>
    </details>
</div>

<?php
defined('ABSPATH') or die('No script kiddies please!!');
$ciws_selected_menu_templates = (!empty($ciws_account_settings['shortcode']['shortcode_template'])) ? esc_attr($ciws_account_settings['shortcode']['shortcode_template']) : 'ciws-template-1';
$ciws_ac_id = (!empty($account_id)) ? $account_id : '';
$ciws_shortcode = '[ciws id="' . $ciws_ac_id . '"]';
$ciws_shortcode_customize = (!empty($ciws_account_settings['shortcode']['shortcode_customize_status'])) ? $ciws_account_settings['shortcode']['shortcode_customize_status'] : 0;



?>
<div class="ciws-settings-section" id="ciws-panel-shortcode" role="tabpanel" aria-labelledby="ciws-tab-shortcode" data-settings-ref="shortcode" style="display:none;">

    <div class="ciws-form-preview-layout">
        <div class="ciws-form-controls">
            <?php
            if (!empty($ciws_ac_id)) { ?>
            <div class="ciws-field-wrap">
                <label for="ciws-shortcode">
                    <?php esc_html_e('Shortcode', 'chat-in-website'); ?>
                </label>
                <div class="ciws-field ciws-checkbox-toggle">
                    <input id="ciws-shortcode" name="ciws_settings[shortcode][short_code]" type="text"
                        value="<?php echo esc_attr($ciws_shortcode); ?>" readonly />
                </div>
            </div>
            <?php } ?>
            <div class="ciws-field-wrap">
                <label for="ciws-shortcode-heading">
                    <?php esc_html_e('Button label', 'chat-in-website'); ?>
                </label>
                <div class="ciws-field ciws-checkbox-toggle">
                    <input id="ciws-shortcode-heading" name="ciws_settings[shortcode][button_heading]" type="text"
                        value="<?php echo (!empty($ciws_account_settings['shortcode']['button_heading'])) ? esc_attr($ciws_account_settings['shortcode']['button_heading']) : ''; ?>"
                        class="shortcode-button-heading" placeholder="<?php esc_attr_e('Need Help? Chat with us', 'chat-in-website'); ?>" />
                </div>
            </div>

            <div class="ciws-field-wrap">
                <label for="ciws-shortcode-template">
                    <?php esc_html_e('Button style', 'chat-in-website'); ?>
                </label>
                <div class="ciws-field ciws-checkbox-toggle">
                    <select id="ciws-shortcode-template" name="ciws_settings[shortcode][shortcode_template]"
                        class="ciws-template-dropdown ciws-select-option">

                        <?php for ($ciws_i = 1; $ciws_i <= 3; $ciws_i++) {
                            ?>
                        <option value="ciws-template-<?php echo esc_attr($ciws_i); ?>"
                            <?php selected($ciws_selected_menu_templates, 'ciws-template-' . $ciws_i); ?>>
                            <?php esc_html_e('Template', 'chat-in-website'); ?>
                            <?php echo esc_html($ciws_i); ?>
                        </option>
                        <?php } ?>
                    </select>

                </div>
            </div>
            <div class="ciws-field-wrap">
                <label for="ciws-shortcode-customize">
                    <?php esc_html_e('Use custom colors', 'chat-in-website'); ?>
                </label>
                <div class="ciws-field ciws-checkbox-toggle">
                    <input id="ciws-shortcode-customize" type="checkbox" class="ciws-shortcode-customize-status"
                        name="ciws_settings[shortcode][shortcode_customize_status]" value="1"
                        <?php checked($ciws_shortcode_customize, '1'); ?> />
                    <label for="ciws-shortcode-customize" aria-hidden="true"></label>
                </div>
            </div>
            <div
                class="ciws-field-wrap ciws-shortcode-customize-status-hide <?php echo ($ciws_shortcode_customize != 1) ? esc_attr("ciws-field-hide") : ''; ?>">
                <label for="ciws-shortcode-fill">
                    <?php esc_html_e('Button background', 'chat-in-website'); ?>
                </label>
                <div class="ciws-field">
                    <input id="ciws-shortcode-fill" type="text" name="ciws_settings[shortcode][button_fill_color]"
                        class="ciws-form-field ciws-colorpicker ciws-button-fill"
                        value="<?php echo (!empty($ciws_account_settings['shortcode']['button_fill_color'])) ? esc_attr($ciws_account_settings['shortcode']['button_fill_color']) : ''; ?>" />

                </div>
            </div>

            <div
                class="ciws-field-wrap ciws-shortcode-customize-status-hide <?php echo ($ciws_shortcode_customize != 1) ? esc_attr("ciws-field-hide") : ''; ?>">
                <label for="ciws-shortcode-color">
                    <?php esc_html_e('Button text color', 'chat-in-website'); ?>
                </label>
                <div class="ciws-field ">
                    <input id="ciws-shortcode-color" type="text" name="ciws_settings[shortcode][button_title_color]"
                        class="ciws-form-field ciws-colorpicker ciws-button-text-color"
                        value="<?php echo (!empty($ciws_account_settings['shortcode']['button_title_color'])) ? esc_attr($ciws_account_settings['shortcode']['button_title_color']) : ''; ?>" />

                </div>
            </div>
        </div>
        <section class="ciws-preview-card" aria-labelledby="ciws-shortcode-preview-title">
            <h2 id="ciws-shortcode-preview-title"><?php esc_html_e('Button preview', 'chat-in-website'); ?></h2>
            <?php
            $ciws_contact = array(
                'name' => $account_name ?? '',
                'shortcode' => $ciws_account_settings['shortcode'] ?? array(),
                'links' => array(),
            );
            $ciws_preview = true;
            $ciws_online = CIWS_Library::is_online($ciws_account_settings['account'] ?? array());
            require CIWS_PATH . '/includes/views/frontend/ciws-inline-button.php';
            ?>
            <p class="ciws-preview-warning" role="status" hidden><?php esc_html_e('These colors may be hard to read. Choose a darker background or a higher-contrast text color.', 'chat-in-website'); ?></p>
        </section>
    </div>
</div>

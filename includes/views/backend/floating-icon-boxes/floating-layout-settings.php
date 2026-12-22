<?php
defined('ABSPATH') or die('No script kiddies please!!');
$ciws_launcher = CIWS_Floating_Icon::launcher_layout($ciws_floating_settings['layout'] ?? array());
$ciws_selected_floating_templates = $ciws_launcher['floating_template'];
$ciws_selected_floating_position = $ciws_launcher['floating_position'];
$ciws_selected_floating_box_templates = $ciws_floating_settings['layout']['floating_box_template'] ?? 'ciws-box-template-1';
$ciws_button_head = !empty($ciws_floating_settings['layout']['button_heading']) ? $ciws_floating_settings['layout']['button_heading'] : __('Need Help? Chat with us', 'chat-in-website');
$ciws_customize = !empty($ciws_floating_settings['layout']['customize_status']);
$ciws_floating_title_text = (!empty($ciws_floating_settings['layout']['floating_title_text'])) ? $ciws_floating_settings['layout']['floating_title_text'] : __('Choose a team member', 'chat-in-website');
$ciws_floating_sub_title_text = $ciws_floating_settings['layout']['floating_sub_title_text'] ?? '';
$ciws_floating_reply_info_text = $ciws_floating_settings['layout']['floating_reply_info_text'] ?? '';
$ciws_icon_img = (!empty($ciws_floating_settings['layout']['icon_img'])) ? $ciws_floating_settings['layout']['icon_img'] : 'ciws-whatsapp';
?>


<div class="ciws-settings-section ciws-settings-floating" id="ciws-panel-layout" role="tabpanel" aria-labelledby="ciws-tab-layout" data-settings-ref="layout" style="display:none;">


    <div class="ciws-field-wrap">
        <label for="ciws-floating-heading">
            <?php esc_html_e('Button label', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input id="ciws-floating-heading" name="ciws_floating_settings[layout][button_heading]" class="floating-button-heading"
                type="text" value="<?php echo esc_attr($ciws_button_head); ?>" required="required" />
        </div>
    </div>

    <div class="ciws-field-wrap">
        <label for="ciws-floating-template">
            <?php esc_html_e('Launcher style', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <select id="ciws-floating-template" name="ciws_floating_settings[layout][floating_template]"
                class="ciws-floating-template-dropdown ciws-select-option">

                <?php for ($ciws_i = 1; $ciws_i <= 6; $ciws_i++) {
                ?>
                    <option value="ciws-floating-template-<?php echo esc_attr($ciws_i); ?>" <?php selected($ciws_selected_floating_templates, 'ciws-floating-template-' . $ciws_i); ?>>
                        <?php esc_html_e('Template', 'chat-in-website'); ?>
                        <?php echo esc_html($ciws_i); ?>
                    </option>
                <?php } ?>
            </select>

        </div>
    </div>
    <div class="ciws-field-wrap">
        <span class="ciws-field-caption" aria-hidden="true"><?php esc_html_e('Launcher icon', 'chat-in-website'); ?></span>
        <fieldset class="ciws-field ciws-choice-field ciws-icon-options">
            <legend class="screen-reader-text"><?php esc_html_e('Launcher icon', 'chat-in-website'); ?></legend>
        <?php foreach (array('ciws-whatsapp' => __('WhatsApp', 'chat-in-website'), 'chat-1' => __('Chat bubble', 'chat-in-website')) as $ciws_icon => $ciws_label) : ?>
            <label class="ciws-icon-choice">
                <input type="radio" name="ciws_floating_settings[layout][icon_img]" value="<?php echo esc_attr($ciws_icon); ?>"
                    data-preview-src="<?php echo esc_url(CIWS_IMG_DIR . '/' . $ciws_icon . '.svg'); ?>" <?php checked($ciws_icon_img, $ciws_icon); ?>>
                <img src="<?php echo esc_url(CIWS_IMG_DIR . '/' . ('chat-1' === $ciws_icon ? 'chat-1.png' : 'whatsapp.png')); ?>" alt="">
                <?php echo esc_html($ciws_label); ?>
            </label>
        <?php endforeach; ?>
        </fieldset>
    </div>

    <div class="ciws-field-wrap ciws-floating-box-template <?php echo ($ciws_box_status == 'floating') ? '' : esc_attr("ciws-field-hide"); ?>">
        <label for="ciws-box-template">
            <?php esc_html_e('Team picker layout', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <select id="ciws-box-template" name="ciws_floating_settings[layout][floating_box_template]" class="ciws-floating-box-template-dropdown">

                <?php for ($ciws_i = 1; $ciws_i <= 2; $ciws_i++) {
                ?>
                    <option value="ciws-box-template-<?php echo esc_attr($ciws_i); ?>" <?php selected($ciws_selected_floating_box_templates, 'ciws-box-template-' . $ciws_i); ?>>
                        <?php esc_html_e('Template', 'chat-in-website'); ?>
                        <?php echo esc_html($ciws_i); ?>
                    </option>
                <?php } ?>
            </select>

        </div>
    </div>
    <div class="ciws-field-wrap ciws-floating-box-template <?php echo ($ciws_box_status == 'floating') ? '' : esc_attr("ciws-field-hide"); ?>">
        <label for="ciws-team-title">
            <?php esc_html_e('Team picker title', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input id="ciws-team-title" name="ciws_floating_settings[layout][floating_title_text]" type="text" class="ciws-floating-box-title" value="<?php echo esc_attr($ciws_floating_title_text); ?>" required="required" />
        </div>
    </div>
    <div class="ciws-field-wrap ciws-floating-box-template <?php echo ($ciws_box_status == 'floating') ? '' : esc_attr("ciws-field-hide"); ?>">
        <label for="ciws-team-subtitle">
            <?php esc_html_e('Team picker subtitle', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input id="ciws-team-subtitle" name="ciws_floating_settings[layout][floating_sub_title_text]" type="text" class="ciws-floating-box-sub-title" value="<?php echo esc_attr($ciws_floating_sub_title_text); ?>"
                placeholder="<?php esc_attr_e('Select a team member to chat on WhatsApp.', 'chat-in-website'); ?>" />
        </div>
    </div>
    <div class="ciws-field-wrap ciws-floating-box-template <?php echo ($ciws_box_status == 'floating') ? '' : esc_attr("ciws-field-hide"); ?>">
        <label for="ciws-team-reply">
            <?php esc_html_e('Reply information', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input id="ciws-team-reply" name="ciws_floating_settings[layout][floating_reply_info_text]" type="text" class="ciws-floating-box-reply-title" value="<?php echo esc_attr($ciws_floating_reply_info_text); ?>"
                placeholder="<?php esc_attr_e('The team typically replies in a few minutes.', 'chat-in-website'); ?>" />
        </div>
    </div>
    <?php include('greeting-box-field.php'); ?>
    <div class="ciws-field-wrap">
        <label for="ciws-floating-customize">
            <?php esc_html_e('Use custom colors', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input id="ciws-floating-customize" type="checkbox" class="ciws-customize-status" name="ciws_floating_settings[layout][customize_status]" value="1" <?php checked($ciws_customize, '1'); ?> />
            <label for="ciws-floating-customize" aria-hidden="true"></label>
        </div>
    </div>
    <div class="ciws-field-wrap ciws-customize-status-hide <?php echo ($ciws_customize != 1) ? esc_attr("ciws-field-hide") : ''; ?>">
        <label for="ciws-floating-fill">
            <?php esc_html_e('Button background', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ">
            <input id="ciws-floating-fill" type="text" name="ciws_floating_settings[layout][button_fill_color]"
                class="ciws-form-field ciws-colorpicker ciws-floating-button-fill"
                value="<?php echo (!empty($ciws_floating_settings['layout']['button_fill_color'])) ? esc_attr($ciws_floating_settings['layout']['button_fill_color']) : ''; ?>" />

        </div>
    </div>

    <div class="ciws-field-wrap ciws-customize-status-hide <?php echo ($ciws_customize != 1) ? esc_attr("ciws-field-hide") : ''; ?>">
        <label for="ciws-floating-foreground">
            <?php esc_html_e('Button text color', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ">
            <input id="ciws-floating-foreground" type="text" name="ciws_floating_settings[layout][button_title_color]"
                class="ciws-form-field ciws-colorpicker ciws-floating-button-text-color"
                value="<?php echo (!empty($ciws_floating_settings['layout']['button_title_color'])) ? esc_attr($ciws_floating_settings['layout']['button_title_color']) : ''; ?>" />
        </div>
    </div>

    <div class="ciws-field-wrap">
        <label for="ciws-floating-position">
            <?php esc_html_e('Position', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <select id="ciws-floating-position" name="ciws_floating_settings[layout][floating_position]"
                class="ciws-floating-position-dropdown">


                <option value="ciws-floating-right" <?php selected($ciws_selected_floating_position, 'ciws-floating-right'); ?>>
                    <?php esc_html_e('Right', 'chat-in-website'); ?>
                </option>
                <option value="ciws-floating-left" <?php selected($ciws_selected_floating_position, 'ciws-floating-left'); ?>>
                    <?php esc_html_e('Left', 'chat-in-website'); ?>

                </option>

            </select>

        </div>
    </div>

</div>

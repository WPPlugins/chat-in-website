<?php
defined('ABSPATH') or die('No script kiddies please!!');
$ciws_greeting_button_text = !empty($ciws_floating_settings['layout']['greeting_button_text'])
    ? $ciws_floating_settings['layout']['greeting_button_text'] : $ciws_button_head;
?>


<div class="ciws-field-wrap ciws-greeting-box-template ciws-greeting-header <?php echo ($ciws_box_status == 'greeting') ? '' : esc_attr("ciws-field-hide"); ?>">
    <label for="greeting_header_text">
        <?php esc_html_e('Greeting heading', 'chat-in-website'); ?>
    </label>
    <div class="ciws-field ciws-checkbox-toggle">
        <?php
        $ciws_desc = $ciws_floating_settings['layout']['greeting_header_text'] ?? '';
        $ciws_field_name = 'ciws_floating_settings[layout][greeting_header_text]';
        $ciws_content = $ciws_desc;
        $ciws_custom_editor_id = "greeting_header_text";

        $ciws_args = array(
            'media_buttons' => false, // Remove the media button.
            'textarea_name' => $ciws_field_name, // Set the custom name for the field.
            'textarea_rows' => 4, // Number of rows for the textarea.
            'quicktags' => true, // Enable quicktags for the text view.
            'tinymce' => array( // Customize TinyMCE settings.
                'iframe_aria_text' => __('Greeting heading', 'chat-in-website'),
                'toolbar1' => 'bold,italic,underline,strikethrough,bullist,numlist,blockquote,link,alignleft,aligncenter,alignright,fontselect,fontsizeselect',
                'fontsize_formats' => '12px 14px 16px 18px 20px 24px 30px 36px 48px 72px',
            ),
        );

        wp_editor($ciws_content, $ciws_custom_editor_id, $ciws_args);
        ?>


    </div>
</div>
<div class="ciws-field-wrap ciws-greeting-box-template <?php echo ($ciws_box_status == 'greeting') ? '' : esc_attr("ciws-field-hide") ?>">
    <label for="greeting_message_box">
        <?php esc_html_e('Greeting message', 'chat-in-website'); ?>
    </label>
    <div class="ciws-field ciws-checkbox-toggle">
        <?php
        $ciws_desc1 = $ciws_floating_settings['layout']['greeting_message_text'] ?? '';
        $ciws_field_name1 = 'ciws_floating_settings[layout][greeting_message_text]';

        $ciws_custom_editor_id1 = "greeting_message_box";

        $ciws_args1 = array(
            'media_buttons' => false, // This setting removes the media button.
            'textarea_name' => $ciws_field_name1, // Set custom name.
            'textarea_rows' => 4, // Determine the number of rows.
            'quicktags' => true, // Set to true to have the Text view.
            'tinymce' => array( // Customize TinyMCE settings.
                'iframe_aria_text' => __('Greeting message', 'chat-in-website'),
                'toolbar1' => 'bold,italic,underline,strikethrough,bullist,numlist,blockquote,link,alignleft,aligncenter,alignright,fontselect,fontsizeselect',
                'fontsize_formats' => '12px 14px 16px 18px 20px 24px 30px 36px 48px 72px',
            ),
        );

        wp_editor($ciws_desc1, $ciws_custom_editor_id1, $ciws_args1);
        ?>

    </div>
</div>
<div class="ciws-field-wrap ciws-greeting-box-template <?php echo ($ciws_box_status == 'greeting') ? '' : esc_attr("ciws-field-hide"); ?>">
    <label for="ciws-greeting-button">
        <?php esc_html_e('Chat button label', 'chat-in-website'); ?>
    </label>
    <div class="ciws-field ciws-checkbox-toggle">
        <input id="ciws-greeting-button" name="ciws_floating_settings[layout][greeting_button_text]" type="text" class="ciws-floating-box-title greeting-click-btn" value="<?php echo esc_attr($ciws_greeting_button_text); ?>" required="required" />
    </div>
</div>
<div class="ciws-field-wrap ciws-greeting-box-template <?php echo ($ciws_box_status == 'greeting') ? '' : esc_attr("ciws-field-hide"); ?>">
    <label for="greeting_footer_box">
        <?php esc_html_e('Greeting footer', 'chat-in-website'); ?>
    </label>
    <div class="ciws-field ciws-checkbox-toggle">
        <?php
        $ciws_desc2 = $ciws_floating_settings['layout']['greeting_footer_text'] ?? '';
        $ciws_field_name2 = 'ciws_floating_settings[layout][greeting_footer_text]';

        $ciws_custom_editor_id2 = "greeting_footer_box";

        $ciws_args2 = array(
            'media_buttons' => false, // This setting removes the media button.
            'textarea_name' => $ciws_field_name2, // Set custom name.
            'textarea_rows' => 4, // Determine the number of rows.
            'quicktags' => true, // Set to true to have the Text view.
            'tinymce' => array( // Customize TinyMCE settings.
                'iframe_aria_text' => __('Greeting footer', 'chat-in-website'),
                'toolbar1' => 'bold,italic,underline,strikethrough,bullist,numlist,blockquote,link,alignleft,aligncenter,alignright,fontselect,fontsizeselect',
                'fontsize_formats' => '12px 14px 16px 18px 20px 24px 30px 36px 48px 72px',
            ),
        );

        wp_editor($ciws_desc2, $ciws_custom_editor_id2, $ciws_args2);
        ?>

    </div>
</div>

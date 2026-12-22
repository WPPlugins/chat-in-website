<?php
defined('ABSPATH') || exit;
$ciws_destinations = $ciws_main_settings['url'] ?? array();
$ciws_devices = array(
    'desktop' => array(__('Desktop destination', 'chat-in-website'), 'web', 'web'),
    'mobile' => array(__('Mobile destination', 'chat-in-website'), 'protocol', 'api'),
);
?>
<div class="ciws-settings-section" id="ciws-panel-url" role="tabpanel" aria-labelledby="ciws-tab-url" data-settings-ref="url" <?php if ('url' !== ($ciws_current_tab ?? 'url')) echo 'style="display:none;"'; ?>>
    <div class="ciws-field-wrap">
        <label for="ciws-new-tab"><?php esc_html_e('Open in a new tab', 'chat-in-website'); ?></label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input type="checkbox" id="ciws-new-tab" name="ciws_main_settings[url][open_in_new_tab]" value="1" <?php checked(!empty($ciws_destinations['open_in_new_tab'])); ?>>
            <label for="ciws-new-tab" aria-hidden="true"></label>
        </div>
    </div>
    <?php foreach ($ciws_devices as $ciws_device => list($ciws_label, $ciws_web_value, $ciws_default)) :
        $ciws_key = 'url_for_' . $ciws_device;
        $ciws_value = ($ciws_destinations[$ciws_key] ?? $ciws_default) === 'api' ? 'api' : $ciws_web_value;
        ?>
        <div class="ciws-field-wrap">
            <span class="ciws-field-caption" aria-hidden="true"><?php echo esc_html($ciws_label); ?></span>
            <fieldset class="ciws-field ciws-choice-field">
                <legend class="screen-reader-text"><?php echo esc_html($ciws_label); ?></legend>
                <label><input type="radio" name="ciws_main_settings[url][<?php echo esc_attr($ciws_key); ?>]" value="<?php echo esc_attr($ciws_web_value); ?>" <?php checked($ciws_value, $ciws_web_value); ?>> <?php esc_html_e('WhatsApp Web', 'chat-in-website'); ?></label>
                <label><input type="radio" name="ciws_main_settings[url][<?php echo esc_attr($ciws_key); ?>]" value="api" <?php checked($ciws_value, 'api'); ?>> <?php esc_html_e('Open WhatsApp', 'chat-in-website'); ?></label>
            </fieldset>
        </div>
    <?php endforeach; ?>
    <p class="ciws-form-note"><?php esc_html_e('Open WhatsApp can hand off to the installed app, depending on the browser and device.', 'chat-in-website'); ?></p>
</div>

<?php
defined('ABSPATH') || exit;
$ciws_display_rules = array(
    'home_page' => __('Hide on the homepage', 'chat-in-website'),
    'archive_page' => __('Hide on archive pages', 'chat-in-website'),
    'desktop' => __('Hide on desktop', 'chat-in-website'),
    'mobile' => __('Hide on mobile', 'chat-in-website'),
);
?>
<div class="ciws-settings-section" id="ciws-panel-display" role="tabpanel" aria-labelledby="ciws-tab-display" data-settings-ref="display" <?php if ('display' !== ($ciws_current_tab ?? 'url')) echo 'style="display:none;"'; ?>>
    <p class="ciws-panel-intro"><?php esc_html_e('These rules control the floating button. Embedded buttons keep their own placement.', 'chat-in-website'); ?></p>
    <?php foreach ($ciws_display_rules as $ciws_key => $ciws_label) : ?>
        <div class="ciws-field-wrap">
            <label for="ciws-display-<?php echo esc_attr($ciws_key); ?>"><?php echo esc_html($ciws_label); ?></label>
            <div class="ciws-field ciws-checkbox-toggle">
                <input type="checkbox" id="ciws-display-<?php echo esc_attr($ciws_key); ?>"
                    name="ciws_main_settings[display][<?php echo esc_attr($ciws_key); ?>]" value="1"
                    <?php checked(!empty($ciws_main_settings['display'][$ciws_key])); ?>>
                <label for="ciws-display-<?php echo esc_attr($ciws_key); ?>" aria-hidden="true"></label>
            </div>
        </div>
    <?php endforeach; ?>
</div>

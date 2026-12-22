<?php
defined('ABSPATH') or die('No script kiddies please!!');
$ciws_desktop = (!empty($ciws_floating_settings['display']['desktop'])) ? $ciws_floating_settings['display']['desktop'] : 0;
$ciws_mobile = (!empty($ciws_floating_settings['display']['mobile'])) ? $ciws_floating_settings['display']['mobile'] : 0;
?>
<div class="ciws-settings-section" data-settings-ref="display" style="display:none;">
    <div class="ciws-field-wrap">
        <label>
            <?php esc_html_e('Hide in Desktop', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input type="checkbox" class="ciws-customize-status" name="ciws_floating_settings[display][desktop]" value="1" <?php checked($ciws_desktop, '1'); ?>/>
            <label></label>
        </div>
    </div>

    <div class="ciws-field-wrap">
        <label>
            <?php esc_html_e('Hide in Mobile', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input type="checkbox" class="ciws-customize-status" name="ciws_floating_settings[display][mobile]" value="1" <?php checked($ciws_mobile, '1'); ?>/>
            <label></label>
        </div>
    </div>

</div>
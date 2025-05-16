<?php
defined('ABSPATH') or die('No script kiddies please!!');

$ciws_main_settings = get_option('ciws_main_settings');

$selected_floating_templates = (!empty($ciws_floating_settings['layout']['floating_template'])) ? esc_attr($ciws_floating_settings['layout']['floating_template']) : 'ciws-floating-template-1';
$button_head = (!empty($ciws_floating_settings['layout']['button_heading'])) ? esc_attr($ciws_floating_settings['layout']['button_heading']) : 'Need Help? Chat with us';
$floaing_position = (!empty($ciws_floating_settings['layout']['floating_position'])) ? esc_attr($ciws_floating_settings['layout']['floating_position']) : 'ciws-floating-right';

$floating_button_fill_color = (!empty($ciws_floating_settings['layout']['button_fill_color'])) ? esc_attr($ciws_floating_settings['layout']['button_fill_color']) : '';
$floating_button_title_color = (!empty($ciws_floating_settings['layout']['button_title_color'])) ? esc_attr($ciws_floating_settings['layout']['button_title_color']) : 'ciws-floating-right';

$hide_desktop = (!empty($ciws_floating_settings['display']['desktop'])) ? esc_attr('ciws-desktop-hide') : '';
$hide_mobile = (!empty($ciws_floating_settings['display']['mobile'])) ? esc_attr('ciws-mob-hide') : '';
$url_open_tab = (!empty($ciws_main_settings['url']['open_in_new_tab'])) ? 1 : 0;
$url_for_desktop = (!empty($ciws_main_settings['url']['url_for_desktop'])) ? $ciws_main_settings['url']['url_for_desktop'] : 'web';
$url_for_mobile = (!empty($ciws_main_settings['url']['url_for_mobile'])) ? $ciws_main_settings['url']['url_for_mobile'] : 'web';
$default_text = (!empty($account_details['account']['default_msg'])) ? $account_details['account']['default_msg'] : '';
$account_number = !empty($account_details['account']['account_number']) ? $account_details['account']['account_number'] : '';


$wh_url = '';

if ($url_for_desktop == 'web') {
    // WhatsApp Web/Desktop URL
    $wh_url = "https://web.whatsapp.com/send?phone=
        ";
    if (!empty($default_text)) {
        $wh_url .= $account_number . "?text=" . $default_text;
    }
} elseif ($url_for_desktop == 'api' && !empty($account_number)) {
    // WhatsApp Moble URL
    $wh_url = "https://api.whatsapp.com/send?phone=" . $account_number;
    if (!empty($default_text)) {
        $wh_url .= "&text=" . $default_text;
    }
    $wh_url .= "&type=phone_number&app_absent=0";
}

$mob_wh_url = '';
if ($url_for_mobile == 'protocol') {
    // WhatsApp Web/Desktop URL
    $mob_wh_url = "https://web.whatsapp.com/send?phone=
    ";
    if (!empty($default_text)) {
        $mob_wh_url .= $account_number . "?text=" . $default_text;
    }
} elseif ($url_for_mobile == 'api' && !empty($account_number)) {
    // WhatsApp Moble URL
    $mob_wh_url = "https://api.whatsapp.com/send?phone=" . $account_number;
    if (!empty($default_text)) {
        $mob_wh_url .= "&text=" . $default_text;
    }
    $mob_wh_url .= "&type=phone_number&app_absent=0";
}

?>
<div
    class="ciws-floating-button-wrapper <?php echo esc_attr($floaing_position); ?> <?php echo esc_attr($selected_floating_templates); ?> <?php echo esc_attr($hide_desktop); ?> <?php echo esc_attr($hide_mobile); ?>">
    <div class="ciws-floating-button">
        <a href="<?php echo esc_attr($wh_url); ?>" target="<?php echo esc_attr(($url_open_tab == 1) ? '_blank' : ''); ?>"
            class="ciws-floating-btn-content-wrap ciws-floating-computer-url">
            <div class="ciws-floating-icon-wrap">
                <img src="<?php echo esc_url(CIWS_IMG_DIR . '/ciws-whatsapp.svg'); ?>" alt="">
            </div>
            <div class="ciws-floating-btn-info-wrap">
                <div class="ciws-floating-btn-title"><?php echo esc_html($button_head); ?> </div>
            </div>
        </a>
        <a href="<?php echo esc_attr($mob_wh_url); ?>" target="<?php echo esc_attr(($url_open_tab == 1) ? '_blank' : ''); ?>"
            class="ciws-floating-btn-content-wrap ciws-floating-mobile-url">
            <div class="ciws-floating-icon-wrap">
                <img src="<?php echo esc_url(CIWS_IMG_DIR . '/ciws-whatsapp.svg'); ?>" alt="">
            </div>
            <div class="ciws-floating-btn-info-wrap">
                <div class="ciws-floating-btn-title"><?php echo esc_html($button_head); ?> </div>
            </div>
        </a>
    </div>
</div>
<?php
if (!empty($floating_button_fill_color)) {
    wp_enqueue_style('ciws-frontend-custom', CIWS_CSS_DIR . '/ciws-customize.css', array(), CIWS_VERSION);
}
include(CIWS_PATH . '/includes/cores/ciws-customize.php');
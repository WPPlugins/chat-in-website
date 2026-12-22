<?php
defined('ABSPATH') || exit;

$ciws_button = $ciws_contact['shortcode'];
$ciws_template = $ciws_button['shortcode_template'] ?? 'ciws-template-1';
$ciws_label = !empty($ciws_button['button_heading']) ? $ciws_button['button_heading'] : __('Need Help? Chat with us', 'chat-in-website');
$ciws_new_tab = !$ciws_preview && !empty($ciws_settings['url']['open_in_new_tab']);
$ciws_customize = !empty($ciws_button['shortcode_customize_status']);
list($ciws_fill, $ciws_color, $ciws_light) = CIWS_Library::button_colors($ciws_customize ? $ciws_button : array());
$ciws_wrapper_classes = trim($ciws_template . ($ciws_light ? ' ciws-light-fill' : '') . ' ' . ($ciws_product_class ?? ''));
?>
<div class="ciws-button-wrapper <?php echo esc_attr($ciws_wrapper_classes); ?>" <?php if ($ciws_preview) : ?>data-default-label="<?php esc_attr_e('Need Help? Chat with us', 'chat-in-website'); ?>"<?php endif; ?>>
    <?php if ($ciws_preview || !$ciws_online) : ?>
        <span class="ciws-unavailable" <?php if ($ciws_online) : ?>hidden<?php endif; ?>><?php echo esc_html($ciws_contact['name']); ?> <span>— <?php esc_html_e('Currently offline. Please try again later.', 'chat-in-website'); ?></span></span>
    <?php endif; ?>
    <?php if ($ciws_preview || $ciws_online) : ?>
        <div class="ciws-button" <?php if (!$ciws_online) : ?>hidden<?php endif; ?> <?php if ($ciws_fill) : ?>style="background-color:<?php echo esc_attr($ciws_fill); ?>"<?php endif; ?>>
            <?php foreach ($ciws_preview ? array('preview' => '') : $ciws_contact['links'] as $ciws_device => $ciws_url) : ?>
                <?php if ($ciws_preview) : ?>
                    <div class="ciws-btn-content-wrap ciws-inline-preview" <?php if ($ciws_color) : ?>style="color:<?php echo esc_attr($ciws_color); ?>"<?php endif; ?>>
                <?php else : ?>
                <a href="<?php echo esc_attr($ciws_url); ?>" <?php if ($ciws_new_tab) : ?>target="_blank" rel="noopener"<?php endif; ?>
                   class="ciws-btn-content-wrap <?php echo 'desktop' === $ciws_device ? 'ciws-computer-url' : 'ciws-mobile-url'; ?>"
                   <?php if ($ciws_color) : ?>style="color:<?php echo esc_attr($ciws_color); ?>"<?php endif; ?>>
                    <?php endif; ?>
                    <div class="ciws-icon-wrap">
                        <img src="<?php echo esc_url(CIWS_IMG_DIR . '/ciws-whatsapp.svg'); ?>" alt="">
                    </div>
                    <div class="ciws-btn-info-wrap">
                        <div class="ciws-btn-info">
                            <div class="ciws-account-name"><?php echo esc_html($ciws_contact['name']); ?></div>
                            <div class="ciws-status"></div>
                        </div>
                        <div class="ciws-btn-title"><?php echo esc_html($ciws_label); ?></div>
                    </div>
                <?php if ($ciws_preview) : ?></div><?php else : ?></a><?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

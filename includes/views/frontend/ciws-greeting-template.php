<?php
defined('ABSPATH') || exit;
$ciws_has_profile = !empty($contact['account']['profile_photo']);
$ciws_profile = $ciws_has_profile ? $contact['account']['profile_photo'] : CIWS_IMG_DIR . '/ciws-whatsapp.svg';
$ciws_label = !empty($layout['greeting_button_text']) ? $layout['greeting_button_text'] : $heading;
// Empty editors can contain a blank paragraph. Keep image-only greetings intact.
$ciws_editor_content = static function ($value) {
    if (!is_string($value)) {
        return '';
    }
    $text = str_ireplace(array('&nbsp;', '&#160;', "\xc2\xa0"), ' ', wp_strip_all_tags($value));
    return '' !== trim($text) || false !== stripos($value, '<img') ? $value : '';
};
$ciws_greeting_header = $ciws_editor_content($layout['greeting_header_text'] ?? '');
$ciws_greeting_message = $ciws_editor_content($layout['greeting_message_text'] ?? '');
$ciws_greeting_footer = $ciws_editor_content($layout['greeting_footer_text'] ?? '');
$ciws_greeting_tags = wp_kses_allowed_html('post');
if (!empty($preview)) {
    unset($ciws_greeting_tags['a']);
}
?>
<div class="ciws-greeting-box-wrap" id="<?php echo esc_attr($ciws_panel_id); ?>" hidden
     role="region" aria-label="<?php echo esc_attr($heading); ?>">
    <div class="ciws-greeting-template-check ciws-customize-specific">
        <div class="ciws-greeting-header-wrap" style="<?php echo esc_attr($background); ?>">
            <div class="ciws-greeting-header-img-wrap<?php echo $ciws_has_profile ? '' : ' ciws-avatar-default'; ?>">
                <div class="ciws-greeting-heading-img">
                    <img class="ciws-box-header-logo-white" src="<?php echo esc_url($ciws_profile); ?>" alt="">
                </div>
            </div>
            <div class="ciws-greeting-heading-desc">
                <div class="ciws-greeting-heading" style="<?php echo esc_attr($foreground); ?>">
                    <?php echo '' === $ciws_greeting_header ? esc_html__('Start a conversation', 'chat-in-website') : wp_kses(wpautop($ciws_greeting_header), $ciws_greeting_tags); ?>
                </div>
            </div>
            <button type="button" class="ciws-close-btn ciws-gretting-close" aria-label="<?php echo esc_attr__('Close chat panel', 'chat-in-website'); ?>">
                <img src="<?php echo esc_url(CIWS_IMG_DIR . '/ciws-close.svg'); ?>" class="ciws-close-svg" alt="">
            </button>
        </div>
        <div class="ciws-greeting-body">
        <?php if ('' !== $ciws_greeting_message) : ?>
            <div class="ciws-body-form-wrap">
                <div class="ciws-greeting-main-body-wrap">
                    <div class="ciws-greeting-main-content">
                        <div class="ciws-greeting-main-content-txt">
                            <?php echo wp_kses(wpautop($ciws_greeting_message), $ciws_greeting_tags); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="ciws-greeting-cta-wrap">
            <div class="ciws-greeting-cta-btn">
                <div class="ciws-button-wrapper">
                    <div class="ciws-button" style="<?php echo esc_attr($background); ?>">
                        <?php foreach (!empty($preview) ? array('preview' => '') : $contact['links'] as $ciws_device => $ciws_url) : ?>
                            <?php if (!empty($preview)) : ?>
                                <div class="ciws-btn-content-wrap ciws-inline-preview">
                            <?php else : ?>
                                <a href="<?php echo esc_attr($ciws_url); ?>" <?php if ($new_tab) : ?>target="_blank" rel="noopener"<?php endif; ?>
                               class="ciws-btn-content-wrap <?php echo 'desktop' === $ciws_device ? 'ciws-computer-url' : 'ciws-mobile-url'; ?>">
                            <?php endif; ?>
                                <div class="ciws-icon-wrap">
                                    <img decoding="async" src="<?php echo esc_url($icon_url); ?>" alt="">
                                </div>
                                <div class="ciws-btn-info-wrap">
                                    <div class="ciws-btn-title" style="<?php echo esc_attr($foreground); ?>"><?php echo esc_html($ciws_label); ?></div>
                                </div>
                            <?php if (!empty($preview)) : ?></div><?php else : ?></a><?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if ('' !== $ciws_greeting_footer) : ?>
            <div class="ciws-greeting-footer-wrap">
                <?php echo wp_kses(wpautop($ciws_greeting_footer), $ciws_greeting_tags); ?>
            </div>
        <?php endif; ?>
        </div>
    </div>
</div>

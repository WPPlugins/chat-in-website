<?php
defined('ABSPATH') || exit;

$ciws_example = CIWS_WooCommerce::preview_product();
// Plain text only. Do not run product shortcodes, blocks or cart hooks inside the settings form.
$ciws_excerpt = static function ($content, $words) {
    return wp_trim_words(wp_strip_all_tags(strip_shortcodes($content), true), $words);
};
$ciws_intro = $ciws_example ? $ciws_excerpt($ciws_example->get_short_description(), 20) : __('A sample product for testing button placement.', 'chat-in-website');
$ciws_description = $ciws_example ? $ciws_excerpt($ciws_example->get_description(), 30) : '';
$ciws_price = $ciws_example ? $ciws_example->get_price_html() : wc_price(25);
?>
<section class="ciws-preview-card ciws-woo-preview" aria-labelledby="ciws-woo-preview-title">
    <div class="ciws-preview-heading">
        <h2 id="ciws-woo-preview-title"><?php esc_html_e('Live preview', 'chat-in-website'); ?></h2>
        <span id="ciws-woo-preview-status" role="status" aria-atomic="true"
            data-off="<?php esc_attr_e('Button turned off', 'chat-in-website'); ?>"
            data-empty="<?php esc_attr_e('Select an account', 'chat-in-website'); ?>"
            data-invalid="<?php esc_attr_e('Check the account number', 'chat-in-website'); ?>"></span>
    </div>
    <div class="ciws-woo-page">
        <div class="ciws-woo-summary">
            <?php if ($ciws_example && $ciws_example->get_image_id()) : ?>
                <?php echo wp_kses_post($ciws_example->get_image('woocommerce_single', array('class' => 'ciws-woo-photo', 'alt' => '', 'sizes' => '(max-width: 600px) 100vw, 280px'))); ?>
            <?php else : ?>
                <span class="ciws-woo-photo dashicons dashicons-format-image" aria-hidden="true"></span>
            <?php endif; ?>
            <div class="ciws-woo-info">
                <div data-ciws-slot="ciws-before-title"></div>
                <h3><?php echo esc_html($ciws_example ? $ciws_example->get_name() : __('Sample product', 'chat-in-website')); ?></h3>
                <div data-ciws-slot="ciws-after-title"></div>
                <div class="ciws-woo-price">
                    <?php echo wp_kses($ciws_price, array('span' => array('class' => true, 'aria-hidden' => true), 'bdi' => array(), 'del' => array('aria-hidden' => true), 'ins' => array('aria-hidden' => true), 'small' => array())); ?>
                </div>
                <?php if ($ciws_intro) : ?><p><?php echo esc_html($ciws_intro); ?></p><?php endif; ?>
                <div data-ciws-slot="ciws-before-cart"></div>
                <div class="ciws-woo-cart">
                    <span aria-hidden="true">1</span>
                    <strong><?php esc_html_e('Add to cart', 'chat-in-website'); ?></strong>
                </div>
                <div data-ciws-slot="ciws-after-cart"></div>
            </div>
        </div>
        <div class="ciws-woo-tabs">
            <strong><?php esc_html_e('Description', 'chat-in-website'); ?></strong>
            <span><?php esc_html_e('Reviews', 'chat-in-website'); ?></span>
        </div>
        <?php if ($ciws_description) : ?><p><?php echo esc_html($ciws_description); ?></p><?php endif; ?>
        <div data-ciws-slot="ciws-after-description"></div>
    </div>
    <div id="ciws-woo-inquiry" hidden>
        <?php
        $ciws_contact = array('name' => '', 'shortcode' => array());
        $ciws_preview = true;
        $ciws_online = true;
        require CIWS_PATH . '/includes/views/frontend/ciws-inline-button.php';
        ?>
    </div>
</section>

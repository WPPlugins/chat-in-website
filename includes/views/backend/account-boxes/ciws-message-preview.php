<?php defined('ABSPATH') || exit; ?>
<section class="ciws-preview">
    <h2><?php esc_html_e('Message preview', 'chat-in-website'); ?></h2>
    <div class="ciws-conversation">
        <div class="ciws-recipient">
            <span class="dashicons dashicons-whatsapp" aria-hidden="true"></span>
            <div>
                <strong id="ciws-preview-name"><?php echo $id ? esc_html($row->account_name) : esc_html__('Your team', 'chat-in-website'); ?></strong>
                <span id="ciws-preview-phone" dir="ltr"><?php echo isset($number) ? esc_html('+' . $number) : ''; ?></span>
            </div>
        </div>
        <div class="ciws-thread"><p id="ciws-bubble" data-empty="<?php esc_attr_e('Visitors can write their own message.', 'chat-in-website'); ?>" dir="auto"><?php echo esc_html(isset($draft) && '' !== $draft ? $draft : __('Visitors can write their own message.', 'chat-in-website')); ?></p></div>
    </div>
    <?php if (!empty($contact['links'])) : ?>
        <?php if ($sample && preg_match('/\{(?:title|url)\}/', $contact['account']['default_msg'] ?? '')) : ?>
            <p><?php esc_html_e('Example page', 'chat-in-website'); ?> — <a href="<?php echo esc_url(get_permalink($sample)); ?>" target="_blank" rel="noopener"><?php echo esc_html(get_the_title($sample)); ?></a></p>
        <?php endif; ?>
        <h3><?php esc_html_e('Check the destination', 'chat-in-website'); ?></h3>
        <div class="ciws-tests">
            <?php foreach ($links as $ciws_device => $ciws_link) : ?>
                <a href="<?php echo esc_attr($ciws_link); ?>" target="_blank" rel="noopener noreferrer">
                    <?php echo 'desktop' === $ciws_device ? esc_html__('Desktop', 'chat-in-website') : esc_html__('Mobile', 'chat-in-website'); ?>
                    <small><?php echo esc_html(wp_parse_url($ciws_link, PHP_URL_HOST)); ?></small>
                </a>
            <?php endforeach; ?>
        </div>
        <p><?php esc_html_e('Each test opens a draft in WhatsApp. Check the number and message before sending.', 'chat-in-website'); ?></p>
    <?php elseif ($id) : ?>
        <p><?php esc_html_e('Test links will appear when this account has a valid number and is available.', 'chat-in-website'); ?></p>
    <?php else : ?>
        <p><?php esc_html_e('After saving, you can test desktop and mobile links before publishing.', 'chat-in-website'); ?></p>
    <?php endif; ?>
</section>

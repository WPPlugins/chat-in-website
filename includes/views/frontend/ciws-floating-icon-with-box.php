<?php
defined('ABSPATH') || exit;
?>
<div class="ciws-floating-box-wrap" id="<?php echo esc_attr($ciws_panel_id); ?>" hidden
     role="region" aria-label="<?php echo esc_attr($heading); ?>">
    <div class="ciws-floating-template-check <?php echo esc_attr($layout['floating_box_template'] ?? 'ciws-box-template-1'); ?>">
        <div class="ciws-box-header-wrap" style="<?php echo esc_attr($background); ?>">
            <div class="ciws-header-img-wrap">
                <div class="ciws-heading-img">
                    <img src="<?php echo esc_url($icon_url); ?>" width="36" height="36" alt="">
                </div>
            </div>
            <div class="ciws-heading-desc">
                <div class="ciws-box-heading">
                    <p class="ciws-floating-box-text" style="<?php echo esc_attr($foreground); ?>"><?php echo esc_html(!empty($layout['floating_title_text']) ? $layout['floating_title_text'] : __('Choose a team member', 'chat-in-website')); ?></p>
                </div>
                <?php if ('' !== ($layout['floating_sub_title_text'] ?? '')) : ?>
                    <div class="ciws-box-sub-heading">
                        <p class="ciws-floating-box-sub-text" style="<?php echo esc_attr($foreground); ?>"><?php echo esc_html($layout['floating_sub_title_text']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <button type="button" class="ciws-close-btn" aria-label="<?php echo esc_attr__('Close chat panel', 'chat-in-website'); ?>">
                <img src="<?php echo esc_url(CIWS_IMG_DIR . '/ciws-close.svg'); ?>" class="ciws-close-svg" alt="">
            </button>
        </div>
        <div class="ciws-box-body-wrap">
            <?php if (!empty($layout['floating_reply_info_text'])) : ?>
                <div class="ciws-reply-txt"><span><?php echo esc_html($layout['floating_reply_info_text']); ?></span></div>
            <?php endif; ?>
            <?php foreach ($contacts as $ciws_member) :
                $ciws_account = $ciws_member['account'];
                $ciws_has_photo = !empty($ciws_account['profile_photo']);
                $ciws_photo = $ciws_has_photo ? $ciws_account['profile_photo'] : CIWS_IMG_DIR . '/ciws-whatsapp.svg';
                $ciws_online = !empty($ciws_member['links']);
                $ciws_status = $ciws_online ? ($ciws_account['online_text'] ?? __('Online', 'chat-in-website'))
                    : ($ciws_account['ofline_text'] ?? __('Currently offline. Please try again later.', 'chat-in-website'));
                ?>
                <div class="ciws-contact-list-wrap<?php echo $ciws_online ? ' ciws-contact-available' : ' ciws-contact-unavailable'; ?>">
                    <?php foreach (!empty($preview) ? array('preview' => '') : ($ciws_member['links'] ?: array('offline' => '')) as $ciws_device => $ciws_url) : ?>
                        <?php if ($ciws_online && empty($preview)) : ?>
                            <a href="<?php echo esc_attr($ciws_url); ?>" class="ciws-box-<?php echo esc_attr($ciws_device); ?>"
                               <?php if ($new_tab) : ?>target="_blank" rel="noopener"<?php endif; ?>>
                        <?php endif; ?>
                        <div class="ciws-contact-list">
                            <div class="ciws-contact-img<?php echo $ciws_has_photo ? '' : ' ciws-avatar-default'; ?>">
                                <img src="<?php echo esc_url($ciws_photo); ?>" alt="" class="ciws-img-avt">
                                <div class="ciws-online-status <?php echo $ciws_online ? 'ciws-online' : 'ciws-offline'; ?>"></div>
                            </div>
                            <div class="ciws-contact-discription">
                                <div class="ciws-contact-name"><?php echo esc_html($ciws_member['name']); ?></div>
                                <div class="ciws-contact-deg"><?php echo esc_html($ciws_account['title'] ?? ''); ?></div>
                                <div class="ciws-online-desc"><?php echo esc_html($ciws_status); ?></div>
                            </div>
                            <?php if ($ciws_online) : ?><span class="ciws-contact-arrow" aria-hidden="true"></span><?php endif; ?>
                        </div>
                        <?php if ($ciws_online && empty($preview)) : ?></a><?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

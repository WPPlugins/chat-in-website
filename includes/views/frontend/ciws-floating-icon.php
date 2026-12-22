<?php
defined('ABSPATH') || exit;
$ciws_panel = in_array($mode, array('floating', 'greeting'), true);
if ($ciws_panel) {
    $ciws_panel_id = wp_unique_id('ciws-chat-panel-');
}
?>
<div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
    <div class="ciws-floating-button">
        <?php
        // A native disclosure button works with Enter and Space. Direct links stay links.
        $ciws_actions = $ciws_panel || !empty($preview) ? array('panel' => '') : $contact['links'];
        foreach ($ciws_actions as $ciws_device => $ciws_url) :
            if ($ciws_panel) :
                ?>
                <button type="button" class="ciws-floating-btn-content-wrap ciws-floating-box"
                        aria-expanded="false" aria-controls="<?php echo esc_attr($ciws_panel_id); ?>"
                        aria-label="<?php echo esc_attr($heading); ?>">
            <?php elseif (!empty($preview)) : ?>
                <span class="ciws-floating-btn-content-wrap">
            <?php else :
                $ciws_action_class = 'desktop' === $ciws_device ? 'ciws-floating-computer-url' : 'ciws-floating-mobile-url';
                ?>
                <a class="ciws-floating-btn-content-wrap <?php echo esc_attr($ciws_action_class); ?>"
                   aria-label="<?php echo esc_attr($heading); ?>" href="<?php echo esc_attr($ciws_url); ?>"
                   <?php if ($new_tab) : ?>target="_blank" rel="noopener"<?php endif; ?>>
            <?php endif; ?>
                <span class="ciws-floating-icon-wrap ciws-floating-icon-attr ciws-btn-fill-color" style="<?php echo esc_attr($background); ?>">
                    <img src="<?php echo esc_url($icon_url); ?>" alt="">
                </span>
                <span class="ciws-floating-btn-info-wrap ciws-floating-bg-attr ciws-btn-fill-color" style="<?php echo esc_attr($background); ?>">
                    <span class="ciws-floating-btn-title ciws-floating-btn-info-attr" style="<?php echo esc_attr($foreground); ?>">
                        <?php echo esc_html($heading); ?>
                    </span>
                </span>
            <?php if ($ciws_panel) : ?></button><?php elseif (!empty($preview)) : ?></span><?php else : ?></a><?php endif; ?>
        <?php endforeach; ?>
        <?php
        if ('floating' === $mode) {
            include CIWS_PATH . '/includes/views/frontend/ciws-floating-icon-with-box.php';
        } elseif ('greeting' === $mode) {
            include CIWS_PATH . '/includes/views/frontend/ciws-greeting-template.php';
        }
        ?>
    </div>
</div>

<?php defined('ABSPATH') || exit; ?>
<div class="nav-tab-wrapper ciws-tabs" role="tablist" aria-label="<?php echo esc_attr($ciws_page_title); ?>">
    <?php $ciws_first = $ciws_current_tab ?? key($ciws_tabs); ?>
    <?php foreach ($ciws_tabs as $ciws_key => $ciws_label) :
        $ciws_active = $ciws_first === $ciws_key;
        ?>
        <button type="button" role="tab" id="ciws-tab-<?php echo esc_attr($ciws_key); ?>"
            class="nav-tab ciws-tab-trigger<?php echo $ciws_active ? ' nav-tab-active' : ''; ?>"
            aria-selected="<?php echo $ciws_active ? 'true' : 'false'; ?>" tabindex="<?php echo $ciws_active ? '0' : '-1'; ?>"
            aria-controls="ciws-panel-<?php echo esc_attr($ciws_key); ?>" data-settings-ref="<?php echo esc_attr($ciws_key); ?>">
            <?php echo esc_html($ciws_label); ?>
        </button>
    <?php endforeach; ?>
</div>

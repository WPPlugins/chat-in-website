<?php defined('ABSPATH') or die('No script kiddies please!!'); ?>
<h2 class="nav-tab-wrapper wp-clearfix">
    <?php
    $ciws_tabs = array(

        'select-account' => array('label' => __('Select Accounts', 'chat-in-website'), 'icon' => 'dashicons dashicons-admin-users'),
        'layout' => array('label' => __('Layout Settings', 'chat-in-website'), 'icon' => 'dashicons dashicons-layout'),
        'display' => array('label' => __('Display Settings', 'chat-in-website'), 'icon' => 'dashicons dashicons-welcome-view-site'),

    );


    $ciws_tab_counter = 0;
    foreach ($ciws_tabs as $ciws_tab => $ciws_tab_detail) {
        $ciws_tab_counter++;
    ?>
    <a href="javascript:void(0);"
        class="nav-tab <?php echo ($ciws_tab_counter == 1) ? 'nav-tab-active' : ''; ?> ciws-tab-trigger"
        data-settings-ref="<?php echo esc_attr($ciws_tab); ?>"><span
            class="<?php echo esc_attr($ciws_tab_detail['icon']); ?>"></span>
        <?php echo esc_attr($ciws_tab_detail['label']); ?>
    </a>

    <?php
    }
    ?>

</h2>
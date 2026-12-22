<?php
defined('ABSPATH') or die('No script kiddies please!!');
$ciws_selected_account = (!empty($ciws_floating_settings['select_account']['ciws_floating_account_id'])) ? $ciws_floating_settings['select_account']['ciws_floating_account_id'] : '';
$ciws_selected_accounts = (!empty($ciws_floating_settings['select_account']['ciws_floating_account_ids'])) ? $ciws_floating_settings['select_account']['ciws_floating_account_ids'] : '';
$ciws_box_status = (!empty($ciws_floating_settings['layout']['box_status'])) ? $ciws_floating_settings['layout']['box_status'] : 'none';

?>
<div class="ciws-settings-section" id="ciws-panel-select-account" role="tabpanel" aria-labelledby="ciws-tab-select-account" data-settings-ref="select-account">
    <div class="ciws-field-wrap">
        <label for="ciws-box-type">
            <?php esc_html_e('Button behavior', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field">
            <select id="ciws-box-type" name="ciws_floating_settings[layout][box_status]" class="ciws-radio-toggle">
                <option value="none" <?php selected($ciws_box_status, 'none'); ?>>
                    <?php esc_html_e('Direct WhatsApp link', 'chat-in-website'); ?>
                </option>
                <option value="floating" <?php selected($ciws_box_status, 'floating'); ?>>
                    <?php esc_html_e('Team picker', 'chat-in-website'); ?>
                </option>
                <option value="greeting" <?php selected($ciws_box_status, 'greeting'); ?>>
                    <?php esc_html_e('Greeting', 'chat-in-website'); ?>
                </option>

            </select>
        </div>

    </div>

    <div
        class="ciws-field-wrap ciws-single-account <?php echo ($ciws_box_status == 'none' || $ciws_box_status == 'greeting') ? '' : esc_attr("ciws-field-hide"); ?>">
        <label for="ciws-single-account">
            <?php esc_html_e('WhatsApp account', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <select id="ciws-single-account" name="ciws_floating_settings[select_account][ciws_floating_account_id]"
                class="ciws-template-dropdown">

                <?php
                $ciws_account_rows = CIWS_Library::accounts()->names();
                if (!empty($ciws_account_rows)) {
                    foreach ($ciws_account_rows as $ciws_account_row) {
                ?>
                        <option value="<?php echo esc_attr($ciws_account_row->account_id); ?>"
                            <?php selected($ciws_selected_account, $ciws_account_row->account_id); ?>>
                            <?php echo esc_html($ciws_account_row->account_name); ?>
                        </option>
                    <?php }
                } else { ?>

                    <option value="">
                        <?php esc_html_e('No accounts added yet', 'chat-in-website'); ?>
                    </option>
                <?php } ?>
            </select>

        </div>
    </div>
    <div
        class="ciws-field-wrap ciws-mulitple-account <?php echo ($ciws_box_status == 'floating') ? '' : esc_attr("ciws-field-hide"); ?>">
        <label for="ciws-account-search">
            <?php esc_html_e('Find a team account', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field">
            <input type="search" id="ciws-account-search" placeholder="<?php esc_attr_e('Search by account name', 'chat-in-website'); ?>"
                aria-describedby="ciws-team-search-help" aria-controls="ciws-account-dropdown" autocomplete="off"
                data-nonce="<?php echo esc_attr(wp_create_nonce('ciws_account_search')); ?>">
            <p class="description" id="ciws-team-search-help"><?php esc_html_e('Enter at least three characters to find an account.', 'chat-in-website'); ?></p>
            <div id="ciws-account-dropdown" class="ciws-dropdown-list"></div>
            <p id="ciws-search-status" role="status" class="description"></p>
            <p id="ciws-team-order-help" class="description" hidden><?php esc_html_e('Drag accounts or use the move buttons to change their display order.', 'chat-in-website'); ?></p>
            <?php
            $ciws_selected_row = static function ($ciws_id, $name) {
                ?>
                <li class="ciws-selected-account-item" data-id="<?php echo esc_attr($ciws_id); ?>">
                    <span class="ciws-team-name"><?php echo esc_html($name); ?></span>
                    <div class="ciws-team-actions">
                        <?php foreach (array('up' => __('Move up', 'chat-in-website'), 'down' => __('Move down', 'chat-in-website')) as $direction => $label) : ?>
                            <button type="button" class="button ciws-move-account" data-direction="<?php echo esc_attr($direction); ?>" title="<?php echo esc_attr($label); ?>">
                                <span class="dashicons dashicons-arrow-<?php echo esc_attr($direction); ?>-alt2" aria-hidden="true"></span>
                                <span class="screen-reader-text"><?php echo esc_html($label); ?><span class="ciws-team-action-name"><?php echo esc_html(' ' . $name); ?></span></span>
                            </button>
                        <?php endforeach; ?>
                        <button type="button" class="button ciws-remove-account"><?php esc_html_e('Remove', 'chat-in-website'); ?><span class="screen-reader-text ciws-team-action-name"><?php echo esc_html(' ' . $name); ?></span></button>
                    </div>
                </li>
                <?php
            };
            $ciws_by_id = array_column((array) $ciws_account_rows, null, 'account_id');
            $ciws_selection = is_scalar($ciws_selected_accounts) ? (string) $ciws_selected_accounts : '';
            ?>
            <ul id="ciws-selected-accounts" class="ciws-selected-accounts-list" aria-label="<?php esc_attr_e('Selected team accounts', 'chat-in-website'); ?>" hidden>
                <?php foreach (array_unique(array_map('trim', explode(',', $ciws_selection))) as $ciws_id) :
                    if (isset($ciws_by_id[$ciws_id])) {
                        $ciws_selected_row($ciws_id, $ciws_by_id[$ciws_id]->account_name);
                    }
                endforeach; ?>
            </ul>
            <template id="ciws-team-row"><?php $ciws_selected_row('', ''); ?></template>
            <p id="ciws-team-status" role="status" class="description"></p>
        </div>



        <!-- Hidden input field -->
        <input type="hidden" name="ciws_floating_settings[select_account][ciws_floating_account_ids]"
            id="ciws-selected-accounts-input" value="<?php echo esc_attr($ciws_selected_accounts); ?>">



    </div>

</div>

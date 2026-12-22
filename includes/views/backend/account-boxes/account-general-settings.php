<?php
defined('ABSPATH') or die('No script kiddies please!!');
?>
<div class="ciws-settings-section" id="ciws-panel-account" role="tabpanel" aria-labelledby="ciws-tab-account" data-settings-ref="account">
    <div class="ciws-field-wrap">
        <label for="ciws-account-name">
            <?php esc_html_e('Account name', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input id="ciws-account-name" class="ciws-account-field-name" name="account_name" type="text" maxlength="255"
                pattern=".*\S.*" aria-describedby="ciws-account-name-error"
                value="<?php echo esc_attr((!empty($account_name)) ? $account_name : ''); ?>" required="required" />
            <div id="ciws-account-name-error" class="ciws-error-mesg" role="alert" hidden><?php esc_html_e('Enter an account name.', 'chat-in-website'); ?></div>
        </div>
    </div>
    <div class="ciws-field-wrap">
        <label for="ciws-photo">
            <?php esc_html_e('Profile photo', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-photo-field">
            <input id="ciws-photo" type="button" class="button ciws-profile-button" value="<?php esc_attr_e('Choose profile photo', 'chat-in-website'); ?>" />

            <?php $ciws_photo = $ciws_account_settings['account']['profile_photo'] ?? ''; ?>
            <input name="ciws_settings[account][profile_photo]" type="hidden" value="<?php echo esc_attr($ciws_photo); ?>" />
            <div class="profile-image-preview"><?php if ($ciws_photo) : ?>
                <img src="<?php echo esc_url($ciws_photo); ?>" alt="" />
            <?php endif; ?></div>
            <button type="button" class="button-link ciws-clear-photo" <?php echo $ciws_photo ? '' : 'hidden'; ?>><?php esc_html_e('Remove photo', 'chat-in-website'); ?></button>

        </div>
    </div>
    <div class="ciws-field-wrap">
        <label for="account-number">
            <?php esc_html_e('WhatsApp number', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input name="ciws_settings[account][account_number]" id="account-number" type="tel"
                value="<?php echo (!empty($ciws_account_settings['account']['account_number'])) ? esc_attr($ciws_account_settings['account']['account_number']) : ''; ?>"
                required="required" inputmode="tel" pattern="[\s\(\).\-]*\+?[\s\(\).\-]*[1-9](?:[\s\(\).\-]*[0-9]){4,14}[\s\(\).\-]*"
                aria-describedby="ciws-number-example error-message" />
            <small id="ciws-number-example"><?php esc_html_e('Include the country code, for example +1 202 555 0123.', 'chat-in-website'); ?></small>
            <div id="error-message" class="ciws-error-mesg" style="display: none;" role="alert">
                <?php esc_html_e('Enter 5 to 15 digits including a country code that starts with a nonzero digit.', 'chat-in-website'); ?>
            </div>
        </div>

    </div>

    <div class="ciws-field-wrap">
        <label for="ciws-draft-message">
            <?php esc_html_e('Default message', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <textarea id="ciws-draft-message" aria-describedby="ciws-draft-help" name="ciws_settings[account][default_msg]" class="ciws-bknd-txt-area" rows="4"
                cols="50"><?php echo esc_textarea($ciws_account_settings['account']['default_msg'] ?? ''); ?></textarea>
            <small id="ciws-draft-help"><?php esc_html_e('Use {title} and {url} to include the public page or product in the draft.', 'chat-in-website'); ?></small>
        </div>

    </div>
    <?php
    $ciws_account_online = CIWS_Library::is_online($ciws_account_settings['account'] ?? array());
    ?>
    <div class="ciws-field-wrap">
        <label for="ciws-account-online">
            <?php esc_html_e('Available for chat', 'chat-in-website'); ?>
        </label>
        <div class="ciws-field ciws-checkbox-toggle">
            <input type="checkbox" id="ciws-account-online" name="ciws_settings[account][online]" value="1" <?php checked($ciws_account_online); ?>>
            <label for="ciws-account-online" aria-hidden="true"></label>
        </div>
    </div>
</div>

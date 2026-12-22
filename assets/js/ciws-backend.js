/* global jQuery, wp, ajaxurl, ciwsAdmin, tinymce */
// The script is enqueued in the footer. Bind the visible controls as soon as it loads.
(function ($) {
    'use strict';

    const tabs = $('.ciws-wrap .ciws-tab-trigger');
    function selectTab(tab) {
        tabs.removeClass('nav-tab-active').attr({ 'aria-selected': 'false', tabindex: '-1' });
        $(tab).addClass('nav-tab-active').attr({ 'aria-selected': 'true', tabindex: '0' });
        $('input[name="ciws_active_tab"]').val(tab.dataset.settingsRef);
        $('.ciws-settings-section[data-settings-ref]').hide().filter(function () {
            return this.dataset.settingsRef === tab.dataset.settingsRef;
        }).show();
        if (tab.dataset.settingsRef === 'shortcode') updateShortcode();
    }
    tabs.on('click', function () { selectTab(this); });
    tabs.on('keydown', function (event) {
        const index = tabs.index(this);
        const directions = { ArrowLeft: -1, ArrowRight: 1 };
        let target;
        if (event.key === 'Home') target = 0;
        else if (event.key === 'End') target = tabs.length - 1;
        else if (event.key in directions) {
            const rtl = getComputedStyle(this).direction === 'rtl' ? -1 : 1;
            target = (index + rtl * directions[event.key] + tabs.length) % tabs.length;
        } else return;
        event.preventDefault();
        selectTab(tabs[target]);
        tabs[target].focus();
    });

    $('.ciws-profile-button').on('click', function () {
        const field = $(this).parent();
        const modal = wp.media({ title: this.value, library: { type: 'image' }, multiple: false });
        modal.on('select', function () {
            const photo = modal.state().get('selection').first().toJSON().url;
            field.find('input[type="hidden"]').val(photo);
            field.find('.profile-image-preview').empty().append($('<img>', { src: photo, alt: '' }));
            field.find('.ciws-clear-photo').prop('hidden', false);
        });
        modal.open();
    });
    $('.ciws-clear-photo').on('click', function () {
        const field = $(this).closest('.ciws-photo-field');
        field.find('input[type="hidden"]').val('');
        field.find('.profile-image-preview').empty();
        this.hidden = true;
        field.find('.ciws-profile-button').trigger('focus');
    });

    $('.ciws-remove-link').on('click', function (event) {
        if (!window.confirm(this.dataset.confirm)) event.preventDefault();
    });
    const copyTimers = new WeakMap();
    $('.ciws-clipboard-copy').on('click', async function () {
        const field = this.closest('.ciws-copy-field');
        const value = field.querySelector('.ciws-shortcode-preview');
        const status = field.querySelector('.ciws-copy-status');
        if (this.getAttribute('aria-busy') === 'true') return;
        clearTimeout(copyTimers.get(this));
        this.setAttribute('aria-busy', 'true');
        this.classList.remove('is-copied');
        status.classList.add('screen-reader-text');
        status.textContent = '';
        try {
            await navigator.clipboard.writeText(value.textContent.trim());
            status.textContent = ciwsAdmin.copied;
            this.classList.add('is-copied');
            copyTimers.set(this, setTimeout(() => this.classList.remove('is-copied'), 2000));
        } catch {
            status.classList.remove('screen-reader-text');
            status.textContent = ciwsAdmin.copyFailed;
        } finally {
            this.removeAttribute('aria-busy');
        }
    });

    function validNumber(value) {
        return /^\+?[1-9][0-9]{4,14}$/.test(value.replace(/[\s().-]+/g, ''));
    }
    function markNumber(number, invalid) {
        $('#error-message').toggle(invalid);
        number.toggleClass('invalid', invalid).attr('aria-invalid', String(invalid));
    }
    $('#ciws-account-name').on('input invalid', function (event) {
        const invalid = event.type === 'invalid' || (this.value !== '' && !this.value.trim());
        $('#ciws-account-name-error').prop('hidden', !invalid);
        $(this).toggleClass('invalid', invalid).attr('aria-invalid', String(invalid));
    });
    $('#account-number').on('input', function () {
        markNumber($(this), this.value.trim() !== '' && !validNumber(this.value));
    });
    $('.ciws-form').on('submit', function (event) {
        const number = $(this).find('#account-number');
        if (number.length && !validNumber(number.val())) {
            event.preventDefault();
            selectTab(tabs.filter('[data-settings-ref="account"]')[0]);
            markNumber(number, true);
            number.trigger('focus');
        }
    });
    // Native constraints can block submit while the required account field is in another tab.
    $('.ciws-form').get().forEach(form => {
        form.addEventListener('invalid', function (event) {
            const section = event.target.closest('.ciws-settings-section');
            if (section && !section.getClientRects().length) {
                const tab = tabs.get().find(item => item.dataset.settingsRef === section.dataset.settingsRef);
                if (tab) selectTab(tab);
            }
            if (event.target.id === 'account-number' || event.target.id === 'ciws-account-name') {
                event.preventDefault();
                if (event.target.id === 'account-number') markNumber($(event.target), true);
                if (form.querySelector(':invalid') === event.target) event.target.focus();
            }
        }, true);
    });

    function colorValue(input) {
        const color = input.val() || '';
        return /^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/i.test(color) ? color : '';
    }
    function luminance(hex) {
        const raw = hex.slice(1);
        const full = raw.length === 3 ? [...raw].map(char => char.repeat(2)).join('') : raw;
        const channels = full.match(/../g).map(hex => parseInt(hex, 16) / 255)
            .map(value => value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4);
        return channels[0] * 0.2126 + channels[1] * 0.7152 + channels[2] * 0.0722;
    }
    function contrast(fill, text) {
        const colors = [luminance(fill), luminance(text)];
        return (Math.max(...colors) + 0.05) / (Math.min(...colors) + 0.05);
    }
    // Match CIWS_Library::button_colors when a picker is cleared.
    function shortcodeColors(custom) {
        let fill = custom && colorValue($('#ciws-shortcode-fill'));
        const text = custom && colorValue($('#ciws-shortcode-color'));
        if (!fill) {
            fill = '#087847';
            if (text && contrast(fill, text) < 4.5) {
                fill = luminance(text) > 0.179 ? '#000000' : '#ffffff';
            }
        }
        const brightness = luminance(fill);
        return { fill, text: text || (brightness > 0.179 ? '#000000' : '#ffffff'), light: brightness > 0.3 };
    }

    function paintInlinePreview(wrapper, name, { heading, template, online, fill, text, light }) {
        wrapper.toggleClass('ciws-light-fill', light);
        wrapper.removeClass('ciws-template-1 ciws-template-2 ciws-template-3').addClass(template);
        wrapper.find('.ciws-account-name').text(name);
        wrapper.find('.ciws-btn-title').text(heading || wrapper.data('default-label'));
        wrapper.find('.ciws-unavailable').prop('hidden', online).contents().filter(function () { return this.nodeType === 3; }).remove();
        wrapper.find('.ciws-unavailable').prepend(document.createTextNode(name + ' '));
        wrapper.find('.ciws-button').prop('hidden', !online).css('background-color', fill);
        wrapper.find('.ciws-inline-preview').css('color', text);
    }

    const shortcode = $('#ciws-panel-shortcode .ciws-button-wrapper');
    function updateShortcode() {
        if (!shortcode.length) return;
        const name = $('#ciws-account-name').val();
        const heading = $('#ciws-shortcode-heading').val().trim();
        const online = $('#ciws-account-online').is(':checked');
        const custom = $('#ciws-shortcode-customize').is(':checked');
        const { fill, text, light } = shortcodeColors(custom);
        paintInlinePreview(shortcode, name, { heading, template: $('#ciws-shortcode-template').val(), online, fill, text, light });
        $('.ciws-shortcode-customize-status-hide').toggleClass('ciws-field-hide', !custom);
        shortcode.closest('.ciws-preview-card').find('.ciws-preview-warning').prop('hidden', !online || !custom || contrast(fill, text) >= 4.5);
    }
    $('#ciws-account-name, #ciws-account-online, #ciws-shortcode-heading, #ciws-shortcode-template, #ciws-shortcode-customize, #ciws-shortcode-fill, #ciws-shortcode-color')
        .on('input change', updateShortcode);
    updateShortcode();

    // Move one inert preview inside the form. No product page loads or settings writes.
    const wooPreview = document.querySelector('.ciws-woo-preview');
    function updateWooPreview(event) {
        if (!wooPreview) return;
        const position = document.getElementById('ciws-woo-position');
        const account = document.getElementById('ciws-woo-account');
        const enabled = document.getElementById('ciws-woo-enabled').checked;
        const option = account.options[account.selectedIndex];
        const appearance = $(option).data('preview');
        const status = document.getElementById('ciws-woo-preview-status');
        const inquiry = document.getElementById('ciws-woo-inquiry');
        $('.ciws-position-choice').each(function () {
            const selected = this.dataset.position === position.value;
            $(this).attr('aria-pressed', String(selected));
        });
        if (!enabled || !appearance) {
            status.textContent = !enabled ? status.dataset.off : (account.value ? status.dataset.invalid : status.dataset.empty);
            inquiry.hidden = true;
            wooPreview.appendChild(inquiry);
            return;
        }
        if (!event || event.target !== position) {
            paintInlinePreview($(inquiry).find('.ciws-button-wrapper'), option.text, appearance);
        }
        const slot = wooPreview.querySelector('[data-ciws-slot="' + position.value + '"]');
        slot.appendChild(inquiry);
        inquiry.hidden = false;
        status.textContent = position.options[position.selectedIndex].text;
    }
    $('#ciws-woo-enabled, #ciws-woo-account, #ciws-woo-position').on('change', updateWooPreview);
    updateWooPreview();
    $('.ciws-position-choice').on('click', function () {
        $('#ciws-woo-position').val(this.dataset.position).trigger('change');
    });
    $('#ciws-woo-enabled').on('change', function () {
        $('#ciws-woo-account').prop('required', this.checked);
        $('#ciws-woo-account-error').prop('hidden', true);
        $('#ciws-woo-account').removeAttr('aria-invalid');
    });
    $('#ciws-woo-account').on('invalid', function (event) {
        event.preventDefault();
        $('#ciws-woo-account-error').prop('hidden', false);
        $(this).attr('aria-invalid', 'true').trigger('focus');
    }).on('change', function () {
        $('#ciws-woo-account-error').prop('hidden', true);
        $(this).removeAttr('aria-invalid');
        $('#ciws-woo-shortcode').prop('hidden', !this.value)
            .text(this.value ? '[ciws id="' + this.value + '"]' : '');
    });

    const floating = $('.ciws-floating-preview');
    const stage = $('#ciws-floating-preview-stage');
    const devices = floating.find('.ciws-preview-devices button');
    function updatePreviewState() {
        const empty = !stage.children().length;
        stage.prop('hidden', empty);
        devices.parent().prop('hidden', empty);
        const message = $('#ciws-floating-preview-empty');
        message.prop('hidden', !empty);
        if (empty) {
            message.text($('#ciws-box-type').val() === 'floating' ? message.data('team') : message.data('single'));
        }
        $('#ciws-panel-hint').prop('hidden', !stage.find('.ciws-floating-box').length);
        const custom = $('#ciws-floating-customize').is(':checked');
        const fill = colorValue($('#ciws-floating-fill'));
        const color = colorValue($('#ciws-floating-foreground'));
        floating.find('.ciws-preview-warning').prop('hidden', empty || !custom || !fill || !color || contrast(fill, color) >= 4.5);
    }
    function updateBehavior() {
        const mode = $('#ciws-box-type').val();
        $('.ciws-floating-box-template, .ciws-mulitple-account').toggleClass('ciws-field-hide', mode !== 'floating');
        $('.ciws-greeting-box-template').toggleClass('ciws-field-hide', mode !== 'greeting');
        $('.ciws-single-account').toggleClass('ciws-field-hide', mode === 'floating');
        $('#ciws-team-title').prop('required', mode === 'floating');
        $('#ciws-greeting-button').prop('required', mode === 'greeting');
    }
    let previewTimer;
    let previewRequest;
    function queuePreview() {
        if (!floating.length) return;
        clearTimeout(previewTimer);
        if (previewRequest) previewRequest.abort();
        previewTimer = setTimeout(function () {
            if (window.tinymce) tinymce.triggerSave();
            const form = floating.closest('.ciws-settings-wrap').find('form');
            const data = form.serializeArray().filter(field => field.name !== 'action');
            data.push({ name: 'action', value: 'ciws_floating_preview' });
            $('#ciws-floating-preview-error').prop('hidden', true);
            previewRequest = $.post(ajaxurl, data)
                .done(function (response) {
                    if (!response.success) {
                        $('#ciws-floating-preview-error').prop('hidden', false);
                        return;
                    }
                    const open = stage.find('[aria-expanded="true"]').length;
                    const focused = stage[0].contains(document.activeElement);
                    stage.html(response.data.html);
                    if (open) {
                        stage.find('.ciws-floating-box').attr('aria-expanded', 'true');
                        stage.find('.ciws-floating-box-wrap, .ciws-greeting-box-wrap').prop('hidden', false);
                    }
                    updatePreviewState();
                    if (focused) {
                        const button = stage.find(open ? '.ciws-close-btn' : '.ciws-floating-box')[0];
                        const fallback = stage.children().length ? devices.filter('[aria-pressed="true"]')[0] : document.getElementById('ciws-box-type');
                        (button || fallback).focus({ preventScroll: true });
                    }
                })
                .fail(function (_, status) {
                    if (status !== 'abort') $('#ciws-floating-preview-error').prop('hidden', false);
                });
        }, 180);
    }

    if (floating.length) {
        updateBehavior();
        updatePreviewState();
        if (!stage.children().length && $('#ciws-single-account').val()) queuePreview();
        devices.on('click', function () {
            devices.attr('aria-pressed', 'false');
            $(this).attr('aria-pressed', 'true');
            stage.toggleClass('ciws-phone-width', this.id === 'ciws-phone-preview');
        });
        $('#ciws-box-type').on('change', updateBehavior);
        $('#ciws-floating-customize').on('change', function () {
            $('.ciws-customize-status-hide').toggleClass('ciws-field-hide', !this.checked);
        });
        floating.closest('.ciws-settings-wrap').find('form').on('input change', '[name^="ciws_floating_settings"]', queuePreview);
        $(document).on('tinymce-editor-init', function (_, editor) {
            if (['greeting_header_text', 'greeting_message_box', 'greeting_footer_box'].includes(editor.id)) {
                const label = $('label[for="' + editor.id + '"]').text().trim();
                if (editor.iframeElement && label) editor.iframeElement.setAttribute('aria-label', label);
                editor.on('input change Undo Redo', queuePreview);
            }
        });
    }
    if ($.fn.wpColorPicker) {
        $('.ciws-colorpicker').each(function () {
            const update = this.id.startsWith('ciws-shortcode') ? updateShortcode : queuePreview;
            const label = $(this).closest('.ciws-field-wrap').children('label').text().trim();
            // The WordPress color picker writes the input value after the callback.
            $(this).wpColorPicker({
                width: 234,
                change: () => setTimeout(update, 0),
                clear: () => setTimeout(update, 0)
            });
            const toggle = $(this).closest('.wp-picker-container').find('.wp-color-result');
            if (label) toggle.attr('aria-label', toggle.text().trim() + ' — ' + label);
        });
    }

    const team = $('#ciws-selected-accounts');
    if (!team.length) return;
    const search = $('#ciws-account-search');
    const results = $('#ciws-account-dropdown');
    const searchStatus = $('#ciws-search-status');
    const teamStatus = $('#ciws-team-status');
    let searchTimer;
    let searchRequest;

    function updateTeam() {
        const rows = team.children().get();
        const canReorder = rows.length > 1;
        team.prop('hidden', !rows.length).attr('aria-describedby', canReorder ? 'ciws-team-order-help' : null);
        $('#ciws-team-order-help').prop('hidden', !canReorder);
        team.find('.ciws-move-account').prop('hidden', !canReorder);
        rows.forEach(function (row, index) {
            $(row).find('[data-direction="up"]').attr('aria-disabled', String(index === 0));
            $(row).find('[data-direction="down"]').attr('aria-disabled', String(index === rows.length - 1));
        });
        $('#ciws-selected-accounts-input').val(rows.map(row => row.dataset.id).join(','));
    }
    updateTeam();
    if ($.fn.sortable) team.sortable({ update: function () { updateTeam(); queuePreview(); } });

    // Enter belongs to account search, even while the results are loading.
    search.on('keydown', function (event) {
        if (event.originalEvent?.isComposing) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            search.val('').trigger('input');
            return;
        }
        const enter = event.key === 'Enter';
        if (!enter && event.key !== 'ArrowDown') return;
        event.preventDefault();
        const choices = results.children('.ciws-dropdown-item');
        if (enter && choices.length === 1) choices.trigger('click');
        else choices.first().trigger('focus');
    });
    results.on('keydown', '.ciws-dropdown-item', function (event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            search.val('').trigger('input').trigger('focus');
        }
    });
    search.on('input compositionend', function (event) {
        if (event.originalEvent?.isComposing) return;
        clearTimeout(searchTimer);
        if (searchRequest) searchRequest.abort();
        const term = this.value.trim();
        results.empty();
        searchStatus.text('');
        teamStatus.text('');
        if (term.length < 3) return;
        searchTimer = setTimeout(function () {
            searchStatus.text(ciwsAdmin.searching);
            searchRequest = $.post(ajaxurl, { action: 'search_accounts', nonce: search[0].dataset.nonce, search: term })
                .done(function (response) {
                    if (!response.success || !Array.isArray(response.data)) {
                        searchStatus.text(ciwsAdmin.searchFailed);
                        return;
                    }
                    const selected = new Set(team.children().get().map(row => row.dataset.id));
                    for (const account of response.data) {
                        if (!selected.has(String(account.account_id))) {
                            $('<button>', { type: 'button', class: 'button ciws-dropdown-item', text: account.account_name })
                                .attr('data-id', account.account_id).appendTo(results);
                        }
                    }
                    searchStatus.text(results.children().length ? '' : (response.data.length ? ciwsAdmin.allSelected : ciwsAdmin.noResults));
                })
                .fail(function (_, status) {
                    if (status !== 'abort') searchStatus.text(ciwsAdmin.searchFailed);
                });
        }, 200);
    });
    results.on('click', '.ciws-dropdown-item', function () {
        const choice = this;
        if (team.children().get().some(row => row.dataset.id === choice.dataset.id)) return;
        const row = document.getElementById('ciws-team-row').content.firstElementChild.cloneNode(true);
        row.dataset.id = choice.dataset.id;
        $(row).find('.ciws-team-name').text(choice.textContent);
        $(row).find('.ciws-team-action-name').text(' ' + choice.textContent);
        team.append(row);
        updateTeam();
        results.empty();
        search.val('').trigger('focus');
        searchStatus.text('');
        teamStatus.text(ciwsAdmin.added);
        queuePreview();
    });
    team.on('click', '.ciws-move-account', function () {
        if (this.getAttribute('aria-disabled') === 'true') return;
        const row = $(this).closest('li');
        if (this.dataset.direction === 'up') row.insertBefore(row.prev());
        else row.insertAfter(row.next());
        this.focus();
        updateTeam();
        teamStatus.text(ciwsAdmin.reordered);
        queuePreview();
    });
    team.on('click', '.ciws-remove-account', function () {
        const row = $(this).closest('li');
        const neighbor = row.next().length ? row.next() : row.prev();
        row.remove();
        if (neighbor.length) neighbor.find('.ciws-remove-account').trigger('focus');
        else search.trigger('focus');
        updateTeam();
        if (search.val()) search.trigger('input');
        teamStatus.text(ciwsAdmin.removed);
        queuePreview();
    });
})(jQuery);

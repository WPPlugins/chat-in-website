(function () {
    'use strict';

    function togglePanel(widget, open) {
        const opener = widget.querySelector('.ciws-floating-box');
        const panel = widget.querySelector('.ciws-floating-box-wrap, .ciws-greeting-box-wrap');
        if (!opener || !panel) return;

        opener.setAttribute('aria-expanded', String(open));
        panel.hidden = !open;
        if (open) {
            panel.scrollTop = 0;
            const content = panel.querySelector('.ciws-box-body-wrap, .ciws-greeting-body');
            if (content) content.scrollTop = 0;
            const close = panel.querySelector('.ciws-close-btn');
            if (close) close.focus({ preventScroll: true });
        } else {
            opener.focus({ preventScroll: true });
        }
    }

    // Bind immediately so panels also work before DOM ready on cached pages.
    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('.ciws-floating-box, .ciws-close-btn');
        const widget = trigger && trigger.closest('.ciws-floating-button');
        if (widget) togglePanel(widget, trigger.getAttribute('aria-expanded') === 'false');
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape' || event.defaultPrevented) return;
        const widget = event.target.closest('.ciws-floating-button');
        if (widget && widget.querySelector('.ciws-floating-box[aria-expanded="true"]')) {
            event.preventDefault();
            togglePanel(widget, false);
        }
    });

    // Look only at the bottom edge below the widget. Ignore overlays and tall panels.
    function positionWidget() {
        const widget = document.querySelector('.ciws-floating-button-wrapper');
        if (!widget || widget.closest('.wp-admin') || !document.elementsFromPoint) return;

        function updateOffset() {
            const rect = widget.getBoundingClientRect();
            const x = widget.classList.contains('ciws-floating-left') ? rect.left + 16 : rect.right - 16;
            const height = document.documentElement.clientHeight;
            let offset = 0;
            for (const item of document.elementsFromPoint(x, height - 1)) {
                if (widget.contains(item) || !['fixed', 'sticky'].includes(getComputedStyle(item).position)) continue;
                const bar = item.getBoundingClientRect();
                if (bar.width >= document.documentElement.clientWidth / 2 && bar.height < height * 0.4) {
                    offset = Math.max(offset, height - bar.top);
                }
            }
            widget.style.setProperty('--ciws-footer-height', offset + 'px');
        }
        updateOffset();
        window.addEventListener('resize', updateOffset);
    }

    if (document.readyState === 'complete') positionWidget();
    else window.addEventListener('load', positionWidget, { once: true });
})();

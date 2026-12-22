(function () {
    const placement = document.getElementById('ciws-place');
    if (placement) {
        const showImpact = () => {
            document.getElementById('ciws-floating-impact').hidden = placement.value === 'product';
            const products = document.getElementById('ciws-product-impact');
            if (products) products.hidden = placement.value !== 'product';
        };
        placement.addEventListener('change', showImpact);
        showImpact();
    }

    const form = document.getElementById('ciws-draft');
    if (!form) return;

    const name = document.getElementById('ciws-name');
    const nameError = document.getElementById('ciws-name-error');
    // Wait until both inline messages have been laid out before moving focus.
    form.addEventListener('invalid', function (event) {
        event.preventDefault();
        if (event.target === name) {
            nameError.hidden = false;
            name.setAttribute('aria-invalid', 'true');
        } else if (event.target === phone) showPhoneError();
        if (form.querySelector(':invalid') === event.target) {
            requestAnimationFrame(() => event.target.focus());
        }
    }, true);
    name.addEventListener('input', function () {
        const invalid = name.value !== '' && !name.value.trim();
        nameError.hidden = !invalid;
        name.setAttribute('aria-invalid', String(invalid));
    });
    const phone = document.getElementById('ciws-number');
    const message = document.getElementById('ciws-text');
    const preview = document.getElementById('ciws-preview-name');
    const defaultName = preview.textContent;
    const bubble = document.getElementById('ciws-bubble');
    const error = document.getElementById('ciws-phone-error');
    function showPhoneError() {
        const invalid = !phone.validity.valid;
        phone.setAttribute('aria-invalid', String(invalid));
        error.textContent = invalid ? phone.dataset.error : '';
        error.hidden = !invalid;
    }
    phone.addEventListener('blur', function (event) {
        // Inserting a message between pointer-down and click can move the submit button.
        if (phone.value && event.relatedTarget?.type !== 'submit') showPhoneError();
    });
    function updateDraft() {
        const number = phone.value.replace(/[\s().-]+/g, '');
        const valid = /^\+?[1-9][0-9]{4,14}$/.test(number);
        phone.setCustomValidity(phone.value && !valid ? phone.dataset.error : '');
        if (!error.hidden) showPhoneError();
        preview.textContent = name.value.trim() || defaultName;
        document.getElementById('ciws-preview-phone').textContent = valid ? '+' + number.replace(/^\+/, '') : '';
        bubble.textContent = message.value || bubble.dataset.empty;
    }
    form.addEventListener('input', updateDraft);
    updateDraft();
}());

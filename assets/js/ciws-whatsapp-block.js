const { registerBlockType } = wp.blocks;
const { createElement, Fragment, useState, useEffect } = wp.element;
const { InspectorControls, useBlockProps } = wp.blockEditor;
const { PanelBody, SelectControl, TextControl, ToggleControl, ColorPalette } = wp.components;

const ciwsWhatsAppBlock = {
    apiVersion: 3,
    title: 'CIWS WhatsApp Icon',
    icon: 'whatsapp',
    category: 'widgets',
    attributes: {
        accountName: { type: 'string', default: 'John Doe' },
        buttonLabel: { type: 'string', default: 'Chat with us!' },
        desktopURLType: { type: 'string', default: 'web' },
        mobileURLType: { type: 'string', default: 'api' },
        template: { type: 'string', default: 'ciws-template-1' },
        openInNewTab: { type: 'boolean', default: true },
        // Some WordPress releases add rel="noopener" when writing post content.
        // Read the saved attribute so both original and filtered anchors validate.
        savedRel: { type: 'string', source: 'attribute', selector: 'a.ciws-btn-content-wrap', attribute: 'rel' },
        customClass: { type: 'string', default: '' },
        accountId: { type: 'string', default: '' },
        buttonFillColor: { type: 'string', default: '#5bd26d' },
        buttonTextColor: { type: 'string', default: '#ffffff' },
        phoneNumber: { type: 'string', default: '' },
        defaultMessage: { type: 'string', default: 'Hello, I need assistance!' },
    },

    edit: (props) => {
        const { attributes, setAttributes } = props;
        const wrapperProps = useBlockProps({
            className: `ciws-button-wrapper ${attributes.template} ${attributes.customClass}`,
        });
        // Keep the saved default intact for 1.0.7 validation. Mirror the public contrast correction.
        const fill = attributes.buttonFillColor === '#5bd26d' && attributes.buttonTextColor === '#ffffff'
            ? '#087847' : attributes.buttonFillColor;
        const [accounts, setAccounts] = useState([]);
        const [isLoading, setIsLoading] = useState(true);
        const offline = accounts.some(account =>
            String(account.id) === attributes.accountId && account.online === false
        );

        useEffect(() => {
            wp.apiFetch({ path: '/ciws/v1/accounts' }).then((data) => {
                setAccounts(data);
                setIsLoading(false);
            }).catch(() => {
                // Authors without account access can still enter a number manually.
                setIsLoading(false);
            });
        }, []);

        // 1.0.7 stored the account number here and rendered it as an API link.
        const desktopMode = attributes.desktopURLType === 'web' ? 'web' : 'api';
        const handleAccountChange = (accountId) => {
            const selectedAccount = accounts.find(account => String(account.id) === accountId);
            if (selectedAccount) {
                setAttributes({
                    accountId,
                    accountName: selectedAccount.name,
                    phoneNumber: selectedAccount.number,
                    defaultMessage: selectedAccount.default_msg,
                    desktopURLType: desktopMode,
                });
            } else if (!accountId) {
                setAttributes({ accountId: '', phoneNumber: '', accountName: '' });
            }
        };

        return createElement(
            Fragment,
            {},
            createElement(
                InspectorControls,
                {},
                createElement(
                    PanelBody,
                    { title: 'WhatsApp Button Settings', initialOpen: true },
                    createElement(SelectControl, {
                        label: 'Select Account',
                        value: attributes.accountId,
                        options: [
                            { label: 'Select an Account', value: '' },
                            ...accounts.map(account => ({
                                label: account.name,
                                value: account.id,
                            }))
                        ],
                        onChange: handleAccountChange,
                        disabled: isLoading,
                    }),
                    createElement(TextControl, {
                        label: 'Button Label',
                        value: attributes.buttonLabel,
                        onChange: (value) => setAttributes({ buttonLabel: value }),
                    }),
                    createElement(SelectControl, {
                        label: 'Desktop URL Type',
                        value: desktopMode,
                        options: [
                            { label: 'Web WhatsApp', value: 'web' },
                            { label: 'API (Desktop App)', value: 'api' },
                        ],
                        onChange: (value) => setAttributes({ desktopURLType: value }),
                    }),
                    createElement(SelectControl, {
                        label: 'Mobile URL Type',
                        value: attributes.mobileURLType,
                        options: [
                            { label: 'Web WhatsApp', value: 'web' },
                            { label: 'API (Mobile App)', value: 'api' },
                        ],
                        onChange: (value) => setAttributes({ mobileURLType: value }),
                    }),
                    createElement(ToggleControl, {
                        label: 'Open in New Tab',
                        checked: attributes.openInNewTab,
                        onChange: (value) => setAttributes({ openInNewTab: value }),
                    }),
                    createElement(TextControl, {
                        label: 'Custom Class',
                        value: attributes.customClass,
                        onChange: (value) => setAttributes({ customClass: value }),
                    }),
                    createElement(TextControl, {
                        label: 'Phone Number',
                        value: attributes.phoneNumber,
                        onChange: (value) => setAttributes({ phoneNumber: value }),
                    }),
                    createElement(TextControl, {
                        label: 'Default Message',
                        help: ciwsData.messageHelp,
                        value: attributes.defaultMessage,
                        onChange: (value) => setAttributes({ defaultMessage: value }),
                    })
                ),
                createElement(
                    PanelBody,
                    { title: 'Color Customization', initialOpen: false },
                    createElement('p', {}, 'Button Fill Color'),
                    createElement(ColorPalette, {
                            value: fill,
                        onChange: (value) => setAttributes({ buttonFillColor: value }),
                    }),
                    createElement('p', {}, 'Button Text Color'),
                    createElement(ColorPalette, {
                        value: attributes.buttonTextColor,
                        onChange: (value) => setAttributes({ buttonTextColor: value }),
                    })
                ),
                createElement(
                    PanelBody,
                    { title: 'Template', initialOpen: false },
                    createElement(SelectControl, {
                        label: 'Select Template',
                        value: attributes.template,
                        options: [
                            { label: 'Template 1', value: 'ciws-template-1' },
                            { label: 'Template 2', value: 'ciws-template-2' },
                            { label: 'Template 3', value: 'ciws-template-3' },
                        ],
                        onChange: (value) => setAttributes({ template: value }),
                    })
                )
            ),
            createElement(
                'div',
                wrapperProps,
                offline ? createElement('span', { className: 'ciws-unavailable' },
                    attributes.accountName + ' — ' + ciwsData.offline
                ) : createElement(
                    'div',
                    { className: 'ciws-button', style: { backgroundColor: fill } },
                    createElement(
                        'a',
                        {
                            className: 'ciws-btn-content-wrap',
                            style: { color: attributes.buttonTextColor },
                        },
                        createElement(
                            'div',
                            { className: 'ciws-icon-wrap' },
                            createElement('img', {
                                src: ciwsData.imageUrl + '/ciws-whatsapp.svg',
                                alt: 'WhatsApp Icon',
                            })
                        ),
                        createElement(
                            'div',
                            { className: 'ciws-btn-info-wrap' },
                            createElement(
                                'div',
                                { className: 'ciws-btn-info' },
                                createElement(
                                    'div',
                                    { className: 'ciws-account-name', style: { color: attributes.buttonTextColor } },
                                    attributes.accountName
                                ),
                                // Adding the new element after account name
                                createElement('div', { className: 'ciws-status' })
                            ),
                            createElement(
                                'div',
                                { className: 'ciws-btn-title', style: { color: attributes.buttonTextColor } },
                                attributes.buttonLabel
                            )
                        )
                    )
                )
            )
        );
    },

    // Preserve 1.0.7 markup for validation. CIWS_Block supplies responsive links at render time.
    save: (props) => {
        const { attributes } = props;

        return createElement(
            'div',
            useBlockProps.save({
                className: `ciws-button-wrapper ${attributes.template} ${attributes.customClass}`,
            }),
            createElement(
                'div',
                { className: 'ciws-button', style: { backgroundColor: attributes.buttonFillColor } },
                createElement(
                    'a',
                    {
                        href: attributes.desktopURLType === 'web'
                            ? `https://web.whatsapp.com/send?phone=${attributes.phoneNumber}&text=${encodeURIComponent(attributes.defaultMessage)}`
                            : `https://api.whatsapp.com/send?phone=${attributes.phoneNumber}&text=${encodeURIComponent(attributes.defaultMessage)}`,
                        target: attributes.openInNewTab ? '_blank' : '',
                        rel: attributes.openInNewTab ? attributes.savedRel : undefined,
                        className: 'ciws-btn-content-wrap ciws-computer-url',
                        style: { color: attributes.buttonTextColor },
                    },
                    createElement(
                        'div',
                        { className: 'ciws-icon-wrap' },
                        createElement('img', {
                            src: ciwsData.imageUrl + '/ciws-whatsapp.svg',
                            alt: 'WhatsApp Icon',
                        })
                    ),
                    createElement(
                        'div',
                        { className: 'ciws-btn-info-wrap' },
                        createElement(
                            'div',
                            { className: 'ciws-btn-info' },
                            createElement(
                                'div',
                                { className: 'ciws-account-name', style: { color: attributes.buttonTextColor } },
                                attributes.accountName
                            ),
                            // Adding the new element after account name
                            createElement('div', { className: 'ciws-status' })
                        ),
                        createElement(
                            'div',
                            { className: 'ciws-btn-title', style: { color: attributes.buttonTextColor } },
                            attributes.buttonLabel
                        )
                    )
                )
            )
        );
    },
};

registerBlockType('ciwp/whatsapp-icon', {
    ...ciwsWhatsAppBlock,
    // Some legacy saves predate the editor's generated wp-block-* class.
    // Validate the original button, then let the next save add that class.
    deprecated: [{
        attributes: ciwsWhatsAppBlock.attributes,
        supports: { className: false },
        save: ciwsWhatsAppBlock.save,
    }],
});

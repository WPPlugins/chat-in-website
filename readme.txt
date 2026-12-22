=== Chat in Website ===
Contributors: wpshuffle
Tags: whatsapp chat, whatsapp button, click to chat, woocommerce, floating chat
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a floating WhatsApp chat button, let visitors choose a team member, and prefill WooCommerce inquiries with the product name and link.

== Description ==

Give visitors a direct way to reach you on WhatsApp. Start with one number or let visitors choose who to contact, such as Sales or Support. Add as many WhatsApp numbers as you need. No API key is required.

For example, a shopper can tap **Ask about this product** and open WhatsApp with the product name and link already in the message. They can edit the draft before sending it.

[Try the interactive demo](https://demo.wpshuffle.com/chat-in-website/demo-playground/)

**Choose how visitors start a chat**

* Add a floating button in either bottom corner. Open WhatsApp directly, show a greeting or let visitors choose a team member.
* Choose from six floating button styles and two team layouts. Set each person's availability manually. Offline team members appear without a chat link.
* Place a button inside a page or post with the **CIWS WhatsApp Icon** block or an account shortcode. Both offer three styles.
* Choose separate desktop and mobile destinations. Hide the floating button on the homepage, on archives or on selected device sizes.

**Preview a WooCommerce inquiry button**

Open **Chat in Website > Settings > WooCommerce** and select an account. Click a placement diagram to see your button before or after the product title, before or after the Add to cart area, or after the product tabs.

The live preview uses a simplified layout with a product from your store, or a sample if no suitable product is available. Try all five positions without refreshing a product page. Your storefront changes only when you choose **Save changes**.

Automatic placement supports standard classic and block product templates, including products without a price. WooCommerce is optional.

**Prefill a question about the current page**

Try `Hi, is {title} in stock? {url}` as the message. On a public product, page or post, the plugin inserts its title and permalink. A visitor can review the question and choose whether to send it.

== Installation ==

1. Install and activate **Chat in Website** from **Plugins > Add New Plugin**.
2. Open **Chat in Website > Quick setup**. For a new account, enter a public name, a WhatsApp number with its country code and an optional message. Choose **Save and preview**. For an existing account, select it and choose **Preview**.
3. Review the message and test your desktop and mobile links. Test links open WhatsApp. Saving an account leaves the current placement unchanged.
4. Choose a floating corner or, with WooCommerce active, a button after the product title. Review the placement and choose **Publish button**.

Publishing a direct floating button can replace an existing team picker or greeting. To configure either of those layouts instead, open **Chat in Website > Floating button**. For all five product positions, use **Settings > WooCommerce**.

== Frequently Asked Questions ==

= Do I need the WhatsApp Business API or WooCommerce? =

No. You can use a WhatsApp number without an API key. WooCommerce is only needed for the automatic product inquiry button.

= Can visitors choose between Sales and Support? =

Yes. Add each number as an account. In **Floating button**, choose **Team picker**, select the accounts and arrange them by dragging or using the move buttons.

= How do I add a button to just one page? =

Copy the shortcode from **Chat in Website > Accounts** and paste it into a Shortcode block on the page. For example, `[ciws id="12"]` displays account 12. Use your own account ID. You can also insert the **CIWS WhatsApp Icon** block and configure it in the editor.

= What do the message placeholders include? =

On a public post, page or product, `{title}` uses the title and `{url}` uses the permalink. Tracking parameters and fragments are omitted. Plain permalinks keep the routing keys WordPress needs. Previews, password-protected content, private posts, archives and WooCommerce cart, checkout and account pages use the site name and home URL.

= Why is my button missing on a phone? =

Check the country code and availability for the account. Confirm the selected account under Floating button and check display rules for mobile, homepage and archives. Embedded shortcodes keep their own placement. Clear page and asset caches, then test while logged out. If a fixed bottom bar still covers the button, your theme can set `:root { --ciws-bottom-offset: 72px; }` using its actual bar height.

= Why does a link open WhatsApp Web on my phone? =

Check the mobile destination under Settings → Destinations and choose Open WhatsApp for app handoff. A block has its own number, message and destinations. Check these in the editor too. Try the saved account's test link on the phone. Opening an installed app depends on the device and browser.

= What if my product template skips the WooCommerce button? =

If a custom template omits the selected product block or classic WooCommerce action, choose a section that exists in your template. For manual placement, disable automatic placement and add the CIWS WhatsApp Icon block or your account shortcode in a Shortcode block in the Single Product template.

= Does this send messages automatically? =

No. Visitors open a draft in WhatsApp, where they can edit or discard it before sending. The plugin does not run an inbox, create orders or track clicks.

= Can I undo a placement? =

Return to Quick setup and preview the same account. Choose **Undo publication** within one hour to restore the previous placement and keep the account. This works for the latest Quick setup publication while the affected settings remain unchanged.

== External Services ==

WordPress stores the accounts and settings you create. Published links contain a public business number and any configured message. Do not put secrets in a draft.

When someone follows a chat link, including an administrator using a test link, their browser opens `https://web.whatsapp.com/send` or `https://api.whatsapp.com/send`. WhatsApp receives the destination number and optional draft, including the page title or URL if used. Opening a team picker or greeting alone does not open WhatsApp.

WhatsApp is provided by Meta. See the [WhatsApp Terms of Service](https://www.whatsapp.com/legal/terms-of-service) and [Privacy Policy](https://www.whatsapp.com/legal/privacy-policy).

== Screenshots ==

1. Visitors can choose Sales or Support on a phone and see who is available.
2. A shopper can ask about a product from the WooCommerce page, just below its title.
3. Preview all five inquiry button positions with a product from your store before saving.
4. Review the recipient and message in Quick setup before publishing a button.
5. Welcome visitors with a greeting and a single button to start a WhatsApp chat.
6. Add a WhatsApp button inside a page and edit its label in the WordPress block editor.

== Changelog ==

= 1.1.0 =
* Added Quick setup with a message preview, desktop and mobile test links, publishing and undo.
* Added a WooCommerce live preview and clickable diagrams for all five product positions.
* Fixed inquiry button placement on standard classic and block product templates.
* Added {title} and {url} placeholders for public pages, posts and products.
* Updated admin forms, destination settings and button previews.
* Improved keyboard navigation, focus return and small-screen layouts. The close button stays visible when scrolling a team or greeting panel.
* Improved compatibility with previously saved WhatsApp blocks.
* Reduced asset loading and grouped team account lookups.

= 1.0.8 =
* Fixed mobile links in shortcodes, WooCommerce buttons, greeting boxes and previously saved blocks.
* Preserved punctuation, emoji and line breaks in prefilled messages.
* Fixed availability settings and handling of offline or removed accounts.

= 1.0.7 =
* Backend layout issue fixes

= 1.0.6 =
* Dynamic Icon issue fixed

= 1.0.5 =
* Removed empty css file

= 1.0.4 =
* Fixed issues generated by PCP

= 1.0.3 =
* Fixed whatsapp api url issue.

= 1.0.2 =
* Added Greeting Box template.
* Added two different icon options.
* Enabled drag-and-drop reordering for floating box accounts.
* Fixed icon position issue.

= 1.0.1 =
* Added option to hide on Homepage and Archive pages.
* Fixed WhatsApp Web URL issue.

= 1.0.0 =
* Initial release
* Unlimited account creation
* Floating icon with multiple accounts
* 5 floating templates
* 3 shortcode templates
* 3 Gutenberg block templates
* Color and position customization

== Upgrade Notice ==

= 1.1.0 =
Clear page and asset caches. Existing placements stay in place. Check drafts that already contain literal {title} or {url}, as these now expand.

= 1.0.8 =
Clear page and asset caches after updating. Test existing buttons on mobile and desktop. No post edits required.

= 1.0.0 =
Initial release.

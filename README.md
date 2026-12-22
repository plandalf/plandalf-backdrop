# Plandalf for Backdrop CMS

Add a Buy button, an inline Checkout or a Deadline timer to a Backdrop 1.x layout or post. Sellers need a Plandalf account. Checkouts are **Free for your first $2k in sales**.

## Install

1. Download `plandalf.zip` from the [latest release](https://github.com/plandalf/plandalf-backdrop/releases/latest).
2. With Project Installer enabled, visit `admin/installer/manual`, upload the archive and install it. Alternatively, extract the `plandalf` folder into `modules`.
3. Enable Plandalf at `admin/modules` and save. Both placement methods are ready.
4. With the Administer site configuration permission, visit `admin/config/services/plandalf`. Use `admin.plandalf.dev` for Checkouts or enter your shop host under `plandalf.dev`, without a scheme, port or path. **Deadline timers require your shop’s own host.**
5. Change Live to Test and save before testing. Check the mode of each Checkout before switching to Live.

The setup guide with screenshots is at [plandalf.com/docs/websites/backdrop](https://plandalf.com/docs/websites/backdrop).

## Place a block

At `admin/structure/layouts`, edit the layout and add a block in the content region. Choose **Plandalf Buy button**, **Plandalf inline Checkout** or **Plandalf Deadline timer**. Enter the slug from Plandalf. For a button, enter the text buyers will see. Set visibility by URL path if needed. Save the block and layout, then check the page signed out.

## Place a tag in a post

Use Basic (filtered_html) or Raw HTML (full_html). Put each tag in its own paragraph. Replace the example slugs with yours. Straight and curly quotes both work.

    [plandalf_checkout slug="course" label="Join the course"]
    [plandalf_embed slug="course"]
    [plandalf_timer slug="sale"]

For another trusted format, edit it at `admin/config/content/formats`, enable **Display Plandalf Checkouts and Deadline timers**, order it after HTML filtering and save.

Both Checkout tags accept `mode="test"` or `mode="live"` to override the site default. The button accepts a frame (modal, slideout, bottom or fullscreen), size and CSS class, plus `timer="sale"` to charge a Deadline timer’s current price. The timer accepts a frame (inline, bar or banner).

## Visitor requests

The browser loads `https://<host>/js/plandalf-sdk.js` asynchronously once per page containing a Plandalf element. **Load on every page** also loads it on other pages and starts off. The script runs in the page and can contact Plandalf and payment services. The module makes no server requests to Plandalf and stores no account credentials. If you enforce a content security policy, review [Plandalf’s policy list](https://plandalf.com/docs/help/troubleshooting#csp).

## Test before you sell

Test needs your site's address in Plandalf under **Settings → Advanced → Test domains**, and a Stripe test account. Without both, buyers get a live checkout even when the mode is Test. Look for the yellow **Test mode** strip before you pay with a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).

## Removal

Remove tags from posts to avoid displaying their source text. Disable and uninstall Plandalf before deleting its folder. Backdrop removes the layout blocks on uninstall.

## Maintainer and licence

Mitchell Flindell, Plandalf. Original Backdrop module. GPL-2.0-or-later. See LICENSE.txt. Mountain logo by Plandalf.

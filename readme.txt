=== BD COD Suite – Cash on Delivery for Bangladesh ===
Contributors: smrabby
Tags: woocommerce, cash on delivery, cod, bangladesh, fake order
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

COD toolkit for Bangladeshi WooCommerce stores: BD mobile validation, 64-district checkout, delivery charges and fake-order blocker.

== Description ==

BD COD Suite is built for Bangladeshi online shops that live on Cash on Delivery. It fixes the everyday COD problems: wrong mobile numbers, unclear addresses, fake orders, and delivery-charge confusion.

**Checkout & address**
* Bangladeshi mobile validation (01[3-9] format) with automatic normalization of +880 numbers
* 64-district dropdown plus an upazila/area field
* District-based delivery charges: inside/outside Dhaka, with an optional per-district charge table
* Works with both classic and block checkout

**Fake-order protection**
* Mobile-number blacklist
* Per-number daily order limit
* Advance delivery-charge TrxID requirement for COD orders, with duplicate-TrxID blocking
* Repeat-customer whitelist (successful past delivery = no advance needed)
* Steadfast courier success-ratio check with a minimum-ratio blocker (uses your own API keys)
* Optional OTP verification using your own SMS API
* WhatsApp order-confirmation button on the thank-you page
* Block log in settings

**Admin**
* Bangla settings page
* District, area, TrxID and success ratio shown on the order page

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/` or install via the Plugins screen.
2. Activate BD COD Suite (WooCommerce must be active).
3. Go to Settings → BD COD Suite and set your delivery charges.
4. Add the "BD COD Delivery" shipping method to your shipping zone.

== Frequently Asked Questions ==

= Does it work with block checkout? =
Yes. District/area fields and phone validation work in block checkout too.

= Do I need an SMS account for OTP? =
OTP is optional and off by default. If you enable it, it uses your own SMS API URL and key.

= How does the courier success ratio work? =
Add your Steadfast API key and secret. The plugin checks the customer's delivery success ratio and can block orders below your minimum.

== Screenshots ==

1. Bangla settings page
2. Checkout with district dropdown
3. Order page with TrxID and success ratio

== Changelog ==

= 1.4.5 =
* Admin menu order polish (COD, Gateway, Invoice).

= 1.4.4 =
* Fixed shared BD Plugins admin menu so all submenus appear when multiple BD plugins are active.

= 1.4.3 =
* WordPress.org submission polish: text domain, escaping and CSV export fixes.

= 1.4.2 =
* Fix: district charges now survive settings import.

= 1.4.1 =
* English translations completed for the settings export/import box.

= 1.4.0 =
* Partial advance payments (delivery charge or fixed amount) with due tracking on orders; Overview analytics (orders today, COD today, advance collected, blocked total); settings export/import (JSON); EN/BN language toggle.

= 1.3.4 =
* EN + BN labels now cover all 64 districts (Munshiganj, Nawabganj, Rangamati spelling variants).

= 1.3.3 =
* District dropdown labels now show EN + BN even on Bangla-locale sites.

= 1.3.2 =
* District resolution hardened: state codes with or without the BD- prefix, Bangla names and "Name (বাংলা)" labels all resolve to the district for charge lookup; orders store the district name instead of the raw state code.

= 1.3.1 =
* Block checkout fixes: district charges now resolve WooCommerce state codes (BD-xx) to district names; district labels show EN + BN; custom checkout fields and OTP render on block checkout; OTP validation only runs when the SMS API is configured (with an admin warning otherwise); TrxID field required state matches the setting.

= 1.3.0 =
* New Checkout Editor submenu: show/hide, required, custom labels, width and order for checkout fields; add custom fields (text/select/textarea/checkbox) saved to orders; one-click BD Simple Checkout preset and reset.

= 1.2.7 =
* Overview plugin cards now show each plugin's own logo.

= 1.2.6 =
* Overview: inactive suite plugins can be activated, and missing ones installed/downloaded, directly from the Overview cards. Overview works with any single suite plugin active.

= 1.2.5 =
* Overview cards redesigned (gradient support card, service checklist, developer stats).

= 1.2.4 =
* Block Log: unblock any phone/email (they can order again), delete individual records, download the log as CSV, and re-block from the unblocked list. Log now records the customer email too.

= 1.2.3 =
* Overview page now includes support, services and developer cards.

= 1.2.2 =
* Block Log moved to its own submenu page under BD Plugins (latest 100 records + clear log button).

= 1.2.1 =
* District search now matches Bangla names too (type গোপালগঞ্জ to find Gopalganj) and shows EN + BN; checkout district list shows both languages; table padding improved.

= 1.2.0 =
* District picker is now a clean searchable dropdown. Settings moved under the new shared "BD Plugins" admin menu.

= 1.1.0 =
* District charges now use an add/edit/delete table with a searchable district dropdown (64 districts) instead of the plain textarea. Existing District=Charge entries are migrated automatically.

= 1.0.0 =
* Initial release

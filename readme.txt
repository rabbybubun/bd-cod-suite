=== BD COD Suite – Cash on Delivery for Bangladesh ===
Contributors: smrabby
Tags: woocommerce, cash on delivery, cod, bangladesh, fake order
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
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

= 1.0.0 =
* Initial release

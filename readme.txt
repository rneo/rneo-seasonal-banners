=== Rneo Seasonal Banners ===
Contributors: rneo83
Tags: banner, notification bar, announcement, countdown, schedule
Requires at least: 4.9
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 2.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Closable banners at the top or bottom of the page, each with its own content, look, pages and display dates.

== Description ==

Create as many banners as you need and let each one appear on its own dates. Banners can return every year.

* Templates: Christmas, New Year, Valentines, Easter, Vacation, Black Friday, Business break and your own.
* Position at the top of the page or at the bottom of the screen.
* Start and end dates, yearly repeating and a countdown to the end.
* Whole site, home page, selected pages or exclusions; hiding on phones or larger screens.
* Background image and colors, font size, alignment, spacing and bold text color, link button.
* Live preview and a preview visible only to you.
* Optional statistics of views, closings and clicks.
* Export and import.
* Works with WPML and Polylang.

One banner is shown at a time: the first on the list that fits the page, the device and the dates and was not closed.

= Privacy =

The plugin sets one cookie after a visitor closes a banner: rneowp_banner_closed_(number). It keeps a hash of the banner content, for 30 days by default. Statistics are off by default and are stored as daily totals in your database for 90 days. No personal data is collected and no visitor data is sent to external servers. To look for new versions, your site downloads a small file from GitHub (github.com) a few times a day.

== Installation ==

1. Install and activate the plugin.
2. Go to Appearance > Seasonal Banners.
3. Add a banner from a template, edit it and enable it.

== Frequently Asked Questions ==

= The banner is closed and does not come back. Why? =

A closed banner stays hidden for the set number of days. It is shown again when its content or button changes.

= Does it work with page cache? =

Yes. The cache of popular plugins is cleared after saving and on the banner dates. The choice of the banner is made in the browser.

== Changelog ==

= 2.4.0 =
* Updates from the WordPress dashboard: new versions are downloaded from GitHub.

= 2.3.0 =
* Text settings (font size, line height, alignment, spacing, bold text color and size), close icon position and size, and own breakpoints instead of custom CSS.
* The settings page moved to Appearance > Seasonal Banners.
* Statistics requests are checked with a nonce.
* Import accepts only .json files up to 1 MB and sanitizes unrecognized old CSS.

= 2.2.0 =
* Banner position: top or bottom.
* Protection against two active copies of the plugin.

= 2.1.1 =
* Escaping of texts in the panel.

= 2.1.0 =
* Yearly repeating, countdown, new templates, statistics and dragging on the list, overlap warning.

= 2.0.0 =
* Several banners with their own dates, templates, statistics per banner.
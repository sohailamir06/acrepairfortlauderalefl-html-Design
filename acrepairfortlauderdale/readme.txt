=== AC Repair Fort Lauderdale ===
Contributors: acrepairfortlauderdale
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Custom WordPress theme for AC Repair Fort Lauderdale, built from the finished HTML design.

== Description ==

The theme reproduces the HTML site exactly: the same markup, CSS, JavaScript, fonts, icons and images.
It contains:

* Header with top bar, logo, main menu, mobile menu; footer with three menus/lists.
* Home page and the "Design sections (full width)" page template for the service, contact and testimonials pages.
* Blog list (latest article + cards, page links), single article (contents list, tags, previous/next, related articles), archives, search and 404 pages.
* "Request a free estimate" form that emails each request and keeps a copy under "Estimate requests" in the admin.
* Search engine titles, descriptions, social tags and structured data (switched off automatically when Yoast SEO, Rank Math, AIOSEO, SEOPress or The SEO Framework is active).
* Site setup page that imports all pages, 147 blog articles with their photos, and the menus.

== Installation ==

1. In WordPress go to Appearance > Themes > Add New Theme > Upload Theme, choose acrepairfortlauderdale.zip and click Install Now, then Activate.
2. Go to Appearance > Site setup and click "Import site content". Keep the page open until it says "Finished" (about one to two minutes).
   The import sets permalinks to "Post name", so the addresses are the same as the live site (/air-conditioning/, /contact-us/, /blog/ ...).
   It can be run again safely: what already exists is kept, unless "Update" is ticked.
3. Go to Appearance > Customize > AC Repair theme and check the phone number, address and the email address that receives estimate requests.
4. Make sure the site can send email. Many hosts need an SMTP plugin (for example "WP Mail SMTP"). Requests that could not be emailed are still kept under "Estimate requests", and a warning appears on the Dashboard.

== Editing the site ==

* Business details (phone, address, hours, top bar texts, social links, footer text, form email, blog heading): Appearance > Customize > AC Repair theme.
* Logo and browser icon: Appearance > Customize > Site Identity.
* Menus: Appearance > Menus (locations "Main menu", "Footer: Services", "Footer: bottom line").
* Pages: Pages > edit a page. Each section of the design is a Custom HTML block; click it to change texts, links or image addresses, or use Preview to see it. Blocks can be moved, copied or removed.
* The estimate form inside a page is the shortcode [acrfl_estimate_form id="..." title="..."]. It can be placed in any page.
* Articles: Posts. Imported articles open as a Classic block. New articles can use normal blocks. The "Featured image" is shown on the cards and at the top of the article.
* Search engine title and description: the "Search engine" box under the editor of every page and article.
* Blog list: articles on page 1 and on the next pages can be changed in Customize > AC Repair theme > Blog page.

== Frequently Asked Questions ==

= The form says "This page was open too long" =
The form uses a WordPress security code that expires after about a day. If a caching plugin keeps pages longer than 10 hours, exclude the home and contact pages from the cache, or lower the cache time.

= Can I use Yoast SEO? =
Yes. The theme then stops printing its own titles, descriptions and structured data, so nothing is doubled. Copy the "Search engine" texts into Yoast if you want to keep them.

== Changelog ==

= 1.0.0 =
* First version, converted from the HTML site.

== Copyright ==

AC Repair Fort Lauderdale WordPress Theme, Copyright 2026 AC Repair Fort Lauderdale.
This theme is distributed under the terms of the GNU GPL version 2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License
as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.
This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

== Resources ==

* Fonts (assets/fonts): Ubuntu and Ubuntu Condensed, Ubuntu Font Licence 1.0; Lato and Khand, SIL Open Font License 1.1. Served from the theme instead of Google Fonts.
* Icons: inline SVG drawn for this design, GPLv2 or later.
* Photos, logo and coupon images (assets/images): belong to AC Repair Fort Lauderdale and come from its website. They are not covered by the GPL licence above.

# AC Repair Fort Lauderdale — HTML pages

Static HTML build of the redesign, one file per page, named after each page's live URL.

| File | Live URL |
|---|---|
| index.html | / |
| air-conditioning.html | /air-conditioning/ |
| air-duct-cleaning.html | /air-duct-cleaning/ |
| heat-pump-repair.html | /heat-pump-repair/ |
| blog.html | /blog/ |
| efficient-hvac-ductwork-maintenance-tips.html | /efficient-hvac-ductwork-maintenance-tips/ (single-post template) |
| fort-lauderdale-emergency-ac-services-for-homes.html | /fort-lauderdale-emergency-ac-services-for-homes/ (single-post template) |
| contact-us.html | /contact-us/ |
| testimonials.html | /testimonials/ |

Shared files: `assets/css/style.css` (all styles, design tokens at the top) and `assets/js/main.js` (mobile menu, sticky header, back-to-top, form check).

Open `index.html` in a browser. Pages link to each other by file name; in WordPress these become the original permalinks.

## Notes

- Content is the live site's existing copy. Headings were only re-cased (e.g. "air Conditioning" → "Air Conditioning", "24 * 7" → "24/7").
- Images are stored locally in `assets/images/` (`brands/`, `coupons/`, `promos/`), downloaded from the live site. Only the JSON-LD structured data keeps absolute live image URLs, as search engines require.
- Blog posts other than the two included, and blog pages 2–14, link to the live site.
- The forms post to `send-form.php`, which emails support@acrepairfortlauderalefl.com (change the address at the top of that file). It needs hosting with PHP and working mail, so it does not send when the pages are opened as local files. If the site moves into WordPress, use the form plugin instead.
- The FAQ answers are taken from existing site content; the owner should approve them before launch.
- Testimonials: the homepage section is commented out and testimonials.html shows a "coming soon" panel until genuine reviews are supplied.
- The map is pointed at 1010 Seminole Dr Unit 409 (the live embed is centred far west of Fort Lauderdale).
- The email address is commented out on contact-us.html until the owner confirms it (the live site hides it).
- `index.html` includes HVACBusiness and FAQPage structured data; in WordPress, keep Yoast for titles and meta.

# wordpress-seo-schema-helper

Lightweight WordPress plugin outputting clean JSON-LD `WebSite` and `WebPage` structured data in `wp_head` for Technical SEO.

## Features
- **Zero Bloat:** Single-file drop-in WordPress plugin with no external dependencies or database tables.
- **Dynamic JSON-LD Output:** Automatically outputs `WebSite` schema on the front page and `WebPage` schema on inner pages/posts.
- **Clean Escaping:** Uses WordPress `wp_json_encode` with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE`.
- **Safe Direct-Access Guard:** Prevents direct file execution outside WordPress (`ABSPATH`).

## Installation
1. Download or zip `wp-seo-schema-helper.php` into a folder named `wp-seo-schema-helper/`.
2. Upload the folder to `/wp-content/plugins/` (or upload the `.zip` via **Plugins → Add New → Upload Plugin** in WordPress Admin).
3. Activate **WP SEO Schema Helper** from the **Plugins** menu.
4. View page source or test with Google Rich Results Test to verify the `<script type="application/ld+json">` tag in `<head>`.

## Customization
- Adjust the hook priority (`20`) on `add_action('wp_head', ..., 20)` to control placement in `<head>`.
- Extend `$schema` with `Organization`, `sameAs` social links, or `SearchAction` fields as needed for your site.

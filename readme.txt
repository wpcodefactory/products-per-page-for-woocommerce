=== Number of Products per Page - Pagination Manager for WooCommerce ===
Contributors: wpcodefactory, anbinder, karzin, omardabbas
Tags: woocommerce, products per page, ecommerce
Requires at least: 4.7
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.0.1
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Let shoppers choose how many products they see on a page: a products per page selector for WooCommerce.

== Description ==

**Number of Products per Page - Pagination Manager for WooCommerce** adds a **products per page selector** to your shop, category, tag and search pages. The shopper picks 12, 24 or 48 products, and the store remembers the choice.

You also set the **default number of products per page**, without code and for any theme.

### &#9989; Main Features ###

* **Set the number of products per page**: one default number for the shop, category, tag and search pages.
* **Your own options**: any numbers, with any titles, and "All" if you want it.
* **Dropdown box** or **radio buttons**.
* **Many positions**: before products, after products, next to the page numbers, or a custom position of your theme.
* **Shortcode** `[alg_wc_products_per_page]` for any place, also in **page builders** such as Elementor, and on pages with `[products paginate="true"]`.
* **Works with block themes** and classic themes.
* **Remembers the choice** of the shopper (cookie and session).
* **Only your options**: ignore other numbers in the address of a page, so nobody can load all your products at once with a link.
* **Hide when not needed**: no selector when all products fit on one page.
* **Choose the pages**: show the selector on some pages only.
* **Your own text**: "Products 1 - 12 from 324", with your own HTML and classes.
* **WPML** and **Polylang** compatible.

### &#127942; Premium Version ###

[Number of Products per Page - Pagination Manager for WooCommerce Pro](https://wpfactory.com/item/products-per-page-woocommerce/) also has:

* **Phones**: own options and default number for phones, for example 8 on a phone and 24 on a computer.
* **Categories, tags and brands**: own options and default number for each of them.
* **No page reload**: the new number of products shows without loading the page again.
* **Buttons or links**: show the options in a row, 12, 24, 48, in place of the dropdown.
* "Products per Page" **widget** for the sidebar.

### &#128472; Feedback ###

* We are open to your suggestions and feedback. Thank you for using or trying out one of our plugins!
* [Visit plugin site](https://wpfactory.com/item/products-per-page-woocommerce/).

### &#8505; More ###

* The plugin is **"High-Performance Order Storage (HPOS)"** compatible.

== Installation ==

1. Upload the entire plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the "Plugins" menu in WordPress.
3. Start by visiting plugin settings at "WPFactory > Products per Page".

== Frequently Asked Questions ==

= How do I change the number of products per page in WooCommerce? =

Go to "WPFactory > Products per Page" and set the "Default option". It replaces the number of your theme.

= Can I put the selector in another place? =

Yes. Choose other positions in the settings, or add the `[alg_wc_products_per_page]` shortcode.

= Does it work with block themes? =

Yes. The selector shows in the product catalog of block themes too.

= Can shoppers see all products on one page? =

Yes, add the option `All|-1`. In a store with many products this makes a slow page, so new stores start without it.

= I updated from version 2. What changes in my store? =

Your settings and your selector stay the same. The new switches are off in stores that used the plugin before, so you can turn them on when you want.

== Screenshots ==

1. The selector in the shop
2. General settings
3. Advanced settings

== Changelog ==

= 3.0.1 - 28/12/2026 =
* Fix - Picking a number does not add a product to the cart again (form method "GET").
* Fix - Security: HTML in the attributes of the `[alg_wc_products_per_page]` shortcode is cleaned (WordPress before 7.1.5).

= 3.0.0 - 27/12/2026 =
* Fix - Security: Text from the address of a page is not run as a shortcode in the form (form method "GET").
* Fix - A page could stop working when the cookie expiration time was empty.
* Fix - Form: Filters with several values, and quotes, are kept in the form.
* Fix - Form: The page number is not sent with plain permalinks.
* Fix - Shortcode: `[alg_wc_products_per_page]` shows on pages with `[products paginate="true"]`.
* Fix - The selector is not shown on pages where it has no effect ("Scopes" and "Apply in WooCommerce shortcodes" options).
* Fix - Radio buttons: Every button has its own ID.
* Fix - The current number is always in the list.
* Fix - Cookie: Saved for the current site only. The cookie of older versions is removed.
* Dev - "Only these options" option added.
* Dev - "Hide when not needed" option added.
* Dev - Advanced - "Keep the limit of shortcodes" option added.
* Dev - Advanced - Scopes - "When Require has several pages" option added.
* Dev - Accessibility: The selector has a name for screen readers, and a button for browsers without JavaScript.
* Dev - New look of the settings page.
* Dev - New stores start with the numbers of their theme.
* Dev - WPFactory Cross-Selling - Library updated (to v1.2.4).
* Requires at least: 4.7.
* Tested up to: 7.2.

= 2.6.0 - 12/11/2026 =
* Dev - Ensure the `product-page` URL parameter is not passed in the products-per-page form.
* Dev - Coding standards improved.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.4).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.7).
* Dev - WPFactory Key Manager - Library updated (to v1.1.1).
* WC tested up to: 11.3.
* Requires PHP: 7.4.

= 2.5.6 - 21/08/2026 =
* Dev - Advanced Options - Scopes - Functions allow-listed.
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.4).
* Dev - WPFactory Key Manager - Library updated (to v1.1.0).
* Tested up to: 7.1.

= 2.5.5 - 12/08/2026 =
* Dev - "Select options" option moved to the free plugin version.
* Dev - Advanced Options - "Custom CSS" option removed.
* Dev - WPFactory Admin Menu - Library updated (to v1.1.2).
* Dev - WPFactory Cross-Selling - Library updated (to v1.1.3).
* Dev - WPFactory Key Manager - Library updated (to v1.0.9).
* Dev - Coding standards improved.
* WC tested up to: 11.0.

= 2.5.4 - 23/05/2026 =
* Tested up to: 7.0.
* WC tested up to: 10.7.

= 2.5.3 - 18/11/2025 =
* Fix - Apply shortcodes early in the `template` (for the `[alg_wc_ppp_translate]` shortcode).
* Dev - WPFactory Recommendations - Library updated (to v1.0.6).
* Dev - Coding standards improved.
* WC tested up to: 10.3.

= 2.5.2 - 11/09/2025 =
* WC tested up to: 10.1.

= 2.5.1 - 10/07/2025 =
* Dev - WPFactory Admin Menu - Library updated.
* Dev - WPFactory Admin Menu - Plugin icon added.
* WC tested up to: 9.9.

= 2.5.0 - 29/04/2025 =
* Fix - Translation loading fixed.
* Dev - Security - Output escaped.
* Dev - Key Manager - Library updated.
* WC tested up to: 9.8.
* Tested up to: 6.8.

= 2.4.0 - 10/01/2025 =
* Dev - Security - Output escaped.
* Dev - Security - Input sanitized.
* Dev - Recommendations - Library updated.
* Dev - Key Manager - Library updated.
* Dev - Composer - `autoloader-suffix` param added.
* Dev - Code refactoring.
* Dev - Coding standards improved.
* WC tested up to: 9.5.
* Tested up to: 6.7.
* Plugin name updated.

= 2.3.1 - 30/10/2024 =
* Dev - Code refactoring.

= 2.3.0 - 29/10/2024 =
* Dev - Plugin settings moved to the "WPFactory" menu.
* Dev - "Recommendations" added.
* Dev - "Key Manager" added.
* Dev - `alg-wc-products-per-page-form` HTML class added.
* Dev - WooCommerce "Pagination" template updated.
* Dev - Code refactoring.
* WC tested up to: 9.3.

= 2.2.1 - 31/07/2024 =
* WC tested up to: 9.1.
* Tested up to: 6.6.
* WooCommerce added to the "Requires Plugins" (plugin header).

= 2.2.0 - 19/02/2024 =
* Dev - PHP 8.2 compatibility - "Creation of dynamic property is deprecated" notice fixed.
* Dev - "High-Performance Order Storage (HPOS)" compatibility.
* WC tested up to: 8.6.
* Tested up to: 6.4.

= 2.1.4 - 03/10/2023 =
* Plugin author updated.

= 2.1.3 - 26/09/2023 =
* WC tested up to: 8.1.
* Tested up to: 6.3.
* Plugin icon, banner updated.

= 2.1.2 - 18/06/2023 =
* WC tested up to: 7.8.
* Tested up to: 6.2.

= 2.1.1 - 18/05/2022 =
* Dev - Developers - `alg_wc_products_per_page_replace_pagination_template` filter added.
* WC tested up to: 6.5.

= 2.1.0 - 08/02/2022 =
* Dev - Advanced Options - "Scopes" options added.
* Dev - Advanced Options - "Apply in WooCommerce shortcodes" option added (defaults to `yes`).
* Dev - GitHub deploy script added.
* Tested up to: 5.9.
* WC tested up to: 6.1.

= 2.0.1 - 18/01/2022 =
* Dev - Save in session - Additional safe-checks added.
* Dev - Code refactoring.
* WC tested up to: 6.0.

= 2.0.0 - 23/09/2021 =
* Dev - Template Options - Template - `%radio%` placeholder (and "Radio glue" option) added.
* Dev - Template Options - Template - `%select_form%` placeholder renamed to `%dropdown%` (`%select_form%` is still supported though).
* Dev - Position Options - "Before pagination" and "After pagination" positions added (compatible with the "Product Filters for WooCommerce" plugin (https://woocommerce.com/products/product-filters/)).
* Dev - Advanced Options - "Custom CSS" option added.
* Dev - Advanced Options - Form method - GET - Passing all URL params via hidden fields now.
* Dev - Advanced Options - "Save in session" options added (defaults to `yes`). I.e., storing selected "products per page" value in session as well now.
* Dev - WooCommerce `[products]` shortcode compatibility added.
* Dev - Cookie is (maybe) set on the `init` action now.
* Dev - Not escaping the current URL in "products per page" form now.
* Dev - All admin settings input is properly sanitized now.
* Dev - Admin settings descriptions updated.
* Dev - Admin settings rearranged: "Advanced" section added.
* Dev - Code refactoring.
* WC tested up to: 5.7.

= 1.6.0 - 03/09/2021 =
* Dev - "JetWooBuilder For Elementor" plugin (by Crocoblock) compatibility added.
* Dev - Plugin is initialized on the `plugins_loaded` action now.
* Dev - Code refactoring.
* Tested up to: 5.8.
* WC tested up to: 5.6.

= 1.5.0 - 25/03/2021 =
* Dev - Ensuring that HTML `id` attribute for the `select` tag is unique (in case if multiple "products per page" forms are displayed on the same page).
* Dev - Position Options - "Position priority" is now separate for each position.
* Dev - Position Options - Custom position(s) - Now allows setting priority (with vertical bar `|`).
* Dev - Position Options - "Widget" option added.
* Dev - Advanced Options - "Form method" option added (defaults to `POST`).
* Dev - Shortcodes - `[alg_wc_products_per_page]` (and `[alg_wc_ppp_form]` alias) shortcode added.
* Dev - Code refactoring.

= 1.4.0 - 23/03/2021 =
* Dev - Position Options - Position(s) - New positions added: "Before main content", "In archive description" and "After main content".
* Dev - Position Options - "Custom position(s)" option added.
* Dev - Localisation - `load_plugin_textdomain()` to move to the `init` hook.
* Dev - Code refactoring.
* Dev - Admin settings restyled; descriptions updated.
* Tested up to: 5.7.
* WC tested up to: 5.1.

= 1.3.2 - 22/12/2020 =
* Dev - `[alg_wc_ppp_translate]` shortcode added. Shortcodes are now processed when outputting the "products per page" form.
* Tested up to: 5.6.
* WC tested up to: 4.8.

= 1.3.1 - 13/10/2020 =
* Fix - Checking if any products will be displayed before outputting the "products per page" form (e.g., fixes the issue when only subcategories are displayed).
* Tested up to: 5.5.
* WC tested up to: 4.5.

= 1.3.0 - 07/04/2020 =
* Fix - Admin "reset settings" notice fixed.
* Dev - Code refactoring.
* Dev - Admin settings descriptions updated.
* Tested up to: 5.4.
* WC tested up to: 4.0.

= 1.2.0 - 29/10/2019 =
* Fix - Correctly removing page num for pretty permalinks now.
* Fix - Template Options - Template - `%select_form%` fixed.
* Dev - Template Options - "Select class", "Select style", "Before HTML" and "After HTML" options added.
* Dev - Advanced Options - "Enable cookie" and "Cookie expiration time" options added.
* Dev - Code refactoring.
* Dev - Admin settings restyled; descriptions updated.
* Dev - Plugin URI updated.
* WC tested up to: 3.7.
* Tested up to: 5.2.

= 1.1.1 - 23/07/2017 =
* Dev - POT file added.
* Dev - Link updated.
* Dev - Plugin header ("Text Domain" etc.) updated.

= 1.1.0 - 16/01/2017 =
* Fix - "Is plugin enabled" check fixed.
* Dev - "Reset Section Settings" added.
* Tweak - Donate link added.

= 1.0.0 - 29/12/2016 =
* Initial Release.

== Upgrade Notice ==

= 1.0.0 =
This is the first release of the plugin.

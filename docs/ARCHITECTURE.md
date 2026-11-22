# Architecture

## Bootstrap and request lifecycle

[advanced-store-locator.php](../advanced-store-locator.php) guards direct execution with `ABSPATH`, defines `ASL_VERSION`, `ASL_PLUGIN_DIR` and `ASL_PLUGIN_URL`, and requires the loader. It registers `ASL_Activator::activate` and `ASL_Deactivator::deactivate` against the main plugin file. Both callbacks are empty. The global `asl_run_plugin()` immediately constructs `ASL_Loader` and calls `run()`.

The [loader](../includes/class-asl-loader.php) includes the component files eagerly. On each plugin load it constructs admin, public, API, AJAX, shortcode and template objects. The loader attaches menu and asset callbacks directly. Other registrations occur inside constructors. `ASL_API` has no methods. `ASL_Helper` is outside the include graph. [Hook and callback index](DEVELOPER-GUIDE.md)

## Write paths and data model

[ASL_Admin](../includes/class-asl-admin.php) registers both content types at `init`. Each store is one row in the site's posts table. Its ID joins metadata and facility assignments. Core taxonomy storage uses terms, term_taxonomy and term_relationships. Database prefixes follow the WordPress installation. No geographic table, spatial index or plugin-owned schema is created.

| Store Details field | Post meta | Reader |
| --- | --- | --- |
| Street, city, country | `_asl_street`, `_asl_city`, `_asl_country` | Cards and details |
| Phone | `_asl_phone` | Store editor |
| Prices URL | `_asl_prices` | Detail panel |
| Navigate URL | `_asl_navigate` | Cards and detail panel |
| Contact URL | `_asl_contact` | Detail panel |
| Additional Content | `_asl_content` | Detail panel article |
| Hidden latitude and longitude | `_asl_lat`, `_asl_lng` | Marker query and nearby SQL |

`asl_render_metabox` renders corresponding form names without the leading underscore. The admin script fills coordinates from place geometry and fills locality and country when returned. `asl_save_metabox` checks the nonce, autosave flag and edit capability. It updates only submitted fields, applying `sanitize_text_field` to each. It writes additional content again with `wp_kses_post` to preserve allowed HTML.

The [settings form](../admin/partials/admin-settings-page.php) posts through WordPress to `ASL_Admin::asl_save_api_key`. Values live in the site's options table. `asl_google_api_key` supplies the Maps script URL in both contexts. `asl_store_logo` holds an attachment URL selected with `wp.media`. Remove clears the form value and Save persists it. The handler redirects to the referrer with `settings-updated=true`. It creates no default records.

## Read paths

1. **Initial page.** `ASL_Shortcode::store_locator_callback` buffers the [shortcode template](../includes/templates/shortcode-store-locator.php). It fetches all facility terms including empty ones, lists stores using `get_posts` with the default published status, and fetches assigned IDs for each card's `data-facility` attribute.
2. **Map.** `ASL_Shortcode::asl_render_map_div` separately queries all published stores, reads coordinate meta and emits JSON records containing ID, title, latitude and longitude into `data-coords`. `data-marker-icon` carries the optional URL. `initASLMap` centers at zoom 12 on the first record, adds one marker per record and scales a custom icon to 60 × 60 pixels. Empty coordinate arrays skip map construction. [PHP producer](../includes/class-asl-shortcode.php) · [Browser consumer](../public/js/public-scripts.js)
3. **Nearby search.** `aslInitGmapAutocomplete` stores the selected place coordinates in hidden fields. The click handler posts them to `aslLocal.ajax_url`. `ASL_Ajax::asl_search_stores` casts the inputs to floats and uses a prepared query joining `$wpdb->posts` to `$wpdb->postmeta` twice. The spherical law of cosines uses Earth radius 6371 km, filters published stores with `distance < 10` and sorts ascending. Both coordinate meta rows must exist. The response replaces the card list only. [AJAX handlers](../includes/class-asl-ajax.php)
4. **Facility selection.** A delegated change handler compares checked term IDs with each rendered card. Clearing all checks shows all current cards. It makes no network request.
5. **Detail panel.** A card or marker calls `aslStoreDetails`. The browser opens the panel, fetches by store ID and inserts the response as HTML. The handler reads post meta and all taxonomy terms. Closing removes the active class. Navigation, pricing and contact follow saved URLs directly.

## Theme and service boundaries

[ASL_Page_Template](../includes/class-asl-page-template.php) returns the incoming template list unchanged. Its selection filter can still substitute the bundled [page wrapper](../includes/templates/template-asl-stores.php) for a singular page already carrying the exact template slug. The wrapper calls the theme header and footer, displays the title and runs the content loop. The page content must supply the shortcode for a locator to appear.

[ASL_Public::enqueue_scripts](../includes/class-asl-public.php) supplies the site's AJAX URL via `wp_localize_script`. Frontend and admin enqueues request Google's Maps JavaScript with Places. Location suggestions depend on that browser service. Nearby distance calculation runs in the WordPress database. The public stylesheet imports Google Fonts and the public enqueue also requests icon CSS from cdnjs. No server-side Google geocoding client or scheduled synchronization appears in the source.

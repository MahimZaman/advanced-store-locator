# Advanced Store Locator

Advanced Store Locator lets WordPress editors publish store locations and lets visitors browse a map, find nearby stores and open store details. The main file is [advanced-store-locator.php](advanced-store-locator.php). Its header names Mahim Zaman as author, declares version `1.0.0`, text domain `advanced-store-locator` and domain path `/languages`. The header and `ASL_VERSION` agree. This documentation describes the checked-in implementation. Live WordPress, browser and provider behavior has not been tested.

## Installation and first locator

1. Place the plugin directory in `wp-content/plugins/advanced-store-locator/` with the main PHP file directly inside it. Activate **Advanced Store Locator** on the WordPress Plugins screen.
2. Open **Stores → Settings** with the `manage_options` capability. Enter a Google Maps JavaScript API key configured for the site and the Places autocomplete service used by this plugin. Optionally use **Upload Logo** to select a map marker from the WordPress media library. Click **Save Settings**.
3. Under **Stores → Facility**, create the facility terms you want visitors to filter by. In **Stores → Add New Store**, enter a title, assign facilities and fill in **Store Details**. Select a street suggestion so Places supplies coordinates. Review city and country. Enter the desired pricing, navigation and contact URLs and additional information, then publish.
4. Put `[store_locator]` once in a WordPress page, for example in a Shortcode block, and publish the page. The shortcode accepts no implemented attributes. It works through the normal page content renderer. A dedicated page template is unnecessary.

### Runtime dependencies

The code relies on WordPress core, its database and jQuery. Nearby search uses SQL trigonometric functions. Admin image selection uses `wp.media`. The browser loads Maps JavaScript with `libraries=places` from Google, Font Awesome 7.0.0 CSS from cdnjs for icons, and Glory from Google Fonts. Store links open editor-supplied destinations. Account provisioning, provider permissions, network access and quota are deployment concerns. The repository declares no minimum WordPress, PHP or database version, tested compatibility matrix, package install or build step.

## Visitor experience

The sidebar initially lists published stores, including stores without usable marker coordinates. The map centers on the first eligible marker. Selecting a Places suggestion and pressing the search button replaces the list with stores strictly within 10 km, nearest first. The radius is fixed and distances are not displayed. Facility checkboxes show cards matching **any** selected term. Search and facility changes leave existing map markers in place. A new search replaces the cards without reapplying checked filters.

**View Info** and marker clicks open the same detail panel with address, pricing, navigation, contact and additional content. Its facilities section currently lists every facility term. Phone is stored in the editor only. The small-screen filter control toggles the sidebar below 768 px.

## WordPress interfaces and storage

| Interface | Access and behavior |
| --- | --- |
| Post type and taxonomy | `asl-stores` is public, supports title, has an archive and uses rewrite slug `stores`. The hierarchical `asl-store-facility` taxonomy uses `store-facility` and adds an admin column. |
| REST and blocks | Both types set `show_in_rest`. With standard core routing their collections are `/wp/v2/asl-stores` and `/wp/v2/asl-store-facility` relative to the site's REST root. No plugin-defined REST routes, REST meta registration or custom blocks were found. |
| AJAX search | POST to `admin-ajax.php` with `action=asl_search_stores`, `lat` and `lng`. Returns HTML cards or an empty-result message. |
| AJAX details | GET from `admin-ajax.php` with `action=asl_get_store` and `id`. Returns HTML on success and a WordPress JSON error for an invalid ID or missing/wrong-type post. Both AJAX actions accept signed-in and anonymous requests. |
| Settings | Authenticated POST to `admin-post.php` with `action=asl_save_api_key`, form nonce and `manage_options`. Stores the options `asl_google_api_key` and `asl_store_logo`. |
| Persistence and lifecycle | Uses core posts, post meta, taxonomy relationships and options. No custom tables, cron tasks, schema migrations or plugin cleanup. Deactivation and uninstall leave stored data in place. |

Store edits check a nonce, autosave state and `edit_post`. Nearby search restricts results to published stores. The detail handler checks post type but omits a publication or read-permission check. Review this before placing nonpublic store information on a site. See the [data model](docs/ARCHITECTURE.md) and [security findings](docs/TECHNICAL-DEBT.md).

## Troubleshooting

| Symptom | Check |
| --- | --- |
| List shows a store but the map is blank | Confirm the store has both coordinates from a selected suggestion. With no eligible coordinates map construction exits early. Check the browser console for Maps loading or authorization errors. |
| A search misses an expected store | Select a fresh suggestion and click the search icon. Free text alone supplies no coordinates. Check publication status, saved location and the strict 10 km boundary. |
| The archive returns a 404 | Check the `stores` slug for collisions and refresh the site's permalink rules after activation if needed. The activation callback does not flush rewrites. |
| A second locator is empty or the template is missing from the editor | Use one shortcode per request. Its callback uses `require_once` and its markup uses fixed IDs. Page-template registration in the picker is disabled. |
| Icons or typography are missing | Check browser access to cdnjs and Google Fonts. The search icon is bundled locally. |

## Source and maintenance

| Location | Contents |
| --- | --- |
| `advanced-store-locator.php`, `uninstall.php` | Header and bootstrap, empty uninstall file |
| `includes/`, `includes/templates/` | Loader, component classes, shortcode markup and conditional page wrapper |
| `admin/` | Settings partial, media picker and address JavaScript, empty admin stylesheet |
| `public/` | Locator JavaScript and CSS, empty legacy-looking partial with no caller |
| `assets/images/`, `languages/` | Search icon and empty translation template |

For feature-by-feature evidence, see the [feature inventory](docs/FEATURE-INVENTORY.md). For hooks, local checks and a manual test workflow, see the [developer guide](docs/DEVELOPER-GUIDE.md). Git-backed history is in the [changelog](CHANGELOG.md).

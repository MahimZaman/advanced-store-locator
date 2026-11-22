# Developer guide

## Local workflow

Work from the plugin root inside a local WordPress installation. Follow the [initial setup](../README.md) with synthetic store records. PHP loads directly through the main file. WordPress serves the checked-in CSS and JavaScript. There is no Composer or npm manifest, lockfile, compilation step, test suite or CI configuration in this checkout.

For optional syntax checks in PowerShell with PHP CLI and Node.js already available, run the following from the plugin root. These commands do not exercise WordPress hooks, SQL, JavaScript DOM behavior or external services.

```powershell
Get-ChildItem -Recurse -File -Filter *.php | ForEach-Object { php -l $_.FullName }
node --check admin/js/admin-scripts.js
node --check public/js/public-scripts.js
```

## Registration index

Callbacks below use WordPress default priority unless specified by WordPress's lifecycle helpers. Registration is split between the [bootstrap](../advanced-store-locator.php), [loader](../includes/class-asl-loader.php) and component constructors.

| WordPress registration | Callback | Responsibility |
| --- | --- | --- |
| `register_activation_hook`, `register_deactivation_hook` | `ASL_Activator::activate`, `ASL_Deactivator::deactivate` | Empty lifecycle callbacks |
| `init` | `ASL_Admin::register_store_post_type` | Registers `asl-stores` and `asl-store-facility` |
| `admin_menu` | `ASL_Admin::register_menu` | Registers `asl-settings` submenu and its `settings_page` renderer |
| `add_meta_boxes` | `ASL_Admin::asl_add_metabox` | Registers `asl_store_details` with `asl_render_metabox` |
| `save_post` | `ASL_Admin::asl_save_metabox` | Writes submitted meta when nonce and permissions pass |
| `admin_post_asl_save_api_key` | `ASL_Admin::asl_save_api_key` | Checks `asl_api_key_nonce` for action `asl_save_api_key` and requires `manage_options` |
| `admin_enqueue_scripts` | `ASL_Admin::enqueue_scripts` | Enqueues media, Maps/Places and admin assets |
| `wp_enqueue_scripts` | `ASL_Public::enqueue_scripts` | Enqueues public assets, Maps/Places and localizes `aslLocal.ajax_url` |
| `wp_ajax_asl_search_stores`, `wp_ajax_nopriv_asl_search_stores` | `ASL_Ajax::asl_search_stores` | Published nearby list as HTML |
| `wp_ajax_asl_get_store`, `wp_ajax_nopriv_asl_get_store` | `ASL_Ajax::asl_get_store` | Detail fragment on success, JSON error on rejected ID |
| `add_shortcode` for `store_locator` | `ASL_Shortcode::store_locator_callback` | Includes markup and invokes `asl_render_map_div` |
| `theme_page_templates` filter | `ASL_Page_Template::asl_register_page_template` | Returns the supplied list unchanged |
| `template_include` filter | `ASL_Page_Template::asl_load_page_template` | Conditionally returns bundled wrapper path |

## Working with the existing interfaces

Use WordPress post, term and metadata APIs to integrate with the [data model](ARCHITECTURE.md). Register integrations that need the post type after its `init` callback. The plugin dispatches no custom `do_action` or `apply_filters` calls and provides no template-override search path for shortcode markup.

The script handles are `google-places`, `asl-admin` and `asl-public`. Both local scripts declare `jquery` as their only dependency. Style handles are `asl-admin`, `asl-public` and `asl-fa`. Scripts and local styles use the plugin version for cache busting where specified by the enqueue. Code consuming AJAX should account for the mixed detail error/success formats. Search responses contain card markup with `data-facility` and `data-id` that the delegated browser handlers consume.

## Manual verification on a disposable site

These are proposed checks. No live WordPress or Google service tests were performed during the audit.

1. Save settings as a user with `manage_options`. Reopen Settings to verify the marker preview, then remove and save it. Confirm an account lacking the capability cannot manage settings.
2. Create two facility terms. Publish two synthetic stores with known coordinates, one near and one beyond the search radius. Assign different facilities. Save and reopen each editor to check fields, including phone and additional formatted content.
3. Open a page with one shortcode, signed out. Compare initial cards and markers. Search using a fresh suggestion. Check ordering with multiple nearby records and the empty-state message with a distant location.
4. Select multiple facilities and clear them. Check which cards remain after a new search. Open details via card and marker. Compare terms in the panel with terms assigned in the editor, and inspect outgoing links.
5. Verify sidebar and detail controls below 768 px and on desktop. Check Maps loading, REST collection discovery, archive and single-store permalinks in the intended theme. Record WordPress, PHP, database and browser versions with observations before making compatibility claims.

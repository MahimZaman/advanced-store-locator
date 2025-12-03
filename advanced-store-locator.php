<?php
/**
 * Plugin Name:       Advanced Store Locator
 * Plugin URI:        https://mahimzaman.com
 * Description:       Store locator plugin with admin, public, API, AJAX, shortcode, and page template features.
 * Version:           1.0.0
 * Author:            Mahim Zaman
 * Author URI:        https://mahimzaman.com
 * Text Domain:       advanced-store-locator
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define( 'ASL_VERSION', '1.0.0' );
define( 'ASL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ASL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Include the loader
require_once ASL_PLUGIN_DIR . 'includes/class-asl-loader.php';

// Activation & Deactivation hooks
register_activation_hook( __FILE__, [ 'ASL_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'ASL_Deactivator', 'deactivate' ] );

// Kick off the plugin
function asl_run_plugin() {
    $plugin = new ASL_Loader();
    $plugin->run();
}
asl_run_plugin();

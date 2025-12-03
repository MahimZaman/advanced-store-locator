<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once ASL_PLUGIN_DIR . 'includes/class-asl-activator.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-deactivator.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-admin.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-public.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-api.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-ajax.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-shortcode.php';
require_once ASL_PLUGIN_DIR . 'includes/class-asl-page-template.php';

class ASL_Loader {
    public function run() {
        // Admin
        $admin = new ASL_Admin();
        add_action( 'admin_enqueue_scripts', [ $admin, 'enqueue_scripts' ] );
        add_action( 'admin_menu', [ $admin, 'register_menu' ] );

        // Public
        $public = new ASL_Public();
        add_action( 'wp_enqueue_scripts', [ $public, 'enqueue_scripts' ] );

        // API
        $api = new ASL_API();
        // AJAX
        $ajax = new ASL_Ajax();
        // Shortcode
        $shortcode = new ASL_Shortcode();
        // Page Template
        $template = new ASL_Page_Template();        
    }
}

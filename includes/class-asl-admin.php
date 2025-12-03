<?php
if (! defined('ABSPATH')) {
    exit;
}

class ASL_Admin
{

    public function __construct()
    {
        // Register CPT & taxonomy
        add_action('init', [$this, 'register_store_post_type']);
        add_action('add_meta_boxes', [$this, 'asl_add_metabox']);
        add_action('save_post', [$this, 'asl_save_metabox']);
        add_action('admin_post_asl_save_api_key', [$this, 'asl_save_api_key']);
    }

    public function asl_save_api_key()
    {
        if (
            ! isset($_POST['asl_api_key_nonce']) ||
            ! wp_verify_nonce($_POST['asl_api_key_nonce'], 'asl_save_api_key')
        ) {
            wp_die(__('Security check failed', 'advanced-store-locator'));
        }

        if (! current_user_can('manage_options')) {
            wp_die(__('You do not have permission to perform this action.', 'advanced-store-locator'));
        }

        if (isset($_POST['asl_google_api_key'])) {
            update_option('asl_google_api_key', sanitize_text_field($_POST['asl_google_api_key']));
        }

        if (isset($_POST['asl_store_logo'])) {
            update_option('asl_store_logo', sanitize_text_field($_POST['asl_store_logo']));
        }

        // redirect back with success message
        wp_redirect(add_query_arg('settings-updated', 'true', wp_get_referer()));
        exit;
    }


    public function asl_add_metabox()
    {
        add_meta_box(
            'asl_store_details',
            __('Store Details', 'advanced-store-locator'),
            [$this, 'asl_render_metabox'],
            'asl-stores',
            'normal',
            'default'
        );
    }

    public function asl_render_metabox($post)
    {
        wp_nonce_field('asl_store_meta_nonce', 'asl_store_meta_nonce_field');

        $city    = get_post_meta($post->ID, '_asl_city', true);
        $country = get_post_meta($post->ID, '_asl_country', true);
        $street  = get_post_meta($post->ID, '_asl_street', true);
        $phone   = get_post_meta($post->ID, '_asl_phone', true);
        $prices  = get_post_meta($post->ID, '_asl_prices', true);
        $navigate = get_post_meta($post->ID, '_asl_navigate', true);
        $contact = get_post_meta($post->ID, '_asl_contact', true);
        $content = get_post_meta($post->ID, '_asl_content', true);
        $lat = get_post_meta($post->ID, '_asl_lat', true);
        $lng = get_post_meta($post->ID, '_asl_lng', true);
?>
        <p>
            <label><strong><?php _e('Street Address:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="text" name="asl_street" id="asl_street" value="<?php echo esc_attr($street); ?>" class="widefat" autocomplete="off">
        </p>
        <p>
            <label><strong><?php _e('City:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="text" name="asl_city" id="asl_city" value="<?php echo esc_attr($city); ?>" class="widefat" autocomplete="off">
        </p>
        <p>
            <label><strong><?php _e('Country:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="text" name="asl_country" id="asl_country" value="<?php echo esc_attr($country); ?>" class="widefat" autocomplete="off">
        </p>
        <p>
            <label><strong><?php _e('Phone Number:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="tel" name="asl_phone" id="asl_phone" value="<?php echo esc_attr($phone); ?>" class="widefat">
        </p>
        <p>
            <label><strong><?php _e('Prices URL:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="url" name="asl_prices" id="asl_prices" value="<?php echo esc_attr($prices); ?>" class="widefat">
        </p>
        <p>
            <label><strong><?php _e('Navigate URL:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="url" name="asl_navigate" id="asl_navigate" value="<?php echo esc_attr($navigate); ?>" class="widefat">
        </p>
        <p>
            <label><strong><?php _e('Contact URL:', 'advanced-store-locator'); ?></strong></label><br>
            <input type="url" name="asl_contact" id="asl_contact" value="<?php echo esc_attr($contact); ?>" class="widefat">
        </p>
        <p>
            <label><strong><?php _e('Additional Content:', 'advanced-store-locator'); ?></strong></label>
            <?php
            wp_editor(
                $content,
                'asl_content',
                ['textarea_name' => 'asl_content', 'media_buttons' => false]
            );
            ?>
        </p>
        <input type="hidden" name="asl_lat" id="asl_lat" value="<?php echo $lat ?>">
        <input type="hidden" name="asl_lng" id="asl_lng" value="<?php echo $lng ?>">
<?php
    }

    public function asl_save_metabox($post_id)
    {
        if (
            ! isset($_POST['asl_store_meta_nonce_field']) ||
            ! wp_verify_nonce($_POST['asl_store_meta_nonce_field'], 'asl_store_meta_nonce')
        ) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (! current_user_can('edit_post', $post_id)) return;

        $fields = [
            'asl_city'    => '_asl_city',
            'asl_country' => '_asl_country',
            'asl_street'  => '_asl_street',
            'asl_phone'   => '_asl_phone',
            'asl_prices'  => '_asl_prices',
            'asl_navigate' => '_asl_navigate',
            'asl_contact' => '_asl_contact',
            'asl_content' => '_asl_content',
            'asl_lat' => '_asl_lat',
            'asl_lng' => '_asl_lng',
        ];

        foreach ($fields as $form_field => $meta_key) {
            if (isset($_POST[$form_field])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$form_field]));
            }
        }

        if (isset($_POST['asl_content'])) {
            update_post_meta($post_id, '_asl_content', wp_kses_post($_POST['asl_content']));
        }
    }

    public function enqueue_scripts()
    {
        wp_enqueue_style('asl-admin', ASL_PLUGIN_URL . 'admin/css/admin-styles.css', [], ASL_VERSION);

        wp_enqueue_media();
        wp_enqueue_script('google-places', 'https://maps.googleapis.com/maps/api/js?key=' . get_option('asl_google_api_key') . '&libraries=places', [], null, true);
        wp_enqueue_script('asl-admin', ASL_PLUGIN_URL . 'admin/js/admin-scripts.js', ['jquery'], ASL_VERSION, true);
    }

    public function register_menu()
    {
        add_submenu_page('edit.php?post_type=asl-stores', __('Settings', 'advanced-store-locator'), __('Settings', 'advanced-store-locator'), 'manage_options', 'asl-settings', [$this, 'settings_page'], null);
    }

    public function settings_page()
    {
        include ASL_PLUGIN_DIR . 'admin/partials/admin-settings-page.php';
    }

    public function register_store_post_type()
    {
        $labels = [
            'name'               => __('Stores', 'advanced-store-locator'),
            'singular_name'      => __('Store', 'advanced-store-locator'),
            'menu_name'          => __('Stores', 'advanced-store-locator'),
            'name_admin_bar'     => __('Store', 'advanced-store-locator'),
            'add_new'            => __('Add New', 'advanced-store-locator'),
            'add_new_item'       => __('Add New Store', 'advanced-store-locator'),
            'new_item'           => __('New Store', 'advanced-store-locator'),
            'edit_item'          => __('Edit Store', 'advanced-store-locator'),
            'view_item'          => __('View Store', 'advanced-store-locator'),
            'all_items'          => __('All Stores', 'advanced-store-locator'),
            'search_items'       => __('Search Stores', 'advanced-store-locator'),
            'not_found'          => __('No stores found.', 'advanced-store-locator'),
            'not_found_in_trash' => __('No stores found in Trash.', 'advanced-store-locator'),
        ];

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'show_in_menu'       => true,
            'menu_position'      => 99,
            'menu_icon'          => 'dashicons-location',
            'supports'           => ['title'],
            'has_archive'        => true,
            'rewrite'            => ['slug' => 'stores'],
            'show_in_rest'       => true,
        ];

        register_post_type('asl-stores', $args);

        $taxonomy_labels = [
            'name'              => __('Facilities', 'advanced-store-locator'),
            'singular_name'     => __('Facility', 'advanced-store-locator'),
            'search_items'      => __('Search Facilities', 'advanced-store-locator'),
            'all_items'         => __('All Facilitys', 'advanced-store-locator'),
            'parent_item'       => __('Parent Facility', 'advanced-store-locator'),
            'parent_item_colon' => __('Parent Facility:', 'advanced-store-locator'),
            'edit_item'         => __('Edit Facility', 'advanced-store-locator'),
            'update_item'       => __('Update Facility', 'advanced-store-locator'),
            'add_new_item'      => __('Add New Facility', 'advanced-store-locator'),
            'new_item_name'     => __('New Facility Name', 'advanced-store-locator'),
            'menu_name'         => __('Facility', 'advanced-store-locator'),
        ];

        $taxonomy_args = [
            'hierarchical'      => true,
            'labels'            => $taxonomy_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => ['slug' => 'store-facility'],
            'show_in_rest'      => true,
        ];

        register_taxonomy('asl-store-facility', ['asl-stores'], $taxonomy_args);
    }
}

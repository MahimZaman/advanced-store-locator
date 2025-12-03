<?php
class ASL_Public
{
    public function enqueue_scripts()
    {
        wp_enqueue_style('asl-fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css', [], ASL_VERSION);
        wp_enqueue_style('asl-public', ASL_PLUGIN_URL . 'public/css/public-styles.css', [], ASL_VERSION);
        wp_enqueue_script('google-places', 'https://maps.googleapis.com/maps/api/js?key=' . get_option('asl_google_api_key') . '&libraries=places', [], null, true);
        wp_enqueue_script('asl-public', ASL_PLUGIN_URL . 'public/js/public-scripts.js', ['jquery'], ASL_VERSION, true);
        wp_localize_script('asl-public', 'aslLocal', [
            'ajax_url' => admin_url('admin-ajax.php')
        ]);
    }
}

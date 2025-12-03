<?php
class ASL_Shortcode
{
    public function __construct()
    {
        add_shortcode('store_locator', [$this, 'store_locator_callback']);
    }

    public function store_locator_callback()
    {
        ob_start();
        require_once ASL_PLUGIN_DIR . 'includes/templates/shortcode-store-locator.php';
        return ob_get_clean();
    }

    public function asl_render_map_div()
    {
        $args = [
            'post_type'      => 'asl-stores',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        ];

        $query = new WP_Query($args);

        $coords = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $lat = get_post_meta(get_the_ID(), '_asl_lat', true);
                $lng = get_post_meta(get_the_ID(), '_asl_lng', true);

                if ($lat && $lng) {
                    $coords[] = [
                        'id'    => get_the_ID(),
                        'lat'   => (float) $lat,
                        'lng'   => (float) $lng,
                        'title' => get_the_title(),
                    ];
                }
            }
            wp_reset_postdata();
        }
        $marker_icon = get_option('asl_store_logo');
        // Output map container with coords
        echo '<div id="asl-map" style="width:100%;" 
             data-marker-icon="' . esc_url($marker_icon) . '" 
             data-coords=\'' . json_encode($coords) . '\'></div>';
    }
}

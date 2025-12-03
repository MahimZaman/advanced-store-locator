<?php
class ASL_Ajax
{
    public function __construct()
    {
        add_action('wp_ajax_asl_search_stores', [$this, 'asl_search_stores']);
        add_action('wp_ajax_nopriv_asl_search_stores', [$this, 'asl_search_stores']);
        add_action('wp_ajax_asl_get_store', [$this, 'asl_get_store']);
        add_action('wp_ajax_nopriv_asl_get_store', [$this, 'asl_get_store']);
    }

    public function asl_search_stores()
    {
        global $wpdb;

        $lat = isset($_POST['lat']) ? floatval($_POST['lat']) : 0;
        $lng = isset($_POST['lng']) ? floatval($_POST['lng']) : 0;
        $radius = 10; // km

        // Haversine formula in SQL
        $sql = $wpdb->prepare("
        SELECT p.ID, p.post_title,
        ( 6371 * acos( cos( radians(%f) ) * cos( radians( lat.meta_value ) ) 
        * cos( radians( lng.meta_value ) - radians(%f) ) 
        + sin( radians(%f) ) * sin( radians( lat.meta_value ) ) ) ) AS distance
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} lat ON p.ID = lat.post_id AND lat.meta_key = '_asl_lat'
        INNER JOIN {$wpdb->postmeta} lng ON p.ID = lng.post_id AND lng.meta_key = '_asl_lng'
        WHERE p.post_type = 'asl-stores' AND p.post_status = 'publish'
        HAVING distance < %d
        ORDER BY distance ASC
    ", $lat, $lng, $lat, $radius);

        $results = $wpdb->get_results($sql);
        if ($results) {
            foreach ($results as $row) {
                $post_id = $row->ID;
                $distance = round($row->distance, 2);
                $facilities = wp_get_post_terms($post_id, 'asl-store-facility', array('fields' => 'ids'));
?>
                <div class="asl-single-store" data-facility="<?php echo implode(',', ($facilities ?? [])) ?>">
                    <p class="asl-title"><?php echo get_the_title($post_id); ?></p>
                    <h2 class="asl-location"><?php echo get_post_meta($post_id, '_asl_city', true) . ', ' . get_post_meta($post_id, '_asl_country', true); ?></h2>
                    <p class="asl-address"><?php echo get_post_meta($post_id, '_asl_street', true); ?></p>
                    <div class="asl-action-btn">
                        <button type="button" class="asl-view-more asl-btn" data-id="<?php echo $post_id; ?>">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>View Info</span>
                        </button>
                        <a href="<?php echo get_post_meta($post_id, '_asl_navigate', true); ?>" class="asl-navigator asl-btn">
                            <i class="fa-solid fa-car"></i>
                            <span>Navigate</span>
                        </a>
                    </div>
                </div>
        <?php
            }
        } else {
            echo '<p>No stores available in your location.</p>';
        }

        wp_die();
    }

    function asl_get_store()
    {
        $post_id = absint($_GET['id']);
        if (!$post_id) {
            wp_send_json_error('Invalid store ID');
        }

        $post = get_post($post_id);
        if (!$post || $post->post_type !== 'asl-stores') {
            wp_send_json_error('Store not found');
        }

        $title = get_the_title($post_id);
        $address1 = get_post_meta($post_id, '_asl_city', true) . ', ' . get_post_meta($post_id, '_asl_country', true);
        $address2 = get_post_meta($post_id, '_asl_street', true);
        $pricing = get_post_meta($post_id, '_asl_prices', true);
        $navigate = get_post_meta($post_id, '_asl_navigate', true);
        $contact = get_post_meta($post_id, '_asl_contact', true);
        $facilities = get_terms([
            'taxonomy'   => 'asl-store-facility',
            'hide_empty' => false,
        ]);
        $addtional_info = get_post_meta($post_id, '_asl_content', true);

        ?>
        <div class="asl-details-block">
            <p class="asl-title"><?php echo $title ?></p>
            <h2 class="asl-location"><?php echo $address1; ?></h2>
            <p class="asl-address"><?php echo $address2; ?></p>
            <ul class="asl-links">
                <li>
                    <a target="blank" href="<?php echo $pricing ?>" class="asl-link">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                        <span>Pricing</span>
                    </a>
                </li>
                <li>
                    <a target="blank" href="<?php echo $navigate ?>" class="asl-link">
                        <i class="fa-solid fa-car"></i>
                        <span>Navigate</span>
                    </a>
                </li>
                <li>
                    <a target="blank" href="<?php echo $contact ?>" class="asl-link">
                        <i class="fa-solid fa-envelope"></i>
                        <span>Contact</span>
                    </a>
                </li>
            </ul>
        </div>
        <div class="asl-details-block">
            <h2 class="asl-block-title">Facilities</h2>
            <?php if (!empty($facilities)): ?>
                <ul class="asl-facilites">
                    <?php
                    foreach ($facilities as $facility) {
                    ?>
                        <li><?php echo $facility->name; ?></li>
                    <?php
                    }
                    ?>
                </ul>
            <?php else: 'Nothing found.' ?>
            <?php endif; ?>
        </div>
        <div class="asl-details-block">
            <h2 class="asl-block-title">Additional Information</h2>
            <article>
                <?php echo $addtional_info; ?>
            </article>
        </div>
<?php

        wp_die();
    }
}

<?php

defined('ABSPATH') || exit;

?>

<div class="asl-store-locator">
    <div class="asl-mobile-button"><i class="fa-solid fa-filter"></i></div>
    <div class="asl-sidebar">
        <div class="asl-sidebar-scrollable">
            <div class="asl-search-bar">
                <div class="asl-search">
                    <input type="text" class="asl-search-input" id="asl-search-input" placeholder="Search by location">
                    <input type="hidden" name="asl-lat" id="asl-lat">
                    <input type="hidden" name="asl-lng" id="asl-lng">
                    <button type="button" class="asl-search-btn">
                        <img src="<?php echo ASL_PLUGIN_URL . 'assets/images/search.svg' ?>" alt="">
                    </button>
                </div>
            </div>

            <div class="asl-filter">
                <h2 class="asl-block-title">Filter by Facility</h2>
                <div class="asl-facilities">
                    <?php
                    $facilities = get_terms([
                        'taxonomy'   => 'asl-store-facility',
                        'hide_empty' => false,
                    ]);
                    foreach ($facilities as $facility) {
                        echo '<label style="display:block;margin-bottom:4px;">';
                        echo '<input type="checkbox" name="asl_facilities[]" value="' . esc_attr($facility->term_id) . '"> ';
                        echo esc_html($facility->name);
                        echo '</label>';
                    }
                    ?>
                </div>
            </div>

            <div class="asl-stores-section">
                <h2 class="asl-block-title">Our Stores</h2>
                <div class="asl-stores">
                    <?php
                    $results = get_posts(array(
                        'post_type' => 'asl-stores',
                        'posts_per_page' => -1
                    ));
                    if ($results) {
                        foreach ($results as $row) {
                            $post_id = $row->ID;
                            $available_facilities = wp_get_post_terms($row->ID, 'asl-store-facility', array('fields' => 'ids'));
                    ?>
                            <div class="asl-single-store" data-facility="<?php echo implode(',', ($available_facilities ?? [])) ?>">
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
                    ?>
                </div>
            </div>
        </div>

        <div id="asl-details">
            <span class="close-details"><i class="fa-solid fa-times"></i></span>
            <div id="asl-details-content"></div>
        </div>
    </div>
    <?php $this->asl_render_map_div(); ?>
</div>
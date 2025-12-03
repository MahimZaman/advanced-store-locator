<?php

defined('ABSPATH') || exit;

?>


<div class="wrap">
    <h1><?php esc_html_e('Store Location Settings', 'advanced-store-locator'); ?></h1>
    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <?php wp_nonce_field('asl_save_api_key', 'asl_api_key_nonce'); ?>
        <input type="hidden" name="action" value="asl_save_api_key">

        <table class="form-table">
            <tr>
                <th scope="row"><label for="asl_google_api_key"><?php esc_html_e('Google Maps API Key', 'advanced-store-locator'); ?></label></th>
                <td>
                    <input type="text" id="asl_google_api_key" name="asl_google_api_key"
                        value="<?php echo esc_attr(get_option('asl_google_api_key', '')); ?>"
                        class="regular-text">
                    <p class="description"><?php esc_html_e('Enter your Google Maps JavaScript API key.', 'advanced-store-locator'); ?></p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="asl_store_logo"><?php esc_html_e('Store Map Marker', 'asl'); ?></label></th>
                <td>
                    <div style="margin-bottom:10px;">
                        <img id="asl_store_logo_preview" src="<?php echo esc_url(get_option('asl_store_logo', '')); ?>" style="max-width:150px; <?php echo get_option('asl_store_logo') ? '' : 'display:none;'; ?>">
                    </div>
                    <input type="hidden" id="asl_store_logo" name="asl_store_logo" value="<?php echo esc_attr(get_option('asl_store_logo', '')); ?>">
                    <button type="button" class="button" id="asl_store_logo_btn"><?php esc_html_e('Upload Logo', 'asl'); ?></button>
                    <button type="button" class="button" id="asl_store_logo_remove" <?php echo get_option('asl_store_logo') ? '' : 'style="display:none;"'; ?>><?php esc_html_e('Remove', 'asl'); ?></button>
                </td>
            </tr>

        </table>

        <?php submit_button(__('Save Settings', 'advanced-store-locator')); ?>
    </form>
</div>
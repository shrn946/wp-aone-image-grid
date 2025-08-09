<?php
/*
Plugin Name: Aone Plugin
Description: Plugin to add a multiple image upload gallery via plugin settings and shortcode [aone].
Version: 1.0
Author: Hassan
*/

// Enqueue front-end styles
function aone_enqueue_styles() {
    wp_enqueue_style('aone-style', plugins_url('style.css', __FILE__));
}
add_action('wp_enqueue_scripts', 'aone_enqueue_styles');

// Enqueue media uploader scripts & admin JS for media upload
function aone_admin_scripts($hook) {
    if ($hook !== 'settings_page_aone') return;

    wp_enqueue_media();
    wp_enqueue_script('aone-admin', plugins_url('admin.js', __FILE__), ['jquery'], null, true);
}
add_action('admin_enqueue_scripts', 'aone_admin_scripts');

// Add settings page under Settings menu
function aone_add_settings_page() {
    add_options_page(
        'Aone Gallery',
        'Aone Gallery',
        'manage_options',
        'aone',
        'aone_settings_page_html'
    );
}
add_action('admin_menu', 'aone_add_settings_page');

// Register setting to save image IDs array
function aone_register_settings() {
    register_setting('aone_options_group', 'aone_images');
}
add_action('admin_init', 'aone_register_settings');

// Settings page HTML
function aone_settings_page_html() {
    if (!current_user_can('manage_options')) return;

    $image_ids = get_option('aone_images', []);
    ?>
    <div class="wrap">
        <h1>Aone Image Gallery Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('aone_options_group'); ?>
            <?php do_settings_sections('aone_options_group'); ?>

            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Gallery Images</th>
                    <td>
                        <div id="aone-images-container">
                            <?php
                            if (!empty($image_ids)) {
                                foreach ($image_ids as $id) {
                                    $img_url = wp_get_attachment_url($id);
                                    echo '<div class="aone-image" style="display:inline-block; margin-right:10px; position:relative;">';
                                    echo '<img src="'.esc_url($img_url).'" style="max-width:100px; max-height:100px; display:block; margin-bottom:5px;">';
                                    echo '<input type="hidden" name="aone_images[]" value="'.esc_attr($id).'">';
                                    echo '<button type="button" class="button aone-remove-image" style="position:absolute; top:0; right:0;">&times;</button>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                        <button type="button" class="button" id="aone-add-images">Add Images</button>
                        <p class="description">Upload or select multiple images to display in the gallery.</p>
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>
        </form>
    </div>

    <style>
    .aone-image { position: relative; }
    .aone-remove-image { background: red; color: white; border: none; font-size: 16px; cursor: pointer; }
    </style>
    <?php
}

// Front-end output of gallery shortcode
function aone_shortcode() {
if (is_admin()) {
    return ''; // or return '<p>Preview disabled in admin.</p>';
}
    $image_ids = get_option('aone_images', []);
    if (empty($image_ids)) return '<p>No images found in the gallery.</p>';

    $html = '<section class="grid">';
    foreach ($image_ids as $id) {
        $img_url = wp_get_attachment_url($id);
        $alt = get_post_meta($id, '_wp_attachment_image_alt', true);
        $html .= '<div class="img">';
        $html .= '<button>';
        $html .= '<img src="' . esc_url($img_url) . '" alt="' . esc_attr($alt) . '">';
        $html .= '</button>';
        $html .= '</div>';
    }
    $html .= '</section>';

    return $html;
}
add_shortcode('aone', 'aone_shortcode');

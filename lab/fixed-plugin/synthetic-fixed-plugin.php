<?php
/**
 * Plugin Name: Synthetic Audit Lab Fixed
 * Description: Fixed counterpart for the synthetic audit lab.
 * Version: 0.1.0
 */
if (!defined('ABSPATH')) { exit; }

add_action('wp_ajax_lab_save_note', function () {
    if (!current_user_can('manage_options')) {
        wp_send_json_error(['message' => 'Forbidden'], 403);
    }
    check_ajax_referer('lab_save_note');
    $note = isset($_POST['note']) && is_string($_POST['note'])
        ? sanitize_text_field(wp_unslash($_POST['note']))
        : '';
    update_option('lab_note', $note);
    wp_send_json_success(['saved' => true]);
});

add_shortcode('lab_note', function () {
    return '<div class="lab-note">' . esc_html((string) get_option('lab_note', '')) . '</div>';
});

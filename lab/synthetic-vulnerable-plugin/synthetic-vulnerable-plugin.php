<?php
/**
 * Plugin Name: Synthetic Audit Lab Vulnerable
 * Description: Intentionally unsafe training plugin. Local disposable lab only. Never use in production.
 * Version: 0.1.0
 */
if (!defined('ABSPATH')) { exit; }

// Training issue 1: low role AJAX handler without capability check or nonce.
// Training issue 2: request value is stored and later printed without escaping.
add_action('wp_ajax_lab_save_note', function () {
    $note = isset($_POST['note']) ? wp_unslash($_POST['note']) : '';
    update_option('lab_note', $note);
    wp_send_json_success(['saved' => true]);
});

add_shortcode('lab_note', function () {
    return '<div class="lab-note">' . get_option('lab_note', '') . '</div>';
});

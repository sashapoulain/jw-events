<?php
error_log('JW Events plugin yüklendi!');
/**
 * 
 * JW Events Plugin
 *
 * @package jw_plugin
 * @version 1.0
 */

if (!defined('ABSPATH')) exit;

// Includes
require_once plugin_dir_path(__FILE__) . 'includes/event.php';
require_once plugin_dir_path(__FILE__) . 'includes/eventtype.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-jw-event-rsvp.php';

// Template loader
add_filter('template_include', function($template) {
    if (is_singular('event')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/single-event.php';
        if (file_exists($plugin_template)) return $plugin_template;
    }
    if (is_post_type_archive('event')) {
        $plugin_template = plugin_dir_path(__FILE__) . 'templates/archive-event.php';
        if (file_exists($plugin_template)) return $plugin_template;
    }
    return $template;
});

// ==============================
// CSS ve JS enqueue
// ==============================
function jw_events_assets() {
    // Debug: enqueue fonksiyonu çalışıyor mu görmek için
    if (defined('WP_DEBUG') && WP_DEBUG) {
        error_log('JW Events enqueue çalıştı!');
    }

    // CSS
    $css_file = plugin_dir_path(__FILE__) . 'assets/css/jw-events.css';
    if (file_exists($css_file)) {
        wp_enqueue_style(
            'jw-events-css',
            plugin_dir_url(__FILE__) . 'assets/css/jw-events.css',
            array(),
            filemtime($css_file)
        );
    }

    // JS
    $js_file = plugin_dir_path(__FILE__) . 'assets/js/jw-events.js';
    if (file_exists($js_file)) {
        wp_enqueue_script(
            'jw-events-js',
            plugin_dir_url(__FILE__) . 'assets/js/jw-events.js',
            array('jquery'),
            filemtime($js_file),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'jw_events_assets');
<?php
/**
 * Registers the 'event_type' taxonomy for 'event' CPT.
 *
 * @package jw_plugin
 */

if (!defined('ABSPATH')) exit;

// ======================================
// Event Type Taxonomy
// ======================================
function jw_event_type_taxonomy_init() {
    $labels = array(
        'name' => _x('Event Types', 'taxonomy general name', 'jw-plugin'),
        'singular_name' => _x('Event Type', 'taxonomy singular name', 'jw-plugin'),
        'menu_name' => __('Event Types', 'jw-plugin'),
        'all_items' => __('All Event Types', 'jw-plugin'),
        'edit_item' => __('Edit Event Type', 'jw-plugin'),
        'view_item' => __('View Event Type', 'jw-plugin'),
        'add_new_item' => __('Add New Event Type', 'jw-plugin'),
        'search_items' => __('Search Event Types', 'jw-plugin'),
        'not_found' => __('No Event Types found', 'jw-plugin'),
        'parent_item' => __('Parent Event Type', 'jw-plugin'),
        'parent_item_colon' => __('Parent Event Type:', 'jw-plugin'),
        'update_item' => __('Update Event Type', 'jw-plugin'),
        'new_item_name' => __('New Event Type Name', 'jw-plugin'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'hierarchical' => true,
        'show_ui' => true,
        'show_admin_column' => true,
        'show_in_rest' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'event-type'),
    );

    register_taxonomy('event_type', array('event'), $args);
}
add_action('init', 'jw_event_type_taxonomy_init');

// ======================================
// Shortcode: Event Type Filter Dropdown
// ======================================
add_shortcode('jw_event_type_filter', function() {
    $terms = get_terms(array(
        'taxonomy' => 'event_type',
        'hide_empty' => true,
    ));

    if (empty($terms) || is_wp_error($terms)) {
        return '<p>' . __('No event types found.', 'jw-plugin') . '</p>';
    }

    ob_start(); ?>
    <form method="get" class="jw-event-type-filter">
        <select name="event_type">
            <option value=""><?php _e('All Event Types', 'jw-plugin'); ?></option>
            <?php foreach ($terms as $term): ?>
                <option value="<?php echo esc_attr($term->slug); ?>" <?php selected(isset($_GET['event_type']) ? sanitize_text_field($_GET['event_type']) : '', $term->slug); ?>>
                    <?php echo esc_html($term->name); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="<?php _e('Filter', 'jw-plugin'); ?>">
    </form>
    <?php

    // Filtered Event List
    $atts = array(
        'type' => isset($_GET['event_type']) ? sanitize_text_field($_GET['event_type']) : '',
        'number' => 10,
    );

    echo do_shortcode('[jw_events type="' . esc_attr($atts['type']) . '" number="' . intval($atts['number']) . '"]');

    return ob_get_clean();
});
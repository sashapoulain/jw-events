<?php
/**
 * Registers the 'event' custom post type, meta boxes, shortcodes, and REST API fields.
 *
 * @package jw_plugin
 */

if (!defined('ABSPATH')) exit;

// ======================================
// Event CPT
// ======================================
function jw_event_cpt_init() {
    $labels = array(
        'name' => __('Events', 'jw-plugin'),
        'singular_name' => __('Event', 'jw-plugin'),
        'menu_name' => __('Events', 'jw-plugin'),
        'all_items' => __('All Events', 'jw-plugin'),
        'add_new' => __('Add New', 'jw-plugin'),
        'add_new_item' => __('Add New Event', 'jw-plugin'),
        'edit_item' => __('Edit Event', 'jw-plugin'),
        'view_item' => __('View Event', 'jw-plugin'),
        'search_items' => __('Search Events', 'jw-plugin'),
        'not_found' => __('No Events found', 'jw-plugin'),
        'not_found_in_trash' => __('No Events found in Trash', 'jw-plugin'),
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor'),
        'menu_icon' => 'dashicons-calendar',
        'rewrite' => array('slug' => 'events'),
    );

    register_post_type('event', $args);
}
add_action('init', 'jw_event_cpt_init');

// ======================================
// Meta Boxes: Date, Location, RSVP
// ======================================
add_action('add_meta_boxes', function() {
    add_meta_box(
        'jw_event_details',
        __('Event Details', 'jw-plugin'),
        function($post) {
            wp_nonce_field('jw_event_save_meta', 'jw_event_meta_nonce');
            $event_date = get_post_meta($post->ID, '_jw_event_date', true);
            $event_location = get_post_meta($post->ID, '_jw_event_location', true);
            $event_rsvp = get_post_meta($post->ID, '_jw_event_rsvp', true);
            ?>
            <p>
                <label for="jw_event_date"><?php _e('Event Date', 'jw-plugin'); ?></label><br>
                <input type="date" id="jw_event_date" name="jw_event_date" value="<?php echo esc_attr($event_date); ?>">
            </p>
            <p>
                <label for="jw_event_location"><?php _e('Event Location', 'jw-plugin'); ?></label><br>
                <input type="text" id="jw_event_location" name="jw_event_location" value="<?php echo esc_attr($event_location); ?>" size="30">
            </p>
            <p>
                <label for="jw_event_rsvp"><?php _e('RSVP Count', 'jw-plugin'); ?></label><br>
                <input type="number" id="jw_event_rsvp" name="jw_event_rsvp" value="<?php echo esc_attr($event_rsvp); ?>" min="0">
            </p>
            <?php
        },
        'event',
        'normal',
        'high'
    );
});

add_action('save_post', function($post_id) {
    if (!isset($_POST['jw_event_meta_nonce']) || !wp_verify_nonce($_POST['jw_event_meta_nonce'], 'jw_event_save_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['jw_event_date'])) {
        update_post_meta($post_id, '_jw_event_date', sanitize_text_field($_POST['jw_event_date']));
    }
    if (isset($_POST['jw_event_location'])) {
        update_post_meta($post_id, '_jw_event_location', sanitize_text_field($_POST['jw_event_location']));
    }
    if (isset($_POST['jw_event_rsvp'])) {
        update_post_meta($post_id, '_jw_event_rsvp', intval($_POST['jw_event_rsvp']));
    }
});

// ======================================
// Admin List Columns
// ======================================
add_filter('manage_event_posts_columns', function($columns) {
    $columns['event_date'] = __('Event Date', 'jw-plugin');
    $columns['event_location'] = __('Location', 'jw-plugin');
    $columns['event_rsvp'] = __('RSVP', 'jw-plugin');
    return $columns;
});

add_action('manage_event_posts_custom_column', function($column, $post_id) {
    switch($column) {
        case 'event_date':
            echo esc_html(get_post_meta($post_id, '_jw_event_date', true));
            break;
        case 'event_location':
            echo esc_html(get_post_meta($post_id, '_jw_event_location', true));
            break;
        case 'event_rsvp':
            echo esc_html(get_post_meta($post_id, '_jw_event_rsvp', true));
            break;
    }
}, 10, 2);

// ======================================
// Shortcode: [jw_events type="taxonomy_slug" number="5"]
// ======================================
add_shortcode('jw_events', function($atts) {
    $atts = shortcode_atts(array(
        'type' => '',
        'number' => 5,
    ), $atts, 'jw_events');

    $args = array(
        'post_type' => 'event',
        'posts_per_page' => intval($atts['number']),
        'post_status' => 'publish',
    );

    if (!empty($atts['type'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'event_type',
                'field' => 'slug',
                'terms' => sanitize_text_field($atts['type']),
            ),
        );
    }

    $query = new WP_Query($args);
    if (!$query->have_posts()) {
        return '<p>' . __('No events found.', 'jw-plugin') . '</p>';
    }

    $output = '<ul class="jw-events-list">';
    while ($query->have_posts()) {
        $query->the_post();
        $event_date = get_post_meta(get_the_ID(), '_jw_event_date', true);
        $event_location = get_post_meta(get_the_ID(), '_jw_event_location', true);
        $output .= '<li>';
        $output .= '<a href="' . esc_url(get_permalink()) . '">' . esc_html(get_the_title()) . '</a>';
        if ($event_date) $output .= ' — ' . esc_html($event_date);
        if ($event_location) $output .= ' @ ' . esc_html($event_location);
        $output .= '</li>';
    }
    $output .= '</ul>';

    wp_reset_postdata();
    return $output;
});

// ======================================
// REST API: Meta Fields
// ======================================
add_action('rest_api_init', function() {
    register_post_meta('event', '_jw_event_date', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
    ));
    register_post_meta('event', '_jw_event_location', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
    ));
    register_post_meta('event', '_jw_event_rsvp', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'integer',
    ));
});
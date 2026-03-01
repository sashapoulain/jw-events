<?php
/**
 * Handles RSVP functionality for Events
 *
 * @package jw_plugin
 */

if (!defined('ABSPATH')) exit;

class JW_Event_RSVP {

    public function __construct() {
        add_action('wp_ajax_jw_event_rsvp', array($this, 'handle_rsvp'));
        add_action('wp_ajax_nopriv_jw_event_rsvp', array($this, 'handle_rsvp'));
    }

    public function handle_rsvp() {
        check_ajax_referer('jw_event_rsvp_nonce', 'nonce');

        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
        if (!$post_id) wp_send_json_error('Invalid Event ID');

        $rsvp_count = get_post_meta($post_id, '_jw_event_rsvp', true);
        $rsvp_count = $rsvp_count ? intval($rsvp_count) : 0;
        $rsvp_count++;

        update_post_meta($post_id, '_jw_event_rsvp', $rsvp_count);

        wp_send_json_success(array('new_count' => $rsvp_count));
    }

    public static function render_button($post_id) {
        wp_nonce_field('jw_event_rsvp_nonce', 'jw_event_rsvp_nonce_field');
        echo '<button class="jw-event-rsvp-btn" data-postid="'.esc_attr($post_id).'">'.__('RSVP', 'jw-plugin').'</button>';
        echo '<span class="jw-event-rsvp-count">'.esc_html(get_post_meta($post_id, '_jw_event_rsvp', true)).'</span>';
    }
}

new JW_Event_RSVP();
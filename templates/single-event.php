<?php
/**
 * Single Event Template
 */

if (!defined('ABSPATH')) exit;

get_header(); ?>

<div class="jw-event-single">
    <h1><?php the_title(); ?></h1>
    <div class="jw-event-meta">
        <p><strong><?php _e('Date:', 'jw-plugin'); ?></strong> <?php echo esc_html(get_post_meta(get_the_ID(), '_jw_event_date', true)); ?></p>
        <p><strong><?php _e('Location:', 'jw-plugin'); ?></strong> <?php echo esc_html(get_post_meta(get_the_ID(), '_jw_event_location', true)); ?></p>
    </div>
    <div class="jw-event-content">
        <?php the_content(); ?>
    </div>
    <div class="jw-event-rsvp">
        <?php JW_Event_RSVP::render_button(get_the_ID()); ?>
    </div>
</div>

<?php get_footer(); ?>
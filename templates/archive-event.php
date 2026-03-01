<?php
/**
 * Event Archive Template
 */

if (!defined('ABSPATH')) exit;

get_header(); ?>

<div class="jw-event-archive">
    <h1><?php post_type_archive_title(); ?></h1>
    <?php if (have_posts()): ?>
        <ul class="jw-events-list">
        <?php while(have_posts()): the_post(); ?>
            <li>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <?php
                $date = get_post_meta(get_the_ID(), '_jw_event_date', true);
                $location = get_post_meta(get_the_ID(), '_jw_event_location', true);
                if ($date) echo ' — '.esc_html($date);
                if ($location) echo ' @ '.esc_html($location);
                ?>
            </li>
        <?php endwhile; ?>
        </ul>
        <?php the_posts_pagination(); ?>
    <?php else: ?>
        <p><?php _e('No events found.', 'jw-plugin'); ?></p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
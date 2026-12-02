<?php
/** Native WordPress instructor profile, retaining existing instructor metadata. */
defined( 'ABSPATH' ) || exit;
$extension = Tribe__Extension__Instructor_Linked_Post_Type::instance();
get_header();
?>
<main class="mw-instructor-profile" id="primary">
<?php while ( have_posts() ) : the_post();
    $id = get_the_ID();
    $fields = $extension->profile_contact_fields( $id );
    $events = $extension->profile_events( $id );
?>
    <article <?php post_class( 'mw-instructor-article' ); ?>>
        <div class="mw-instructor-grid<?php echo has_post_thumbnail() ? '' : ' mw-no-portrait'; ?>">
            <?php if ( has_post_thumbnail() ) : ?>
                <div class="mw-instructor-portrait"><?php the_post_thumbnail( 'large' ); ?></div>
            <?php endif; ?>
            <div class="mw-instructor-details">
                <h1><?php the_title(); ?></h1>
                <div class="mw-instructor-bio"><?php the_content(); ?></div>
                <?php if ( $fields ) : ?>
                    <dl class="mw-instructor-contact">
                    <?php foreach ( $fields as $field ) : ?>
                        <dt><?php echo esc_html( $field['label'] ); ?></dt>
                        <dd><?php if ( $field['url'] ) : ?><a href="<?php echo esc_url( $field['url'], array( 'http', 'https', 'mailto', 'tel' ) ); ?>"><?php echo esc_html( $field['value'] ); ?></a><?php else : echo esc_html( $field['value'] ); endif; ?></dd>
                    <?php endforeach; ?>
                    </dl>
                <?php endif; ?>
            </div>
        </div>
        <section class="mw-instructor-events">
            <h2><?php esc_html_e( 'Upcoming workshops', 'tribe-ext-instructor-linked-post-type' ); ?></h2>
            <?php if ( $events ) : ?>
                <ul><?php foreach ( $events as $event ) : ?>
                    <li><a href="<?php echo esc_url( get_permalink( $event->ID ) ); ?>"><?php echo esc_html( get_the_title( $event->ID ) ); ?></a>
                    <?php if ( function_exists( 'tribe_get_start_date' ) ) : ?><span><?php echo esc_html( tribe_get_start_date( $event->ID, false, get_option( 'date_format' ) ) ); ?></span><?php endif; ?></li>
                <?php endforeach; ?></ul>
            <?php else : ?><p><?php esc_html_e( 'No upcoming workshops currently scheduled.', 'tribe-ext-instructor-linked-post-type' ); ?></p><?php endif; ?>
        </section>
    </article>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>

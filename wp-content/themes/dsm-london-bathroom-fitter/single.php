<?php
wp_enqueue_style( 'dsm-story', get_theme_file_uri( 'assets/story.css' ), array( 'dsm-home' ), wp_get_theme()->get( 'Version' ) );
if ( comments_open() && get_option( 'thread_comments' ) ) {
    wp_enqueue_script( 'comment-reply' );
}
get_header();
?>
<main id="main" class="journal-story">
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
            <div class="story-mast"><div class="story-width">
                <a class="story-back" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">← DSM Journal</a>
                <h1><?php the_title(); ?></h1>
                <p class="story-byline">By <?php the_author(); ?> <span aria-hidden="true">·</span> <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
            </div></div>
            <div class="story-width story-copy">
                <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'class' => 'story-cover' ) ); endif; ?>
                <?php the_content(); wp_link_pages(); ?>
            </div>
        </article>
        <?php if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) : ?>
            <section class="story-discussion" aria-label="Comments"><div class="story-width">
                <?php comments_template( '/journal-comments.php' ); ?>
            </div></section>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php get_footer();

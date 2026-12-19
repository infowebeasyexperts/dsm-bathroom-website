<?php

if ( is_front_page() ) {
    require get_theme_file_path( 'front-page.php' );
    return;
}

get_header();
?>
<main id="main">
<?php while ( have_posts() ) : the_post(); ?>
    <h1 class="wrap"><?php the_title(); ?></h1>
    <?php the_content(); ?>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>

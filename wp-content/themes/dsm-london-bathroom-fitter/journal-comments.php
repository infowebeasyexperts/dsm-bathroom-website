<?php
if ( post_password_required() ) {
    return;
}
?>
<h2>Discussion</h2>
<?php if ( have_comments() ) : ?>
    <ol class="story-comments">
        <?php wp_list_comments( array( 'style' => 'ol', 'format' => 'html5', 'avatar_size' => 40 ) ); ?>
    </ol>
    <?php the_comments_pagination(); ?>
<?php endif; ?>
<?php if ( comments_open() ) : ?>
    <?php comment_form( array( 'title_reply' => 'Leave a comment' ) ); ?>
<?php else : ?>
    <p>Comments are closed.</p>
<?php endif; ?>

<?php
if ( post_password_required() ) {
    return;
}
?>
<div id="comments" class="nowide comments-area">
    <?php if ( have_comments() ) : ?>
        <h2>Комментарии (<?php echo (int) get_comments_number(); ?>)</h2>
        <ol class="commentlist">
            <?php wp_list_comments( array( 'style' => 'ol' ) ); ?>
        </ol>
        <?php the_comments_navigation(); ?>
        <?php if ( ! comments_open() ) : ?>
            <p>Комментарии закрыты.</p>
        <?php endif; ?>
    <?php endif; ?>
    <?php comment_form(); ?>
</div>

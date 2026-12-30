<article <?php post_class( 'nowide' ); ?> id="post-<?php the_ID(); ?>">
    <?php the_post_thumbnail(); ?>
    <?php the_title( '<h1>', '</h1>' ); ?>
    <?php if ( is_single() ) : ?>
        <p><?php echo esc_html( get_the_date() ); ?> · <?php the_author_posts_link(); ?></p>
    <?php endif; ?>
    <div class="entry-content">
        <?php the_content(); ?>
        <?php wp_link_pages(); ?>
    </div>
</article>

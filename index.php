<?php get_header(); ?>
<div class="nowide">
    <?php if ( is_search() ) : ?>
        <h1>Результаты поиска по запросу «<?php echo get_search_query(); ?>»</h1>
    <?php elseif ( is_archive() ) : ?>
        <?php the_archive_title( '<h1>', '</h1>' ); ?>
    <?php elseif ( is_home() && ! is_front_page() ) : ?>
        <h1><?php single_post_title(); ?></h1>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <?php the_date( '', '<p>', '</p>' ); ?>
                <?php if ( is_search() || is_archive() ) : ?>
                    <?php the_excerpt(); ?>
                <?php else : ?>
                    <?php the_content(); ?>
                    <?php wp_link_pages(); ?>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p>Ничего не найдено.</p>
        <?php get_search_form(); ?>
    <?php endif; ?>
</div>
<?php get_footer(); ?>

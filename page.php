<?php get_header(); ?>
<section class="container section standard-page">
    <?php while (have_posts()): the_post(); ?>
        <div class="section-heading">
            <div class="section-meta"><?php echo esc_html(get_theme_mod('ol_college_name', get_bloginfo('name'))); ?></div>
            <h2><?php the_title(); ?></h2>
            <?php if (has_excerpt()): ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
        </div>
        <article class="content-area">
            <div class="entry-content"><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
</section>
<?php get_footer(); ?>

<?php get_header(); ?>
<section class="container section blog-page">
    <div class="section-heading">
        <div class="section-meta"><?php esc_html_e('Journal', 'oni-lana'); ?></div>
        <h2><?php single_post_title(); ?></h2>
    </div>
    <?php $has_blog_sidebar = get_theme_mod('ol_blog_sidebar_enabled', false) && is_active_sidebar('sidebar-1'); ?>
    <div class="<?php echo $has_blog_sidebar ? 'content-with-sidebar' : 'content-layout'; ?> blog-layout">
        <div class="content-area">
            <?php if (have_posts()): ?>
                <div class="blog-grid">
                    <?php while (have_posts()): the_post(); ?>
                        <article <?php post_class('post-card'); ?>>
                            <?php if (has_post_thumbnail()): ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('large'); ?></a><?php endif; ?>
                            <div class="post-card-body">
                                <div class="post-meta"><?php echo esc_html(get_the_date()); ?></div>
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <?php the_excerpt(); ?>
                                <a class="text-link" href="<?php the_permalink(); ?>">Read More →</a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php the_posts_pagination(); ?>
            <?php else: ?><p>No posts found.</p><?php endif; ?>
        </div>
        <?php if ($has_blog_sidebar): ?><aside class="sidebar"><?php get_sidebar(); ?></aside><?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>

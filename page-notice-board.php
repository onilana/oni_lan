<?php
/* Template Name: Notice Board */
get_header();
?>
<section class="container section notice-board-page">
    <div class="section-heading">
        <div class="section-meta"><?php esc_html_e( 'Updates', 'oni-lana' ); ?></div>
        <h2><?php the_title(); ?></h2>
        <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
            <?php if ( trim( get_the_content() ) !== '' ) : ?>
                <div class="notice-board-intro"><?php the_content(); ?></div>
            <?php else : ?>
                <p><?php esc_html_e( 'All published college notices, circulars, and downloadable attachments.', 'oni-lana' ); ?></p>
            <?php endif; ?>
        <?php endwhile; endif; ?>
    </div>

    <?php
    $paged = max( 1, get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : ( get_query_var( 'page' ) ? absint( get_query_var( 'page' ) ) : 1 ) );
    $notice_query = new WP_Query( array(
        'post_type'      => 'ol_notice',
        'post_status'    => 'publish',
        'posts_per_page' => 12,
        'paged'          => $paged,
        'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
    ) );
    ?>

    <?php if ( $notice_query->have_posts() ) : ?>
        <div class="notice-board-archive">
            <?php while ( $notice_query->have_posts() ) : $notice_query->the_post();
                $notice_id         = get_the_ID();
                $notice_url        = get_post_meta( $notice_id, '_ol_url', true );
                $notice_date       = get_post_meta( $notice_id, '_ol_notice_date', true );
                $notice_date_label = $notice_date ? date_i18n( 'd M Y', strtotime( $notice_date ) ) : get_the_date( 'd M Y' );
                $attachment_ids    = oni_lana_get_notice_attachment_ids( $notice_id );
                $counts            = array( 'pdf' => 0, 'image' => 0, 'doc' => 0 );

                foreach ( $attachment_ids as $att_id ) {
                    $mime = get_post_mime_type( $att_id );
                    if ( wp_attachment_is_image( $att_id ) ) {
                        $counts['image']++;
                    } elseif ( 'application/pdf' === $mime ) {
                        $counts['pdf']++;
                    } else {
                        $counts['doc']++;
                    }
                }
                if ( has_post_thumbnail( $notice_id ) ) {
                    $counts['image']++;
                }

                $summary = get_the_excerpt();
                if ( ! $summary ) {
                    $summary = wp_trim_words( wp_strip_all_tags( get_the_content() ), 28 );
                }
                ?>
                <article <?php post_class( 'notice-archive-card' ); ?>>
                    <div class="notice-archive-date">
                        <time datetime="<?php echo esc_attr( $notice_date ?: get_the_date( 'c' ) ); ?>"><?php echo esc_html( $notice_date_label ); ?></time>
                    </div>
                    <div class="notice-archive-body">
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <?php if ( $summary ) : ?>
                            <p class="notice-archive-excerpt"><?php echo esc_html( $summary ); ?></p>
                        <?php endif; ?>
                        <?php if ( $counts['pdf'] || $counts['image'] || $counts['doc'] ) : ?>
                            <div class="notice-attachment-badges" aria-label="<?php esc_attr_e( 'Attachments', 'oni-lana' ); ?>">
                                <?php if ( $counts['pdf'] ) : ?><span class="notice-badge notice-badge-pdf"><?php echo esc_html( $counts['pdf'] . ' PDF' ); ?></span><?php endif; ?>
                                <?php if ( $counts['image'] ) : ?><span class="notice-badge notice-badge-image"><?php echo esc_html( $counts['image'] . ( $counts['image'] > 1 ? ' Images' : ' Image' ) ); ?></span><?php endif; ?>
                                <?php if ( $counts['doc'] ) : ?><span class="notice-badge notice-badge-doc"><?php echo esc_html( $counts['doc'] . ' DOCX' ); ?></span><?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <div class="notice-archive-actions">
                            <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View Notice', 'oni-lana' ); ?> &rarr;</a>
                            <?php if ( $notice_url ) : ?>
                                <a class="text-link" href="<?php echo esc_url( $notice_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'External Link', 'oni-lana' ); ?> &rarr;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>

        <?php
        echo wp_kses_post( paginate_links( array(
            'total'   => $notice_query->max_num_pages,
            'current' => $paged,
            'type'    => 'list',
        ) ) );
        wp_reset_postdata();
        ?>
    <?php else : ?>
        <p class="notice-empty"><?php esc_html_e( 'No notices have been published yet.', 'oni-lana' ); ?></p>
    <?php endif; ?>
</section>
<?php get_footer(); ?>

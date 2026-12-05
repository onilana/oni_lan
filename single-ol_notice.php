<?php get_header(); ?>
<section class="container section single-notice-page">
    <?php while ( have_posts() ) : the_post();
        $notice_id         = get_the_ID();
        $notice_url        = get_post_meta( $notice_id, '_ol_url', true );
        $notice_date       = get_post_meta( $notice_id, '_ol_notice_date', true );
        $notice_date_label = $notice_date ? date_i18n( 'd M Y', strtotime( $notice_date ) ) : get_the_date( 'd M Y' );
        $attachment_ids    = oni_lana_get_notice_attachment_ids( $notice_id );

        $images = array();
        $pdfs   = array();
        $docs   = array();

        if ( has_post_thumbnail( $notice_id ) ) {
            $thumb_id = get_post_thumbnail_id( $notice_id );
            if ( $thumb_id ) {
                $images[] = $thumb_id;
            }
        }

        foreach ( $attachment_ids as $att_id ) {
            $url  = wp_get_attachment_url( $att_id );
            $mime = get_post_mime_type( $att_id );
            if ( ! $url ) {
                continue;
            }
            if ( wp_attachment_is_image( $att_id ) ) {
                if ( ! in_array( $att_id, $images, true ) ) {
                    $images[] = $att_id;
                }
            } elseif ( 'application/pdf' === $mime || preg_match( '/\.pdf$/i', $url ) ) {
                $pdfs[] = $att_id;
            } else {
                $docs[] = $att_id;
            }
        }
        ?>
        <div class="section-heading">
            <div class="section-meta"><?php echo esc_html( $notice_date_label ); ?></div>
            <h2><?php the_title(); ?></h2>
        </div>

        <article class="content-area single-notice-content">
            <nav class="breadcrumbs" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'oni-lana' ); ?></a>
                <span aria-hidden="true">&rsaquo;</span>
                <a href="<?php echo esc_url( oni_lana_get_notice_board_page_url() ); ?>"><?php esc_html_e( 'Notice Board', 'oni-lana' ); ?></a>
                <span aria-hidden="true">&rsaquo;</span>
                <span><?php echo esc_html( get_the_title() ); ?></span>
            </nav>

            <?php if ( trim( get_the_content() ) !== '' ) : ?>
                <div class="entry-content"><?php the_content(); ?></div>
            <?php endif; ?>

            <?php if ( $notice_url ) : ?>
                <p class="notice-external-link">
                    <a class="button" href="<?php echo esc_url( $notice_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open Reference Link', 'oni-lana' ); ?></a>
                </p>
            <?php endif; ?>

            <?php if ( $pdfs || $images || $docs ) : ?>
                <div class="notice-attachments">
                    <h2><?php esc_html_e( 'Attached Files', 'oni-lana' ); ?></h2>

                    <?php if ( $pdfs ) : ?>
                        <div class="notice-attachment-pdfs">
                            <?php foreach ( $pdfs as $pdf_id ) :
                                $pdf_url  = wp_get_attachment_url( $pdf_id );
                                $pdf_name = basename( (string) get_attached_file( $pdf_id ) ) ?: get_the_title( $pdf_id );
                                ?>
                                <div class="notice-attachment-pdf">
                                    <div class="notice-attachment-bar">
                                        <strong><?php echo esc_html( $pdf_name ); ?></strong>
                                        <a class="button button-outline" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer" download><?php esc_html_e( 'Download PDF', 'oni-lana' ); ?></a>
                                    </div>
                                    <?php echo do_shortcode( '[oni_pdf id="' . absint( $pdf_id ) . '"]' ); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $images ) : ?>
                        <div class="notice-attachment-images">
                            <div class="gallery-grid">
                                <?php foreach ( $images as $img_id ) :
                                    $full_url = wp_get_attachment_image_url( $img_id, 'full' );
                                    if ( ! $full_url ) {
                                        continue;
                                    }
                                    ?>
                                    <a class="gallery-item" href="<?php echo esc_url( $full_url ); ?>" data-gallery-item>
                                        <?php echo wp_get_attachment_image( $img_id, 'large' ); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $docs ) : ?>
                        <div class="notice-attachment-docs">
                            <?php foreach ( $docs as $doc_id ) :
                                $doc_url   = wp_get_attachment_url( $doc_id );
                                $doc_path  = get_attached_file( $doc_id );
                                $doc_name  = $doc_path ? basename( $doc_path ) : get_the_title( $doc_id );
                                $doc_ext   = strtoupper( pathinfo( (string) $doc_name, PATHINFO_EXTENSION ) ?: 'DOC' );
                                $doc_bytes = ( $doc_path && file_exists( $doc_path ) ) ? size_format( filesize( $doc_path ) ) : '';
                                ?>
                                <div class="notice-attachment-doc">
                                    <div class="notice-doc-info">
                                        <span class="notice-badge notice-badge-doc"><?php echo esc_html( $doc_ext ); ?></span>
                                        <div>
                                            <strong><?php echo esc_html( $doc_name ); ?></strong>
                                            <?php if ( $doc_bytes ) : ?><span><?php echo esc_html( $doc_bytes ); ?></span><?php endif; ?>
                                        </div>
                                    </div>
                                    <a class="button" href="<?php echo esc_url( $doc_url ); ?>" download><?php esc_html_e( 'Download', 'oni-lana' ); ?></a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
</section>
<?php get_footer(); ?>

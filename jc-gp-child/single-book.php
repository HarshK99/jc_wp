<?php
/**
 * Template Name: Single Book
 * Description: Custom single template for book post type
 */

get_header(); ?>

<div id="primary" <?php generate_do_attr( 'content' ); ?>>
    <main id="main" <?php generate_do_attr( 'main' ); ?>>
        <?php
        /**
         * generate_before_main_content hook.
         *
         * @since 0.1
         */
        do_action( 'generate_before_main_content' );

        while ( have_posts() ) :
            the_post();

            /**
             * generate_before_content hook.
             *
             * @since 0.1
             *
             * @hooked generate_featured_page_header_inside_single - 10
             */
            do_action( 'generate_before_content' );
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php generate_do_attr( 'article' ); ?>>
                <div class="book-single">
                    <div class="book-header">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="book-cover-large">
                                <?php the_post_thumbnail( 'large' ); ?>
                            </div>
                        <?php endif; ?>

                        <div class="book-details">
                            <header class="entry-header">
                                <?php
                                /**
                                 * generate_before_entry_title hook.
                                 *
                                 * @since 0.1
                                 */
                                do_action( 'generate_before_entry_title' );

                                the_title( '<h1 class="entry-title">', '</h1>' );

                                /**
                                 * generate_after_entry_title hook.
                                 *
                                 * @since 0.1
                                 */
                                do_action( 'generate_after_entry_title' );
                                ?>
                            </header>

                            <div class="book-meta">
                                <?php
                                $age_group = get_post_meta( get_the_ID(), 'age_group', true );
                                $isbn = get_post_meta( get_the_ID(), 'isbn', true );
                                $pages = get_post_meta( get_the_ID(), 'pages', true );
                                $publisher = get_post_meta( get_the_ID(), 'publisher', true );
                                
                                if ( $age_group ) echo '<p><strong>Age Group:</strong> ' . esc_html( $age_group ) . '</p>';
                                if ( $isbn ) echo '<p><strong>ISBN:</strong> ' . esc_html( $isbn ) . '</p>';
                                if ( $pages ) echo '<p><strong>Pages:</strong> ' . esc_html( $pages ) . '</p>';
                                if ( $publisher ) echo '<p><strong>Publisher:</strong> ' . esc_html( $publisher ) . '</p>';
                                ?>
                            </div>

                            <div class="book-actions">
                                <?php
                                $purchase_link = get_post_meta( get_the_ID(), 'purchase_link', true );
                                if ( $purchase_link ) {
                                    echo '<a href="' . esc_url( $purchase_link ) . '" class="purchase-button" target="_blank">Purchase Now</a>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . __( 'Pages:', 'generatepress' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div><!-- .entry-content -->

                    <?php
                    /**
                     * generate_after_entry_content hook.
                     *
                     * @since 0.1
                     *
                     * @hooked generate_post_meta - 10
                     */
                    do_action( 'generate_after_entry_content' );

                    /**
                     * generate_after_content hook.
                     *
                     * @since 0.1
                     */
                    do_action( 'generate_after_content' );
                    ?>
                </div>
            </article><!-- #post-## -->

            <?php
            // If comments are open or we have at least one comment, load up the comment template.
            if ( comments_open() || get_comments_number() ) :
                /**
                 * generate_before_comments_container hook.
                 *
                 * @since 2.1
                 */
                do_action( 'generate_before_comments_container' );
                ?>

                <div class="comments-area">
                    <?php comments_template(); ?>
                </div>

                <?php
            endif;

        endwhile; // End of the loop.

        /**
         * generate_after_main_content hook.
         *
         * @since 0.1
         */
        do_action( 'generate_after_main_content' );
        ?>
    </main><!-- #main -->
</div><!-- #primary -->

<?php
/**
 * generate_after_primary_content_area hook.
 *
 * @since 2.0
 */
do_action( 'generate_after_primary_content_area' );

get_footer();
<?php
/**
 * Template Name: Archive Book
 * Description: Custom archive template for book post type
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

        if ( have_posts() ) :

            /**
             * generate_archive_title hook.
             *
             * @since 0.1
             *
             * @hooked generate_archive_title - 10
             */
            do_action( 'generate_archive_title' );

            /**
             * generate_before_loop hook.
             *
             * @since 3.1.0
             */
            do_action( 'generate_before_loop', 'archive' );

            // Custom grid layout for books
            echo '<div class="book-grid">';
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php generate_do_attr( 'article' ); ?>>
                    <div class="book-item">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="book-cover">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="book-info">
                            <header class="entry-header">
                                <?php
                                /**
                                 * generate_before_entry_title hook.
                                 *
                                 * @since 0.1
                                 */
                                do_action( 'generate_before_entry_title' );

                                the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' );

                                /**
                                 * generate_after_entry_title hook.
                                 *
                                 * @since 0.1
                                 */
                                do_action( 'generate_after_entry_title' );
                                ?>
                            </header>

                            <div class="entry-summary">
                                <?php the_excerpt(); ?>
                            </div>

                            <div class="book-meta">
                                <?php
                                // Display custom fields like age group, etc.
                                $age_group = get_post_meta( get_the_ID(), 'age_group', true );
                                if ( $age_group ) {
                                    echo '<span class="age-group">Age: ' . esc_html( $age_group ) . '</span>';
                                }
                                ?>
                            </div>

                            <div class="book-actions">
                                <a href="<?php the_permalink(); ?>" class="read-more">View Details</a>
                                <?php
                                $purchase_link = get_post_meta( get_the_ID(), 'purchase_link', true );
                                if ( $purchase_link ) {
                                    echo '<a href="' . esc_url( $purchase_link ) . '" class="purchase-link" target="_blank">Purchase</a>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </article>
                <?php
            endwhile;
            echo '</div>';

            /**
             * generate_after_loop hook.
             *
             * @since 2.3
             */
            do_action( 'generate_after_loop', 'archive' );

            generate_content_nav( 'nav-below' );

        else :

            get_template_part( 'no-results', 'archive' );

        endif;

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
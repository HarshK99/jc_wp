<?php
/**
 * Template Name: Books Page
 * Description: Custom page template to display all books
 */

get_header(); ?>

<section class="books-section">
    <div class="container">
        <h2>All Books</h2>
        <div class="jc-books-grid">
            <?php
            $args = array(
                'post_type' => 'book',
                'posts_per_page' => -1,
                'orderby' => 'title',
                'order' => 'ASC'
            );
            $books_query = new WP_Query($args);
            if ($books_query->have_posts()) {
                while ($books_query->have_posts()) {
                    $books_query->the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <div class="book-item">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="book-cover">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="book-info">
                                <header class="entry-header">
                                    <h2 class="entry-title">
                                        <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
                                    </h2>
                                </header>

                                <div class="entry-summary">
                                    <?php the_excerpt(); ?>
                                </div>

                                <div class="book-meta">
                                    <?php
                                    $age_group = get_post_meta(get_the_ID(), 'age_group', true);
                                    if ($age_group) {
                                        echo '<span class="age-group">Age: ' . esc_html($age_group) . '</span>';
                                    }
                                    ?>
                                </div>

                                <div class="book-actions">
                                    <a href="<?php the_permalink(); ?>" class="read-more">View Details</a>
                                    <?php
                                    $purchase_link = get_post_meta(get_the_ID(), 'purchase_link', true);
                                    if ($purchase_link) {
                                        echo '<a href="' . esc_url($purchase_link) . '" class="purchase-link" target="_blank">Purchase</a>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </article>
                    <?php
                }
            } else {
                echo '<p>No books found.</p>';
            }
            wp_reset_postdata();
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
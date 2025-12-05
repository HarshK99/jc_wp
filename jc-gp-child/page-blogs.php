<?php
/**
 * Template Name: Blogs Page
 * Description: Custom page template to display all blog posts
 */

get_header(); ?>

<section class="blogs-section">
    <div class="container">
        <h2 class="blogs-title">All Blog Posts</h2>
        <div class="blogs-layout">
            <!-- Left Half: All Blogs Vertically -->
            <div class="blogs-left">
                <div class="blogs-list">
                    <?php
                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => -1,
                        'orderby' => 'date',
                        'order' => 'DESC'
                    );
                    $blogs_query = new WP_Query($args);
                    if ($blogs_query->have_posts()) {
                        while ($blogs_query->have_posts()) {
                            $blogs_query->the_post();
                            ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class('blog-list-item'); ?>>
                                <div class="blog-content">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="blog-thumbnail-small">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('thumbnail'); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="blog-details">
                                        <header class="entry-header">
                                            <h3 class="entry-title">
                                                <a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
                                            </h3>
                                            <div class="entry-meta">
                                                <span class="posted-on"><?php echo get_the_date(); ?></span>
                                                <span class="byline"> by <?php the_author(); ?></span>
                                            </div>
                                        </header>
                                        <div class="entry-summary">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        <div class="blog-actions">
                                            <a href="<?php the_permalink(); ?>" class="read-more">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <?php
                        }
                    } else {
                        echo '<p>No blog posts found.</p>';
                    }
                    wp_reset_postdata();
                    ?>
                </div>
            </div>

            <!-- Right Half: Recommended and Recent -->
            <div class="blogs-right">
                <!-- Recommended Blogs -->
                <div class="recommended-blogs">
                    <h3>Recommended</h3>
                    <div class="recommended-list">
                        <?php
                        $recommended_args = array(
                            'post_type' => 'post',
                            'posts_per_page' => 3,
                            'orderby' => 'date',
                            'order' => 'DESC'
                        );
                        $recommended_query = new WP_Query($recommended_args);
                        if ($recommended_query->have_posts()) {
                            while ($recommended_query->have_posts()) {
                                $recommended_query->the_post();
                                ?>
                                <div class="recommended-item">
                                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <span class="post-date"><?php echo get_the_date(); ?></span>
                                </div>
                                <?php
                            }
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>

                <!-- Recent Blogs -->
                <div class="recent-blogs">
                    <h3>Recent Blogs</h3>
                    <div class="recent-list">
                        <?php
                        $recent_args = array(
                            'post_type' => 'post',
                            'posts_per_page' => 5,
                            'orderby' => 'date',
                            'order' => 'DESC',
                            'offset' => 3 // Skip the first 3 (recommended)
                        );
                        $recent_query = new WP_Query($recent_args);
                        if ($recent_query->have_posts()) {
                            while ($recent_query->have_posts()) {
                                $recent_query->the_post();
                                ?>
                                <div class="recent-item">
                                    <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                                    <span class="post-date"><?php echo get_the_date(); ?></span>
                                </div>
                                <?php
                            }
                        }
                        wp_reset_postdata();
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
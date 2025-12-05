<?php
/**
 * Template Name: Front Page
 * Description: Custom front page template for J&C Group home page
 */

get_header(); ?>

<div class="front-page-wrapper">
<div class="jc-hero">
    <div class="hero-overlay">
        <div class="hero-content">
            <h1>Welcome to J&C Group</h1>
            <p>Discover enchanting children's books that spark imagination and joy</p>
            <a href="#books" class="hero-button">Explore Our Books</a>
        </div>
    </div>
</div>

<div class="jc-about">
    <div class="about-content">
        <h2>About J&C Group</h2>
        <p>J&C Group is a passionate publisher dedicated to creating high-quality children's books that inspire young minds. With years of experience in the publishing industry, we specialize in illustrated storybooks that combine beautiful artwork with engaging narratives suitable for children of all ages.</p>
        <p>Our mission is to foster a love of reading and learning through carefully crafted stories that educate, entertain, and empower the next generation. Each book in our catalog is thoughtfully designed to meet the developmental needs of young readers while providing hours of enjoyment for the whole family.</p>
        <a href="#books" class="about-button">Discover Our Collection</a>
    </div>
</div>

<div id="books" class="jc-books-grid">
    <h2>Featured Books</h2>
    <p class="section-subtitle">Discover our most beloved stories that have captured young hearts</p>

    <?php
    // Query for featured books - show latest 8 featured books
    $args = array(
        'post_type' => 'book',
        'posts_per_page' => 8,
        'meta_query' => array(
            array(
                'key' => 'featured',
                'value' => '1',
                'compare' => '='
            )
        ),
        'orderby' => 'date',
        'order' => 'DESC'
    );

    $featured_books = new WP_Query( $args );

    if ( $featured_books->have_posts() ) :
        echo '<div class="jc-books-list">';
        while ( $featured_books->have_posts() ) :
            $featured_books->the_post();
            ?>
            <div class="jc-book-card">
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="book-cover">
                        <a href="<?php the_permalink(); ?>" class="book-link">
                            <?php the_post_thumbnail( 'medium', array('alt' => get_the_title()) ); ?>
                            <div class="book-overlay">
                                <span class="view-details">View Details</span>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="book-info">
                    <h3 class="book-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>

                    <div class="book-meta">
                        <?php
                        $age_group = get_post_meta( get_the_ID(), 'age_group', true );
                        $isbn = get_post_meta( get_the_ID(), 'isbn', true );
                        $pages = get_post_meta( get_the_ID(), 'pages', true );

                        if ( $age_group ) :
                            echo '<span class="age-badge">Age: ' . esc_html( $age_group ) . '</span>';
                        endif;

                        if ( $pages ) :
                            echo '<span class="pages-info">' . esc_html( $pages ) . ' pages</span>';
                        endif;
                        ?>
                    </div>

                    <div class="book-excerpt">
                        <?php
                        $excerpt = get_the_excerpt();
                        if ( strlen( $excerpt ) > 120 ) {
                            $excerpt = substr( $excerpt, 0, 120 ) . '...';
                        }
                        echo $excerpt;
                        ?>
                    </div>

                    <div class="book-actions">
                        <a href="<?php the_permalink(); ?>" class="details-button">Learn More</a>
                        <?php
                        $purchase_link = get_post_meta( get_the_ID(), 'purchase_link', true );
                        if ( $purchase_link ) :
                            echo '<a href="' . esc_url( $purchase_link ) . '" class="purchase-button" target="_blank">Buy Now</a>';
                        endif;
                        ?>
                    </div>
                </div>
            </div>
            <?php
        endwhile;
        echo '</div>';

        // Add "View All Books" button
        echo '<div class="view-all-books">';
        echo '<a href="' . get_post_type_archive_link( 'book' ) . '" class="view-all-button">View All Books</a>';
        echo '</div>';

        wp_reset_postdata();
    else :
        // No featured books - show placeholder or call to action
        echo '<div class="no-books-message">';
        echo '<h3>Coming Soon!</h3>';
        echo '<p>We\'re working on bringing you amazing stories. Check back soon for our featured collection.</p>';
        echo '<a href="' . get_post_type_archive_link( 'book' ) . '" class="browse-books-button">Browse All Books</a>';
        echo '</div>';
    endif;
    ?>
</div>
</div>

<?php get_footer(); ?>
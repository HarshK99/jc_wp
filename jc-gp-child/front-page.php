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

    <?php
    // Query for featured books (you can modify this query as needed)
    $args = array(
        'post_type' => 'book',
        'posts_per_page' => 6,
        'meta_query' => array(
            array(
                'key' => 'featured',
                'value' => '1',
                'compare' => '='
            )
        )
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
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'medium' ); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                <div class="book-excerpt">
                    <?php the_excerpt(); ?>
                </div>

                <?php
                $age_group = get_post_meta( get_the_ID(), 'age_group', true );
                if ( $age_group ) :
                    echo '<p class="age-group">Age: ' . esc_html( $age_group ) . '</p>';
                endif;

                $purchase_link = get_post_meta( get_the_ID(), 'purchase_link', true );
                if ( $purchase_link ) :
                    echo '<a href="' . esc_url( $purchase_link ) . '" class="purchase-button" target="_blank">Buy Now</a>';
                endif;
                ?>
            </div>
            <?php
        endwhile;
        echo '</div>';
        wp_reset_postdata();
    else :
        echo '<p>No featured books found. Add some books and mark them as featured.</p>';
    endif;
    ?>
</div>
</div>

<?php get_footer(); ?>
<?php
/**
 * JC GP Child Theme Functions
 *
 * @package JC_GP_Child
 */

// Enqueue parent and child styles
function jc_gp_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array( 'parent-style' ), wp_get_theme()->get('Version') );
}
add_action( 'wp_enqueue_scripts', 'jc_gp_child_enqueue_styles' );

// Enqueue mobile menu script
function jc_gp_child_enqueue_scripts() {
    wp_enqueue_script( 'jc-mobile-menu', get_stylesheet_directory_uri() . '/assets/mobile-menu.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'jc_gp_child_enqueue_scripts' );

// Add theme support for custom features if needed
function jc_gp_child_setup() {
    // Add support for custom logo if needed
    add_theme_support( 'custom-logo' );

    // Add support for post thumbnails
    add_theme_support( 'post-thumbnails' );

    // Add support for custom fields on book post type
    add_post_type_support( 'book', 'custom-fields' );
}
add_action( 'after_setup_theme', 'jc_gp_child_setup' );

// Add custom meta box for book information
function jc_add_book_meta_box() {
    add_meta_box(
        'book_information',
        'Book Information',
        'jc_book_meta_box_callback',
        'book',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'jc_add_book_meta_box' );

// Meta box callback function
function jc_book_meta_box_callback( $post ) {
    // Add nonce for security
    wp_nonce_field( 'jc_book_meta_box', 'jc_book_meta_box_nonce' );

    // Get existing values
    $featured = get_post_meta( $post->ID, 'featured', true );
    $age_group = get_post_meta( $post->ID, 'age_group', true );
    $pages = get_post_meta( $post->ID, 'pages', true );
    $purchase_link = get_post_meta( $post->ID, 'purchase_link', true );
    $isbn = get_post_meta( $post->ID, 'isbn', true );
    $publisher = get_post_meta( $post->ID, 'publisher', true );

    echo '<table class="form-table">';
    echo '<tr>';
    echo '<th><label for="featured">Featured Book</label></th>';
    echo '<td><input type="checkbox" id="featured" name="featured" value="1" ' . checked( $featured, '1', false ) . ' />';
    echo '<span class="description"> Check to feature this book on the home page</span></td>';
    echo '</tr>';

    echo '<tr>';
    echo '<th><label for="age_group">Age Group</label></th>';
    echo '<td><input type="text" id="age_group" name="age_group" value="' . esc_attr( $age_group ) . '" class="regular-text" placeholder="e.g., 4-8 years" /></td>';
    echo '</tr>';

    echo '<tr>';
    echo '<th><label for="pages">Pages</label></th>';
    echo '<td><input type="number" id="pages" name="pages" value="' . esc_attr( $pages ) . '" class="small-text" placeholder="32" /></td>';
    echo '</tr>';

    echo '<tr>';
    echo '<th><label for="purchase_link">Purchase Link</label></th>';
    echo '<td><input type="url" id="purchase_link" name="purchase_link" value="' . esc_attr( $purchase_link ) . '" class="regular-text" placeholder="https://..." /></td>';
    echo '</tr>';

    echo '<tr>';
    echo '<th><label for="isbn">ISBN</label></th>';
    echo '<td><input type="text" id="isbn" name="isbn" value="' . esc_attr( $isbn ) . '" class="regular-text" placeholder="978-1234567890" /></td>';
    echo '</tr>';

    echo '<tr>';
    echo '<th><label for="publisher">Publisher</label></th>';
    echo '<td><input type="text" id="publisher" name="publisher" value="' . esc_attr( $publisher ) . '" class="regular-text" placeholder="J&C Group" /></td>';
    echo '</tr>';
    echo '</table>';
}

// Save meta box data
function jc_save_book_meta_box_data( $post_id ) {
    // Check if nonce is set
    if ( ! isset( $_POST['jc_book_meta_box_nonce'] ) ) {
        return;
    }

    // Verify nonce
    if ( ! wp_verify_nonce( $_POST['jc_book_meta_box_nonce'], 'jc_book_meta_box' ) ) {
        return;
    }

    // Check if user has permission
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Save fields
    $fields = array( 'featured', 'age_group', 'pages', 'purchase_link', 'isbn', 'publisher' );

    foreach ( $fields as $field ) {
        if ( isset( $_POST[$field] ) ) {
            update_post_meta( $post_id, $field, sanitize_text_field( $_POST[$field] ) );
        } else {
            delete_post_meta( $post_id, $field );
        }
    }
}
add_action( 'save_post', 'jc_save_book_meta_box_data' );
<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://generatepress.com
 * @since 1.0.0
 */

?>
	</div><!-- #content -->
</div><!-- #page -->

<footer id="colophon" <?php generate_do_attr( 'footer' ); ?>>
	<div <?php generate_do_attr( 'inside-footer' ); ?>>
		<div class="jc-footer">
			<div class="footer-content">
				<div class="footer-branding">
					<h3>J&C Group</h3>
					<p>Enchanting children's books that inspire imagination and joy.</p>
				</div>

				<div class="footer-links">
					<h4>Quick Links</h4>
					<ul>
						<li><a href="<?php echo home_url(); ?>">Home</a></li>
						<li><a href="<?php echo get_post_type_archive_link( 'book' ); ?>">Books</a></li>
						<li><a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>">Blog</a></li>
						<li><a href="<?php echo home_url( '/contact-us' ); ?>">Contact Us</a></li>
					</ul>
				</div>

				<div class="footer-contact">
					<h4>Contact</h4>
					<p>Email: info@jcgroup.com</p>
					<p>Phone: (555) 123-4567</p>
				</div>
			</div>

			<div class="footer-bottom">
				<div class="copyright">
					<p>&copy; <?php echo date('Y'); ?> J&C Group. All rights reserved.</p>
				</div>
			</div>
		</div>
	</div>
</footer>

<?php
/**
 * generate_after_footer hook.
 *
 * @since 2.1
 */
do_action( 'generate_after_footer' );

wp_footer();
?>

</body>
</html>
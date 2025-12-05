<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://generatepress.com
 * @since 1.0.0
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php generate_do_attr( 'body' ); ?>>
	<?php
	/**
	 * wp_body_open hook.
	 *
	 * @since 2.3
	 */
	do_action( 'wp_body_open' );

	/**
	 * generate_before_header hook.
	 *
	 * @since 0.1
	 */
	do_action( 'generate_before_header' );

	?>

	<header id="masthead" <?php generate_do_attr( 'header' ); ?>>
		<div class="jc-header-wrapper">
			<!-- Top Bar with Logo -->
			<div class="jc-top-bar">
				<div class="jc-logo">
					<h1 class="site-title">J&C Group</h1>
				</div>
			</div>

			<!-- Navigation Bar -->
			<div class="jc-nav-bar">
				<div class="nav-container">
					<nav id="site-navigation" <?php generate_do_attr( 'main-navigation' ); ?>>
						<div class="inside-navigation">
							<?php
							/**
							 * generate_inside_navigation hook.
							 *
							 * @since 0.1
							 */
							do_action( 'generate_inside_navigation' );
							?>
							<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" <?php generate_do_attr( 'menu-toggle' ); ?>>
								<?php
								/**
								 * generate_mobile_menu_toggle_output hook.
								 *
								 * @since 3.0.0
								 */
								do_action( 'generate_mobile_menu_toggle_output' );
								?>
							</button>
							<div id="primary-menu" class="main-nav">
								<ul class="menu">
									<li class="menu-item"><a href="<?php echo home_url(); ?>">Home</a></li>
									<li class="menu-item"><a href="<?php echo get_post_type_archive_link( 'book' ); ?>">Books</a></li>
									<li class="menu-item"><a href="<?php echo get_permalink( get_option( 'page_for_posts' ) ); ?>">Blogs</a></li>
									<li class="menu-item"><a href="<?php echo home_url( '/contact-us' ); ?>">Contact Us</a></li>
								</ul>
							</div>
						</div>
					</nav>
				</div>
			</div>
		</div>
	</header>

	<?php
	/**
	 * generate_after_header hook.
	 *
	 * @since 0.1
	 */
	do_action( 'generate_after_header' );
	?>

	<div id="page" class="hfeed site">
		<div id="content" class="site-content">
			<?php
			/**
			 * generate_inside_site_container hook.
			 *
			 * @since 2.4
			 */
			do_action( 'generate_inside_site_container' );
			?>
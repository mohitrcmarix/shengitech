<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package SHEngitech
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header class="header-section">
	<div class="navbar">
	<?php
		$custom_logo_id = get_theme_mod( 'custom_logo' );
		$logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );

		if ( $logo ) : ?>
			<a href="<?php echo esc_url( home_url('/') ); ?>" class="logo">
				<img src="<?php echo esc_url( $logo[0] ); ?>"  alt="<?php bloginfo('name'); ?>">
			</a>
		<?php endif; ?>
	<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => 'nav',
				'container_class' => 'nav-links',
				'container_id'   => 'navLinks',
				'menu_class'     => '',
				'items_wrap'     => '%3$s',
				'fallback_cb'    => 'wp_page_menu',
				'walker'         => new SHEngitech_Nav_Walker(),
				'depth'          => 3,
			)
		);
	?>
	<a href="<?php echo esc_url( home_url( '/new-contact-us/' ) ); ?>" class="contact-btn">Contact Us</a>
	<div class="hamburger" id="hamburger">
		<span></span>
		<span></span>
		<span></span>
	</div>
	</div>
</header>

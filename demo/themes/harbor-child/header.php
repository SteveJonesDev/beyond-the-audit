<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	<div class="menu-toggle" id="menu-toggle">Menu</div>
	<!-- FIX: replace the <div> above with this <button>
	<button type="button" class="menu-toggle"
	  id="menu-toggle" aria-expanded="false"
	  aria-controls="primary-menu">Menu</button>
	-->
	<nav class="primary-nav" id="primary-menu" aria-label="Primary">
		<?php wp_nav_menu( [ 'theme_location' => 'primary', 'container' => false, 'fallback_cb' => function () {
			echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li><li><a href="' . esc_url( home_url( '/about/' ) ) . '">About</a></li><li><a href="' . esc_url( home_url( '/library-news/' ) ) . '">Library news</a></li><li><a href="' . esc_url( home_url( '/newsletter/' ) ) . '">Newsletter</a></li></ul>';
		} ] ); ?>
	</nav>
</header>
<main class="site-main" id="main">

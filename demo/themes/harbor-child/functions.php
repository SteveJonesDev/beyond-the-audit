<?php
// Fixes for the Harbor parent theme live here.

// Load the child theme's stylesheet and script after the parent's.
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'harbor-child', get_stylesheet_uri(), [ 'harbor' ], '1.0.0' );
	wp_enqueue_script( 'harbor-child-nav', get_stylesheet_directory_uri() . '/js/nav.js', [ 'harbor-nav' ], '1.0.0', true );
} );

// Load every file in inc/: one file per fix for a plugin we do not own.
foreach ( glob( __DIR__ . '/inc/*.php' ) as $file ) {
	require_once $file;
}

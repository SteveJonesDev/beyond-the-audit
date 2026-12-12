<?php
// Fixes for the Harbor parent theme live here, one commit per fix.

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'harbor-child', get_stylesheet_uri(), [ 'harbor' ], wp_get_theme()->get( 'Version' ) );
} );

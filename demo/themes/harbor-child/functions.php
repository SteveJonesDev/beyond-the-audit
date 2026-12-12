<?php
// Fixes for the Harbor parent theme live here, one commit per fix.

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'harbor-child', get_stylesheet_uri(), [ 'harbor' ], wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'harbor-child-nav', get_stylesheet_directory_uri() . '/js/nav.js', [ 'harbor-nav' ], wp_get_theme()->get( 'Version' ), true );
} );

// Tidewatch Signup prints a placeholder-only field and an icon-only RSS link.
// The plugin has no setting for either, but it exposes filters for both.
add_filter( 'tidewatch_signup_fields',
	function ( $fields ) {
		$fields[0]['label'] = 'Email address';
		return $fields;
	}
);
add_filter( 'tidewatch_signup_rss_label', fn() => 'RSS feed' );

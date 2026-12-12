<?php
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	register_nav_menus( [ 'primary' => 'Primary' ] );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'harbor', get_template_directory_uri() . '/style.css', [], '1.0.0' );
	wp_enqueue_script( 'harbor-nav', get_template_directory_uri() . '/js/nav.js', [], '1.0.0', true );
} );

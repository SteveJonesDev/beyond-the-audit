<?php
/**
 * Plugin Name: Demo Content
 * Description: Seeds the "Beyond the Audit" demo site: an About page with filename alt text and 420 Library news posts.
 * Version: 1.0.0
 */

const DEMO_POST_COUNT = 420;

register_activation_hook( __FILE__, 'demo_content_seed' );

/**
 * Sideload a bundled image whose alt text is its own file name.
 *
 * @param string $file File name inside this plugin folder.
 * @return string Image block markup, or an empty string on failure.
 */
function demo_content_image( $file ) {
	$tmp = wp_tempnam( $file );
	copy( __DIR__ . '/' . $file, $tmp );
	$id = media_handle_sideload( [ 'name' => $file, 'tmp_name' => $tmp ], 0, null, [ 'post_title' => pathinfo( $file, PATHINFO_FILENAME ) ] );
	if ( is_wp_error( $id ) ) {
		return '';
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $file );
	return '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_url( $id ) ) . '" alt="' . esc_attr( $file ) . '" class="wp-image-' . $id . '"/></figure><!-- /wp:image -->';
}

function demo_content_seed() {
	if ( get_option( 'demo_content_seeded' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	wp_delete_post( 1, true ); // Default "Hello world!" post.
	wp_delete_post( 2, true ); // Default sample page.
	update_option( 'blogname', 'Harbor Public Library' );
	update_option( 'blogdescription', 'Books, programs and a place for everyone' );
	update_option( 'permalink_structure', '/%postname%/' );

	// Alt text section: one page, two images whose alt text is a file name. One is
	// informative, one is decorative, so the right fixes differ.
	$photo   = demo_content_image( 'IMG_4021-final-v2.png' );
	$divider = demo_content_image( 'divider-wave-2.png' );
	$icon_link = '<!-- wp:html --><p><a href="https://example.com/harbor-library"><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 10l16-8-6 16-2-6z"/></svg></a></p><!-- /wp:html -->';
	wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'About',
		'post_name'    => 'about',
		'post_content' => '<!-- wp:paragraph --><p>Harbor Public Library lends books, runs programs and offers free internet access to everyone in our community.</p><!-- /wp:paragraph -->' . $photo . '<!-- wp:paragraph --><p>Our staff and volunteers help patrons every day of the week.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Visit us</h2><!-- /wp:heading -->' . $divider . '<!-- wp:paragraph --><p>Find us on the community map:</p><!-- /wp:paragraph -->' . $icon_link,
	] );

	// Ladder demo: a third-party plugin's form, fixed from our own code.
	wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Newsletter',
		'post_name'    => 'newsletter',
		'post_content' => '<!-- wp:paragraph --><p>Get our weekly new-books list by email.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Sign up</h2><!-- /wp:heading --><!-- wp:shortcode -->[tidewatch_signup]<!-- /wp:shortcode -->',
	] );

	$library_news = wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Library news',
		'post_name'    => 'library-news',
		'post_content' => '<!-- wp:paragraph --><p>Every announcement from the library, newest first.</p><!-- /wp:paragraph -->',
	] );

	// Contrast section: hundreds of pages that all inherit the same theme-level cause.
	$subjects = [ 'New arrivals', 'Book club pick', 'Story time', 'Author talk', 'Chess club', 'Resume help', 'Tax help', 'Teen night', 'Local history', 'Seed library' ];
	for ( $i = 1; $i <= DEMO_POST_COUNT; $i++ ) {
		$subject = $subjects[ $i % count( $subjects ) ];
		wp_insert_post( [
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s, update %d', $subject, $i ),
			'post_content' => '<!-- wp:paragraph --><p>' . $subject . ' at the main branch.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Details</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Everyone is welcome and no registration is needed.</p><!-- /wp:paragraph -->',
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $i . ' days' ) ),
		] );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_for_posts', $library_news );
	$home = wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Home',
		'post_name'    => 'home',
		'post_content' => '<!-- wp:paragraph --><p>Welcome to Harbor Public Library.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Recent news</h2><!-- /wp:heading --><!-- wp:paragraph --><p>What is new at the library, updated weekly.</p><!-- /wp:paragraph -->',
	] );
	update_option( 'page_on_front', $home );
	flush_rewrite_rules();
	update_option( 'demo_content_seeded', 1 );
}

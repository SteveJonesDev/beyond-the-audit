<?php
/**
 * Plugin Name: Demo Content
 * Description: Seeds the "Beyond the Audit" demo site: an About page with filename alt text and 420 Field notes posts.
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
	update_option( 'blogname', 'Harbor Fieldwork' );
	update_option( 'blogdescription', 'Notes from the shoreline' );
	update_option( 'permalink_structure', '/%postname%/' );

	// Act 1: one page, two images whose alt text is a file name. One is
	// informative, one is decorative, so the right fixes differ.
	$photo   = demo_content_image( 'IMG_4021-final-v2.png' );
	$divider = demo_content_image( 'divider-wave-2.png' );
	$icon_link = '<!-- wp:html --><p><a href="https://example.com/harbor-fieldwork"><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 10l16-8-6 16-2-6z"/></svg></a></p><!-- /wp:html -->';
	wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'About',
		'post_name'    => 'about',
		'post_content' => '<!-- wp:paragraph --><p>Harbor Fieldwork collects short notes from the shoreline: tides, birds and weather.</p><!-- /wp:paragraph -->' . $photo . '<!-- wp:paragraph --><p>Our volunteers log what they see at dawn, every day of the year.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>How we work</h2><!-- /wp:heading -->' . $divider . '<!-- wp:paragraph --><p>Follow along on our shared map:</p><!-- /wp:paragraph -->' . $icon_link,
	] );

	// Ladder demo: a third-party plugin's form, fixed from our own code.
	wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Newsletter',
		'post_name'    => 'newsletter',
		'post_content' => '<!-- wp:paragraph --><p>Get the weekly tide report by email.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Sign up</h2><!-- /wp:heading --><!-- wp:shortcode -->[tidewatch_signup]<!-- /wp:shortcode -->',
	] );

	$field_notes = wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Field notes',
		'post_name'    => 'field-notes',
		'post_content' => '<!-- wp:paragraph --><p>Every note from the shoreline, newest first.</p><!-- /wp:paragraph -->',
	] );

	// Act 2/3: hundreds of pages that all inherit the same theme-level cause.
	$subjects = [ 'Low tide', 'Gull count', 'Fog bank', 'Driftwood', 'Salt marsh', 'Heron sighting', 'Storm swell', 'Sandbar', 'Kelp wrack', 'Tide pool' ];
	for ( $i = 1; $i <= DEMO_POST_COUNT; $i++ ) {
		$subject = $subjects[ $i % count( $subjects ) ];
		wp_insert_post( [
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s, entry %d', $subject, $i ),
			'post_content' => '<!-- wp:paragraph --><p>' . $subject . ' observed along the north shore.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Conditions</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Conditions were calm and visibility was good.</p><!-- /wp:paragraph -->',
			'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '-' . $i . ' days' ) ),
		] );
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_for_posts', $field_notes );
	$home = wp_insert_post( [
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Home',
		'post_name'    => 'home',
		'post_content' => '<!-- wp:paragraph --><p>Welcome to Harbor Fieldwork.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Recent field notes</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Observations from the north shore, updated weekly.</p><!-- /wp:paragraph -->',
	] );
	update_option( 'page_on_front', $home );
	flush_rewrite_rules();
	update_option( 'demo_content_seeded', 1 );
}

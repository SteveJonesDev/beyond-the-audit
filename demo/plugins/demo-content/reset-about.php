<?php
/**
 * Puts the About page back to its seeded, broken state for the alt text demo:
 * both images have a file name as alt text (block and Media Library), the divider
 * is not marked decorative, and there is no stray empty paragraph.
 *
 * Run through wp-env: npm run demo:reset-content
 * (also runs as part of npm run demo:start). Keep the markup in step with
 * demo_content_seed() in demo-content.php.
 */

$about = get_page_by_path( 'about' );
if ( ! $about ) {
	WP_CLI::error( 'About page not found. Run npm run env:reset to seed the site.' );
}

$find_image = function ( $title ) {
	$found = get_posts( [
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'title'          => $title,
		'posts_per_page' => 1,
		'orderby'        => 'ID',
		'order'          => 'ASC',
	] );
	return $found ? $found[0]->ID : 0;
};

$image_block = function ( $id, $file ) {
	update_post_meta( $id, '_wp_attachment_image_alt', $file );
	return '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_url( $id ) ) . '" alt="' . esc_attr( $file ) . '" class="wp-image-' . $id . '"/></figure><!-- /wp:image -->';
};

$photo_id   = $find_image( 'IMG_4021-final-v2' );
$divider_id = $find_image( 'divider-wave-2' );
if ( ! $photo_id || ! $divider_id ) {
	WP_CLI::error( 'Demo images not found in the Media Library. Run npm run env:reset.' );
}

$photo     = $image_block( $photo_id, 'IMG_4021-final-v2.png' );
$divider   = $image_block( $divider_id, 'divider-wave-2.png' );
$icon_link = '<!-- wp:html --><p><a href="https://example.com/harbor-library"><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 10l16-8-6 16-2-6z"/></svg></a></p><!-- /wp:html -->';

wp_update_post( [
	'ID'           => $about->ID,
	'post_content' => '<!-- wp:paragraph --><p>Harbor Public Library lends books, runs programs and offers free internet access to everyone in our community.</p><!-- /wp:paragraph -->' . $photo . '<!-- wp:paragraph --><p>Our staff and volunteers help patrons every day of the week.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Visit us</h2><!-- /wp:heading -->' . $divider . '<!-- wp:paragraph --><p>Find us on the community map:</p><!-- /wp:paragraph -->' . $icon_link,
] );

// Undo any Accessibility Checker "Fixes" settings changed during a run (only edac_fix_* options; the license is left alone).
global $wpdb;
$fix_options = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'edac\\_fix\\_%'" );
foreach ( $fix_options as $name ) {
	delete_option( $name );
}
WP_CLI::log( count( $fix_options ) . ' Accessibility Checker fix setting(s) cleared.' );

WP_CLI::success( 'About page reset: both images have file-name alt text, no stray paragraph.' );

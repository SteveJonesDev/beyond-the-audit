<?php
/**
 * Plugin Name: Tidewatch Signup
 * Description: Stand-in for a third-party form plugin, with planted accessibility issues for the "Beyond the Audit" talk. Never edit this plugin; fix issues from your own code with its filters.
 * Version: 1.0.0
 */

add_shortcode( 'tidewatch_signup', function () {
	$fields = apply_filters( 'tidewatch_signup_fields', [
		[ 'id' => 'email', 'type' => 'email', 'placeholder' => 'Email address', 'label' => '' ],
	] );
	$rss_label = apply_filters( 'tidewatch_signup_rss_label', '' );

	ob_start();
	?>
	<form class="tidewatch-signup" action="#" method="post">
		<?php foreach ( $fields as $field ) : ?>
			<p>
				<?php if ( '' !== $field['label'] ) : ?>
					<label for="tw-<?php echo esc_attr( $field['id'] ); ?>"><?php echo esc_html( $field['label'] ); ?></label><br>
				<?php endif; ?>
				<input id="tw-<?php echo esc_attr( $field['id'] ); ?>" type="<?php echo esc_attr( $field['type'] ); ?>" name="<?php echo esc_attr( $field['id'] ); ?>" placeholder="<?php echo esc_attr( $field['placeholder'] ); ?>">
			</p>
		<?php endforeach; ?>
		<p><button type="submit">Subscribe</button></p>
		<a class="tidewatch-rss" href="<?php echo esc_url( get_feed_link() ); ?>"><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="4" cy="16" r="2"/><path d="M2 8a10 10 0 0 1 10 10h-3A7 7 0 0 0 2 11zm0-6a16 16 0 0 1 16 16h-3A13 13 0 0 0 2 5z"/></svg><?php echo esc_html( $rss_label ); ?></a>
	</form>
	<?php
	return ob_get_clean();
} );

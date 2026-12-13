<?php
// Tidewatch Signup: give the email field a real label.
add_filter( 'tidewatch_signup_fields', function ( $fields ) {
	$fields[0]['label'] = 'Email address';
	return $fields;
} );

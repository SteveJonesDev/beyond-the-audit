// Mobile menu toggle. The toggle is a <div>: no keyboard access, no expanded state.
document.addEventListener( 'DOMContentLoaded', function () {
	var toggle = document.getElementById( 'menu-toggle' );
	var nav = document.getElementById( 'primary-menu' );
	if ( ! toggle || ! nav ) { return; }
	toggle.addEventListener( 'click', function () {
		nav.classList.toggle( 'is-open' );
	} );
} );

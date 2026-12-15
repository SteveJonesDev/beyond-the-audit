// Keeps aria-expanded in step with the parent theme's open/closed class.
// The parent script runs first (this one depends on it), so the class is current.
// It only acts once the menu toggle is a real <button>.
document.addEventListener( 'DOMContentLoaded', function () {
	var toggle = document.getElementById( 'menu-toggle' );
	var nav = document.getElementById( 'primary-menu' );
	if ( ! toggle || ! nav || toggle.tagName !== 'BUTTON' ) { return; }
	toggle.addEventListener( 'click', function () {
		toggle.setAttribute( 'aria-expanded', String( nav.classList.contains( 'is-open' ) ) );
	} );
} );

( function () {
	var toggle = document.querySelector( '.nav-toggle' );
	var nav = document.getElementById( 'nav-utama' );
	if ( ! toggle || ! nav ) {
		return;
	}
	toggle.addEventListener( 'click', function () {
		var open = toggle.getAttribute( 'aria-expanded' ) === 'true';
		toggle.setAttribute( 'aria-expanded', String( ! open ) );
		document.body.classList.toggle( 'nav-open', ! open );
	} );

	// Submenu di HP: ketuk induk untuk membuka.
	nav.querySelectorAll( '.menu-item-has-children > a' ).forEach( function ( link ) {
		link.addEventListener( 'click', function ( e ) {
			if ( window.matchMedia( '(max-width: 960px)' ).matches ) {
				var li = link.parentElement;
				if ( ! li.classList.contains( 'is-open' ) ) {
					e.preventDefault();
					li.classList.add( 'is-open' );
				}
			}
		} );
	} );
} )();

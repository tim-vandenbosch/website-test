/**
 * My Business Theme — Navigation
 *
 * Handles the mobile nav toggle and keyboard-accessible dropdown menus.
 */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var toggle  = document.querySelector( '.nav-toggle' );
		var nav     = document.querySelector( '.primary-nav' );

		if ( ! toggle || ! nav ) {
			return;
		}

		// ── Mobile toggle ────────────────────────────────────────────────
		toggle.addEventListener( 'click', function () {
			var expanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
			toggle.setAttribute( 'aria-expanded', String( ! expanded ) );
			nav.classList.toggle( 'is-open' );
		} );

		// ── Dropdown: click to open on mobile ────────────────────────────
		var dropdownItems = nav.querySelectorAll( '.menu-item-has-children' );

		dropdownItems.forEach( function ( item ) {
			var link    = item.querySelector( 'a' );
			var submenu = item.querySelector( '.sub-menu' );

			if ( ! link || ! submenu ) {
				return;
			}

			// Keyboard accessibility: toggle on Enter/Space on the parent link.
			link.addEventListener( 'keydown', function ( e ) {
				if ( e.key === 'Enter' || e.key === ' ' ) {
					if ( window.innerWidth <= 768 ) {
						e.preventDefault();
						item.classList.toggle( 'is-open' );
					}
				}
			} );

			// Close dropdown when focus leaves the entire item.
			item.addEventListener( 'focusout', function ( e ) {
				if ( ! item.contains( e.relatedTarget ) ) {
					item.classList.remove( 'is-open' );
				}
			} );
		} );

		// ── Close nav when clicking outside ──────────────────────────────
		document.addEventListener( 'click', function ( e ) {
			if ( nav.classList.contains( 'is-open' ) &&
				 ! nav.contains( e.target ) &&
				 ! toggle.contains( e.target ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );
	} );
}() );

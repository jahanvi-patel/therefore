/**
 * Mintmade Theme JS
 * Handles: scroll header, mobile filter toggle, newsletter AJAX
 */
( function ( $ ) {
	'use strict';

	/* ── Scroll-aware header ── */
	var header = document.getElementById( 'site-header' ) || document.querySelector( '.site-header' );
	if ( header ) {
		var onScroll = function () {
			header.classList.toggle( 'scrolled', window.scrollY > 24 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll(); // run once on load
	}

	/* ── Mobile filter sidebar toggle ── */
	var filterToggle = document.getElementById( 'mintmade-filter-toggle' );
	var filterSidebar = document.getElementById( 'mintmade-sidebar' );

	if ( filterToggle && filterSidebar ) {
		filterToggle.addEventListener( 'click', function () {
			var isOpen = filterSidebar.classList.toggle( 'open' );
			filterToggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		} );
	}

	/* ── Newsletter signup (AJAX) ── */
	var newsletterForms = document.querySelectorAll( '.mintmade-newsletter-form' );
	newsletterForms.forEach( function ( form ) {
		var feedback = form.querySelector( '.mintmade-newsletter-feedback' );
		var input    = form.querySelector( 'input[type="email"]' );
		var btn      = form.querySelector( 'button[type="submit"]' );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			if ( ! input || ! input.value ) return;

			btn.disabled = true;
			btn.textContent = '…';

			$.ajax( {
				url: mintmadeData.ajaxUrl,
				method: 'POST',
				data: {
					action: 'mintmade_newsletter',
					email:  input.value,
					nonce:  mintmadeData.nonce,
				},
				success: function ( res ) {
					if ( res.success ) {
						if ( feedback ) feedback.textContent = res.data.message;
						input.value = '';
						btn.textContent = '✓';
					} else {
						if ( feedback ) feedback.textContent = res.data.message;
						btn.textContent = 'Join';
						btn.disabled = false;
					}
				},
				error: function () {
					if ( feedback ) feedback.textContent = 'Something went wrong. Please try again.';
					btn.textContent = 'Join';
					btn.disabled = false;
				},
			} );
		} );
	} );

	/* ── Smooth scroll CTA → products ── */
	var ctaLink = document.querySelector( '.shop-hero-content a[href="#products"]' );
	if ( ctaLink ) {
		ctaLink.addEventListener( 'click', function ( e ) {
			var target = document.getElementById( 'products' );
			if ( target ) {
				e.preventDefault();
				target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
			}
		} );
	}

	/* ── WooCommerce variation selects — highlight selected swatch ── */
	$( document ).on( 'change', '.variations select', function () {
		var $this = $( this );
		$this.closest( 'tr' ).find( 'select' ).each( function () {
			$( this ).toggleClass( 'selected', $( this ).val() !== '' );
		} );
	} );

} )( jQuery );

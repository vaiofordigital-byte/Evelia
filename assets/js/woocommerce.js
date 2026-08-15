/**
 * Evelia WooCommerce front-end behaviour: quick view modal, wishlist
 * toggle (localStorage-backed, plugin-extensible), shop filter drawer,
 * and the Wishlist page results hydrator.
 *
 * Relies on `eveliaWC` (ajaxUrl, nonce, i18n) localized in inc/enqueue.php.
 */
( function () {
	'use strict';

	var WISHLIST_KEY = 'evelia_wishlist';

	function getWishlist() {
		try {
			return JSON.parse( localStorage.getItem( WISHLIST_KEY ) || '[]' );
		} catch ( e ) {
			return [];
		}
	}

	function setWishlist( ids ) {
		localStorage.setItem( WISHLIST_KEY, JSON.stringify( ids ) );
		document.dispatchEvent( new CustomEvent( 'evelia:wishlist:change', { detail: { ids: ids } } ) );
	}

	function markWishlistButtons() {
		var ids = getWishlist().map( String );
		document.querySelectorAll( '.evelia-wishlist-btn' ).forEach( function ( btn ) {
			var id = btn.getAttribute( 'data-product-id' );
			var active = ids.indexOf( id ) !== -1;
			btn.classList.toggle( 'is-active', active );
			btn.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
		} );
	}

	function initWishlistButtons() {
		document.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.evelia-wishlist-btn' );
			if ( ! btn ) {
				return;
			}

			e.preventDefault();

			var id = btn.getAttribute( 'data-product-id' );
			var ids = getWishlist().map( String );
			var index = ids.indexOf( id );

			if ( index === -1 ) {
				ids.push( id );
			} else {
				ids.splice( index, 1 );
			}

			setWishlist( ids );
			markWishlistButtons();
		} );

		markWishlistButtons();
	}

	/** Hydrate the dedicated Wishlist page template with product cards. */
	function initWishlistPage() {
		var container = document.querySelector( '[data-evelia-wishlist-results]' );
		if ( ! container || typeof window.eveliaWC === 'undefined' ) {
			return;
		}

		var ids = getWishlist();

		if ( ! ids.length ) {
			container.innerHTML = '<p>' + ( window.eveliaWC.i18n.emptyWishlist || 'Your wishlist is empty.' ) + '</p>';
			return;
		}

		var body = new URLSearchParams();
		body.set( 'action', 'evelia_get_wishlist_products' );
		body.set( 'nonce', window.eveliaWC.nonce );
		ids.forEach( function ( id ) {
			body.append( 'ids[]', id );
		} );

		fetch( window.eveliaWC.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString(),
		} )
			.then( function ( res ) {
				return res.json();
			} )
			.then( function ( json ) {
				container.innerHTML = json && json.success && json.data.html ? json.data.html : '';
				markWishlistButtons();
			} );
	}

	/** Quick View modal. */
	function initQuickView() {
		var modal = document.createElement( 'div' );
		modal.className = 'evelia-quick-view-modal';
		modal.innerHTML =
			'<div class="evelia-quick-view-modal__backdrop"></div>' +
			'<div class="evelia-quick-view-modal__panel" role="dialog" aria-modal="true">' +
			'<button type="button" class="evelia-icon-btn evelia-quick-view-modal__close" aria-label="Close">&times;</button>' +
			'<div class="evelia-quick-view-modal__body"></div>' +
			'</div>';
		document.body.appendChild( modal );

		var body = modal.querySelector( '.evelia-quick-view-modal__body' );

		function close() {
			modal.classList.remove( 'is-open' );
			body.innerHTML = '';
		}

		modal.querySelector( '.evelia-quick-view-modal__backdrop' ).addEventListener( 'click', close );
		modal.querySelector( '.evelia-quick-view-modal__close' ).addEventListener( 'click', close );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				close();
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			var trigger = e.target.closest( '.evelia-quick-view-trigger' );
			if ( ! trigger || typeof window.eveliaWC === 'undefined' ) {
				return;
			}

			e.preventDefault();

			var productId = trigger.getAttribute( 'data-product-id' );
			body.innerHTML = '<p class="evelia-loading-shimmer" style="height:240px;border-radius:var(--evelia-radius-md);"></p>';
			modal.classList.add( 'is-open' );

			var params = new URLSearchParams();
			params.set( 'action', 'evelia_quick_view' );
			params.set( 'nonce', window.eveliaWC.nonce );
			params.set( 'product_id', productId );

			fetch( window.eveliaWC.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: params.toString(),
			} )
				.then( function ( res ) {
					return res.json();
				} )
				.then( function ( json ) {
					body.innerHTML = json && json.success ? json.data.html : '<p>Unable to load product.</p>';
					markWishlistButtons();
				} );
		} );
	}

	/** Shop filter drawer toggle (mobile). */
	function initShopFilterDrawer() {
		var toggle = document.querySelector( '.evelia-filter-toggle' );
		var panel = document.getElementById( 'evelia-shop-filters' );

		if ( ! toggle || ! panel ) {
			return;
		}

		toggle.addEventListener( 'click', function () {
			var isOpen = panel.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
		} );
	}

	/**
	 * Feedback micro-interaction when a loop "Add to cart" succeeds.
	 * WooCommerce triggers `added_to_cart` through jQuery's own event
	 * system (not a native DOM CustomEvent), so this listener has to
	 * be registered via jQuery rather than addEventListener.
	 */
	function initAddedToCartFeedback() {
		if ( ! window.jQuery ) {
			return;
		}

		window.jQuery( document.body ).on( 'added_to_cart', function ( e, fragments, hash, $button ) {
			var button = $button && $button.get ? $button.get( 0 ) : $button;

			if ( ! button || typeof window.eveliaWC === 'undefined' ) {
				return;
			}

			var original = button.textContent;
			button.textContent = window.eveliaWC.i18n.addedToCart || original;
			setTimeout( function () {
				button.textContent = original;
			}, 1600 );
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		initWishlistButtons();
		initWishlistPage();
		initQuickView();
		initShopFilterDrawer();
		initAddedToCartFeedback();
	} );
} )();

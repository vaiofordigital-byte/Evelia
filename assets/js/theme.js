/**
 * Evelia front-end behaviour: sticky header, mobile menu, announcement
 * bar dismissal, scroll-reveal animation, and before/after slider.
 *
 * Vanilla JS, no dependencies, deferred - keeps the front end fast even
 * on low-powered mobile devices.
 */
( function () {
	'use strict';

	document.documentElement.classList.remove( 'no-js' );

	/** Sticky header shadow-on-scroll. */
	function initHeaderScrollState() {
		var header = document.querySelector( '[data-evelia-header]' );
		if ( ! header ) {
			return;
		}

		var toggle = function () {
			if ( window.scrollY > 8 ) {
				header.classList.add( 'is-scrolled' );
			} else {
				header.classList.remove( 'is-scrolled' );
			}
		};

		toggle();
		window.addEventListener( 'scroll', toggle, { passive: true } );
	}

	/** Announcement bar dismiss (persists for the session). */
	function initAnnouncementBar() {
		var bar = document.querySelector( '[data-evelia-announcement]' );
		if ( ! bar ) {
			return;
		}

		if ( sessionStorage.getItem( 'evelia_announcement_dismissed' ) === '1' ) {
			bar.style.display = 'none';
			return;
		}

		var closeBtn = bar.querySelector( '.evelia-announcement-bar__close' );
		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', function () {
				bar.style.display = 'none';
				sessionStorage.setItem( 'evelia_announcement_dismissed', '1' );
			} );
		}
	}

	/** Header search flyout. */
	function initSearchFlyout() {
		var toggle = document.querySelector( '.evelia-search-toggle' );
		var flyout = document.querySelector( '[data-evelia-search-flyout]' );

		if ( ! toggle || ! flyout ) {
			return;
		}

		var closeBtn = flyout.querySelector( '.evelia-search-flyout__close' );

		function open() {
			flyout.classList.add( 'is-open' );
			flyout.setAttribute( 'aria-hidden', 'false' );
			toggle.setAttribute( 'aria-expanded', 'true' );
			var field = flyout.querySelector( '.search-field' );
			if ( field ) {
				field.focus();
			}
		}

		function close() {
			flyout.classList.remove( 'is-open' );
			flyout.setAttribute( 'aria-hidden', 'true' );
			toggle.setAttribute( 'aria-expanded', 'false' );
		}

		toggle.addEventListener( 'click', function () {
			if ( flyout.classList.contains( 'is-open' ) ) {
				close();
			} else {
				open();
			}
		} );

		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', close );
		}

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				close();
			}
		} );
	}

	/** Mobile off-canvas menu. */
	function initMobileMenu() {
		var toggle = document.querySelector( '.evelia-mobile-toggle' );
		var menu = document.querySelector( '[data-evelia-mobile-menu]' );
		var backdrop = document.querySelector( '[data-evelia-mobile-backdrop]' );
		var closeBtn = document.querySelector( '.evelia-mobile-menu__close' );

		if ( ! toggle || ! menu ) {
			return;
		}

		function open() {
			menu.classList.add( 'is-open' );
			if ( backdrop ) {
				backdrop.classList.add( 'is-open' );
			}
			menu.setAttribute( 'aria-hidden', 'false' );
			toggle.setAttribute( 'aria-expanded', 'true' );
			document.body.style.overflow = 'hidden';
		}

		function close() {
			menu.classList.remove( 'is-open' );
			if ( backdrop ) {
				backdrop.classList.remove( 'is-open' );
			}
			menu.setAttribute( 'aria-hidden', 'true' );
			toggle.setAttribute( 'aria-expanded', 'false' );
			document.body.style.overflow = '';
		}

		toggle.addEventListener( 'click', open );
		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', close );
		}
		if ( backdrop ) {
			backdrop.addEventListener( 'click', close );
		}

		menu.querySelectorAll( '.menu-item-has-children > a' ).forEach( function ( link ) {
			link.addEventListener( 'click', function ( e ) {
				var parent = link.parentElement;
				if ( parent.querySelector( '.sub-menu' ) ) {
					e.preventDefault();
					parent.classList.toggle( 'is-expanded' );
				}
			} );
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) {
				close();
			}
		} );
	}

	/** Scroll-reveal animation for elements with [data-evelia-animate]. */
	function initScrollReveal() {
		var targets = document.querySelectorAll( '[data-evelia-animate]' );

		if ( ! targets.length ) {
			return;
		}

		if ( ! ( 'IntersectionObserver' in window ) ) {
			targets.forEach( function ( el ) {
				el.classList.add( 'is-visible' );
			} );
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( entry.isIntersecting ) {
						entry.target.classList.add( 'is-visible' );
						observer.unobserve( entry.target );
					}
				} );
			},
			{ threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
		);

		targets.forEach( function ( el ) {
			observer.observe( el );
		} );
	}

	/** Interactive before/after comparison slider. */
	function initBeforeAfter() {
		document.querySelectorAll( '[data-evelia-before-after]' ).forEach( function ( widget ) {
			var range = widget.querySelector( '.evelia-before-after__slider' );
			if ( ! range ) {
				return;
			}

			var update = function () {
				widget.style.setProperty( '--evelia-reveal', range.value + '%' );
			};

			range.addEventListener( 'input', update );
			update();
		} );
	}

	/** Newsletter signup (footer + homepage section), AJAX submit. */
	function initNewsletterForms() {
		document.querySelectorAll( '[data-evelia-newsletter-form]' ).forEach( function ( form ) {
			form.addEventListener( 'submit', function ( e ) {
				e.preventDefault();

				if ( typeof window.eveliaWC === 'undefined' ) {
					return;
				}

				var emailInput = form.querySelector( 'input[type="email"]' );
				var message = form.querySelector( '[data-evelia-newsletter-message]' );
				var button = form.querySelector( 'button[type="submit"]' );

				if ( ! emailInput || ! emailInput.value ) {
					return;
				}

				if ( button ) {
					button.disabled = true;
				}

				var body = new URLSearchParams();
				body.set( 'action', 'evelia_newsletter_signup' );
				body.set( 'nonce', window.eveliaWC.nonce );
				body.set( 'email', emailInput.value );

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
						if ( message ) {
							message.textContent = json && json.data && json.data.message ? json.data.message : '';
						}
						if ( json && json.success ) {
							form.reset();
						}
					} )
					.catch( function () {
						if ( message ) {
							message.textContent = '';
						}
					} )
					.finally( function () {
						if ( button ) {
							button.disabled = false;
						}
					} );
			} );
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		initHeaderScrollState();
		initAnnouncementBar();
		initSearchFlyout();
		initMobileMenu();
		initScrollReveal();
		initBeforeAfter();
		initNewsletterForms();
	} );
} )();

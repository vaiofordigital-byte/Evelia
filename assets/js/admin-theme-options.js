/**
 * Evelia Theme Options admin screen behaviour.
 *
 * Deliberately simple: tabs are just CSS display toggles (all panels
 * are already rendered server-side), the drag-reorder widget is the
 * only jQuery UI feature initialized, and conditional fields are a
 * handful of `data-show-if-*` lookups. This is what keeps a settings
 * screen with hundreds of fields instant - see class-evelia-theme-
 * options.php for the full rationale.
 */
( function ( $ ) {
	'use strict';

	/** Tab switching. */
	function initTabs() {
		var tabs = document.querySelectorAll( '.evelia-options-tab' );
		var panels = document.querySelectorAll( '.evelia-options-panel' );
		var activeInput = document.querySelector( '.evelia-active-tab-input' );

		if ( ! tabs.length ) {
			return;
		}

		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function () {
				var target = tab.getAttribute( 'data-tab' );

				tabs.forEach( function ( t ) {
					t.classList.toggle( 'is-active', t === tab );
				} );

				panels.forEach( function ( panel ) {
					panel.classList.toggle( 'is-active', panel.getAttribute( 'data-tab-panel' ) === target );
				} );

				if ( activeInput ) {
					activeInput.value = target;
				}

				if ( window.history && window.history.replaceState ) {
					var url = new URL( window.location.href );
					url.searchParams.set( 'tab', target );
					window.history.replaceState( null, '', url );
				}
			} );
		} );
	}

	/** WP native color picker on every `.evelia-color-field`. */
	function initColorPickers() {
		if ( $.fn.wpColorPicker ) {
			$( '.evelia-color-field' ).wpColorPicker();
		}
	}

	/** Single-image picker fields (`.evelia-image-field`). */
	function initImageFields() {
		$( document ).on( 'click', '.evelia-image-field__select', function ( e ) {
			e.preventDefault();

			var $wrap = $( this ).closest( '.evelia-image-field' );
			var $input = $wrap.find( '.evelia-image-field__input' );
			var $preview = $wrap.find( '.evelia-image-field__preview' );

			var frame = wp.media( {
				title: 'Select image',
				multiple: false,
				library: { type: 'image' },
			} );

			frame.on( 'select', function () {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				$input.val( attachment.id ).trigger( 'change' );
				var url = ( attachment.sizes && attachment.sizes.thumbnail ) ? attachment.sizes.thumbnail.url : attachment.url;
				$preview.css( 'background-image', 'url(' + url + ')' );
			} );

			frame.open();
		} );

		$( document ).on( 'click', '.evelia-image-field__remove', function ( e ) {
			e.preventDefault();
			var $wrap = $( this ).closest( '.evelia-image-field' );
			$wrap.find( '.evelia-image-field__input' ).val( '' ).trigger( 'change' );
			$wrap.find( '.evelia-image-field__preview' ).css( 'background-image', 'none' );
		} );
	}

	/** Multi-image gallery fields (`.evelia-gallery-field`, used by Instagram Strip). */
	function initGalleryFields() {
		$( document ).on( 'click', '.evelia-gallery-field__select', function ( e ) {
			e.preventDefault();

			var $wrap = $( this ).closest( '.evelia-gallery-field' );
			var $input = $wrap.find( '.evelia-gallery-field__input' );
			var $items = $wrap.find( '.evelia-gallery-field__items' );

			var frame = wp.media( {
				title: 'Select images',
				multiple: true,
				library: { type: 'image' },
			} );

			frame.on( 'select', function () {
				var selection = frame.state().get( 'selection' );
				var existing = ( $input.val() || '' ).split( ',' ).filter( Boolean );

				selection.each( function ( attachment ) {
					var data = attachment.toJSON();
					if ( existing.indexOf( String( data.id ) ) !== -1 ) {
						return;
					}
					existing.push( String( data.id ) );
					var thumb = ( data.sizes && data.sizes.thumbnail ) ? data.sizes.thumbnail.url : data.url;
					$items.append(
						'<span class="evelia-gallery-field__item" data-id="' + data.id + '"><img src="' + thumb + '" alt=""><button type="button" class="evelia-gallery-field__remove-item" aria-label="Remove image">&times;</button></span>'
					);
				} );

				$input.val( existing.join( ',' ) ).trigger( 'change' );
			} );

			frame.open();
		} );

		$( document ).on( 'click', '.evelia-gallery-field__remove-item', function () {
			var $item = $( this ).closest( '.evelia-gallery-field__item' );
			var $wrap = $item.closest( '.evelia-gallery-field' );
			var $input = $wrap.find( '.evelia-gallery-field__input' );
			var id = String( $item.data( 'id' ) );

			var remaining = ( $input.val() || '' ).split( ',' ).filter( function ( value ) {
				return value && value !== id;
			} );

			$input.val( remaining.join( ',' ) ).trigger( 'change' );
			$item.remove();
		} );
	}

	/** Conditional field visibility via `data-show-if-key` / `data-show-if-value`. */
	function initConditionalFields() {
		var rows = document.querySelectorAll( '[data-show-if-key]' );

		if ( ! rows.length ) {
			return;
		}

		function fieldSelectorFor( key ) {
			// key looks like "saudi_business.position" -> input name "evelia_options[saudi_business][position]".
			var parts = key.split( '.' );
			var name = 'evelia_options';
			parts.forEach( function ( part ) {
				name += '[' + part + ']';
			} );
			return '[name="' + name + '"]';
		}

		function evaluate() {
			rows.forEach( function ( row ) {
				var key = row.getAttribute( 'data-show-if-key' );
				var expected = row.getAttribute( 'data-show-if-value' );
				var controller = document.querySelector( fieldSelectorFor( key ) );

				if ( ! controller ) {
					return;
				}

				var currentValue = controller.value;
				row.style.display = currentValue === expected ? '' : 'none';
			} );
		}

		document.addEventListener( 'change', evaluate );
		evaluate();
	}

	/** Homepage Sections: drag reorder + enable toggle + collapse. */
	function initHomepageSections() {
		var list = document.getElementById( 'evelia-sections-list' );

		if ( ! list ) {
			return;
		}

		var jsonInput = document.querySelector( '.evelia-sections-json' );

		function syncJson() {
			var sections = [];
			list.querySelectorAll( '.evelia-section-item' ).forEach( function ( item ) {
				sections.push( {
					id: item.getAttribute( 'data-section-id' ),
					enabled: item.querySelector( '.evelia-section-enabled-toggle' ).checked,
				} );
			} );

			if ( jsonInput ) {
				jsonInput.value = JSON.stringify( sections );
			}
		}

		if ( $.fn.sortable ) {
			$( list ).sortable( {
				handle: '.evelia-section-item__handle',
				update: syncJson,
			} );
		}

		list.querySelectorAll( '.evelia-section-enabled-toggle' ).forEach( function ( toggle ) {
			toggle.addEventListener( 'change', syncJson );
		} );

		list.querySelectorAll( '.evelia-section-item__title' ).forEach( function ( title ) {
			title.addEventListener( 'click', function () {
				title.closest( '.evelia-section-item' ).classList.toggle( 'is-expanded' );
			} );
		} );

		// Sync once on load and again right before submit, in case sortable's
		// update event was missed (e.g. a toggle changed without reordering).
		syncJson();
		var form = list.closest( 'form' );
		if ( form ) {
			form.addEventListener( 'submit', syncJson );
		}
	}

	/** Warn before leaving the page with unsaved changes. */
	function initUnsavedChangesGuard() {
		var form = document.querySelector( '.evelia-options-form' );

		if ( ! form ) {
			return;
		}

		var dirty = false;

		form.addEventListener( 'change', function () {
			dirty = true;
		} );

		form.addEventListener( 'submit', function () {
			dirty = false;
		} );

		window.addEventListener( 'beforeunload', function ( e ) {
			if ( dirty ) {
				e.preventDefault();
				e.returnValue = '';
			}
		} );
	}

	$( function () {
		initTabs();
		initColorPickers();
		initImageFields();
		initGalleryFields();
		initConditionalFields();
		initHomepageSections();
		initUnsavedChangesGuard();
	} );
} )( window.jQuery );

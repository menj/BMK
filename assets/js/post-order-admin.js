/**
 * Bismika Allahuma: post-order-admin.js
 *
 * Posts, Order in subjects (inc/post-order/screen.php): drag to reorder
 * (WordPress's own jQuery UI sortable), arrow buttons for keyboards, ticked
 * articles moved together, quick sorts, and a warning before leaving with
 * an unsaved order.
 *
 * @package Bismika_Allahuma
 * @since   3.0.345
 */
( function ( $ ) {
	'use strict';

	var t = window.bismikaOrder || {};
	document.documentElement.classList.add( 'js' );

	/* The subject picker opens the chosen subject at once. */
	$( '[data-autosubmit]' ).on( 'change', function () {
		if ( this.value ) {
			this.form.submit();
		}
	} );

	/* Clearing every order asks first. */
	$( '[data-confirm-clear]' ).on( 'submit', function ( e ) {
		if ( ! window.confirm( t.clear || 'Clear every order?' ) ) {
			e.preventDefault();
		}
	} );

	var $form = $( 'form.bismika-order' );
	if ( ! $form.length ) {
		return;
	}
	var $list  = $form.find( '[data-list]' );
	var $input = $form.find( '[data-order]' );
	var $state = $form.find( '[data-state]' );
	var dirty  = false;
	var last   = null;

	function items() {
		return $list.children( '.bismika-order__item' );
	}

	function refresh() {
		var $all = items();
		$all.each( function ( i ) {
			$( this ).find( '[data-num]' ).text( i + 1 );
			$( this ).find( '[data-step="-1"]' ).prop( 'disabled', 0 === i );
			$( this ).find( '[data-step="1"]' ).prop( 'disabled', i === $all.length - 1 );
		} );
		$input.val( $all.map( function () {
			return $( this ).data( 'id' );
		} ).get().join( ',' ) );
		var picked = $all.filter( '.is-picked' ).length;
		$form.find( '[data-move]' ).prop( 'disabled', 0 === picked );
	}

	function changed() {
		dirty = true;
		$state.text( t.unsaved || 'Unsaved changes' ).addClass( 'is-dirty' );
		refresh();
	}

	function flash( $el ) {
		$el.addClass( 'is-flash' );
		window.setTimeout( function () {
			$el.removeClass( 'is-flash' );
		}, 600 );
	}

	$list.sortable( {
		items: '> .bismika-order__item',
		handle: '.bismika-order__handle',
		placeholder: 'bismika-order__placeholder',
		axis: 'y',
		tolerance: 'pointer',
		forcePlaceholderSize: true,
		/* Ticked articles travel with the one being dragged. */
		start: function ( e, ui ) {
			var $others = ui.item.hasClass( 'is-picked' ) ? items().filter( '.is-picked' ).not( ui.item ) : $();
			ui.item.data( 'group', $others );
			$others.hide();
		},
		stop: function ( e, ui ) {
			var $others = ui.item.data( 'group' ) || $();
			if ( $others.length ) {
				var $before = $(), $after = $();
				var seen = false;
				items().filter( '.is-picked' ).each( function () {
					if ( this === ui.item[ 0 ] ) {
						seen = true;
					} else if ( seen ) {
						$after = $after.add( this );
					} else {
						$before = $before.add( this );
					}
				} );
				ui.item.before( $before.show() ).after( $after.show() );
			}
			flash( ui.item );
			changed();
		}
	} );

	/* Arrows: one step up or down, focus kept on the moved article. */
	$list.on( 'click', '[data-step]', function () {
		var $item = $( this ).closest( '.bismika-order__item' );
		var step  = parseInt( $( this ).data( 'step' ), 10 );
		if ( step < 0 && $item.prev().length ) {
			$item.insertBefore( $item.prev() );
		} else if ( step > 0 && $item.next().length ) {
			$item.insertAfter( $item.next() );
		} else {
			return;
		}
		changed();
		flash( $item );
		var $same = $item.find( '[data-step="' + step + '"]' );
		( $same.prop( 'disabled' ) ? $item.find( '[data-step]' ).not( ':disabled' ) : $same ).first().trigger( 'focus' );
		$state.text( ( t.moved || 'Moved to position %d.' ).replace( '%d', items().index( $item ) + 1 ) ).addClass( 'is-dirty' );
	} );

	/* Ticks, with shift-click for a run. */
	$list.on( 'click', '[data-pick]', function ( e ) {
		var $all  = items();
		var $item = $( this ).closest( '.bismika-order__item' );
		var on    = this.checked;
		if ( e.shiftKey && last ) {
			var a = $all.index( last ), b = $all.index( $item );
			$all.slice( Math.min( a, b ), Math.max( a, b ) + 1 ).each( function () {
				$( this ).toggleClass( 'is-picked', on ).find( '[data-pick]' ).prop( 'checked', on );
			} );
		}
		$item.toggleClass( 'is-picked', on );
		last = $item;
		refresh();
	} );

	/* Ticked articles to the top or the bottom, keeping their own order. */
	$form.on( 'click', '[data-move]', function () {
		var $picked = items().filter( '.is-picked' );
		if ( ! $picked.length ) {
			return;
		}
		if ( 'top' === $( this ).data( 'move' ) ) {
			$list.prepend( $picked );
		} else {
			$list.append( $picked );
		}
		$picked.removeClass( 'is-picked' ).find( '[data-pick]' ).prop( 'checked', false );
		flash( $picked );
		changed();
	} );

	/* Quick sorts: newest first, or by title. */
	$form.on( 'click', '[data-sort]', function () {
		var by  = $( this ).data( 'sort' );
		var arr = items().get();
		arr.sort( function ( a, b ) {
			if ( 'title' === by ) {
				return String( $( a ).data( 'title' ) ).localeCompare( String( $( b ).data( 'title' ) ) );
			}
			return ( parseInt( $( b ).data( 'date' ), 10 ) || 0 ) - ( parseInt( $( a ).data( 'date' ), 10 ) || 0 );
		} );
		$list.append( arr );
		changed();
	} );

	$form.on( 'submit', function () {
		dirty = false;
	} );
	$( window ).on( 'beforeunload', function ( e ) {
		if ( dirty ) {
			e.preventDefault();
			e.returnValue = t.leave || '';
			return t.leave || '';
		}
	} );

	refresh();
}( jQuery ) );

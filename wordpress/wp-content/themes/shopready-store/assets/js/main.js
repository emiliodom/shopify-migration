/**
 * Main JavaScript – ShopReady Store Theme
 *
 * Handles:
 *  - Mobile navigation toggle
 *  - Sticky header behaviour
 *  - Search overlay toggle
 *  - Product quantity buttons
 *  - Simple add-to-cart AJAX feedback
 *  - Back-to-top button
 */

( function ( $ ) {
    'use strict';

    /* ============================================================
       Mobile menu toggle
       ============================================================ */
    $( '.mobile-menu-toggle' ).on( 'click', function () {
        $( '.site-nav' ).toggleClass( 'is-open' );
        $( this ).attr( 'aria-expanded', function ( i, attr ) {
            return attr === 'true' ? 'false' : 'true';
        } );
    } );

    /* ============================================================
       Close menu when clicking outside
       ============================================================ */
    $( document ).on( 'click', function ( e ) {
        if ( ! $( e.target ).closest( '.site-nav, .mobile-menu-toggle' ).length ) {
            $( '.site-nav' ).removeClass( 'is-open' );
        }
    } );

    /* ============================================================
       Sticky header shadow on scroll
       ============================================================ */
    $( window ).on( 'scroll', function () {
        if ( $( this ).scrollTop() > 50 ) {
            $( '.site-header' ).addClass( 'scrolled' );
        } else {
            $( '.site-header' ).removeClass( 'scrolled' );
        }
    } );

    /* ============================================================
       Search overlay toggle
       ============================================================ */
    $( '.header-search-toggle' ).on( 'click', function () {
        var $overlay = $( '.search-overlay' );
        if ( $overlay.length ) {
            $overlay.toggleClass( 'is-visible' );
            $overlay.find( 'input[type="search"]' ).trigger( 'focus' );
        }
    } );

    /* ============================================================
       Product quantity +/- buttons
       ============================================================ */
    $( document ).on( 'click', '.qty-btn-minus, .qty-btn-plus', function () {
        var $btn   = $( this );
        var $input = $btn.closest( '.quantity-input' ).find( 'input[type="number"]' );
        var val    = parseInt( $input.val(), 10 ) || 1;
        var min    = parseInt( $input.attr( 'min' ), 10 ) || 1;
        var max    = parseInt( $input.attr( 'max' ), 10 ) || 9999;

        if ( $btn.hasClass( 'qty-btn-plus' ) ) {
            $input.val( Math.min( val + 1, max ) ).trigger( 'change' );
        } else {
            $input.val( Math.max( val - 1, min ) ).trigger( 'change' );
        }
    } );

    /* ============================================================
       Add-to-cart AJAX feedback (WooCommerce fires this event)
       ============================================================ */
    $( document ).on( 'added_to_cart', function ( event, fragments, cart_hash, $button ) {
        // Update the cart count badge from fragments
        if ( fragments && fragments[ 'span.cart-count' ] ) {
            $( 'span.cart-count' ).replaceWith( fragments[ 'span.cart-count' ] );
        }
        // Briefly highlight button
        if ( $button ) {
            $button.addClass( 'added' ).text( 'Added ✓' );
            setTimeout( function () {
                $button.removeClass( 'added' ).text( 'Add to Cart' );
            }, 2000 );
        }
    } );

    /* ============================================================
       Back-to-top button
       ============================================================ */
    var $backToTop = $( '<button>', {
        'class'     : 'back-to-top',
        'aria-label': 'Back to top',
        html        : '&#8679;',
    } ).appendTo( 'body' );

    $( window ).on( 'scroll', function () {
        $backToTop.toggleClass( 'visible', $( this ).scrollTop() > 400 );
    } );

    $backToTop.on( 'click', function () {
        $( 'html, body' ).animate( { scrollTop: 0 }, 400 );
    } );

    /* ============================================================
       Product image gallery – thumbnail swap (single product)
       ============================================================ */
    $( document ).on( 'click', '.product-thumbnail-nav img', function () {
        var $thumb = $( this );
        $( '.product-single__gallery .main-image img' ).attr( {
            src   : $thumb.data( 'full' ) || $thumb.attr( 'src' ),
            alt   : $thumb.attr( 'alt' ),
        } );
        $( '.product-thumbnail-nav img' ).removeClass( 'active' );
        $thumb.addClass( 'active' );
    } );

    /* ============================================================
       Newsletter form – basic client-side feedback
       ============================================================ */
    $( '.newsletter-form' ).on( 'submit', function ( e ) {
        e.preventDefault();
        var $form  = $( this );
        var email  = $form.find( 'input[name="email"]' ).val().trim();
        var re     = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        $form.find( '.newsletter-notice' ).remove();

        if ( re.test( email ) ) {
            $form.append(
                '<p class="newsletter-notice notice notice-success">' +
                'Thanks for subscribing! 🎉</p>'
            );
            $form.find( 'input[name="email"]' ).val( '' );
        } else {
            $form.append(
                '<p class="newsletter-notice notice notice-error">' +
                'Please enter a valid email address.</p>'
            );
        }
    } );

} )( jQuery );

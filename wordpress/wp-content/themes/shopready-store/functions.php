<?php
/**
 * ShopReady Store – Theme Functions
 *
 * Sets up theme features, enqueues styles/scripts,
 * registers widget areas, and adds WooCommerce support.
 *
 * @package ShopReady_Store
 */

defined( 'ABSPATH' ) || exit;

// ============================================================
// Theme Setup
// ============================================================
function shopready_setup() {
    // Allow translations
    load_theme_textdomain( 'shopready-store', get_template_directory() . '/languages' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Post thumbnails (featured images)
    add_theme_support( 'post-thumbnails' );
    add_image_size( 'product-thumbnail', 600, 450, true );
    add_image_size( 'product-single',    900, 675, true );
    add_image_size( 'blog-card',         800, 450, true );

    // HTML5 markup
    add_theme_support( 'html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script',
    ] );

    // WooCommerce
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Feed links
    add_theme_support( 'automatic-feed-links' );

    // Selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );

    // Navigation menus
    register_nav_menus( [
        'primary'  => __( 'Primary Navigation', 'shopready-store' ),
        'footer'   => __( 'Footer Navigation',  'shopready-store' ),
        'mobile'   => __( 'Mobile Navigation',  'shopready-store' ),
    ] );
}
add_action( 'after_setup_theme', 'shopready_setup' );

// ============================================================
// Enqueue Styles & Scripts
// ============================================================
function shopready_scripts() {
    $version = wp_get_theme()->get( 'Version' );

    // Main stylesheet
    wp_enqueue_style(
        'shopready-style',
        get_stylesheet_uri(),
        [],
        $version
    );

    // Google Fonts
    wp_enqueue_style(
        'shopready-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap',
        [],
        null
    );

    // Main JS (defer)
    wp_enqueue_script(
        'shopready-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [ 'jquery' ],
        $version,
        true
    );

    // Pass AJAX url to JS
    wp_localize_script( 'shopready-main', 'shopready', [
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'shopready_nonce' ),
    ] );

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'shopready_scripts' );

// ============================================================
// Widget Areas (Sidebars)
// ============================================================
function shopready_widgets() {
    $defaults = [
        'before_widget' => '<div id="%1$s" class="sidebar-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ];

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Shop Sidebar', 'shopready-store' ),
        'id'   => 'shop-sidebar',
        'description' => __( 'Widgets for the shop/category pages.', 'shopready-store' ),
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Blog Sidebar', 'shopready-store' ),
        'id'   => 'blog-sidebar',
        'description' => __( 'Widgets for the blog pages.', 'shopready-store' ),
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 1', 'shopready-store' ),
        'id'   => 'footer-1',
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 2', 'shopready-store' ),
        'id'   => 'footer-2',
    ] ) );

    register_sidebar( array_merge( $defaults, [
        'name' => __( 'Footer Column 3', 'shopready-store' ),
        'id'   => 'footer-3',
    ] ) );
}
add_action( 'widgets_init', 'shopready_widgets' );

// ============================================================
// Custom Post Types – Testimonials
// ============================================================
function shopready_register_cpts() {
    register_post_type( 'testimonial', [
        'labels' => [
            'name'          => __( 'Testimonials', 'shopready-store' ),
            'singular_name' => __( 'Testimonial',  'shopready-store' ),
        ],
        'public'       => true,
        'menu_icon'    => 'dashicons-format-quote',
        'supports'     => [ 'title', 'editor', 'thumbnail' ],
        'show_in_rest' => true,
    ] );
}
add_action( 'init', 'shopready_register_cpts' );

// ============================================================
// WooCommerce – Remove default wrappers (theme handles layout)
// ============================================================
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper',     10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );

function shopready_woocommerce_wrapper_before() {
    echo '<main class="site-content container"><div class="woocommerce-content">';
}
function shopready_woocommerce_wrapper_after() {
    echo '</div></main>';
}
add_action( 'woocommerce_before_main_content', 'shopready_woocommerce_wrapper_before', 10 );
add_action( 'woocommerce_after_main_content',  'shopready_woocommerce_wrapper_after',  10 );

// ============================================================
// WooCommerce – Products per page
// ============================================================
function shopready_products_per_page() { return 12; }
add_filter( 'loop_shop_per_page', 'shopready_products_per_page', 20 );

// ============================================================
// WooCommerce – Number of related products
// ============================================================
function shopready_related_products_args( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'shopready_related_products_args' );

// ============================================================
// Breadcrumbs helper
// ============================================================
function shopready_breadcrumbs() {
    if ( is_front_page() ) { return; }

    $items = [ sprintf( '<a href="%s">%s</a>', home_url(), __( 'Home', 'shopready-store' ) ) ];

    if ( is_singular( 'product' ) ) {
        $terms = wc_get_product_terms( get_the_ID(), 'product_cat', [ 'orderby' => 'parent' ] );
        if ( $terms ) {
            $items[] = sprintf( '<a href="%s">%s</a>', get_term_link( $terms[0] ), $terms[0]->name );
        }
        $items[] = get_the_title();
    } elseif ( is_singular() ) {
        $items[] = get_the_title();
    } elseif ( is_tax() || is_category() || is_tag() ) {
        $items[] = single_term_title( '', false );
    }

    echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'shopready-store' ) . '">';
    echo implode( ' <span aria-hidden="true">/</span> ', $items );
    echo '</nav>';
}

// ============================================================
// Excerpt length
// ============================================================
function shopready_excerpt_length() { return 25; }
add_filter( 'excerpt_length', 'shopready_excerpt_length' );

function shopready_excerpt_more() { return '&hellip;'; }
add_filter( 'excerpt_more', 'shopready_excerpt_more' );

// ============================================================
// Custom logo support
// ============================================================
add_theme_support( 'custom-logo', [
    'height'      => 60,
    'width'       => 200,
    'flex-height' => true,
    'flex-width'  => true,
] );

// ============================================================
// Security: remove WordPress version from head
// ============================================================
remove_action( 'wp_head', 'wp_generator' );

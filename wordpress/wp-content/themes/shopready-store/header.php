<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'site-wrapper' ); ?>>
<?php wp_body_open(); ?>

<header class="site-header" role="banner">
    <div class="container">
        <div class="header-inner">

            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <?php bloginfo( 'name' ); ?>
                <?php endif; ?>
            </a>

            <!-- Primary Navigation -->
            <nav class="site-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'shopready-store' ); ?>">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'menu_class'     => '',
                    'container'      => false,
                    'fallback_cb'    => function() {
                        echo '<ul>
                            <li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'shopready-store' ) . '</a></li>
                            <li><a href="' . esc_url( home_url( '/shop' ) ) . '">' . esc_html__( 'Shop', 'shopready-store' ) . '</a></li>
                            <li><a href="' . esc_url( home_url( '/blog' ) ) . '">' . esc_html__( 'Blog', 'shopready-store' ) . '</a></li>
                            <li><a href="' . esc_url( home_url( '/about' ) ) . '">' . esc_html__( 'About', 'shopready-store' ) . '</a></li>
                            <li><a href="' . esc_url( home_url( '/contact' ) ) . '">' . esc_html__( 'Contact', 'shopready-store' ) . '</a></li>
                        </ul>';
                    },
                ] );
                ?>
            </nav>

            <!-- Header Actions (search + cart) -->
            <div class="header-actions">
                <button class="header-search-toggle" aria-label="<?php esc_attr_e( 'Toggle search', 'shopready-store' ); ?>">
                    &#128269;
                </button>
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cart-icon" aria-label="<?php esc_attr_e( 'View cart', 'shopready-store' ); ?>">
                    &#128722;
                    <span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
                </a>
                <?php endif; ?>
                <button class="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'shopready-store' ); ?>">
                    &#9776;
                </button>
            </div>

        </div><!-- .header-inner -->
    </div><!-- .container -->
</header><!-- .site-header -->


    <?php if ( function_exists( 'dynamic_sidebar' ) ) : ?>
    <footer class="site-footer" role="contentinfo">
        <div class="container">

            <div class="footer-grid">

                <!-- Column 1: About the store -->
                <div class="footer-col">
                    <h4><?php bloginfo( 'name' ); ?></h4>
                    <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-1' ); ?>
                    <?php else : ?>
                        <p><?php esc_html_e( 'Your trusted online store. Quality products delivered to your door.', 'shopready-store' ); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Column 2: Quick links -->
                <div class="footer-col">
                    <h4><?php esc_html_e( 'Quick Links', 'shopready-store' ); ?></h4>
                    <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-2' ); ?>
                    <?php else : ?>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>"><?php esc_html_e( 'Shop', 'shopready-store' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Us', 'shopready-store' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'shopready-store' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'shopready-store' ); ?></a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Column 3: Policies -->
                <div class="footer-col">
                    <h4><?php esc_html_e( 'Policies', 'shopready-store' ); ?></h4>
                    <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                        <?php dynamic_sidebar( 'footer-3' ); ?>
                    <?php else : ?>
                        <ul>
                            <li><a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'shopready-store' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/returns' ) ); ?>"><?php esc_html_e( 'Returns & Refunds', 'shopready-store' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/shipping' ) ); ?>"><?php esc_html_e( 'Shipping Info', 'shopready-store' ); ?></a></li>
                            <li><a href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'shopready-store' ); ?></a></li>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Column 4: Newsletter -->
                <div class="footer-col">
                    <h4><?php esc_html_e( 'Stay Updated', 'shopready-store' ); ?></h4>
                    <p><?php esc_html_e( 'Subscribe for deals and new arrivals.', 'shopready-store' ); ?></p>
                    <form class="newsletter-form" method="post" action="#">
                        <?php wp_nonce_field( 'newsletter_signup', 'newsletter_nonce' ); ?>
                        <input type="email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'shopready-store' ); ?>" required>
                        <button type="submit" class="btn btn-primary" style="margin-top:0.5rem;width:100%;">
                            <?php esc_html_e( 'Subscribe', 'shopready-store' ); ?>
                        </button>
                    </form>
                </div>

            </div><!-- .footer-grid -->

            <div class="footer-bottom">
                <p>
                    &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
                    <?php esc_html_e( 'All rights reserved.', 'shopready-store' ); ?>
                    <?php
                    wp_nav_menu( [
                        'theme_location' => 'footer',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ] );
                    ?>
                </p>
            </div>

        </div><!-- .container -->
    </footer><!-- .site-footer -->
    <?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>

<?php
/**
 * Front Page Template
 *
 * Displays the homepage: hero banner, featured products,
 * category highlights, and testimonials.
 *
 * @package ShopReady_Store
 */

get_header();
?>

<!-- ============================================================
     Hero Banner
     ============================================================ -->
<section class="hero" aria-label="<?php esc_attr_e( 'Store hero banner', 'shopready-store' ); ?>">
    <div class="container">
        <h1><?php esc_html_e( 'Discover Amazing Products', 'shopready-store' ); ?></h1>
        <p><?php esc_html_e( 'Shop the latest collection — free shipping on orders over $50.', 'shopready-store' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-primary">
            <?php esc_html_e( 'Shop Now', 'shopready-store' ); ?>
        </a>
    </div>
</section>

<!-- ============================================================
     Featured Products
     ============================================================ -->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<section class="products-section">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Featured Products', 'shopready-store' ); ?></h2>

        <?php
        $featured = new WP_Query( [
            'post_type'      => 'product',
            'posts_per_page' => 8,
            'tax_query'      => [ [ 'taxonomy' => 'product_visibility', 'field' => 'name', 'terms' => 'featured' ] ],
        ] );
        ?>

        <?php if ( $featured->have_posts() ) : ?>
        <div class="products-grid">
            <?php while ( $featured->have_posts() ) : $featured->the_post(); ?>
                <?php
                $product = wc_get_product( get_the_ID() );
                ?>
                <article class="product-card">
                    <a href="<?php the_permalink(); ?>" class="product-card__image">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'product-thumbnail', [ 'alt' => get_the_title() ] ); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url( wc_placeholder_img_src( 'product-thumbnail' ) ); ?>" alt="<?php esc_attr_e( 'Product placeholder', 'shopready-store' ); ?>">
                        <?php endif; ?>
                    </a>
                    <div class="product-card__body">
                        <p class="product-card__category">
                            <?php echo esc_html( implode( ', ', wp_list_pluck( get_the_terms( get_the_ID(), 'product_cat' ) ?: [], 'name' ) ) ); ?>
                        </p>
                        <h3 class="product-card__name"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
                        <?php woocommerce_template_loop_add_to_cart(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
            <p><?php esc_html_e( 'No featured products found. Add the "Featured" tag to products in WooCommerce.', 'shopready-store' ); ?></p>
        <?php endif; ?>

        <p style="text-align:center;margin-top:2rem;">
            <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn btn-outline">
                <?php esc_html_e( 'View All Products', 'shopready-store' ); ?>
            </a>
        </p>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     Category Banners
     ============================================================ -->
<?php if ( class_exists( 'WooCommerce' ) ) : ?>
<section class="categories-section" style="padding:3rem 0;background:var(--color-bg-light);">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'Shop by Category', 'shopready-store' ); ?></h2>
        <?php
        $cats = get_terms( [
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'number'     => 6,
            'exclude'    => [ get_option( 'default_product_cat' ) ],
        ] );
        ?>
        <?php if ( ! is_wp_error( $cats ) && $cats ) : ?>
        <div class="products-grid">
            <?php foreach ( $cats as $cat ) : ?>
                <?php $thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true ); ?>
                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="product-card" style="text-decoration:none;">
                    <div class="product-card__image">
                        <?php if ( $thumbnail_id ) : ?>
                            <?php echo wp_get_attachment_image( $thumbnail_id, 'product-thumbnail', false, [ 'alt' => esc_attr( $cat->name ) ] ); ?>
                        <?php else : ?>
                            <img src="<?php echo esc_url( wc_placeholder_img_src() ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="product-card__body">
                        <h3 class="product-card__name"><?php echo esc_html( $cat->name ); ?></h3>
                        <p class="product-card__category">
                            <?php
                            printf(
                                /* translators: %d: number of products in category */
                                esc_html( _n( '%d product', '%d products', $cat->count, 'shopready-store' ) ),
                                esc_html( $cat->count )
                            );
                            ?>
                        </p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     Testimonials
     ============================================================ -->
<section class="testimonials-section" style="padding:3rem 0;">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'What Our Customers Say', 'shopready-store' ); ?></h2>
        <?php
        $testimonials = new WP_Query( [
            'post_type'      => 'testimonial',
            'posts_per_page' => 3,
        ] );
        ?>
        <?php if ( $testimonials->have_posts() ) : ?>
        <div class="products-grid">
            <?php while ( $testimonials->have_posts() ) : $testimonials->the_post(); ?>
                <div class="product-card" style="padding:1.5rem;">
                    <p style="font-style:italic;color:#555;margin-bottom:1rem;">&ldquo;<?php the_excerpt(); ?>&rdquo;</p>
                    <p style="font-weight:600;">&mdash; <?php the_title(); ?></p>
                </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
            <!-- Placeholder testimonials when CPT is empty -->
            <div class="products-grid">
                <?php
                $placeholders = [
                    [ 'Jane D.',    'Absolutely love the quality! Fast shipping and great packaging. Will order again.' ],
                    [ 'Mark S.',    'Found exactly what I was looking for at a great price. Excellent customer service.' ],
                    [ 'Priya M.',   'The product exceeded my expectations. Highly recommend this store to everyone.' ],
                ];
                foreach ( $placeholders as $t ) : ?>
                    <div class="product-card" style="padding:1.5rem;">
                        <p style="font-style:italic;color:#555;margin-bottom:1rem;">&ldquo;<?php echo esc_html( $t[1] ); ?>&rdquo;</p>
                        <p style="font-weight:600;">&mdash; <?php echo esc_html( $t[0] ); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================================
     Latest Blog Posts
     ============================================================ -->
<section class="blog-preview-section" style="padding:3rem 0;background:var(--color-bg-light);">
    <div class="container">
        <h2 class="section-title"><?php esc_html_e( 'From the Blog', 'shopready-store' ); ?></h2>
        <?php
        $posts = new WP_Query( [
            'post_type'      => 'post',
            'posts_per_page' => 3,
        ] );
        ?>
        <?php if ( $posts->have_posts() ) : ?>
        <div class="blog-grid">
            <?php while ( $posts->have_posts() ) : $posts->the_post(); ?>
                <article class="post-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-card__image">
                        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'blog-card' ); ?></a>
                    </div>
                    <?php endif; ?>
                    <div class="post-card__body">
                        <p class="post-card__meta">
                            <?php echo esc_html( get_the_date() ); ?> &bull;
                            <?php the_category( ', ' ); ?>
                        </p>
                        <h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p class="post-card__excerpt"><?php the_excerpt(); ?></p>
                    </div>
                </article>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
        <?php else : ?>
            <p style="text-align:center;"><?php esc_html_e( 'No blog posts yet.', 'shopready-store' ); ?></p>
        <?php endif; ?>
        <p style="text-align:center;margin-top:2rem;">
            <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>" class="btn btn-outline">
                <?php esc_html_e( 'Read All Posts', 'shopready-store' ); ?>
            </a>
        </p>
    </div>
</section>

<?php get_footer(); ?>

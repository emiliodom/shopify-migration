-- ============================================================
-- ShopReady Store – Sample WordPress/WooCommerce Data
-- ============================================================
-- Import this file after a fresh WordPress + WooCommerce install.
-- Replace the `wp_` prefix with your actual table prefix if needed.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;

-- ============================================================
-- WordPress Pages
-- ============================================================
INSERT INTO `wp_posts`
    (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`,
     `post_status`, `comment_status`, `ping_status`, `post_name`, `post_type`, `post_modified`, `post_modified_gmt`,
     `guid`, `menu_order`, `post_parent`, `comment_count`)
VALUES
-- Home page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '', 'Home', '', 'publish', 'closed', 'closed', 'home', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=2', 0, 0, 0),

-- Shop page (WooCommerce requires this)
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<!-- wp:woocommerce/product-new /-->', 'Shop', '', 'publish', 'closed', 'closed', 'shop', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=3', 0, 0, 0),

-- Cart page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<!-- wp:woocommerce/cart /-->', 'Cart', '', 'publish', 'closed', 'closed', 'cart', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=4', 0, 0, 0),

-- Checkout page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<!-- wp:woocommerce/checkout /-->', 'Checkout', '', 'publish', 'closed', 'closed', 'checkout', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=5', 0, 0, 0),

-- My Account page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<!-- wp:woocommerce/customer-account /-->', 'My Account', '', 'publish', 'closed', 'closed', 'my-account', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=6', 0, 0, 0),

-- About Us page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<h2>Our Story</h2>
<p>ShopReady Store was founded in 2020 with a simple mission: offer quality clothing and accessories at fair prices, shipped fast. We source directly from ethical manufacturers and pass the savings on to you.</p>
<h2>Our Values</h2>
<ul>
<li><strong>Quality First</strong> – Every product is tested before listing.</li>
<li><strong>Ethical Sourcing</strong> – We work only with certified factories.</li>
<li><strong>Customer Focus</strong> – 30-day returns, no questions asked.</li>
</ul>',
 'About Us', '', 'publish', 'open', 'open', 'about', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=7', 0, 0, 0),

-- Contact page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<h2>Get in Touch</h2>
<p>Have a question? We typically respond within 24 hours.</p>
<ul>
<li>📧 support@shopreadystore.example</li>
<li>📞 +1 (555) 123-4567 (Mon–Fri, 9am–6pm EST)</li>
<li>📍 123 Commerce Street, New York, NY 10001</li>
</ul>',
 'Contact', '', 'publish', 'open', 'open', 'contact', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=8', 0, 0, 0),

-- Privacy Policy page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<h2>Privacy Policy</h2>
<p>Last updated: January 1, 2024</p>
<p>We collect only the personal information necessary to fulfil your orders and provide customer support. We never sell your data to third parties. For full details, see our complete privacy policy document.</p>',
 'Privacy Policy', '', 'publish', 'closed', 'closed', 'privacy-policy', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=9', 0, 0, 0),

-- Returns & Refunds page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<h2>Returns &amp; Refunds</h2>
<p>We offer a 30-day no-questions-asked return policy. Items must be unworn, unwashed and in original packaging. To start a return, email us at returns@shopreadystore.example with your order number.</p>
<h3>Refund Timeline</h3>
<p>Once we receive your return, please allow 5–7 business days for the refund to appear on your statement.</p>',
 'Returns & Refunds', '', 'publish', 'closed', 'closed', 'returns', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=10', 0, 0, 0),

-- Shipping Info page
(1, '2024-01-01 10:00:00', '2024-01-01 10:00:00',
 '<h2>Shipping Information</h2>
<p><strong>Standard Shipping:</strong> 5–7 business days – FREE on orders over $50, otherwise $4.99.<br>
<strong>Express Shipping:</strong> 2–3 business days – $9.99.<br>
<strong>Overnight:</strong> Next business day – $19.99.</p>
<p>Orders placed before 2pm EST Monday–Friday ship the same day. International shipping is available to 40+ countries.</p>',
 'Shipping Info', '', 'publish', 'closed', 'closed', 'shipping', 'page',
 '2024-01-01 10:00:00', '2024-01-01 10:00:00', 'http://localhost/?page_id=11', 0, 0, 0);

-- ============================================================
-- Blog Posts
-- ============================================================
INSERT INTO `wp_posts`
    (`post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`,
     `post_status`, `comment_status`, `ping_status`, `post_name`, `post_type`, `post_modified`, `post_modified_gmt`,
     `guid`, `menu_order`, `post_parent`, `comment_count`)
VALUES
(1, '2024-02-15 09:00:00', '2024-02-15 09:00:00',
 '<p>Spring is here and it's time to refresh your wardrobe. This season's colour palette leans into earthy tones — think terracotta, sage green and warm camel. Pair a slim chino in olive with a white cotton tee for an effortless everyday look.</p>
<h2>Key Trends for Spring 2024</h2>
<ul>
<li>Wide-leg trousers making a comeback</li>
<li>Oversized blazers in pastel shades</li>
<li>Sneakers crossing into formal territory</li>
</ul>
<p>Explore our new <a href="/shop/?cat=clothing">Spring Collection</a> to get the looks mentioned above.</p>',
 'Spring 2024 Fashion Trends: What to Wear This Season',
 'Our style guide covers the biggest spring trends including earthy tones, wide-leg trousers and smart sneakers.',
 'publish', 'open', 'open', 'spring-2024-fashion-trends', 'post',
 '2024-02-15 09:00:00', '2024-02-15 09:00:00', 'http://localhost/?p=20', 0, 0, 0),

(1, '2024-03-10 09:00:00', '2024-03-10 09:00:00',
 '<p>A capsule wardrobe is a curated collection of timeless, versatile pieces that can be mixed and matched to create any outfit. The goal: fewer clothes, more outfits.</p>
<h2>The 10 Essentials</h2>
<ol>
<li>White cotton T-shirt</li>
<li>Dark-wash slim jeans</li>
<li>Classic white button-down shirt</li>
<li>Chino trousers in a neutral shade</li>
<li>Well-fitted blazer</li>
<li>Navy crewneck sweater</li>
<li>Simple dress (for women)</li>
<li>Black leather shoes or clean sneakers</li>
<li>Lightweight jacket</li>
<li>Quality leather belt</li>
</ol>
<p>Shop all essentials in our <a href="/shop">store</a>.</p>',
 'How to Build a Capsule Wardrobe: 10 Timeless Essentials',
 'Cut through wardrobe clutter with our 10-piece capsule wardrobe guide.',
 'publish', 'open', 'open', 'capsule-wardrobe-essentials', 'post',
 '2024-03-10 09:00:00', '2024-03-10 09:00:00', 'http://localhost/?p=21', 0, 0, 0),

(1, '2024-04-05 09:00:00', '2024-04-05 09:00:00',
 '<p>Your clothes deserve proper care. Follow these tips to make sure your garments last for years, not just seasons.</p>
<h2>Washing</h2>
<p>Always read the care label. Turn dark garments inside-out, use cold water, and choose a gentle cycle to prevent fading and shrinking.</p>
<h2>Storing</h2>
<p>Fold knitwear — never hang it, as this causes stretching. Use cedar blocks instead of mothballs and store seasonal clothes in breathable cotton bags.</p>
<h2>Ironing & Steaming</h2>
<p>A handheld steamer is quicker than an iron for most fabrics. Always iron denim inside-out on a low setting.</p>',
 'How to Care for Your Clothes: The Ultimate Laundry Guide',
 'Learn how to wash, store and care for your clothes so they last longer and look better.',
 'publish', 'open', 'open', 'ultimate-clothes-care-guide', 'post',
 '2024-04-05 09:00:00', '2024-04-05 09:00:00', 'http://localhost/?p=22', 0, 0, 0);

-- ============================================================
-- WooCommerce Options (page IDs – update to match your install)
-- ============================================================
INSERT INTO `wp_options` (`option_name`, `option_value`, `autoload`) VALUES
('woocommerce_shop_page_id',       '3',  'yes'),
('woocommerce_cart_page_id',       '4',  'yes'),
('woocommerce_checkout_page_id',   '5',  'yes'),
('woocommerce_myaccount_page_id',  '6',  'yes'),
('page_on_front',                  '2',  'yes'),
('page_for_posts',                 '0',  'yes'),
('show_on_front',                  'page', 'yes')
ON DUPLICATE KEY UPDATE `option_value` = VALUES(`option_value`);

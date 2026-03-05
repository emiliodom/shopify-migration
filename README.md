# ShopReady Store – WordPress to Shopify Migration

A complete **WooCommerce-powered WordPress e-commerce store** built and ready to be migrated to Shopify.

---

## What's Included

| Path | Description |
|------|-------------|
| `wordpress/` | WordPress site files |
| `wordpress/wp-config-sample.php` | Database & environment configuration template |
| `wordpress/wp-content/themes/shopready-store/` | Custom WooCommerce theme |
| `wordpress/wp-content/data/woocommerce-products.csv` | Sample product catalogue (12 products, WooCommerce CSV format) |
| `wordpress/wp-content/data/sample-data.sql` | Sample WordPress pages, blog posts & WooCommerce options |
| `MIGRATION.md` | **Full step-by-step Shopify migration guide** |

---

## WordPress Theme – ShopReady Store

A clean, conversion-focused WooCommerce theme with:

- **Responsive design** – mobile-first CSS with breakpoints at 768 px and 1024 px
- **Homepage** – hero banner, featured products grid, category tiles, testimonials, blog preview
- **WooCommerce integration** – product cards, single-product page, cart, checkout
- **Performance** – deferred JS, lazy-loaded images, minimal dependencies
- **Accessibility** – semantic HTML5, ARIA labels, keyboard navigation
- **Customisation** – CSS custom properties for colours, typography and spacing

### Theme File Structure

```
wp-content/themes/shopready-store/
├── style.css          # Theme info header + complete CSS (600+ lines)
├── functions.php      # Theme setup, WooCommerce hooks, widget areas, CPTs
├── header.php         # Sticky header with logo, nav, cart icon
├── footer.php         # Multi-column footer with newsletter form
├── front-page.php     # Homepage: hero, featured products, categories, blog
└── assets/
    └── js/
        └── main.js    # jQuery: mobile nav, quantity buttons, cart feedback
```

### Required Plugins

- [WooCommerce](https://wordpress.org/plugins/woocommerce/) – e-commerce engine
- [Yoast SEO](https://wordpress.org/plugins/wordpress-seo/) or [Rank Math](https://wordpress.org/plugins/seo-by-rank-math/) – SEO

---

## Sample Product Catalogue

The file `wordpress/wp-content/data/woocommerce-products.csv` contains **12 ready-to-import products**:

| # | SKU | Product | Price |
|---|-----|---------|-------|
| 1 | SHIRT-001 | Classic Cotton T-Shirt | $24.99 |
| 2 | SHIRT-002 | Premium Polo Shirt | $39.99 |
| 3 | PANTS-001 | Slim-Fit Chino Trousers | $54.99 |
| 4 | PANTS-002 | Classic Denim Jeans | $59.99 (sale $49.99) |
| 5 | SHOE-001 | Canvas Sneakers | $69.99 |
| 6 | SHOE-002 | Leather Oxford Shoes | $139.99 |
| 7 | ACC-001 | Leather Bifold Wallet | $29.99 (sale $24.99) |
| 8 | ACC-002 | Canvas Tote Bag | $22.99 |
| 9 | JACK-001 | Quilted Puffer Jacket | $109.99 (sale $89.99) |
| 10 | JACK-002 | Classic Denim Jacket | $74.99 |
| 11 | HAT-001 | Structured Baseball Cap | $18.99 |
| 12 | BELT-001 | Genuine Leather Belt | $29.99 |

Import into WordPress/WooCommerce via **WooCommerce → Products → Import**.

---

## Getting Started (Local Development)

### Prerequisites

- PHP 8.1+
- MySQL 8.0+ or MariaDB 10.6+
- Apache / Nginx
- Composer (optional)

### Installation

```bash
# 1. Clone the repo
git clone https://github.com/emiliodom/shopify-migration.git
cd shopify-migration

# 2. Download WordPress core into the wordpress/ directory
cd wordpress
curl -O https://wordpress.org/latest.tar.gz
tar -xzf latest.tar.gz --strip-components=1
rm latest.tar.gz

# 3. Copy the config sample and fill in your database details
cp wp-config-sample.php wp-config.php
nano wp-config.php

# 4. Create a database
mysql -u root -p -e "CREATE DATABASE shopready CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Open in your browser and run the WordPress installer
open http://localhost/wordpress/wp-admin/install.php

# 6. After install, activate the ShopReady Store theme
#    WordPress Admin → Appearance → Themes → ShopReady Store → Activate

# 7. Install WooCommerce plugin
#    WordPress Admin → Plugins → Add New → WooCommerce

# 8. Import sample data
mysql -u root -p shopready < wp-content/data/sample-data.sql

# 9. Import sample products
#    WooCommerce → Products → Import → Upload woocommerce-products.csv
```

---

## Migration to Shopify

See the complete **[MIGRATION.md](./MIGRATION.md)** guide which covers:

1. Pre-migration checklist & backups
2. Exporting products, customers and orders from WooCommerce
3. Setting up a Shopify store
4. Importing products (WooCommerce CSV → Shopify CSV conversion)
5. Migrating pages and blog posts
6. Choosing and customising a Shopify theme
7. Configuring shipping, taxes and payments
8. Setting up SEO-preserving URL redirects
9. Testing checklist before go-live
10. DNS cutover and SSL activation
11. Post-migration monitoring tasks

---

## License

This project is open-source and available under the [MIT License](LICENSE).

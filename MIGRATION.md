# WordPress to Shopify Migration Guide

> **Complete step-by-step documentation** for migrating the **ShopReady Store** WordPress + WooCommerce site to Shopify.

---

## Table of Contents

1. [Overview](#1-overview)
2. [Pre-Migration Checklist](#2-pre-migration-checklist)
3. [WordPress Site Structure](#3-wordpress-site-structure)
4. [Step 1 – Export Data from WooCommerce](#step-1--export-data-from-woocommerce)
5. [Step 2 – Set Up Your Shopify Store](#step-2--set-up-your-shopify-store)
6. [Step 3 – Import Products into Shopify](#step-3--import-products-into-shopify)
7. [Step 4 – Migrate Pages and Blog Posts](#step-4--migrate-pages-and-blog-posts)
8. [Step 5 – Migrate Customers and Orders](#step-5--migrate-customers-and-orders)
9. [Step 6 – Choose and Configure a Shopify Theme](#step-6--choose-and-configure-a-shopify-theme)
10. [Step 7 – Configure Store Settings](#step-7--configure-store-settings)
11. [Step 8 – Set Up SEO Redirects](#step-8--set-up-seo-redirects)
12. [Step 9 – Testing Before Go-Live](#step-9--testing-before-go-live)
13. [Step 10 – Go Live: DNS Cutover](#step-10--go-live-dns-cutover)
14. [Post-Migration Tasks](#14-post-migration-tasks)
15. [Data Mapping Reference](#15-data-mapping-reference)
16. [Troubleshooting](#16-troubleshooting)
17. [Useful Tools & Resources](#17-useful-tools--resources)

---

## 1. Overview

This guide covers migrating a WooCommerce-powered WordPress store to Shopify. The migration involves:

| What | From (WordPress/WooCommerce) | To (Shopify) |
|------|------------------------------|--------------|
| Products | WooCommerce Products | Shopify Products |
| Product Variants | WooCommerce Attributes | Shopify Variants |
| Categories | WooCommerce Product Categories | Shopify Collections |
| Blog Posts | WordPress Posts | Shopify Blog Posts |
| Static Pages | WordPress Pages | Shopify Pages |
| Customers | WooCommerce Customers | Shopify Customers |
| Orders | WooCommerce Orders | Shopify Orders (history) |
| Coupons | WooCommerce Coupons | Shopify Discount Codes |
| URLs | WordPress Permalink Structure | Shopify URL Structure + Redirects |

**Estimated time:** 1–3 days for a small-to-medium store (< 500 products).

---

## 2. Pre-Migration Checklist

Complete all items **before** you begin:

- [ ] **Back up your WordPress site** (files + database) using a plugin like [UpdraftPlus](https://updraftplus.com/) or [All-in-One WP Migration](https://wordpress.org/plugins/all-in-one-wp-migration/).
- [ ] **Note your current WordPress URL structure** (Settings → Permalinks). Example: `/%category%/%postname%/`.
- [ ] **List all installed WooCommerce extensions** (subscriptions, bookings, memberships, etc.) – some may not have direct Shopify equivalents.
- [ ] **Export a list of all active discount codes/coupons** from WooCommerce.
- [ ] **Download all product images** (or note where they are hosted).
- [ ] **Document custom shipping zones and rates**.
- [ ] **List all active payment gateways** (Stripe, PayPal, etc.).
- [ ] **Record your Google Analytics, Meta Pixel, and other tracking IDs**.
- [ ] **Create a Shopify account** at [shopify.com](https://www.shopify.com) (start with a free trial).
- [ ] **Choose a Shopify plan** (Basic, Shopify, or Advanced).
- [ ] **Keep your WordPress site live throughout the migration** – never take it down until the new Shopify store is fully tested.

---

## 3. WordPress Site Structure

The **ShopReady Store** WordPress theme (`wp-content/themes/shopready-store/`) is structured as follows:

```
wordpress/
├── wp-config-sample.php          # Database & settings configuration
└── wp-content/
    ├── themes/
    │   └── shopready-store/      # Custom WooCommerce theme
    │       ├── style.css         # Theme info + all CSS styles
    │       ├── functions.php     # Theme setup, WooCommerce hooks, CPTs
    │       ├── header.php        # Site header & navigation
    │       ├── footer.php        # Site footer & widgets
    │       ├── front-page.php    # Homepage template
    │       ├── templates/        # Additional page templates
    │       └── assets/
    │           ├── css/          # Additional CSS partials
    │           └── js/
    │               └── main.js   # JavaScript (nav, cart, gallery)
    ├── plugins/
    │   ├── woocommerce/          # WooCommerce (install separately)
    │   └── [other-plugins]/
    ├── uploads/                  # Media files
    └── data/
        ├── woocommerce-products.csv   # Sample product data (WooCommerce CSV format)
        └── sample-data.sql            # Sample pages, posts & WooCommerce options
```

### Required WordPress Plugins

| Plugin | Purpose | Shopify Equivalent |
|--------|---------|-------------------|
| WooCommerce | E-commerce engine | Shopify core |
| WooCommerce PDF Invoices | Invoice generation | Order Printer app |
| Yoast SEO / Rank Math | SEO meta tags | Shopify built-in SEO fields |
| Contact Form 7 | Contact forms | Shopify Contact page / apps |
| UpdraftPlus | Backups | — |

---

## Step 1 – Export Data from WooCommerce

### 1a. Export Products

1. In WordPress admin, navigate to **WooCommerce → Products → Export**.
2. Select **All columns** and **All categories**.
3. Click **Generate CSV** and download the file.
4. The exported CSV format matches `wordpress/wp-content/data/woocommerce-products.csv` in this repository.

**Important columns in the WooCommerce CSV:**

| WooCommerce Column | Maps to Shopify Column |
|--------------------|------------------------|
| `Name` | `Title` |
| `Description` | `Body (HTML)` |
| `Short description` | `Vendor` *(or a metafield)* |
| `Regular price` | `Variant Price` |
| `Sale price` | `Variant Compare At Price` |
| `SKU` | `Variant SKU` |
| `Stock` | `Variant Inventory Qty` |
| `Categories` | `Type` / Custom Collection |
| `Tags` | `Tags` |
| `Images` | `Image Src` |
| `Attribute 1 name` | `Option1 Name` |
| `Attribute 1 value(s)` | `Option1 Value` |
| `Weight (kg)` | `Variant Grams` *(× 1000)* |

### 1b. Export Customers

1. Go to **WooCommerce → Customers** and click **Download (CSV)**.
2. Alternatively, use the [Customer / Order / Coupon Export](https://woocommerce.com/products/ordercustomer-csv-export/) plugin for a full export.

### 1c. Export Orders

1. Go to **WooCommerce → Orders**.
2. Filter by status and date range, then click **Export**.
3. Orders in Shopify are imported as "archived" historical orders.

### 1d. Export Coupons

1. Go to **WooCommerce → Marketing → Coupons**.
2. Note each coupon code, type (percentage / fixed), amount, expiry, and usage limits.

---

## Step 2 – Set Up Your Shopify Store

### 2a. Create Your Shopify Store

1. Visit [shopify.com](https://www.shopify.com) and click **Start free trial**.
2. Enter your store name. Shopify will create `your-store.myshopify.com`.
3. Complete the initial setup wizard.

### 2b. Store Settings to Configure Now

Navigate to **Settings** and complete the following:

- **General** – Store name, contact email, address, currency, time zone, weight unit.
- **Taxes** – Configure tax regions based on where you sell.
- **Payments** – Enable Shopify Payments (or Stripe/PayPal as third-party).
- **Checkout** – Customer accounts (optional vs required), checkout language.
- **Shipping and delivery** – Match your WooCommerce shipping zones and rates.
- **Notifications** – Customise transactional emails (order confirmation, shipping, etc.).

---

## Step 3 – Import Products into Shopify

### 3a. Convert WooCommerce CSV to Shopify CSV

Shopify uses a **different CSV format** to WooCommerce. You must transform the exported WooCommerce file.

**Option A – Manual transformation (spreadsheet)**

Follow the [Shopify product CSV template](https://help.shopify.com/en/manual/products/import-export/using-csv) columns:

```
Handle, Title, Body (HTML), Vendor, Product Category, Type, Tags,
Published, Option1 Name, Option1 Value, Option2 Name, Option2 Value,
Variant SKU, Variant Grams, Variant Inventory Tracker,
Variant Inventory Qty, Variant Inventory Policy,
Variant Fulfillment Service, Variant Price,
Variant Compare At Price, Variant Requires Shipping,
Variant Taxable, Variant Barcode,
Image Src, Image Position, Image Alt Text,
Gift Card, SEO Title, SEO Description,
Google Shopping / ...,
Variant Image, Variant Weight Unit,
Variant Tax Code, Cost per item, Status
```

**Key transformation rules:**

| Rule | Detail |
|------|--------|
| `Handle` | Lowercase, hyphenated product name (e.g., `classic-cotton-t-shirt`) |
| `Variant Grams` | Multiply WooCommerce `Weight (kg)` × 1000 |
| `Variant Compare At Price` | Use WooCommerce `Regular price`; put discounted price in `Variant Price` |
| Multi-variant products | One row per variant; repeat `Handle` and `Title` on each row |
| `Published` | `TRUE` or `FALSE` |
| `Status` | `active` or `draft` |

**Option B – Use a migration tool (recommended)**

Use the free **[Matrixify (Excelify)](https://apps.shopify.com/excel-export-import)** or **[LitExtension](https://litextension.com/)** app which reads WooCommerce CSV/XML directly and converts it.

### 3b. Import into Shopify

1. In Shopify admin, go to **Products → Import**.
2. Upload your converted CSV.
3. Check **Overwrite any current products that have the same handle**.
4. Click **Upload and continue**, then **Import products**.
5. Shopify will email you when the import completes.

### 3c. Verify Products

After import:
- Check product images loaded correctly.
- Verify variant combinations (Size × Color).
- Confirm inventory counts.
- Check SEO titles and descriptions.

---

## Step 4 – Migrate Pages and Blog Posts

### 4a. Static Pages

WordPress pages that need to be recreated in Shopify:

| WordPress Page | Shopify Location |
|---------------|-----------------|
| About Us | **Online Store → Pages** → New Page titled "About Us" |
| Contact | **Online Store → Pages** → New Page titled "Contact" (add a contact form block) |
| Privacy Policy | **Settings → Legal → Privacy policy** |
| Returns & Refunds | **Settings → Legal → Refund policy** |
| Shipping Info | **Settings → Legal → Shipping policy** |
| Terms & Conditions | **Settings → Legal → Terms of service** |

**Steps:**

1. In WordPress admin, open each page and copy the content.
2. In Shopify, go to **Online Store → Pages → Add page**.
3. Paste the content into the rich text editor.
4. Set the page handle to match the old WordPress slug (e.g., `about` → `pages/about`).

### 4b. Blog Posts

1. In WordPress, go to **Tools → Export → Posts** and download the WXR (XML) file.
2. In Shopify, install the **[WordPress to Shopify Blog Importer](https://apps.shopify.com/wordpress-to-shopify-blog-migration)** app (free).
3. Upload the WXR file.
4. Assign a blog name that matches your old WordPress category structure.
5. After import, check that featured images are included.

---

## Step 5 – Migrate Customers and Orders

### 5a. Import Customers

1. Go to **Customers → Import customers** in Shopify.
2. Use the Shopify customer CSV template (available on the import page).
3. Map WooCommerce customer fields:

| WooCommerce | Shopify |
|------------|---------|
| `billing_first_name` | `First Name` |
| `billing_last_name` | `Last Name` |
| `billing_email` | `Email` |
| `billing_phone` | `Phone` |
| `billing_address_1` | `Address1` |
| `billing_city` | `City` |
| `billing_postcode` | `Zip` |
| `billing_country` | `Country Code` (ISO 3166-1 alpha-2) |

> ⚠️ **Passwords cannot be migrated.** Customers will need to reset their passwords on Shopify. Send a "password reset" email campaign after go-live.

### 5b. Import Order History

Order history can be imported as archived orders using Matrixify or via Shopify's API.

Steps with Matrixify:
1. Export WooCommerce orders to CSV.
2. Map fields to [Matrixify's Orders sheet format](https://matrixify.app/documentation/orders/).
3. Import with status `archived` so they don't affect fulfillment workflows.

---

## Step 6 – Choose and Configure a Shopify Theme

### 6a. Selecting a Theme

The ShopReady Store WordPress theme uses a clean, conversion-focused design. Recommended Shopify theme equivalents:

| Feature | Free Theme | Paid Theme |
|---------|-----------|-----------|
| Minimalist clothing store | **Dawn** (free, official) | **Impulse** ($380) |
| Large imagery, hero banner | **Sense** (free) | **Prestige** ($380) |
| Feature-rich, multi-section | **Craft** (free) | **Streamline** ($380) |

**Recommendation for this store:** Start with **Dawn** – it is Shopify's official reference theme, fast, and highly customisable.

### 6b. Customise Your Theme

1. Go to **Online Store → Themes → Customize**.
2. Recreate the homepage sections:
   - **Hero banner** – replicate the gradient hero with CTA button.
   - **Featured products** – use "Featured collection" section.
   - **Category banners** – use "Collection list" section.
   - **Testimonials** – add a "Multicolumn" or "Testimonials" section.
   - **Blog preview** – add a "Featured blog posts" section.
3. Upload your logo under **Header → Logo**.
4. Set brand colors under **Theme settings → Colors**:
   - Primary: `#2c6fad`
   - Secondary: `#f4a21e`
   - Background: `#ffffff`
5. Configure typography to match (Inter for body, Playfair Display for headings – both available in Shopify's font picker).

### 6c. Navigation Menus

Recreate your WordPress menus in **Online Store → Navigation**:

- **Main menu** → Home, Shop, Blog, About, Contact
- **Footer menu** → Privacy Policy, Returns, Shipping, Terms
- **Catalog menu** (used in Collections page sidebar)

---

## Step 7 – Configure Store Settings

### 7a. Collections (= WooCommerce Categories)

Create collections to mirror your WooCommerce product categories:

| WooCommerce Category | Shopify Collection | Type |
|---------------------|-------------------|------|
| Clothing > T-Shirts | T-Shirts | Smart (tag: t-shirt) |
| Clothing > Polo Shirts | Polo Shirts | Smart (tag: polo) |
| Clothing > Trousers | Trousers | Smart (tag: trousers) |
| Clothing > Jeans | Jeans | Smart (tag: jeans) |
| Clothing > Jackets | Jackets | Smart (tag: jacket) |
| Footwear > Sneakers | Sneakers | Smart (tag: sneakers) |
| Footwear > Formal | Formal Shoes | Smart (tag: formal) |
| Accessories > Wallets | Wallets | Smart (tag: wallet) |
| Accessories > Bags | Bags | Smart (tag: tote) |
| Accessories > Hats | Hats | Smart (tag: cap) |
| Accessories > Belts | Belts | Smart (tag: belt) |
| All Products | All Products | Manual / Smart |

### 7b. Shipping

1. Go to **Settings → Shipping and delivery**.
2. Create shipping zones matching your WooCommerce setup.
3. Add rates:
   - Free shipping on orders over $50
   - Standard: $4.99 (5–7 business days)
   - Express: $9.99 (2–3 business days)
   - Overnight: $19.99

### 7c. Taxes

1. Go to **Settings → Taxes and duties**.
2. Enable automatic tax calculation (US: Shopify handles this automatically).
3. For EU VAT or other special tax rules, configure manually.

### 7d. Payment Methods

1. Go to **Settings → Payments**.
2. Enable **Shopify Payments** (includes Visa, Mastercard, Amex, Apple Pay, Google Pay).
3. Optionally add **PayPal** as an additional gateway.

### 7e. Discount Codes

Recreate your WooCommerce coupons as Shopify discount codes:

1. Go to **Discounts → Create discount**.
2. Types available: Percentage, Fixed amount, Free shipping, Buy X get Y.
3. Set usage limits and expiry dates.

---

## Step 8 – Set Up SEO Redirects

This is a **critical step** to avoid losing organic traffic after migration.

### 8a. Map Old URLs to New URLs

| WordPress URL Pattern | Shopify URL Pattern |
|----------------------|---------------------|
| `/shop/` | `/collections/all` |
| `/product/[slug]/` | `/products/[handle]` |
| `/product-category/[slug]/` | `/collections/[handle]` |
| `/[year]/[month]/[postname]/` | `/blogs/news/[handle]` |
| `/page/[slug]/` | `/pages/[handle]` |
| `/cart/` | `/cart` |
| `/checkout/` | `/checkout` |
| `/my-account/` | `/account` |

### 8b. Create Redirects in Shopify

**Method 1 – Shopify Admin (manual, small sites)**

1. Go to **Online Store → Navigation → URL Redirects**.
2. Click **Create URL redirect**.
3. Enter the old path (e.g., `/product/classic-cotton-t-shirt/`) and the new Shopify URL (`/products/classic-cotton-t-shirt`).

**Method 2 – Bulk CSV import (recommended for larger sites)**

1. Prepare a CSV with two columns: `Redirect from` and `Redirect to`.

```csv
Redirect from,Redirect to
/shop/,/collections/all
/product/classic-cotton-t-shirt/,/products/classic-cotton-t-shirt
/product/premium-polo-shirt/,/products/premium-polo-shirt
/product-category/clothing/,/collections/clothing
/product-category/footwear/,/collections/footwear
/product-category/accessories/,/collections/accessories
/2024/02/spring-2024-fashion-trends/,/blogs/news/spring-2024-fashion-trends
/2024/03/capsule-wardrobe-essentials/,/blogs/news/capsule-wardrobe-essentials
/about/,/pages/about
/contact/,/pages/contact
/cart/,/cart
/my-account/,/account
/returns/,/pages/returns
/shipping/,/pages/shipping
/privacy-policy/,/pages/privacy-policy
```

2. In Shopify admin, go to **Online Store → Navigation → URL Redirects → Import**.
3. Upload the CSV.

### 8c. Update Google Search Console

After go-live:
1. Log into [Google Search Console](https://search.google.com/search-console).
2. Add and verify your domain on Shopify (use the DNS TXT record method).
3. Submit your new sitemap: `https://your-store.com/sitemap.xml`.
4. Use the **URL Inspection** tool to request re-indexing of key pages.

---

## Step 9 – Testing Before Go-Live

Test the following on your Shopify store **before switching DNS**:

### Product & Catalog Tests

- [ ] All products imported correctly (correct titles, descriptions, prices).
- [ ] Product images display correctly on all device sizes.
- [ ] All variants (Size, Color) work and show correct stock.
- [ ] Out-of-stock products show correct messaging.
- [ ] Collection pages display the correct products.
- [ ] Filtering and sorting work on collection pages.

### Cart & Checkout Tests

- [ ] Add products to cart works.
- [ ] Cart page shows correct totals and item details.
- [ ] Apply a discount code and verify it is deducted.
- [ ] Complete a test order using Shopify's **Bogus Gateway** (Settings → Payments → Enable test mode).
- [ ] Check order confirmation email is sent correctly.
- [ ] Test all shipping methods appear at checkout.

### Page & Blog Tests

- [ ] All static pages render correctly.
- [ ] Blog posts have correct content and featured images.
- [ ] Navigation menus link to the correct URLs.
- [ ] Contact form works (if using an app).

### SEO Tests

- [ ] All URL redirects work (test a sample of old WordPress URLs).
- [ ] Page `<title>` and meta descriptions are set correctly.
- [ ] No broken internal links.
- [ ] Canonical tags are correct.

### Performance

- [ ] Run a [Google PageSpeed Insights](https://pagespeed.web.dev/) test.
- [ ] Aim for a Lighthouse Performance score > 80.

---

## Step 10 – Go Live: DNS Cutover

### 10a. Add Your Domain to Shopify

1. Go to **Settings → Domains**.
2. Click **Add existing domain**.
3. Enter your domain (e.g., `shopreadystore.com`).
4. Follow the instructions to add the required DNS records.

### 10b. Update DNS Records

At your domain registrar (GoDaddy, Namecheap, Cloudflare, etc.):

| Record Type | Host | Value |
|------------|------|-------|
| `A` | `@` | `23.227.38.65` *(Shopify's IP)* |
| `CNAME` | `www` | `shops.myshopify.com` |

> ℹ️ DNS propagation can take up to 48 hours. Plan your cutover for a low-traffic period (e.g., Tuesday night).

### 10c. Enable SSL

1. After DNS propagates, go to **Settings → Domains**.
2. Click **Enable SSL** next to your domain.
3. Shopify provisions a free Let's Encrypt certificate automatically.

### 10d. Set Primary Domain

1. In **Settings → Domains**, click **Set as primary** on your custom domain.
2. Ensure the `myshopify.com` domain redirects to your custom domain.

---

## 14. Post-Migration Tasks

Complete these tasks after going live:

### Immediate (Day 1)

- [ ] Verify all redirects are working with a crawl tool (Screaming Frog free version, or [ahrefs broken link checker](https://ahrefs.com/broken-link-checker)).
- [ ] Check Google Analytics / GA4 is tracking page views on the new store.
- [ ] Verify Meta Pixel / ad pixels are firing correctly.
- [ ] Test a real purchase end-to-end.
- [ ] Send a "We've moved!" email to your customer list with a link to the new store.
- [ ] Post on social media about the new store.

### Week 1

- [ ] Monitor 404 errors in **Analytics → Reports → Not found pages** in Shopify.
- [ ] Add any missing redirects discovered from 404 reports.
- [ ] Check that order notification emails are being received.
- [ ] Verify all payment gateways are working in production.

### Month 1

- [ ] Compare organic search traffic in Google Search Console (new vs old).
- [ ] Monitor keyword rankings for your key product pages.
- [ ] Optimise any collections or product pages that have seen traffic drops.
- [ ] Send password reset emails to migrated customers.
- [ ] Remove the old WordPress site (or keep it as a subdomain for reference).

---

## 15. Data Mapping Reference

### WooCommerce → Shopify Product CSV Mapping

```
WooCommerce CSV Column          → Shopify CSV Column
---                               ---
Name                            → Title
Description                     → Body (HTML)
Short description               → [Use as metafield or skip]
Regular price                   → Variant Compare At Price
Sale price                      → Variant Price
SKU                             → Variant SKU
Stock                           → Variant Inventory Qty
"In stock?" = 1                 → Variant Inventory Policy = continue
"In stock?" = 0                 → Variant Inventory Policy = deny
Weight (kg)                     → Variant Grams  [multiply × 1000]
Categories                      → Type  [first category only]
Tags                            → Tags
Images (first URL)              → Image Src
"Is featured?" = 1              → Tags += "featured"
Published = 1                   → Published = TRUE
"Visibility in catalog"=visible → Status = active
Attribute 1 name                → Option1 Name
Attribute 1 value(s)            → Option1 Value  [one row per value]
Attribute 2 name                → Option2 Name
Attribute 2 value(s)            → Option2 Value  [one row per value]
```

### WooCommerce → Shopify Customer CSV Mapping

```
WooCommerce Field               → Shopify Field
---                               ---
billing_email                   → Email
billing_first_name              → First Name
billing_last_name               → Last Name
billing_phone                   → Phone
billing_address_1               → Address1
billing_address_2               → Address2
billing_city                    → City
billing_state                   → Province Code
billing_postcode                → Zip
billing_country                 → Country Code
                                  (convert to ISO 3166-1 alpha-2)
```

---

## 16. Troubleshooting

### Products imported but images are missing

- **Cause:** WooCommerce stores images locally; Shopify needs publicly accessible URLs.
- **Fix:** Export product images from WordPress (`wp-content/uploads/`) and re-upload them to Shopify **Media** library, then update product image URLs.

### Variants not splitting correctly

- **Cause:** WooCommerce exports multi-value attributes as pipe-separated strings (e.g., `Red | Blue | Black`).
- **Fix:** You need one CSV row per variant combination. Use Matrixify which handles this automatically, or use a spreadsheet formula to expand rows.

### Order confirmation emails show wrong store name/address

- **Fix:** Go to **Settings → General** and update your store name and contact details. Edit email templates under **Settings → Notifications**.

### 404 errors on old URLs after DNS cutover

- **Fix:** Add more URL redirects in **Online Store → Navigation → URL Redirects**. Run a crawl of your old sitemap and compare against Shopify redirects.

### Google Analytics showing a spike in sessions after migration

- **Cause:** This is normal – the change of domain triggers a new session for all returning visitors.
- **Action:** Note the migration date as an annotation in GA4 and compare trailing 30-day averages rather than day-over-day.

### Customer passwords not working

- **Cause:** Passwords **cannot** be migrated between platforms for security reasons.
- **Fix:** In Shopify, go to **Customers → bulk select → Send account invites** to prompt customers to set new passwords.

### Tax not calculating correctly

- **Fix:** Verify in **Settings → Taxes** that your tax regions match your WooCommerce configuration. For tax-inclusive pricing, enable "All prices include tax" under **Settings → Taxes**.

---

## 17. Useful Tools & Resources

### Migration Tools

| Tool | URL | Notes |
|------|-----|-------|
| Matrixify (Excelify) | [apps.shopify.com/excel-export-import](https://apps.shopify.com/excel-export-import) | Best free migration tool for products, customers, orders |
| LitExtension | [litextension.com](https://litextension.com/) | Full automated migration service |
| Cart2Cart | [shopping-cart-migration.com](https://www.shopping-cart-migration.com/) | Supports 85+ platforms |
| WP All Export | [wpallimport.com/export](https://www.wpallimport.com/export/) | Advanced WordPress data export plugin |

### Shopify Official Documentation

| Resource | URL |
|----------|-----|
| Product CSV reference | [help.shopify.com/manual/products/import-export/using-csv](https://help.shopify.com/en/manual/products/import-export/using-csv) |
| Customer import | [help.shopify.com/manual/customers/import-export-customers](https://help.shopify.com/en/manual/customers/import-export-customers) |
| URL redirects | [help.shopify.com/manual/online-store/menus-and-links/url-redirects](https://help.shopify.com/en/manual/online-store/menus-and-links/url-redirects) |
| Domain migration | [help.shopify.com/manual/online-store/domains](https://help.shopify.com/en/manual/online-store/domains) |
| Shopify Themes | [themes.shopify.com](https://themes.shopify.com/) |

### SEO & Analytics Tools

| Tool | URL |
|------|-----|
| Google Search Console | [search.google.com/search-console](https://search.google.com/search-console) |
| Google PageSpeed Insights | [pagespeed.web.dev](https://pagespeed.web.dev/) |
| Screaming Frog SEO Spider | [screamingfrog.co.uk/seo-spider](https://www.screamingfrog.co.uk/seo-spider/) |
| Ahrefs Broken Link Checker | [ahrefs.com/broken-link-checker](https://ahrefs.com/broken-link-checker) |

---

*Last updated: March 2024 | ShopReady Store – WordPress to Shopify Migration Guide*

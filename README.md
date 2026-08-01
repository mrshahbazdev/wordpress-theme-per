# Snakify — Premium Milkshake WordPress Theme

A premium, animated, scroll-driven landing-page + WooCommerce shop theme for milkshake, beverage and snack brands. Built from the reference video and extended into a full product-browsing and shopping experience.

![Hero Home](screenshots/hero-home.png)

---

## Live Preview (local)

- Front-end: `http://localhost:8080`
- WordPress Admin: `http://localhost:8080/wp-admin`
- Admin password file: `/home/ubuntu/wordpress-admin-pass.txt`

---

## Features

### Visual & Animations
- Full-screen scroll-driven hero section — 12 products reveal one after another as the user scrolls.
- Big animated background text per flavor.
- Smooth bottom-to-top product transitions, background gradient switching, and accent color changes.
- Floating particles and glass-morphism UI effects.
- Premium hover effects: product lift, glow, scale, and tilt.
- Responsive layout for desktop, tablet, and mobile.

### Product System
- **Hero Products** custom post type — add, remove, reorder, or edit any scroll product from the WordPress dashboard.
- Each hero product supports: title, description, featured image, subtitle, price, accent color, background gradient, size-button colors, CTA text and a unique key.
- Products page template (`page-products.php`) displays all hero products in a premium grid.
- Built-in product detail modal with size selector and quantity selector.
- Cart drawer with add/remove/quantity controls and checkout link.

### WooCommerce Support
- Full WooCommerce integration: shop, single product, cart, checkout, and my-account pages.
- Custom single-product template (`woocommerce/content-single-product.php`) with a fresh, full-width premium layout:
  - Large product gallery with soft glow and drop shadow.
  - Floating glass summary card with "Back to shop", category badge, Anton title, big price, short description.
  - Quantity + gradient Add to Cart button on one row.
  - Icon-based trust badges.
  - Pill-style tabs and styled related products.
- Cart & checkout styled with the same dark premium theme.
- Theme declares WooCommerce support and gallery features (zoom, lightbox, slider).

### WordPress Customizer
- **Snakify Theme Options** panel in the Customizer:
  - Footer tagline
  - Footer copyright text
  - Contact email and phone
  - Social links (Facebook, TikTok, Instagram)
- Site Identity settings for logo and site title.

### SEO & Performance
- `title-tag` theme support for clean page titles.
- Semantic HTML5 markup (`add_theme_support('html5')`).
- Responsive meta viewport tag.
- Fast-loading Google Fonts (Anton, Inter, Poppins).
- Optimized transparent product images.
- Compatible with Yoast SEO, RankMath, and other SEO plugins.
- WooCommerce breadcrumbs and clean permalink structure support.

### Admin / Dashboard
- **Hero Products** menu in WordPress admin for scroll product management.
- Meta box for product details (key, subtitle, price, big text, accent, size colors, background gradient, CTA).
- Automatic seeding of 12 default hero products when the theme is activated.
- Featured-image support for each hero product.

---

## Installation

### Method 1 — WordPress Admin
1. Download `gon-snack-wp-theme.zip` from this repo.
2. Go to **Appearance → Themes → Upload Theme**.
3. Choose the zip and click **Install Now**, then **Activate**.
4. Install and activate **WooCommerce** if you want the shop features.
5. The 12 default hero products are created automatically on theme activation.

### Method 2 — FTP / Filesystem
1. Extract `gon-snack-wp-theme.zip`.
2. Upload the `gon-snack-wp-theme` folder to `/wp-content/themes/`.
3. Activate the theme from **Appearance → Themes**.

---

## Important Pages

| Page | URL |
|------|-----|
| Home / Landing | `/` |
| Shop | `/shop/` |
| Cart | `/cart/` |
| Checkout | `/checkout/` |
| My Account | `/my-account/` |
| Products (custom template) | Create a page and select **Products** template. |

---

## Manage Scroll Products

1. In WordPress admin, go to **Hero Products**.
2. Click **Add New Hero Product** or edit an existing one.
3. Fill in the title, description, featured image, and the **Hero Product Details** meta box.
4. Publish / Update. The home page hero will update automatically.
5. Use **Page Attributes → Order** to control the scroll order.

---

## Customize Theme Options

1. Go to **Appearance → Customize**.
2. Open **Snakify Theme Options**.
3. Change footer text, copyright, contact info, and social links.
4. Use **Site Identity** to upload a custom logo or change the site title.

---

## Screenshots

| Hero Home | Explore Menu | Product View |
|-----------|--------------|--------------|
| ![Hero Home](screenshots/hero-home.png) | ![Explore Menu](screenshots/explore-menu.png) | ![Product View](screenshots/product-view.png) |

| Tabs & Related Products | Admin Hero Products | Customizer |
|-------------------------|---------------------|------------|
| ![Tabs & Related Products](screenshots/product-tabs-related.png) | ![Admin Hero Products](screenshots/admin-hero-products.png) | ![Customizer](screenshots/customizer.png) |

---

## Requirements

- WordPress 6.0+
- PHP 8.0+
- WooCommerce 8.0+ (optional, for shop features)
- `php-gd` extension (for image generation if regenerating assets)

---

## File Structure

```
gon-snack-wp-theme/
├── assets/              # Product images, favicon, JS
├── inc/
│   ├── customizer.php   # WordPress Customizer options
│   └── hero-products.php# Hero Products CPT + meta box + seeding
├── woocommerce/
│   └── content-single-product.php  # Custom product view layout
├── functions.php        # Theme setup, WooCommerce support, product loader
├── index.php            # Animated home/landing page
├── page-products.php    # Custom products grid template
├── page.php             # Wrapper for WooCommerce pages (cart/checkout/account)
├── woocommerce.php      # WooCommerce archive + single-product wrapper
├── style.css           # All theme styles including WooCommerce overrides
├── gon-snack-wp-theme.zip # Ready-to-install theme package
└── README.md            # This file
```

---

## Credits

- Fonts: [Google Fonts](https://fonts.google.com) (Anton, Inter, Poppins)
- Icons: SVG icons designed in-theme
- Product images generated for Snakify branding

---

## License

GNU General Public License v2 or later.

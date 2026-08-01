<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon.png' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$gon_products = gon_get_products();
$gon_slides = wp_json_encode( wp_list_pluck( $gon_products, 'key' ) );
$first      = $gon_products[0];
?>

<main id="main">
<div class="gon-hero-track" style="height: <?php echo esc_attr( count( $gon_products ) * 115 ); ?>vh">
	<section
		class="gon-hero"
		id="home"
		data-slide="0"
		data-slides="<?php echo esc_attr( $gon_slides ); ?>"
		style="--slide-accent: <?php echo esc_attr( $first['size_color'] ); ?>; --slide-text: <?php echo esc_attr( $first['size_text'] ); ?>;"
	>
		<!-- Backgrounds -->
		<?php foreach ( $gon_products as $i => $item ) : ?>
			<div
				class="gon-bg <?php echo $i === 0 ? 'active' : ''; ?>"
				data-flavor="<?php echo esc_attr( $item['key'] ); ?>"
				style="background: <?php echo esc_attr( $item['bg'] ); ?>;"
			></div>
		<?php endforeach; ?>
		<div class="gon-glow"></div>
		<div class="gon-product-glow"></div>
		<div class="gon-particles" aria-hidden="true">
			<?php for ( $p = 0; $p < 30; $p++ ) : ?>
				<span
					class="gon-particle"
					style="--x: <?php echo esc_attr( mt_rand( 5, 95 ) ); ?>%; --y: <?php echo esc_attr( mt_rand( 10, 90 ) ); ?>%; --size: <?php echo esc_attr( mt_rand( 2, 6 ) ); ?>px; --dur: <?php echo esc_attr( mt_rand( 8, 22 ) ); ?>s; --delay: <?php echo esc_attr( mt_rand( 0, 10 ) ); ?>s;"
				></span>
			<?php endfor; ?>
		</div>

		<!-- Big background text -->
		<?php foreach ( $gon_products as $i => $item ) : ?>
			<div
				class="gon-big-text <?php echo $i === 0 ? 'active' : ''; ?>"
				data-flavor="<?php echo esc_attr( $item['key'] ); ?>"
				aria-hidden="true"
			><?php echo esc_html( $item['big_text'] ); ?></div>
		<?php endforeach; ?>

		<!-- Product images -->
		<?php foreach ( $gon_products as $i => $item ) : ?>
			<img
				class="gon-product <?php echo $i === 0 ? 'active' : ''; ?>"
				data-flavor="<?php echo esc_attr( $item['key'] ); ?>"
				src="<?php echo esc_url( $item['image'] ); ?>"
				alt="<?php echo esc_attr( $item['title'] ); ?>"
			>
		<?php endforeach; ?>

		<!-- Navigation -->
		<nav class="gon-nav">
			<a href="#" class="gon-logo">
				<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="3"/>
					<path d="M14 20c0-4 2.5-7 6-7 3.5 0 6 3 6 7s-2.5 7-6 7-6-3-6-7z" fill="currentColor"/>
				</svg>
				Snakify
			</a>

			<div class="gon-nav-links">
				<a href="#home">Home</a>
				<a href="#products">Product</a>
				<a href="#about">About us</a>
				<a class="gon-btn-primary gon-cart-toggle" href="#">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M6 6 5 3H2"/></svg>
					Cart
					<span class="gon-cart-count">0</span>
				</a>
			</div>
		</nav>

		<!-- Top pills -->
		<div class="gon-top-pills">
			<a href="#products" class="gon-pill">Products</a>
			<a href="#contact" class="gon-pill">Contact</a>
		</div>

		<!-- Left content -->
		<?php foreach ( $gon_products as $i => $item ) : ?>
			<?php $first_word = explode( ' ', $item['title'] )[0]; ?>
			<div
				class="gon-content <?php echo $i === 0 ? 'active' : ''; ?>"
				data-flavor="<?php echo esc_attr( $item['key'] ); ?>"
				data-accent="<?php echo esc_attr( $item['size_color'] ); ?>"
				data-text-color="<?php echo esc_attr( $item['size_text'] ); ?>"
				data-cta="View Details"
				data-title="<?php echo esc_attr( $item['title'] ); ?>"
				data-desc="<?php echo esc_attr( $item['desc'] ); ?>"
				data-price="<?php echo esc_attr( $item['price'] ); ?>"
				data-image="<?php echo esc_url( $item['image'] ); ?>"
			>
				<h2><?php echo esc_html( $first_word ); ?>. <span><?php echo esc_html( $item['subtitle'] ); ?></span></h2>
				<p><?php echo esc_html( $item['desc'] ); ?></p>
				<div class="gon-socials">
					<a href="<?php echo esc_url( gon_get_contact( 'gon_facebook' ) ); ?>" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
					<a href="<?php echo esc_url( gon_get_contact( 'gon_tiktok' ) ); ?>" aria-label="TikTok"><svg viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3v12.5a2.5 2.5 0 1 1-2.2-2.75V9.8a5.5 5.5 0 1 0 4.7 5.45V8.55a8.66 8.66 0 0 0 4.27 1.18V6.7z"/></svg></a>
					<a href="<?php echo esc_url( gon_get_contact( 'gon_instagram' ) ); ?>" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm8.4 1.8H7.8a4 4 0 0 0-4 4v8.4a4 4 0 0 0 4 4h8.4a4 4 0 0 0 4-4V7.8a4 4 0 0 0-4-4zM12 7.8a4.2 4.2 0 1 1 0 8.4 4.2 4.2 0 0 1 0-8.4zm5.2-1.6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg></a>
				</div>
				<a class="gon-content-cta js-view-details" href="#" data-flavor="<?php echo esc_attr( $item['key'] ); ?>">
					View Details
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
				</a>
			</div>
		<?php endforeach; ?>

		<!-- Right size selector -->
		<div class="gon-size-selector">
			<div class="gon-size-title">Choose your size</div>
			<div class="gon-size-options">
				<button class="gon-size-btn" data-size="100">100 ml</button>
				<button class="gon-size-btn active" data-size="300">300 ml</button>
				<button class="gon-size-btn" data-size="500">500 ml</button>
			</div>
		</div>

	</section>
</div>

	<section class="gon-section gon-menu" id="products">
		<div class="gon-container">
			<h2 class="gon-section-title gon-animate" data-animate="up">Explore Our Menu</h2>
			<p class="gon-section-subtitle gon-animate" data-animate="up">12 signature shakes crafted for every craving. Tap Order Now on any flavor.</p>

			<div class="gon-grid">
				<?php foreach ( $gon_products as $i => $item ) : ?>
					<div
						class="gon-card gon-animate"
						data-animate="up"
						data-flavor="<?php echo esc_attr( $item['key'] ); ?>"
						style="--delay: <?php echo esc_attr( $i * 80 ); ?>ms; --accent: <?php echo esc_attr( $item['accent'] ); ?>"
					>
						<?php if ( $i === 0 ) : ?>
							<span class="gon-card-badge">Bestseller</span>
						<?php elseif ( $i === 3 ) : ?>
							<span class="gon-card-badge">Fresh</span>
						<?php endif; ?>
						<div class="gon-card-media">
							<img
								class="gon-card-img"
								src="<?php echo esc_url( $item['image'] ); ?>"
								alt="<?php echo esc_attr( $item['title'] ); ?>"
							>
						</div>
						<div class="gon-card-body">
							<div class="gon-card-meta"><?php echo esc_html( $item['subtitle'] ); ?></div>
							<h3><?php echo esc_html( $item['title'] ); ?></h3>
							<p><?php echo esc_html( $item['desc'] ); ?></p>
							<div class="gon-card-footer">
								<span class="gon-card-price"><?php echo esc_html( $item['price'] ); ?></span>
								<a class="gon-card-btn js-quick-view" href="#" data-flavor="<?php echo esc_attr( $item['key'] ); ?>">Order Now</a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
				</div>
		</div>
	</section>

	<section class="gon-section gon-features" id="about">
		<div class="gon-container">
			<h2 class="gon-section-title gon-animate" data-animate="up">Why Snakify?</h2>
			<div class="gon-features-grid">
				<div class="gon-feature gon-animate" data-animate="up" style="--delay: 0ms;">
					<div class="gon-feature-icon">
						<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M24 4v40"/><path d="M4 24h40"/><circle cx="24" cy="24" r="8"/></svg>
					</div>
					<h3>Premium Ingredients</h3>
					<p>Only real fruit, Belgian chocolate, and fresh dairy make the cut.</p>
				</div>
				<div class="gon-feature gon-animate" data-animate="up" style="--delay: 100ms;">
					<div class="gon-feature-icon">
						<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 24c0-8 6-14 12-14s12 6 12 14-6 14-12 14-12-6-12-14z"/><path d="M24 18v12"/><path d="M18 24h12"/></svg>
					</div>
					<h3>Made Fresh Daily</h3>
					<p>Every shake is blended to order, never pre-mixed.</p>
				</div>
				<div class="gon-feature gon-animate" data-animate="up" style="--delay: 200ms;">
					<div class="gon-feature-icon">
						<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 24h32"/><path d="M8 14h32"/><path d="M8 34h32"/></svg>
					</div>
					<h3>10 Sizes</h3>
					<p>From 100 ml to 500 ml, pick the perfect portion every time.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="gon-section gon-cta-bottom" id="contact">
		<div class="gon-container">
			<div class="gon-cta-box gon-animate" data-animate="scale">
				<h2>Craving something sweet?</h2>
				<p>Order your favorite shake today and get it delivered fresh.</p>
				<a class="gon-cta-large" href="#contact">Order Now <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a>
			</div>
		</div>
	</section>

	<footer class="gon-footer gon-footer-premium">
		<div class="gon-container">
			<div class="gon-footer-grid">
				<div class="gon-footer-brand">
					<span class="gon-logo-text"><?php bloginfo( 'name' ); ?></span>
					<p><?php echo esc_html( gon_get_footer_tagline() ); ?></p>
				</div>
				<div class="gon-footer-col">
					<h4>Shop</h4>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/?page_id=' . get_option( 'woocommerce_shop_page_id' ) ) ); ?>">All Products</a></li>
					</ul>
				</div>
				<div class="gon-footer-col">
					<h4>Support</h4>
					<ul>
						<li><a href="#">FAQ</a></li>
						<li><a href="#">Shipping</a></li>
						<li><a href="#">Returns</a></li>
					</ul>
				</div>
				<div class="gon-footer-col">
					<h4>Contact</h4>
					<ul>
						<li><a href="mailto:hello@snakify.com">hello@snakify.com</a></li>
						<li><a href="tel:+1234567890">+1 234 567 890</a></li>
					</ul>
				</div>
			</div>
			<div class="gon-footer-bottom">
				<p><?php echo esc_html( gon_get_footer_copyright() ); ?></p>
				<div class="gon-socials">
					<a href="<?php echo esc_url( gon_get_contact( 'gon_facebook' ) ); ?>" aria-label="Facebook"><svg viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg></a>
					<a href="<?php echo esc_url( gon_get_contact( 'gon_tiktok' ) ); ?>" aria-label="TikTok"><svg viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3v12.5a2.5 2.5 0 1 1-2.2-2.75V9.8a5.5 5.5 0 1 0 4.7 5.45V8.55a8.66 8.66 0 0 0 4.27 1.18V6.7z"/></svg></a>
					<a href="<?php echo esc_url( gon_get_contact( 'gon_instagram' ) ); ?>" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm8.4 1.8H7.8a4 4 0 0 0-4 4v8.4a4 4 0 0 0 4 4h8.4a4 4 0 0 0 4-4V7.8a4 4 0 0 0-4-4zM12 7.8a4.2 4.2 0 1 1 0 8.4 4.2 4.2 0 0 1 0-8.4zm5.2-1.6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/></svg></a>
				</div>
			</div>
		</div>
	</footer>
</main>

<!-- Product detail modal -->
<div class="gon-modal" id="product-modal" aria-hidden="true">
	<div class="gon-modal-backdrop"></div>
	<div class="gon-modal-panel" role="dialog" aria-modal="true">
		<button class="gon-modal-close" aria-label="Close">×</button>
		<div class="gon-modal-media">
			<img class="gon-modal-img" src="" alt="">
		</div>
		<div class="gon-modal-info">
			<h2 class="gon-modal-title"></h2>
			<p class="gon-modal-desc"></p>
			<div class="gon-modal-price"></div>
			<div class="gon-modal-row">
				<span class="gon-modal-label">Size</span>
				<div class="gon-modal-size-options">
					<button class="gon-modal-size" data-size="100">100 ml</button>
					<button class="gon-modal-size active" data-size="300">300 ml</button>
					<button class="gon-modal-size" data-size="500">500 ml</button>
				</div>
			</div>
			<div class="gon-modal-row">
				<span class="gon-modal-label">Quantity</span>
				<div class="gon-qty">
					<button class="gon-qty-btn gon-qty-minus" aria-label="Decrease">−</button>
					<input class="gon-qty-input" type="number" value="1" min="1" max="99">
					<button class="gon-qty-btn gon-qty-plus" aria-label="Increase">+</button>
				</div>
			</div>
			<button class="gon-add-cart" type="button">Add to Cart</button>
		</div>
	</div>
</div>

<!-- Cart drawer -->
<div class="gon-cart" id="cart-drawer" aria-hidden="true">
	<div class="gon-cart-backdrop"></div>
	<div class="gon-cart-panel">
		<div class="gon-cart-header">
			<h3>Your Cart</h3>
			<button class="gon-cart-close" aria-label="Close">×</button>
		</div>
		<div class="gon-cart-items"></div>
		<div class="gon-cart-empty">Your cart is empty.</div>
		<div class="gon-cart-footer">
			<div class="gon-cart-total">Total: <span>$0.00</span></div>
			<button class="gon-checkout">Checkout</button>
		</div>
	</div>
</div>


<?php wp_footer(); ?>
</body>
</html>

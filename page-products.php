<?php
/*
Template Name: Products
*/
$gon_products = gon_get_products();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon.png' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'gon-products-page' ); ?>>
<?php wp_body_open(); ?>

<header class="gon-nav" style="position: relative;">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="gon-logo">
		<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
			<circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="3"/>
			<path d="M14 20c0-4 2.5-7 6-7 3.5 0 6 3 6 7s-2.5 7-6 7-6-3-6-7z" fill="currentColor"/>
		</svg>
		Snakify
	</a>

	<div class="gon-nav-links">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
		<a href="<?php echo esc_url( home_url( '/#products' ) ); ?>">Menu</a>
		<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About</a>
		<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a>
		<a class="gon-btn-primary gon-cart-toggle" href="#">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M6 6 5 3H2"/></svg>
			Cart
			<span class="gon-cart-count">0</span>
		</a>
	</div>
</header>

<main id="main" class="gon-products-main">
	<section class="gon-section gon-products-hero">
		<div class="gon-container">
			<h1 class="gon-products-title">Shop Snakify</h1>
			<p class="gon-products-lead">12 signature shakes, crafted fresh for every craving.</p>
		</div>
	</section>

	<section class="gon-section gon-menu" id="products-grid">
		<div class="gon-container">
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
</main>

<!-- Hidden modal data -->
<div style="display:none;" aria-hidden="true">
	<?php foreach ( $gon_products as $i => $item ) : ?>
		<div
			class="gon-content"
			data-flavor="<?php echo esc_attr( $item['key'] ); ?>"
			data-accent="<?php echo esc_attr( $item['size_color'] ); ?>"
			data-text-color="<?php echo esc_attr( $item['size_text'] ); ?>"
			data-title="<?php echo esc_attr( $item['title'] ); ?>"
			data-desc="<?php echo esc_attr( $item['desc'] ); ?>"
			data-price="<?php echo esc_attr( $item['price'] ); ?>"
			data-image="<?php echo esc_url( $item['image'] ); ?>"
		></div>
	<?php endforeach; ?>
</div>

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
					<li><a href="mailto:<?php echo esc_attr( gon_get_contact( 'gon_email' ) ); ?>"><?php echo esc_html( gon_get_contact( 'gon_email' ) ); ?></a></li>
					<li><a href="tel:<?php echo esc_attr( gon_get_contact( 'gon_phone' ) ); ?>"><?php echo esc_html( gon_get_contact( 'gon_phone' ) ); ?></a></li>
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

<?php wp_footer(); ?>
</body>
</html>

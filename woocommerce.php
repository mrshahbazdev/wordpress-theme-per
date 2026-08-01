<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon.png' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'gon-woocommerce' ); ?>>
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
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop</a>
		<?php endif; ?>
		<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About</a>
		<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">Contact</a>
		<?php
		$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
		$cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
		?>
		<a class="gon-btn-primary gon-cart-toggle" href="<?php echo esc_url( $cart_url ); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9h-12z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/><path d="M6 6 5 3H2"/></svg>
			Cart
			<span class="gon-cart-count"><?php echo esc_html( $cart_count ); ?></span>
		</a>
	</div>
</header>

<?php
$gon_single = is_singular( 'product' );
?>
<main id="main" class="gon-wc-main<?php echo $gon_single ? ' gon-wc-main--single' : ''; ?>">
	<div class="gon-container<?php echo $gon_single ? ' gon-container--wide' : ''; ?>">
		<?php woocommerce_content(); ?>
	</div>
</main>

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
					<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">All Products</a></li>
					<li><a href="<?php echo esc_url( wc_get_page_permalink( 'cart' ) ); ?>">Cart</a></li>
					<?php endif; ?>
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

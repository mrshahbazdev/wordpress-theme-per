<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( post_password_required() ) {
	echo get_the_password_form();
	return;
}
?>
<div id="gon-product-wrap">
	<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'gon-new-product', $product ); ?>>
		<div class="gon-new-product__hero">
			<div class="gon-new-product__gallery">
				<div class="gon-new-product__gallery-glow"></div>
				<?php woocommerce_show_product_images(); ?>
			</div>

			<div class="gon-new-product__summary">
				<div class="gon-new-product__top">
					<a class="gon-new-product__back" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/></svg>
						Back to shop
					</a>
					<?php if ( function_exists( 'wc_get_product_category_list' ) ) : ?>
					<span class="gon-new-product__cat"><?php echo wc_get_product_category_list( $product->get_id(), ', ' ); ?></span>
					<?php endif; ?>
				</div>

				<h1 class="gon-new-product__title"><?php the_title(); ?></h1>
				<div class="gon-new-product__price"><?php echo $product->get_price_html(); ?></div>

				<?php if ( $product->get_short_description() ) : ?>
				<div class="gon-new-product__desc">
					<?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?>
				</div>
				<?php endif; ?>

				<?php woocommerce_template_single_add_to_cart(); ?>

				<div class="gon-new-product__trust">
					<span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
						Free shipping
					</span>
					<span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
						Fresh ingredients
					</span>
					<span>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
						Ready in 5 min
					</span>
				</div>

				<div class="gon-new-product__meta">
					<?php woocommerce_template_single_meta(); ?>
				</div>
			</div>
		</div>

		<div class="gon-new-product__details">
			<?php woocommerce_output_product_data_tabs(); ?>
		</div>

		<div class="gon-new-product__related">
			<?php woocommerce_output_related_products(); ?>
		</div>
	</div>
</div>

<?php
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/hero-products.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', [ 'script', 'style' ] );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
} );

add_action( 'woocommerce_single_product_summary', function () {
	echo '<div class="trust-badges"><span>Free shipping</span><span>Fresh ingredients</span><span>Ready in 5 min</span></div>';
}, 35 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'gon-snack-fonts',
		'https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'gon-snack-style',
		get_stylesheet_uri(),
		[ 'gon-snack-fonts' ],
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'gon-snack-main',
		get_template_directory_uri() . '/assets/main.js',
		[],
		wp_get_theme()->get( 'Version' ),
		true
	);
} );

function gon_get_products() {
	$posts = get_posts( [
		'post_type'      => 'hero_product',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	] );

	if ( ! $posts ) {
		return gon_get_default_products();
	}

	$products = [];
	foreach ( $posts as $post ) {
		$meta = gon_get_hero_product_meta( $post->ID );
		$key  = $meta['key'] ?: sanitize_title( $post->post_title );

		$image = get_the_post_thumbnail_url( $post->ID, 'full' );
		if ( ! $image ) {
			$image = get_template_directory_uri() . '/assets/product-' . $key . '-cut.png';
		}

		$products[] = [
			'key'        => $key,
			'title'      => $post->post_title,
			'subtitle'   => $meta['subtitle'],
			'desc'       => $post->post_content ?: $meta['desc'],
			'price'      => $meta['price'],
			'accent'     => $meta['accent'],
			'big_text'   => $meta['big_text'] ?: strtoupper( $post->post_title ),
			'image'      => $image,
			'bg'         => $meta['bg'],
			'size_color' => $meta['size_color'],
			'size_text'  => $meta['size_text'],
			'cta'        => $meta['cta'],
		];
	}

	return $products;
}

function gon_get_default_products() {
	return [
		[
			'key'         => 'chocolate',
			'title'       => 'Chocolate Deluxe',
			'subtitle'    => 'Pure Indulgence.',
			'desc'        => 'Rich chocolate cream blended with Oreo crumbles for a smooth, unforgettable treat.',
			'price'       => '$6.99',
			'accent'      => '#7a4a35',
			'big_text'    => 'CHOCOLATE',
			'image'       => get_template_directory_uri() . '/assets/product-chocolate-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #2a1812 0%, #1f0e08 35%, #0a0503 100%)',
			'size_color'  => '#7cb342',
			'size_text'   => '#1a0f0a',
			'cta'         => 'Explore Menu',
		],
		[
			'key'         => 'berry',
			'title'       => 'Berry Blast',
			'subtitle'    => 'Pure Goodness.',
			'desc'        => 'A delightful fusion of juicy berries, smooth cream, and cake crumbles.',
			'price'       => '$7.49',
			'accent'      => '#a32b5e',
			'big_text'    => 'BERRY',
			'image'       => get_template_directory_uri() . '/assets/product-berry-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #700d2b 0%, #600421 35%, #24030f 100%)',
			'size_color'  => '#e91e63',
			'size_text'   => '#ffffff',
			'cta'         => 'Order Berry',
		],
		[
			'key'         => 'oreo',
			'title'       => 'Oreo Crunch',
			'subtitle'    => 'Cookie Rush.',
			'desc'        => 'Cookie bits blended in creamy vanilla with a crunchy chocolate finish.',
			'price'       => '$6.49',
			'accent'      => '#5c3a2a',
			'big_text'    => 'OREO',
			'image'       => get_template_directory_uri() . '/assets/product-oreo-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #3e271d 0%, #2a1812 35%, #0a0503 100%)',
			'size_color'  => '#8d6e63',
			'size_text'   => '#ffffff',
			'cta'         => 'Order Oreo',
		],
		[
			'key'         => 'strawberry',
			'title'       => 'Strawberry Dream',
			'subtitle'    => 'Fresh & Fruity.',
			'desc'        => 'Fresh strawberries with a whipped topping and a dreamy pink swirl.',
			'price'       => '$6.99',
			'accent'      => '#d63384',
			'big_text'    => 'STRAWBERRY',
			'image'       => get_template_directory_uri() . '/assets/product-strawberry-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #7a1a3a 0%, #5a0f29 35%, #24030f 100%)',
			'size_color'  => '#ff4081',
			'size_text'   => '#ffffff',
			'cta'         => 'Order Strawberry',
		],
		[
			'key'         => 'caramel',
			'title'       => 'Caramel Swirl',
			'subtitle'    => 'Buttery Bliss.',
			'desc'        => 'Buttery caramel ribbons in milk cream, sweet and silky.',
			'price'       => '$6.79',
			'accent'      => '#b86d29',
			'big_text'    => 'CARAMEL',
			'image'       => get_template_directory_uri() . '/assets/product-caramel-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #7a3e10 0%, #4a2408 35%, #0a0503 100%)',
			'size_color'  => '#ff9800',
			'size_text'   => '#1a0f0a',
			'cta'         => 'Order Caramel',
		],
		[
			'key'         => 'mocha',
			'title'       => 'Hazelnut Mocha',
			'subtitle'    => 'Coffee Kick.',
			'desc'        => 'Coffee, hazelnut and cocoa perfection for a bold energy boost.',
			'price'       => '$7.29',
			'accent'      => '#7c5434',
			'big_text'    => 'MOCHA',
			'image'       => get_template_directory_uri() . '/assets/product-mocha-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #4a2e1f 0%, #2e1b12 35%, #0a0503 100%)',
			'size_color'  => '#795548',
			'size_text'   => '#ffffff',
			'cta'         => 'Order Mocha',
		],
		[
			'key'         => 'mango',
			'title'       => 'Mango Tango',
			'subtitle'    => 'Tropical Vibes.',
			'desc'        => 'Tropical mango pulp over a creamy base, sunshine in a bottle.',
			'price'       => '$6.89',
			'accent'      => '#d97b16',
			'big_text'    => 'MANGO',
			'image'       => get_template_directory_uri() . '/assets/product-mango-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #a65e08 0%, #6e3c05 35%, #0a0503 100%)',
			'size_color'  => '#ff9800',
			'size_text'   => '#1a0f0a',
			'cta'         => 'Order Mango',
		],
		[
			'key'         => 'banana',
			'title'       => 'Banana Shake',
			'subtitle'    => 'Creamy Dream.',
			'desc'        => 'Ripe bananas blended with honey and cream for a mellow treat.',
			'price'       => '$6.29',
			'accent'      => '#e0a820',
			'big_text'    => 'BANANA',
			'image'       => get_template_directory_uri() . '/assets/product-banana-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #8a6b12 0%, #5a4609 35%, #0a0503 100%)',
			'size_color'  => '#ffeb3b',
			'size_text'   => '#1a0f0a',
			'cta'         => 'Order Banana',
		],
		[
			'key'         => 'vanilla',
			'title'       => 'Vanilla Cloud',
			'subtitle'    => 'Classic Comfort.',
			'desc'        => 'Classic vanilla bean cream with soft foam and a hint of sweetness.',
			'price'       => '$5.99',
			'accent'      => '#d2b48c',
			'big_text'    => 'VANILLA',
			'image'       => get_template_directory_uri() . '/assets/product-vanilla-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #6b5b4f 0%, #4a3f37 35%, #0a0503 100%)',
			'size_color'  => '#fff9c4',
			'size_text'   => '#1a0f0a',
			'cta'         => 'Order Vanilla',
		],
		[
			'key'         => 'cookie',
			'title'       => 'Cookie Dough',
			'subtitle'    => 'Edible Joy.',
			'desc'        => 'Chunks of edible cookie dough in every sip, a dessert lover\'s dream.',
			'price'       => '$7.49',
			'accent'      => '#8d6e63',
			'big_text'    => 'COOKIE',
			'image'       => get_template_directory_uri() . '/assets/product-cookie-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #5c4034 0%, #3a2720 35%, #0a0503 100%)',
			'size_color'  => '#a1887f',
			'size_text'   => '#1a0f0a',
			'cta'         => 'Order Cookie',
		],
		[
			'key'         => 'peanut',
			'title'       => 'Peanut Butter Cup',
			'subtitle'    => 'Nutty Indulgence.',
			'desc'        => 'Creamy peanut butter with chocolate drizzle and a salty-sweet balance.',
			'price'       => '$7.29',
			'accent'      => '#8b5a2b',
			'big_text'    => 'PEANUT',
			'image'       => get_template_directory_uri() . '/assets/product-peanut-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #5c3a1e 0%, #3a2310 35%, #0a0503 100%)',
			'size_color'  => '#8d6e63',
			'size_text'   => '#ffffff',
			'cta'         => 'Order Peanut',
		],
		[
			'key'         => 'mint',
			'title'       => 'Mint Choco Chip',
			'subtitle'    => 'Cool Treat.',
			'desc'        => 'Cool mint cream loaded with dark chocolate chips for a refreshing bite.',
			'price'       => '$6.99',
			'accent'      => '#4a8b6a',
			'big_text'    => 'MINT',
			'image'       => get_template_directory_uri() . '/assets/product-mint-cut.png',
			'bg'          => 'radial-gradient(circle at 50% 45%, #1e4a3a 0%, #122e23 35%, #0a0503 100%)',
			'size_color'  => '#4caf50',
			'size_text'   => '#ffffff',
			'cta'         => 'Order Mint',
		],
	];
}

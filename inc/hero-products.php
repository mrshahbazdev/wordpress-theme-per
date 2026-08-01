<?php

add_action( 'init', function () {
	$labels = [
		'name'               => __( 'Hero Products', 'gon-snack' ),
		'singular_name'      => __( 'Hero Product', 'gon-snack' ),
		'add_new'            => __( 'Add New', 'gon-snack' ),
		'add_new_item'       => __( 'Add New Hero Product', 'gon-snack' ),
		'edit_item'          => __( 'Edit Hero Product', 'gon-snack' ),
		'new_item'           => __( 'New Hero Product', 'gon-snack' ),
		'view_item'          => __( 'View Hero Product', 'gon-snack' ),
		'search_items'       => __( 'Search Hero Products', 'gon-snack' ),
		'not_found'          => __( 'No hero products found', 'gon-snack' ),
		'not_found_in_trash' => __( 'No hero products found in trash', 'gon-snack' ),
		'menu_name'          => __( 'Hero Products', 'gon-snack' ),
	];

	register_post_type( 'hero_product', [
		'labels'          => $labels,
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-star-filled',
		'supports'        => [ 'title', 'editor', 'thumbnail', 'page-attributes' ],
		'hierarchical'    => false,
		'has_archive'     => false,
		'rewrite'         => false,
		'capability_type' => 'post',
	] );
} );

add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'gon_hero_product_meta',
		__( 'Hero Product Details', 'gon-snack' ),
		'gon_render_hero_product_meta',
		'hero_product',
		'normal',
		'high'
	);
} );

function gon_render_hero_product_meta( $post ) {
	wp_nonce_field( 'gon_hero_product_meta', 'gon_hero_product_nonce' );
	$fields = gon_get_hero_product_meta( $post->ID );
	?>
	<style>
		.gon-meta-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
		.gon-meta-field { display: flex; flex-direction: column; gap: 6px; }
		.gon-meta-field.full { grid-column: 1 / -1; }
		.gon-meta-field label { font-weight: 600; }
		.gon-meta-field input[type="text"],
		.gon-meta-field input[type="color"],
		.gon-meta-field textarea,
		.gon-meta-field select {
			padding: 8px 10px;
			border: 1px solid #c3c4c7;
			border-radius: 4px;
		}
		.gon-meta-field textarea { min-height: 80px; }
		.gon-meta-help { color: #666; font-size: 12px; }
	</style>
	<div class="gon-meta-grid">
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Product Key', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_key" value="<?php echo esc_attr( $fields['key'] ); ?>">
			<span class="gon-meta-help">Unique ID (e.g. chocolate, berry). Used for internal reference and image fallback.</span>
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Subtitle', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_subtitle" value="<?php echo esc_attr( $fields['subtitle'] ); ?>">
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Price', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_price" value="<?php echo esc_attr( $fields['price'] ); ?>">
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Big Text', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_big_text" value="<?php echo esc_attr( $fields['big_text'] ); ?>">
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Accent Color', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_accent" value="<?php echo esc_attr( $fields['accent'] ); ?>">
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Size Button Color', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_size_color" value="<?php echo esc_attr( $fields['size_color'] ); ?>">
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'Size Button Text Color', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_size_text" value="<?php echo esc_attr( $fields['size_text'] ); ?>">
		</div>
		<div class="gon-meta-field">
			<label><?php esc_html_e( 'CTA Text', 'gon-snack' ); ?></label>
			<input type="text" name="gon_hero_cta" value="<?php echo esc_attr( $fields['cta'] ); ?>">
		</div>
		<div class="gon-meta-field full">
			<label><?php esc_html_e( 'Background Gradient', 'gon-snack' ); ?></label>
			<textarea name="gon_hero_bg"><?php echo esc_textarea( $fields['bg'] ); ?></textarea>
			<span class="gon-meta-help">CSS background value for the slide.</span>
		</div>
		<div class="gon-meta-field full">
			<label><?php esc_html_e( 'Description', 'gon-snack' ); ?></label>
			<span class="gon-meta-help">Use the main editor above for the product description.</span>
		</div>
	</div>
	<?php
}

function gon_get_hero_product_meta( $post_id ) {
	$defaults = [
		'key'        => '',
		'subtitle'   => '',
		'price'      => '',
		'big_text'   => '',
		'accent'     => '#7a4a35',
		'bg'         => 'radial-gradient(circle at 50% 45%, #2a1812 0%, #1f0e08 35%, #0a0503 100%)',
		'size_color' => '#7cb342',
		'size_text'  => '#1a0f0a',
		'cta'        => 'Explore Menu',
	];
	$meta = get_post_meta( $post_id, '_gon_hero_product', true );
	if ( ! is_array( $meta ) ) {
		$meta = [];
	}
	return wp_parse_args( $meta, $defaults );
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['gon_hero_product_nonce'] ) || ! wp_verify_nonce( $_POST['gon_hero_product_nonce'], 'gon_hero_product_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( get_post_type( $post_id ) !== 'hero_product' ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$meta = [
		'key'        => sanitize_text_field( $_POST['gon_hero_key'] ?? '' ),
		'subtitle'   => sanitize_text_field( $_POST['gon_hero_subtitle'] ?? '' ),
		'price'      => sanitize_text_field( $_POST['gon_hero_price'] ?? '' ),
		'big_text'   => sanitize_text_field( $_POST['gon_hero_big_text'] ?? '' ),
		'accent'     => sanitize_text_field( $_POST['gon_hero_accent'] ?? '' ),
		'bg'         => sanitize_textarea_field( $_POST['gon_hero_bg'] ?? '' ),
		'size_color' => sanitize_text_field( $_POST['gon_hero_size_color'] ?? '' ),
		'size_text'  => sanitize_text_field( $_POST['gon_hero_size_text'] ?? '' ),
		'cta'        => sanitize_text_field( $_POST['gon_hero_cta'] ?? '' ),
	];
	update_post_meta( $post_id, '_gon_hero_product', $meta );
} );

function gon_seed_hero_products() {
	$seeded = get_option( 'gon_hero_products_seeded' );
	if ( $seeded ) {
		return;
	}

	$defaults = [
		[
			'key' => 'chocolate', 'title' => 'Chocolate Deluxe', 'subtitle' => 'Pure Indulgence.', 'desc' => 'Rich chocolate cream blended with Oreo crumbles for a smooth, unforgettable treat.', 'price' => '$6.99', 'accent' => '#7a4a35', 'big_text' => 'CHOCOLATE', 'image' => 'product-chocolate-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #2a1812 0%, #1f0e08 35%, #0a0503 100%)', 'size_color' => '#7cb342', 'size_text' => '#1a0f0a', 'cta' => 'Explore Menu',
		],
		[
			'key' => 'berry', 'title' => 'Berry Blast', 'subtitle' => 'Pure Goodness.', 'desc' => 'A delightful fusion of juicy berries, smooth cream, and cake crumbles.', 'price' => '$7.49', 'accent' => '#a32b5e', 'big_text' => 'BERRY', 'image' => 'product-berry-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #700d2b 0%, #600421 35%, #24030f 100%)', 'size_color' => '#e91e63', 'size_text' => '#ffffff', 'cta' => 'Order Berry',
		],
		[
			'key' => 'oreo', 'title' => 'Oreo Crunch', 'subtitle' => 'Cookie Rush.', 'desc' => 'Cookie bits blended in creamy vanilla with a crunchy chocolate finish.', 'price' => '$6.49', 'accent' => '#5c3a2a', 'big_text' => 'OREO', 'image' => 'product-oreo-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #3e271d 0%, #2a1812 35%, #0a0503 100%)', 'size_color' => '#8d6e63', 'size_text' => '#ffffff', 'cta' => 'Order Oreo',
		],
		[
			'key' => 'strawberry', 'title' => 'Strawberry Dream', 'subtitle' => 'Fresh & Fruity.', 'desc' => 'Fresh strawberries with a whipped topping and a dreamy pink swirl.', 'price' => '$6.99', 'accent' => '#d63384', 'big_text' => 'STRAWBERRY', 'image' => 'product-strawberry-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #7a1a3a 0%, #5a0f29 35%, #24030f 100%)', 'size_color' => '#ff4081', 'size_text' => '#ffffff', 'cta' => 'Order Strawberry',
		],
		[
			'key' => 'caramel', 'title' => 'Caramel Swirl', 'subtitle' => 'Buttery Bliss.', 'desc' => 'Buttery caramel ribbons in milk cream, sweet and silky.', 'price' => '$6.79', 'accent' => '#b86d29', 'big_text' => 'CARAMEL', 'image' => 'product-caramel-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #7a3e10 0%, #4a2408 35%, #0a0503 100%)', 'size_color' => '#ff9800', 'size_text' => '#1a0f0a', 'cta' => 'Order Caramel',
		],
		[
			'key' => 'mocha', 'title' => 'Hazelnut Mocha', 'subtitle' => 'Coffee Kick.', 'desc' => 'Coffee, hazelnut and cocoa perfection for a bold energy boost.', 'price' => '$7.29', 'accent' => '#7c5434', 'big_text' => 'MOCHA', 'image' => 'product-mocha-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #4a2e1f 0%, #2e1b12 35%, #0a0503 100%)', 'size_color' => '#795548', 'size_text' => '#ffffff', 'cta' => 'Order Mocha',
		],
		[
			'key' => 'mango', 'title' => 'Mango Tango', 'subtitle' => 'Tropical Vibes.', 'desc' => 'Tropical mango pulp over a creamy base, sunshine in a bottle.', 'price' => '$6.89', 'accent' => '#d97b16', 'big_text' => 'MANGO', 'image' => 'product-mango-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #a65e08 0%, #6e3c05 35%, #0a0503 100%)', 'size_color' => '#ff9800', 'size_text' => '#1a0f0a', 'cta' => 'Order Mango',
		],
		[
			'key' => 'banana', 'title' => 'Banana Shake', 'subtitle' => 'Creamy Dream.', 'desc' => 'Ripe bananas blended with honey and cream for a mellow treat.', 'price' => '$6.29', 'accent' => '#e0a820', 'big_text' => 'BANANA', 'image' => 'product-banana-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #8a6b12 0%, #5a4609 35%, #0a0503 100%)', 'size_color' => '#ffeb3b', 'size_text' => '#1a0f0a', 'cta' => 'Order Banana',
		],
		[
			'key' => 'vanilla', 'title' => 'Vanilla Cloud', 'subtitle' => 'Classic Comfort.', 'desc' => 'Classic vanilla bean cream with soft foam and a hint of sweetness.', 'price' => '$5.99', 'accent' => '#d2b48c', 'big_text' => 'VANILLA', 'image' => 'product-vanilla-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #6b5b4f 0%, #4a3f37 35%, #0a0503 100%)', 'size_color' => '#fff9c4', 'size_text' => '#1a0f0a', 'cta' => 'Order Vanilla',
		],
		[
			'key' => 'cookie', 'title' => 'Cookie Dough', 'subtitle' => 'Edible Joy.', 'desc' => 'Chunks of edible cookie dough in every sip, a dessert lover\'s dream.', 'price' => '$7.49', 'accent' => '#8d6e63', 'big_text' => 'COOKIE', 'image' => 'product-cookie-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #5c4034 0%, #3a2720 35%, #0a0503 100%)', 'size_color' => '#a1887f', 'size_text' => '#1a0f0a', 'cta' => 'Order Cookie',
		],
		[
			'key' => 'peanut', 'title' => 'Peanut Butter Cup', 'subtitle' => 'Nutty Indulgence.', 'desc' => 'Creamy peanut butter with chocolate drizzle and a salty-sweet balance.', 'price' => '$7.29', 'accent' => '#8b5a2b', 'big_text' => 'PEANUT', 'image' => 'product-peanut-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #5c3a1e 0%, #3a2310 35%, #0a0503 100%)', 'size_color' => '#8d6e63', 'size_text' => '#ffffff', 'cta' => 'Order Peanut',
		],
		[
			'key' => 'mint', 'title' => 'Mint Choco Chip', 'subtitle' => 'Cool Treat.', 'desc' => 'Cool mint cream loaded with dark chocolate chips for a refreshing bite.', 'price' => '$6.99', 'accent' => '#4a8b6a', 'big_text' => 'MINT', 'image' => 'product-mint-cut.png', 'bg' => 'radial-gradient(circle at 50% 45%, #1e4a3a 0%, #122e23 35%, #0a0503 100%)', 'size_color' => '#4caf50', 'size_text' => '#ffffff', 'cta' => 'Order Mint',
		],
	];

	foreach ( $defaults as $item ) {
		$existing = get_posts( [
			'post_type'      => 'hero_product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_key'       => '_gon_hero_product_key',
			'meta_value'     => $item['key'],
		] );
		if ( $existing ) {
			continue;
		}

		$post_id = wp_insert_post( [
			'post_type'    => 'hero_product',
			'post_title'   => $item['title'],
			'post_content' => $item['desc'],
			'post_status'  => 'publish',
			'post_name'    => $item['key'],
		] );
		if ( is_wp_error( $post_id ) ) {
			continue;
		}

		update_post_meta( $post_id, '_gon_hero_product_key', $item['key'] );
		update_post_meta( $post_id, '_gon_hero_product', [
			'key'        => $item['key'],
			'subtitle'   => $item['subtitle'],
			'price'      => $item['price'],
			'big_text'   => $item['big_text'],
			'accent'     => $item['accent'],
			'bg'         => $item['bg'],
			'size_color' => $item['size_color'],
			'size_text'  => $item['size_text'],
			'cta'        => $item['cta'],
		] );

		$image_path = get_template_directory() . '/assets/' . $item['image'];
		if ( file_exists( $image_path ) ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			$filetype = wp_check_filetype( basename( $image_path ), null );
			$upload   = wp_upload_bits( basename( $image_path ), null, file_get_contents( $image_path ) );
			if ( ! empty( $upload['error'] ) ) {
				continue;
			}

			$attachment = [
				'post_mime_type' => $filetype['type'],
				'post_title'     => sanitize_file_name( basename( $image_path ) ),
				'post_content'   => '',
				'post_status'    => 'inherit',
			];
			$attach_id = wp_insert_attachment( $attachment, $upload['file'], $post_id );
			if ( ! is_wp_error( $attach_id ) ) {
				$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
				wp_update_attachment_metadata( $attach_id, $attach_data );
				set_post_thumbnail( $post_id, $attach_id );
			}
		}
	}

	update_option( 'gon_hero_products_seeded', 1 );
}

add_action( 'after_switch_theme', 'gon_seed_hero_products' );

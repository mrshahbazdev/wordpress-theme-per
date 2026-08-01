<?php

add_action( 'after_setup_theme', function () {
	add_theme_support( 'custom-logo', [
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
} );

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_panel( 'gon_theme_panel', [
		'title'    => __( 'Snakify Theme Options', 'gon-snack' ),
		'priority' => 30,
	] );

	$wp_customize->add_section( 'gon_footer_section', [
		'title'    => __( 'Footer', 'gon-snack' ),
		'panel'    => 'gon_theme_panel',
		'priority' => 10,
	] );

	$wp_customize->add_setting( 'gon_footer_tagline', [
		'default'           => 'Premium milkshakes crafted for every craving. Order fresh, delivered fast.',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	] );
	$wp_customize->add_control( 'gon_footer_tagline', [
		'label'   => __( 'Footer Tagline', 'gon-snack' ),
		'section' => 'gon_footer_section',
		'type'    => 'text',
	] );

	$wp_customize->add_setting( 'gon_footer_copyright', [
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	] );
	$wp_customize->add_control( 'gon_footer_copyright', [
		'label'       => __( 'Footer Copyright', 'gon-snack' ),
		'section'     => 'gon_footer_section',
		'type'        => 'text',
		'description' => __( 'Leave empty to use current year + Snakify.', 'gon-snack' ),
	] );

	$wp_customize->add_section( 'gon_contact_section', [
		'title'    => __( 'Contact & Socials', 'gon-snack' ),
		'panel'    => 'gon_theme_panel',
		'priority' => 20,
	] );

	$contact_fields = [
		'gon_email'      => [ 'label' => __( 'Email', 'gon-snack' ), 'default' => 'hello@snakify.com', 'type' => 'email' ],
		'gon_phone'      => [ 'label' => __( 'Phone', 'gon-snack' ), 'default' => '+1 234 567 890', 'type' => 'text' ],
		'gon_facebook'   => [ 'label' => __( 'Facebook URL', 'gon-snack' ), 'default' => '#', 'type' => 'url' ],
		'gon_tiktok'     => [ 'label' => __( 'TikTok URL', 'gon-snack' ), 'default' => '#', 'type' => 'url' ],
		'gon_instagram'  => [ 'label' => __( 'Instagram URL', 'gon-snack' ), 'default' => '#', 'type' => 'url' ],
	];

	foreach ( $contact_fields as $key => $field ) {
		$sanitize = $field['type'] === 'email' ? 'sanitize_email' : ( $field['type'] === 'url' ? 'esc_url_raw' : 'sanitize_text_field' );
		$wp_customize->add_setting( $key, [
			'default'           => $field['default'],
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		] );
		$wp_customize->add_control( $key, [
			'label'   => $field['label'],
			'section' => 'gon_contact_section',
			'type'    => $field['type'] === 'email' ? 'email' : ( $field['type'] === 'url' ? 'url' : 'text' ),
		] );
	}

} );

function gon_get_footer_tagline() {
	return get_theme_mod( 'gon_footer_tagline', 'Premium milkshakes crafted for every craving. Order fresh, delivered fast.' );
}

function gon_get_footer_copyright() {
	$copy = get_theme_mod( 'gon_footer_copyright' );
	return $copy ? $copy : '© ' . gmdate( 'Y' ) . ' Snakify. All rights reserved.';
}

function gon_get_contact( $key ) {
	$defaults = [
		'gon_email'     => 'hello@snakify.com',
		'gon_phone'     => '+1 234 567 890',
		'gon_facebook'  => '#',
		'gon_tiktok'    => '#',
		'gon_instagram' => '#',
	];
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

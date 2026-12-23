<?php
/**
 * Theme supports, menus, image sizes, block styles.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'rakutex', RAKUTEX_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'editor-styles' );
		add_editor_style( array( 'assets/css/fonts.css', 'assets/css/tokens.css', 'assets/css/components.css' ) );
		remove_theme_support( 'core-block-patterns' );

		register_nav_menus(
			array(
				'primary'         => __( 'Primary (header)', 'rakutex' ),
				'footer_explore'  => __( 'Footer — Explore', 'rakutex' ),
				'footer_products' => __( 'Footer — What we source', 'rakutex' ),
			)
		);

		add_image_size( 'rt-card', 720, 450, true );     // 16:10 product / category cards.
		add_image_size( 'rt-portrait', 720, 900, true ); // 4:5 leader portraits.
		add_image_size( 'rt-hero', 920, 1150, true );    // 4:5 arch hero image.
	}
);

add_action(
	'init',
	function () {
		// Default button = gold (theme.json elements.button); core already provides "Outline" (is-style-outline).
		foreach ( array(
			'olive' => __( 'Olive', 'rakutex' ),
			'ghost' => __( 'Ghost (on olive)', 'rakutex' ),
		) as $slug => $label ) {
			register_block_style( 'core/button', array( 'name' => $slug, 'label' => $label ) );
		}
		register_block_pattern_category( 'rakutex', array( 'label' => __( 'Raku Tex', 'rakutex' ) ) );
	}
);

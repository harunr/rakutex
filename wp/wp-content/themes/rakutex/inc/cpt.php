<?php
/**
 * Content types: product categories, leaders, certifications.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'rakutex_register_content_types' );

/**
 * Register post types and taxonomy.
 */
function rakutex_register_content_types(): void {
	register_post_type(
		'rt_category',
		array(
			'labels'       => array(
				'name'          => __( 'Product categories', 'rakutex' ),
				'singular_name' => __( 'Product category', 'rakutex' ),
				'add_new_item'  => __( 'Add product category', 'rakutex' ),
				'edit_item'     => __( 'Edit product category', 'rakutex' ),
			),
			'public'       => true,
			'has_archive'  => false, // The /products/ page lists categories with the rakutex/category-grid block.
			'rewrite'      => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-tag',
			'menu_position' => 20,
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ),
		)
	);

	register_taxonomy(
		'rt_family',
		'rt_category',
		array(
			'labels'            => array(
				'name'          => __( 'Product families', 'rakutex' ),
				'singular_name' => __( 'Product family', 'rakutex' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => true,
		)
	);

	register_post_type(
		'rt_leader',
		array(
			'labels'             => array(
				'name'          => __( 'Leaders', 'rakutex' ),
				'singular_name' => __( 'Leader', 'rakutex' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'publicly_queryable' => false,
			'menu_icon'          => 'dashicons-businessperson',
			'menu_position'      => 21,
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'page-attributes' ),
		)
	);

	register_post_type(
		'rt_certification',
		array(
			'labels'             => array(
				'name'          => __( 'Certifications', 'rakutex' ),
				'singular_name' => __( 'Certification', 'rakutex' ),
			),
			'public'             => false,
			'show_ui'            => true,
			'publicly_queryable' => false,
			'menu_icon'          => 'dashicons-awards',
			'menu_position'      => 22,
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'page-attributes' ),
		)
	);
}

/** Seed the four product families once, and flush rewrites on theme activation. */
add_action(
	'after_switch_theme',
	function () {
		rakutex_register_content_types();
		foreach ( array( 'Knit', 'Woven', 'Sweater', 'Lifestyle' ) as $family ) {
			if ( ! term_exists( $family, 'rt_family' ) ) {
				wp_insert_term( $family, 'rt_family' );
			}
		}
		flush_rewrite_rules();
	}
);

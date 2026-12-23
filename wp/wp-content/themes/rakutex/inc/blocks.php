<?php
/**
 * Registers every ACF block in /blocks/<name>/block.json under the "Raku Tex" inserter category.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'block_categories_all',
	function ( array $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'rakutex',
				'title' => __( 'Raku Tex', 'rakutex' ),
				'icon'  => null,
			)
		);
		return $categories;
	}
);

add_action(
	'init',
	function () {
		if ( ! function_exists( 'acf_register_block_type' ) ) {
			return; // ACF Pro inactive: blocks stay unregistered instead of fatalling.
		}
		foreach ( glob( RAKUTEX_DIR . '/blocks/*/block.json' ) as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
);

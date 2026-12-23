<?php
/**
 * Registers every native Gutenberg block in /blocks/<name>/block.json under the "Raku Tex" category.
 * Uses WordPress core register_block_type() + shared vanilla-JS editor UI (no ACF Pro required).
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
		wp_register_script(
			'rakutex-blocks-editor',
			RAKUTEX_URI . '/assets/js/blocks-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			RAKUTEX_VERSION,
			true
		);

		wp_localize_script(
			'rakutex-blocks-editor',
			'rakutexBlocksData',
			array(
				'icons'    => rakutex_available_icons(),
				'themeUri' => RAKUTEX_URI,
			)
		);

		foreach ( glob( RAKUTEX_DIR . '/blocks/*/block.json' ) as $block_json ) {
			register_block_type( dirname( $block_json ) );
		}
	}
);

/**
 * Helper for block render templates: read attribute with fallback.
 *
 * @param array  $attributes Block attributes.
 * @param string $key        Attribute key.
 * @param mixed  $default    Default value.
 * @return mixed
 */
function rakutex_attr( array $attributes, string $key, $default = '' ) {
	if ( isset( $attributes[ $key ] ) && '' !== $attributes[ $key ] && null !== $attributes[ $key ] ) {
		return $attributes[ $key ];
	}
	return $default;
}

<?php
/**
 * Front-end assets. Fonts load from theme.json (fontFace), so no font CSS is enqueued here.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'rakutex-fonts', RAKUTEX_URI . '/assets/css/fonts.css', array(), RAKUTEX_VERSION );
		wp_enqueue_style( 'rakutex-tokens', RAKUTEX_URI . '/assets/css/tokens.css', array( 'rakutex-fonts' ), RAKUTEX_VERSION );
		wp_enqueue_style( 'rakutex-components', RAKUTEX_URI . '/assets/css/components.css', array( 'rakutex-tokens' ), RAKUTEX_VERSION );
		wp_enqueue_script(
			'rakutex-site',
			RAKUTEX_URI . '/assets/js/site.js',
			array(),
			RAKUTEX_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

/** Preload the display font used by every hero heading (LCP). */
add_action(
	'wp_head',
	function () {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( RAKUTEX_URI . '/assets/fonts/newsreader-500.woff2' )
		);
	},
	1
);

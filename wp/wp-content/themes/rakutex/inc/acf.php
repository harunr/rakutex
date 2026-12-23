<?php
/**
 * ACF Pro: local JSON sync and the Company settings options page.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'acf/settings/save_json',
	function () {
		return RAKUTEX_DIR . '/acf-json';
	}
);

add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		$paths[] = RAKUTEX_DIR . '/acf-json';
		return $paths;
	}
);

add_action(
	'acf/init',
	function () {
		if ( function_exists( 'acf_add_options_page' ) ) {
			acf_add_options_page(
				array(
					'page_title' => __( 'Company settings', 'rakutex' ),
					'menu_title' => __( 'Raku Tex', 'rakutex' ),
					'menu_slug'  => 'rakutex-company',
					'capability' => 'edit_pages',
					'icon_url'   => 'dashicons-store',
					'position'   => 2,
					'redirect'   => false,
				)
			);
		}
	}
);

/** Tell admins the theme needs ACF Pro for its blocks and settings. */
add_action(
	'admin_notices',
	function () {
		if ( ! function_exists( 'acf_register_block_type' ) && current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Raku Tex BD theme: activate Advanced Custom Fields PRO to enable the Raku Tex blocks and Company settings.', 'rakutex' ) . '</p></div>';
		}
	}
);

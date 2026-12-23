<?php
/**
 * Organization JSON-LD on every page. Per-page schema (FAQPage, BreadcrumbList) comes from blocks / the SEO plugin.
 * If Rank Math or Yoast already outputs Organization, disable this with:
 *   add_filter( 'rakutex_output_org_schema', '__return_false' );
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	function () {
		if ( ! apply_filters( 'rakutex_output_org_schema', true ) ) {
			return;
		}
		$data = array(
			'@context'     => 'https://schema.org',
			'@type'        => 'Organization',
			'name'         => 'Raku Tex BD.',
			'slogan'       => 'A sourcing platform of quality and comfort...',
			'url'          => home_url( '/' ),
			'logo'         => rakutex_logo( 'green' ),
			'foundingDate' => '2024-06-02',
			'email'        => (string) rakutex_opt( 'email', 'zakaria@rakutex.com' ),
			'address'      => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => 'Friends Rangdhanu, House 50 (1st Floor), Road 03, Sector 12, Uttara',
				'addressLocality' => 'Dhaka',
				'postalCode'      => '1230',
				'addressCountry'  => 'BD',
			),
			'contactPoint' => array(
				'@type'             => 'ContactPoint',
				'contactType'       => 'sales',
				'telephone'         => (string) rakutex_opt( 'whatsapp', '+8801676792044' ),
				'availableLanguage' => array( 'English', 'Bengali' ),
			),
		);
		$social = rakutex_opt( 'social', array() );
		if ( is_array( $social ) && $social ) {
			$data['sameAs'] = array_values( array_filter( wp_list_pluck( $social, 'url' ) ) );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
);

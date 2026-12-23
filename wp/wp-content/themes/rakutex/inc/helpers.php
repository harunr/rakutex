<?php
/**
 * Template helpers.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

/**
 * Company setting from Raku Tex → Company settings (native WP options, with ACF fallback).
 *
 * @param string $key      Setting key.
 * @param mixed  $fallback Value used when nothing is stored.
 * @return mixed
 */
function rakutex_opt( string $key, $fallback = '' ) {
	if ( function_exists( 'rakutex_get_settings' ) ) {
		$settings = rakutex_get_settings();
		if ( array_key_exists( $key, $settings ) && '' !== $settings[ $key ] && null !== $settings[ $key ] ) {
			return $settings[ $key ];
		}
	}
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $key, 'option' );
		if ( '' !== $value && null !== $value && false !== $value ) {
			return $value;
		}
	}
	return $fallback;
}

/**
 * Post meta helper with ACF fallback.
 *
 * @param int    $post_id  Post ID.
 * @param string $key      Meta key.
 * @param mixed  $fallback Default value.
 * @return mixed
 */
function rakutex_meta( int $post_id, string $key, $fallback = '' ) {
	$val = get_post_meta( $post_id, $key, true );
	if ( '' !== $val && null !== $val && false !== $val ) {
		return $val;
	}
	if ( function_exists( 'get_field' ) ) {
		$acf_val = get_field( $key, $post_id );
		if ( '' !== $acf_val && null !== $acf_val && false !== $acf_val ) {
			return $acf_val;
		}
	}
	return $fallback;
}

/**
 * List of the 28 built-in Raku Tex SVG icons.
 *
 * @return string[]
 */
function rakutex_available_icons(): array {
	return array(
		'knit', 'heavyknit', 'woven', 'denim', 'sweater', 'outerwear', 'active', 'lingerie', 'accessories', 'home',
		'sourcing', 'development', 'fabric', 'merchandising', 'quality', 'monitoring', 'logistics', 'compliance',
		'leaf', 'globe', 'factory', 'kaizen', 'price', 'service', 'users', 'education', 'target', 'flag',
	);
}

/**
 * Inline SVG icon from assets/icons/currentcolor (inherits text colour).
 *
 * @param string $name  Icon file name without extension, e.g. "knit".
 * @param int    $size  Rendered size in px.
 * @param string $class Extra class names.
 * @return string Safe SVG markup or an empty string.
 */
function rakutex_icon( string $name, int $size = 48, string $class = '' ): string {
	$name = sanitize_key( $name );
	$file = RAKUTEX_DIR . '/assets/icons/currentcolor/' . $name . '.svg';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	$svg = preg_replace( '/width="48" height="48"/', sprintf( 'width="%1$d" height="%1$d" aria-hidden="true" focusable="false" class="%2$s"', $size, esc_attr( trim( 'rt-icon ' . $class ) ) ), $svg, 1 );
	return $svg;
}

/**
 * Click-to-chat link. Number in E.164 (+8801…); message optional.
 *
 * @param string $number  Phone number.
 * @param string $message Prefilled text.
 * @return string
 */
function rakutex_whatsapp_url( string $number = '', string $message = '' ): string {
	$number  = $number ? $number : (string) rakutex_opt( 'whatsapp', '+8801676792044' );
	$message = $message ? $message : (string) rakutex_opt( 'whatsapp_message', 'Hello Raku Tex, I’d like to discuss an order.' );
	$digits  = preg_replace( '/\D+/', '', $number );
	return 'https://wa.me/' . $digits . ( $message ? '?text=' . rawurlencode( $message ) : '' );
}

/**
 * Heading with an optional italic accent: "Text <span class="rt-accent">accent</span>".
 *
 * @param string $text   Main heading text.
 * @param string $accent Accent text (italic; olive on light, gold on olive).
 * @return string Escaped HTML.
 */
function rakutex_heading( string $text, string $accent = '' ): string {
	$out = esc_html( $text );
	if ( $accent ) {
		$out .= ' <span class="rt-accent">' . esc_html( $accent ) . '</span>';
	}
	return $out;
}

/**
 * Theme logo URL.
 *
 * @param string $variant gold|green|white.
 * @return string
 */
function rakutex_logo( string $variant = 'gold' ): string {
	$variant = in_array( $variant, array( 'gold', 'green', 'white' ), true ) ? $variant : 'gold';
	return RAKUTEX_URI . '/assets/images/logo/rakutex-logo-' . $variant . '.svg';
}

/**
 * Menu shown until a "Primary" menu is assigned in Appearance → Menus.
 */
function rakutex_menu_fallback(): void {
	$items = array(
		'/'                => __( 'Home', 'rakutex' ),
		'/about/'          => __( 'About', 'rakutex' ),
		'/services/'       => __( 'Services', 'rakutex' ),
		'/products/'       => __( 'Products', 'rakutex' ),
		'/sustainability/' => __( 'Sustainability', 'rakutex' ),
		'/contact/'        => __( 'Contact', 'rakutex' ),
	);
	echo '<ul class="menu">';
	foreach ( $items as $path => $label ) {
		echo '<li><a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

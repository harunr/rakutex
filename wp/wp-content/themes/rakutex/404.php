<?php
/**
 * Not found.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="rt-section rt-section--brand">
	<div class="rt-container rt-stack" style="max-width:820px">
		<p class="rt-eyebrow">404</p>
		<h1 class="rt-h1"><?php echo rakutex_heading( __( 'This page isn’t here.', 'rakutex' ), __( 'Let’s get you back.', 'rakutex' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h1>
		<p class="rt-lead"><?php esc_html_e( 'Try the products page, or send us your tech pack directly.', 'rakutex' ); ?></p>
		<div class="rt-row">
			<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Explore products', 'rakutex' ); ?></a>
			<a class="rt-btn rt-btn--ghost" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Request a quote', 'rakutex' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();

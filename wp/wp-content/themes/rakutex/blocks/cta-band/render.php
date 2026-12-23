<?php
/**
 * Block: rakutex/cta-band
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_style   = 'deep' === rakutex_attr( $attributes, 'style', 'gold' ) ? 'deep' : 'gold';
$rakutex_heading = (string) rakutex_attr( $attributes, 'heading', __( 'Have a tech pack?', 'rakutex' ) );
$rakutex_accent  = (string) rakutex_attr( $attributes, 'accent', __( 'Send it today.', 'rakutex' ) );
$rakutex_text    = (string) rakutex_attr( $attributes, 'text', '' );
$rakutex_label   = (string) rakutex_attr( $attributes, 'primaryLabel', __( 'Request a quote →', 'rakutex' ) );
$rakutex_url_raw = (string) rakutex_attr( $attributes, 'primaryUrl', '/contact/' );
$rakutex_url     = str_starts_with( $rakutex_url_raw, 'http' ) ? $rakutex_url_raw : home_url( $rakutex_url_raw );
$rakutex_show_wa = ! isset( $attributes['showWhatsapp'] ) || (bool) $attributes['showWhatsapp'];
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--' . $rakutex_style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split rt-split--center">
		<div class="rt-stack" style="--rt-stack-gap:14px">
			<h2 class="rt-h2"><?php echo rakutex_heading( $rakutex_heading, $rakutex_accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $rakutex_text ) : ?>
				<p class="rt-lead"><?php echo esc_html( $rakutex_text ); ?></p>
			<?php endif; ?>
		</div>
		<div class="rt-row" style="justify-content:flex-end">
			<a class="rt-btn <?php echo 'gold' === $rakutex_style ? 'rt-btn--olive' : 'rt-btn--gold'; ?>" href="<?php echo esc_url( $rakutex_url ); ?>" data-rt-event="cta_click"><?php echo esc_html( $rakutex_label ); ?></a>
			<?php if ( $rakutex_show_wa ) : ?>
				<a class="rt-btn <?php echo 'gold' === $rakutex_style ? 'rt-btn--ink' : 'rt-btn--ghost'; ?>" href="<?php echo esc_url( rakutex_whatsapp_url() ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'WhatsApp us', 'rakutex' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

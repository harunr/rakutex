<?php
/**
 * Block: rakutex/cta-band — gold band at the bottom of every page.
 *
 * @package rakutex
 * @var array $block ACF block settings.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_style   = get_field( 'style' ) === 'deep' ? 'deep' : 'gold';
$rakutex_heading = (string) ( get_field( 'heading' ) ? get_field( 'heading' ) : __( 'Have a tech pack?', 'rakutex' ) );
$rakutex_accent  = (string) ( get_field( 'accent' ) ? get_field( 'accent' ) : __( 'Send it today.', 'rakutex' ) );
$rakutex_text    = (string) get_field( 'text' );
$rakutex_link    = get_field( 'primary' );
$rakutex_show_wa = get_field( 'show_whatsapp' );
$rakutex_show_wa = null === $rakutex_show_wa ? true : (bool) $rakutex_show_wa;

$rakutex_url    = is_array( $rakutex_link ) && ! empty( $rakutex_link['url'] ) ? $rakutex_link['url'] : home_url( '/contact/' );
$rakutex_title  = is_array( $rakutex_link ) && ! empty( $rakutex_link['title'] ) ? $rakutex_link['title'] : __( 'Request a quote →', 'rakutex' );
$rakutex_target = is_array( $rakutex_link ) && ! empty( $rakutex_link['target'] ) ? $rakutex_link['target'] : '_self';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--' . $rakutex_style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split rt-split--center">
		<div class="rt-stack" style="--rt-stack-gap:14px">
			<h2 class="rt-h2"><?php echo rakutex_heading( $rakutex_heading, $rakutex_accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h2>
			<?php if ( $rakutex_text ) : ?>
				<p class="rt-lead"><?php echo esc_html( $rakutex_text ); ?></p>
			<?php endif; ?>
		</div>
		<div class="rt-row" style="justify-content:flex-end">
			<a class="rt-btn <?php echo 'gold' === $rakutex_style ? 'rt-btn--olive' : 'rt-btn--gold'; ?>" href="<?php echo esc_url( $rakutex_url ); ?>" target="<?php echo esc_attr( $rakutex_target ); ?>" data-rt-event="cta_click"><?php echo esc_html( $rakutex_title ); ?></a>
			<?php if ( $rakutex_show_wa ) : ?>
				<a class="rt-btn <?php echo 'gold' === $rakutex_style ? 'rt-btn--ink' : 'rt-btn--ghost'; ?>" href="<?php echo esc_url( rakutex_whatsapp_url() ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'WhatsApp us', 'rakutex' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

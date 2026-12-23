<?php
/**
 * Block: rakutex/brand-strip — only brands marked "Approved" in Company settings render.
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$brands = array_filter(
	(array) rakutex_opt( 'brands', array() ),
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['approved'] ) && ! empty( $row['name'] );
	}
);

if ( ! $brands ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="rt-alert rt-alert--error">' . esc_html__( 'No approved brands yet. Tick “Approved” under Raku Tex → Company settings when client gives written approval.', 'rakutex' ) . '</p>';
	}
	return;
}

$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Producing for well-known brands in the Japanese market', 'rakutex' ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container" style="padding-block:36px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px 40px">
		<?php if ( $heading ) : ?><div style="font-size:14px;line-height:1.5;color:var(--rt-text-muted);max-width:240px"><?php echo esc_html( $heading ); ?></div><?php endif; ?>
		<div style="display:flex;flex-wrap:wrap;gap:14px 36px;font-family:var(--rt-font-label);font-weight:600;font-size:20px;letter-spacing:.12em;text-transform:uppercase;color:var(--rt-text-subtle)">
			<?php foreach ( $brands as $b ) : ?>
				<span><?php echo esc_html( $b['name'] ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</section>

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

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', '' );
$note    = (string) rakutex_attr( $attributes, 'note', '' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--tint' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:20px;text-align:center">
		<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
		<?php if ( $heading ) : ?><h2 class="rt-h3"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		<div class="rt-row" style="justify-content:center;gap:14px">
			<?php foreach ( $brands as $b ) : ?>
				<span class="rt-tag" style="padding:10px 18px;font-size:15px;font-weight:700;background:var(--rt-surface);border:1px solid var(--rt-border)"><?php echo esc_html( $b['name'] ); ?></span>
			<?php endforeach; ?>
		</div>
		<?php if ( $note ) : ?><p class="rt-small" style="color:var(--rt-text-muted)"><?php echo esc_html( $note ); ?></p><?php endif; ?>
	</div>
</section>

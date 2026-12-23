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

$style   = 'deep' === rakutex_attr( $attributes, 'style', 'strip' ) ? 'deep' : 'strip';
$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Proven in Japan' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Producing for well-known brands in the Japanese market', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$suffix  = (string) rakutex_attr( $attributes, 'headingSuffix', '' );
$note    = (string) rakutex_attr( $attributes, 'note', '' );
?>
<?php if ( 'deep' === $style ) : ?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--deep' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split rt-split--center">
		<div class="rt-stack" style="--rt-stack-gap:20px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2">
				<?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $suffix ) : ?> <?php echo esc_html( $suffix ); ?><?php endif; ?>
			</h2>
			<?php if ( $note ) : ?><p class="rt-lead"><?php echo esc_html( $note ); ?></p><?php endif; ?>
		</div>
		<div class="rt-stack" style="--rt-stack-gap:14px">
			<p style="margin:0;font-size:14px;color:var(--rt-text-on-brand-muted)"><?php esc_html_e( 'A growing portfolio of brands we produce for in Japan', 'rakutex' ); ?></p>
			<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px">
				<?php foreach ( $brands as $b ) : ?>
					<div style="border:1px solid rgba(255,255,255,.16);background:rgba(255,255,255,.04);border-radius:10px;padding:16px 14px;text-align:center;font-family:var(--rt-font-label);font-weight:600;font-size:15px;letter-spacing:.1em;text-transform:uppercase;color:#fff">
						<?php echo esc_html( $b['name'] ); ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
<?php else : ?>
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
<?php endif; ?>

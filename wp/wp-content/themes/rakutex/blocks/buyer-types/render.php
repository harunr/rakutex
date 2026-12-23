<?php
/**
 * Block: rakutex/buyer-types
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Who we work with' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Every buyer is welcome —', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'MOQ-based.', 'rakutex' ) );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--brand' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split rt-split--center">
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:min(220px,100%);gap:14px">
				<?php foreach ( $items as $item ) : ?>
					<article class="rt-card rt-card--on-brand" style="padding:22px 24px;gap:6px">
						<h3 style="margin:0;font-size:17px;font-weight:700;color:#fff"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p style="margin:0;font-size:14px;line-height:1.5;color:var(--rt-text-on-brand-muted)"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

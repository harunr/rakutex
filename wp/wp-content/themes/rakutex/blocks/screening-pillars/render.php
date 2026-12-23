<?php
/**
 * Block: rakutex/screening-pillars
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'How we screen' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Only factories that pass a', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'rigorous screening make our list.', 'rakutex' ) );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--deep' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<div class="rt-stack" style="--rt-stack-gap:12px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:min(240px,100%);gap:16px">
				<?php foreach ( $items as $item ) : ?>
					<article class="rt-card rt-card--on-brand" style="padding:26px;gap:12px">
						<span style="color:var(--rt-color-gold-500)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'leaf' ), 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="rt-h4" style="font-size:19px;color:#fff"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p style="margin:0;font-size:14px;line-height:1.6;color:var(--rt-text-on-brand-muted)"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

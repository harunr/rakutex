<?php
/**
 * Block: rakutex/markets
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Global reach' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Shipping to buyers in', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( '13 markets.', 'rakutex' ) );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['region'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split" style="align-items:start">
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:min(240px,100%);gap:16px">
				<?php foreach ( $items as $item ) : ?>
					<article class="rt-card rt-card--white" style="padding:22px 24px;gap:8px">
						<p class="rt-eyebrow"><?php echo esc_html( $item['region'] ); ?></p>
						<?php if ( ! empty( $item['countries'] ) ) : ?><p class="rt-card__text" style="font-size:15px;color:var(--rt-text)"><?php echo esc_html( $item['countries'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

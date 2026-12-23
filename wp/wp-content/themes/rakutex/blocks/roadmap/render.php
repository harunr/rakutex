<?php
/**
 * Block: rakutex/roadmap
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Roadmap', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--tint' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<div class="rt-stack" style="--rt-stack-gap:12px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:260px">
				<?php foreach ( $items as $item ) : ?>
					<article class="rt-card rt-card--white">
						<div class="rt-row" style="justify-content:space-between;align-items:center">
							<span style="color:var(--rt-link)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'leaf' ), 32 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<?php if ( ! empty( $item['status'] ) ) : ?><span class="rt-tag"><?php echo esc_html( $item['status'] ); ?></span><?php endif; ?>
						</div>
						<?php if ( ! empty( $item['year'] ) ) : ?><p class="rt-eyebrow"><?php echo esc_html( $item['year'] ); ?></p><?php endif; ?>
						<h3 class="rt-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

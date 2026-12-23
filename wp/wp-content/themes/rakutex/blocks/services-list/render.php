<?php
/**
 * Block: rakutex/services-list
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style   = 'band' === rakutex_attr( $attributes, 'style', 'cards' ) ? 'band' : 'cards';
$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Sourcing services', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
$sec_cls = 'band' === $style ? 'rt-section rt-section--brand' : 'rt-section rt-section--paper';
$crd_cls = 'band' === $style ? 'rt-card rt-card--on-brand' : 'rt-card rt-card--white';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $sec_cls ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<div class="rt-stack" style="--rt-stack-gap:12px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:260px">
				<?php foreach ( $items as $item ) :
					$pts = array_filter( array_map( 'trim', explode( "\n", (string) ( $item['points'] ?? '' ) ) ) );
					?>
					<article class="<?php echo esc_attr( $crd_cls ); ?>">
						<div class="rt-card__icon" style="color:<?php echo 'band' === $style ? 'var(--rt-color-gold-500)' : 'var(--rt-link)'; ?>"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'sourcing' ), 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3 class="rt-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
						<?php if ( $pts ) : ?>
							<ul style="margin:6px 0 0;padding-left:18px;font-size:14px;line-height:1.6">
								<?php foreach ( $pts as $pt ) : ?>
									<li><?php echo esc_html( $pt ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

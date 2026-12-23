<?php
/**
 * Block: rakutex/services-list
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style   = 'cards' === rakutex_attr( $attributes, 'style', 'band' ) ? 'cards' : 'band';
$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Services' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'One partner from first sample to', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'final shipment.', 'rakutex' ) );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$btn_lbl = (string) rakutex_attr( $attributes, 'buttonLabel', __( 'See how we work', 'rakutex' ) );
$btn_raw = (string) rakutex_attr( $attributes, 'buttonUrl', '/services/' );
$btn_url = str_starts_with( $btn_raw, 'http' ) ? $btn_raw : home_url( $btn_raw );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<?php if ( 'band' === $style ) : ?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--brand' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<img class="rt-watermark" src="<?php echo esc_url( RAKUTEX_URI . '/assets/images/logo/rakutex-mark-white.svg' ); ?>" alt="" aria-hidden="true" style="right:-140px;top:-120px;width:520px">
	<div class="rt-container rt-split" style="position:relative;align-items:start">
		<div class="rt-stack" style="--rt-stack-gap:22px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<?php if ( $btn_lbl ) : ?>
				<div><a class="rt-btn rt-btn--gold rt-btn--sm" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_lbl ); ?></a></div>
			<?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<div style="display:flex;flex-direction:column">
				<?php foreach ( $items as $item ) : ?>
					<div style="display:grid;grid-template-columns:44px 1fr;gap:18px;align-items:start;padding:18px 0;border-top:1px solid rgba(255,255,255,.16)">
						<span style="color:var(--rt-color-gold-500)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'sourcing' ), 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div class="rt-stack" style="--rt-stack-gap:4px">
							<strong style="font-size:18px"><?php echo esc_html( $item['title'] ); ?></strong>
							<?php if ( ! empty( $item['text'] ) ) : ?><span style="font-size:15px;line-height:1.55;color:var(--rt-text-on-brand-muted)"><?php echo esc_html( $item['text'] ); ?></span><?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php else : ?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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
					<article class="rt-card rt-card--white">
						<div class="rt-card__icon" style="color:var(--rt-link)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'sourcing' ), 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3 class="rt-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
						<?php if ( $pts ) : ?>
							<ul style="margin:6px 0 0;padding-left:18px;font-size:14px;line-height:1.6">
								<?php foreach ( $pts as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

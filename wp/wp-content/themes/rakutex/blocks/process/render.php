<?php
/**
 * Block: rakutex/process
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style   = in_array( rakutex_attr( $attributes, 'style', 'grid' ), array( 'grid', 'tabs', 'vertical' ), true ) ? rakutex_attr( $attributes, 'style', 'grid' ) : 'grid';
$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Work model' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'One brief in. Four controlled phases.', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'One shipment out.', 'rakutex' ) );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$items   = array_values( array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper', 'data-rt-process' => $style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:44px">
		<div class="rt-stack" style="--rt-stack-gap:16px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<?php if ( 'tabs' === $style ) : ?>
				<div class="rt-row" role="tablist" aria-label="<?php esc_attr_e( 'Process phases', 'rakutex' ); ?>">
					<?php foreach ( $items as $i => $item ) : ?>
						<button type="button" class="rt-chip" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-rt-tab="<?php echo (int) $i; ?>">
							<?php echo esc_html( ( $item['phase'] ?? str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ) . ' · ' . $item['title'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="<?php echo 'vertical' === $style ? 'rt-stack' : 'rt-process'; ?>" style="<?php echo 'vertical' === $style ? '--rt-stack-gap:16px' : ''; ?>">
				<?php foreach ( $items as $i => $item ) :
					$num   = (string) ( $item['phase'] ?? str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) );
					$icon  = (string) ( $item['icon'] ?? 'sourcing' );
					$steps = array_filter( array_map( 'trim', explode( "\n", (string) ( $item['steps'] ?? '' ) ) ) );
					?>
					<div class="rt-process__step" data-rt-panel="<?php echo (int) $i; ?>" <?php echo ( 'tabs' === $style && $i > 0 ) ? 'hidden' : ''; ?>>
						<div style="display:flex;justify-content:space-between;align-items:center">
							<span class="rt-process__num"><?php echo esc_html( $num ); ?></span>
							<span style="color:var(--rt-link)"><?php echo rakutex_icon( $icon, 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</div>
						<h3 class="rt-h3" style="font-size:24px;line-height:1.2"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text" style="font-size:15px"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
						<?php if ( $steps ) : ?>
							<ul style="margin:6px 0 0;padding-left:18px;font-size:14px;color:var(--rt-text-muted)">
								<?php foreach ( $steps as $st ) : ?><li><?php echo esc_html( $st ); ?></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div><a class="rt-link-arrow" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'See every step of the work model →', 'rakutex' ); ?></a></div>
		<?php endif; ?>
	</div>
</section>

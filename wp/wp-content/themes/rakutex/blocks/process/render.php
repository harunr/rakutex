<?php
/**
 * Block: rakutex/process
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$style   = in_array( rakutex_attr( $attributes, 'style', 'grid' ), array( 'grid', 'tabs', 'vertical' ), true ) ? rakutex_attr( $attributes, 'style', 'grid' ) : 'grid';
$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'How we work', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$items   = array_values( array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'data-rt-process' => $style ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<div class="rt-stack" style="--rt-stack-gap:12px;max-width:760px">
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
					$steps = array_filter( array_map( 'trim', explode( "\n", (string) ( $item['steps'] ?? '' ) ) ) );
					?>
					<div class="rt-process__step" data-rt-panel="<?php echo (int) $i; ?>" <?php echo ( 'tabs' === $style && $i > 0 ) ? 'hidden' : ''; ?>>
						<span class="rt-process__num"><?php echo esc_html( $num ); ?></span>
						<h3 class="rt-h4" style="margin:6px 0 8px"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
						<?php if ( $steps ) : ?>
							<ul style="margin:10px 0 0;padding-left:18px;font-size:14px;color:var(--rt-text-muted)">
								<?php foreach ( $steps as $st ) : ?><li><?php echo esc_html( $st ); ?></li><?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

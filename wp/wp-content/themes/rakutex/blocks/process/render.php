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
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<div class="rt-stack" style="--rt-stack-gap:14px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>

		<?php if ( $items ) : ?>
			<?php if ( 'tabs' === $style ) : ?>
				<div class="rt-grid" style="--rt-grid-min:min(220px,100%);gap:14px" role="tablist" aria-label="<?php esc_attr_e( 'Process phases', 'rakutex' ); ?>">
					<?php foreach ( $items as $i => $item ) :
						$num    = (string) ( $item['phase'] ?? str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) );
						$active = 0 === $i;
						?>
						<button type="button" role="tab" aria-selected="<?php echo $active ? 'true' : 'false'; ?>" data-rt-tab="<?php echo (int) $i; ?>"
							style="text-align:left;cursor:pointer;border-radius:14px;padding:18px 20px;border:1px solid <?php echo $active ? 'var(--rt-surface-brand)' : 'var(--rt-border)'; ?>;background:<?php echo $active ? 'var(--rt-surface-brand)' : 'var(--rt-surface)'; ?>;color:<?php echo $active ? '#fff' : 'var(--rt-text)'; ?>;display:flex;flex-direction:column;gap:6px;transition:all .16s">
							<span class="rt-eyebrow" style="font-size:12px;color:<?php echo $active ? 'var(--rt-color-gold-500)' : 'var(--rt-link)'; ?>"><?php echo esc_html( 'Phase ' . $num ); ?></span>
							<strong style="font-size:16px;line-height:1.3"><?php echo esc_html( $item['title'] ); ?></strong>
						</button>
					<?php endforeach; ?>
				</div>

				<div>
					<?php foreach ( $items as $i => $item ) :
						$num   = (string) ( $item['phase'] ?? str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) );
						$icon  = (string) ( $item['icon'] ?? 'sourcing' );
						$steps = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $item['steps'] ?? '' ) ) ) ) );
						?>
						<div data-rt-panel="<?php echo (int) $i; ?>" <?php echo $i > 0 ? 'hidden' : ''; ?>
							style="background:var(--rt-surface-tint);border-radius:20px;padding:clamp(24px,4vw,40px)">
							<div class="rt-split" style="align-items:center">
								<div class="rt-stack" style="--rt-stack-gap:16px">
									<div style="display:flex;align-items:center;gap:14px">
										<span class="rt-process__num"><?php echo esc_html( $num ); ?></span>
										<span style="color:var(--rt-link)"><?php echo rakutex_icon( $icon, 34 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									</div>
									<h3 class="rt-h3" style="font-size:clamp(24px,2.6vw,30px)"><?php echo esc_html( $item['title'] ); ?></h3>
									<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text" style="font-size:16px;line-height:1.65"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
									<div class="rt-row" style="gap:10px;margin-top:6px">
										<button type="button" class="rt-btn rt-btn--outline rt-btn--sm" data-rt-prev="<?php echo (int) $i; ?>" <?php echo 0 === $i ? 'disabled style="opacity:.45"' : ''; ?>>← <?php esc_html_e( 'Previous', 'rakutex' ); ?></button>
										<button type="button" class="rt-btn rt-btn--olive rt-btn--sm" data-rt-next="<?php echo (int) $i; ?>" <?php echo $i === count( $items ) - 1 ? 'disabled style="opacity:.45"' : ''; ?>><?php esc_html_e( 'Next phase →', 'rakutex' ); ?></button>
									</div>
								</div>
								<?php if ( $steps ) : ?>
									<div class="rt-stack" style="--rt-stack-gap:12px">
										<?php foreach ( $steps as $si => $st ) : ?>
											<div style="background:var(--rt-surface);border:1px solid var(--rt-border);border-radius:12px;padding:16px 20px;display:flex;align-items:center;gap:14px">
												<span style="width:28px;height:28px;border-radius:999px;background:var(--rt-color-gold-500);color:var(--rt-color-ink);font-weight:700;font-size:14px;display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto"><?php echo (int) ( $si + 1 ); ?></span>
												<strong style="font-size:15px"><?php echo esc_html( $st ); ?></strong>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="<?php echo 'vertical' === $style ? 'rt-stack' : 'rt-process'; ?>" style="<?php echo 'vertical' === $style ? '--rt-stack-gap:16px' : ''; ?>">
					<?php foreach ( $items as $i => $item ) :
						$num   = (string) ( $item['phase'] ?? str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) );
						$icon  = (string) ( $item['icon'] ?? 'sourcing' );
						$steps = array_filter( array_map( 'trim', explode( "\n", (string) ( $item['steps'] ?? '' ) ) ) );
						?>
						<div class="rt-process__step">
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
				<div><a class="rt-link-arrow" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'See every step of the work model', 'rakutex' ); ?></a></div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>

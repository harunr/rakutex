<?php
/**
 * Block: rakutex/roadmap — Vision 2030 horizontal 7-year timeline.
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Vision 2030' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Where we’re going —', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'and who comes with us.', 'rakutex' ) );
$lead    = (string) rakutex_attr( $attributes, 'lead', 'Goal: $30M business by 2030' );
$items   = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'style' => 'border-top:1px solid var(--rt-border)' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:44px">
		<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:24px">
			<div class="rt-stack" style="--rt-stack-gap:12px;max-width:680px">
				<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
				<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			</div>
			<?php if ( $lead ) : ?>
				<div style="font-size:15px;color:var(--rt-text-muted)">
					<strong style="font-family:var(--rt-font-label);font-size:28px;color:var(--rt-link);letter-spacing:.02em"><?php echo esc_html( $lead ); ?></strong>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:150px;gap:24px 18px">
				<?php foreach ( $items as $item ) :
					$st = strtolower( (string) ( $item['status'] ?? 'upcoming' ) );
					$dot_bg = 'done' === $st ? 'var(--rt-link)' : ( 'active' === $st ? 'var(--rt-color-gold-500)' : 'var(--rt-surface)' );
					$dot_bd = 'active' === $st ? 'var(--rt-color-gold-500)' : 'var(--rt-link)';
					?>
					<article class="rt-stack" style="--rt-stack-gap:10px">
						<div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
							<span style="width:18px;height:18px;border-radius:999px;border:2px solid <?php echo esc_attr( $dot_bd ); ?>;background:<?php echo esc_attr( $dot_bg ); ?>;box-shadow:inset 0 0 0 3px #fff;flex:0 0 auto"></span>
							<span style="height:1px;background:var(--rt-border);flex:1"></span>
						</div>
						<?php if ( ! empty( $item['year'] ) ) : ?>
							<span style="font-family:var(--rt-font-label);font-weight:600;font-size:24px;line-height:1;color:var(--rt-link)"><?php echo esc_html( $item['year'] ); ?></span>
						<?php endif; ?>
						<div style="color:var(--rt-link)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'leaf' ), 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3 class="rt-h4" style="font-size:16px"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-small" style="color:var(--rt-text-muted);margin:0"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

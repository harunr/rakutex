<?php
/**
 * Block: rakutex/hero
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = (string) rakutex_attr( $attributes, 'eyebrow', 'Sourcing & buying house · Dhaka, Bangladesh' );
$heading   = (string) rakutex_attr( $attributes, 'heading', __( 'Apparel sourcing built on', 'rakutex' ) );
$accent    = (string) rakutex_attr( $attributes, 'accent', __( 'price, quality & service.', 'rakutex' ) );
$lead      = (string) rakutex_attr( $attributes, 'lead', '' );
$p_label   = (string) rakutex_attr( $attributes, 'primaryLabel', __( 'Request a quote →', 'rakutex' ) );
$p_url_raw = (string) rakutex_attr( $attributes, 'primaryUrl', '/contact/' );
$p_url     = str_starts_with( $p_url_raw, 'http' ) ? $p_url_raw : home_url( $p_url_raw );
$s_label   = (string) rakutex_attr( $attributes, 'secondaryLabel', __( 'Explore products', 'rakutex' ) );
$s_url_raw = (string) rakutex_attr( $attributes, 'secondaryUrl', '/products/' );
$s_url     = str_starts_with( $s_url_raw, 'http' ) ? $s_url_raw : home_url( $s_url_raw );
$image_id  = (int) rakutex_attr( $attributes, 'imageId', 0 );
$badge_t   = (string) rakutex_attr( $attributes, 'badgeTitle', '100% inspection programmes' );
$badge_s   = (string) rakutex_attr( $attributes, 'badgeText', 'run for leading Japanese buyers over the past seven years' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--brand' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<img class="rt-watermark" src="<?php echo esc_url( RAKUTEX_URI . '/assets/images/logo/rakutex-mark-white.svg' ); ?>" alt="" aria-hidden="true" style="left:-180px;bottom:-220px;width:640px">
	<div class="rt-container rt-split rt-split--center" style="position:relative">
		<div class="rt-stack" style="--rt-stack-gap:28px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h1 class="rt-display"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<?php if ( $lead ) : ?><p class="rt-lead" style="max-width:560px"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<div class="rt-row">
				<?php if ( $p_label ) : ?>
					<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( $p_url ); ?>" data-rt-event="cta_click"><?php echo esc_html( $p_label ); ?></a>
				<?php endif; ?>
				<?php if ( $s_label ) : ?>
					<a class="rt-btn rt-btn--ghost" href="<?php echo esc_url( $s_url ); ?>"><?php echo esc_html( $s_label ); ?></a>
				<?php endif; ?>
			</div>
			<div style="display:flex;flex-wrap:wrap;gap:8px 22px;font-size:14px;color:var(--rt-text-on-brand-muted)">
				<span>✓ <?php esc_html_e( 'Every buyer welcome, MOQ-based', 'rakutex' ); ?></span>
				<span>✓ <?php esc_html_e( 'Tech-pack upload', 'rakutex' ); ?></span>
				<span>✓ <?php esc_html_e( 'WhatsApp-first communication', 'rakutex' ); ?></span>
			</div>
		</div>
		<div style="position:relative;justify-self:center;width:min(460px,100%)">
			<div class="rt-arch" style="position:relative;display:flex;align-items:flex-end;justify-content:center">
				<?php if ( $image_id ) : ?>
					<?php echo wp_get_attachment_image( $image_id, 'rt-hero', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( RAKUTEX_URI . '/assets/images/logo/rakutex-mark-gold.svg' ); ?>" alt="" aria-hidden="true" style="position:absolute;top:22%;left:50%;transform:translateX(-50%);width:46%;height:auto;opacity:.35">
					<div style="position:relative;margin:0 24px 28px;padding:10px 16px;border-radius:999px;border:1px dashed rgba(255,255,255,.45);font-size:13px;color:var(--rt-text-on-brand-muted);text-align:center">
						<?php esc_html_e( 'Quality-inspection photo slot (set in Hero block)', 'rakutex' ); ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $badge_t || $badge_s ) : ?>
				<div style="position:absolute;left:clamp(-40px,-3vw,-12px);bottom:56px;background:var(--rt-surface);color:var(--rt-text);border-radius:16px;padding:18px 20px;box-shadow:0 24px 48px -20px rgba(0,0,0,.45);display:flex;gap:14px;align-items:center;max-width:295px">
					<img src="<?php echo esc_url( RAKUTEX_URI . '/assets/icons/olive/quality.svg' ); ?>" alt="" aria-hidden="true" style="width:40px;height:40px;flex:0 0 auto">
					<div style="font-size:14px;line-height:1.45">
						<?php if ( $badge_t ) : ?><strong style="font-size:15px"><?php echo esc_html( $badge_t ); ?></strong><br><?php endif; ?>
						<?php if ( $badge_s ) : ?><span style="color:var(--rt-text-muted)"><?php echo esc_html( $badge_s ); ?></span><?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

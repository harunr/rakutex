<?php
/**
 * Block: rakutex/hero
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading   = (string) rakutex_attr( $attributes, 'heading', __( 'A sourcing platform of', 'rakutex' ) );
$accent    = (string) rakutex_attr( $attributes, 'accent', __( 'quality and comfort.', 'rakutex' ) );
$lead      = (string) rakutex_attr( $attributes, 'lead', '' );
$p_label   = (string) rakutex_attr( $attributes, 'primaryLabel', __( 'Request a quote →', 'rakutex' ) );
$p_url_raw = (string) rakutex_attr( $attributes, 'primaryUrl', '/contact/' );
$p_url     = str_starts_with( $p_url_raw, 'http' ) ? $p_url_raw : home_url( $p_url_raw );
$s_label   = (string) rakutex_attr( $attributes, 'secondaryLabel', __( 'Explore products', 'rakutex' ) );
$s_url_raw = (string) rakutex_attr( $attributes, 'secondaryUrl', '/products/' );
$s_url     = str_starts_with( $s_url_raw, 'http' ) ? $s_url_raw : home_url( $s_url_raw );
$image_id  = (int) rakutex_attr( $attributes, 'imageId', 0 );
$badge_t   = (string) rakutex_attr( $attributes, 'badgeTitle', 'PQS Standard' );
$badge_s   = (string) rakutex_attr( $attributes, 'badgeText', 'Price · Quality · Service' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--brand' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<img class="rt-watermark" src="<?php echo esc_url( RAKUTEX_URI . '/assets/images/logo/rakutex-mark-white.svg' ); ?>" alt="" aria-hidden="true" style="right:-140px;bottom:-220px">
	<div class="rt-container rt-split rt-split--center" style="position:relative">
		<div class="rt-stack" style="--rt-stack-gap:24px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h1 class="rt-display"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			<div class="rt-row">
				<?php if ( $p_label ) : ?>
					<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( $p_url ); ?>" data-rt-event="cta_click"><?php echo esc_html( $p_label ); ?></a>
				<?php endif; ?>
				<?php if ( $s_label ) : ?>
					<a class="rt-btn rt-btn--ghost" href="<?php echo esc_url( $s_url ); ?>"><?php echo esc_html( $s_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div style="position:relative;display:flex;justify-content:center">
			<div class="rt-arch" style="width:min(100%,440px)">
				<?php if ( $image_id ) : ?>
					<?php echo wp_get_attachment_image( $image_id, 'rt-hero', false, array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
				<?php else : ?>
					<div class="rt-media-slot" style="width:100%;height:100%;border:0;border-radius:0;color:var(--rt-color-olive-500)">
						<?php echo rakutex_icon( 'quality', 120 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $badge_t || $badge_s ) : ?>
				<div class="rt-badge" style="position:absolute;bottom:20px;left:0;background:var(--rt-color-olive-900);color:#fff;padding:14px 20px;border-radius:14px;box-shadow:var(--rt-shadow-lg);border:1px solid rgba(255,255,255,.12)">
					<div class="rt-stack" style="--rt-stack-gap:2px">
						<?php if ( $badge_t ) : ?><strong style="color:var(--rt-color-gold-500);font-size:14px"><?php echo esc_html( $badge_t ); ?></strong><?php endif; ?>
						<?php if ( $badge_s ) : ?><span style="font-size:12px;color:var(--rt-color-olive-100)"><?php echo esc_html( $badge_s ); ?></span><?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

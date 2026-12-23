<?php
/**
 * Block: rakutex/quality-band
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Audited factories,', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'verified standards.', 'rakutex' ) );
$text    = (string) rakutex_attr( $attributes, 'text', '' );
$btn_lbl = (string) rakutex_attr( $attributes, 'buttonLabel', __( 'See all standards →', 'rakutex' ) );
$btn_raw = (string) rakutex_attr( $attributes, 'buttonUrl', '/sustainability/' );
$btn_url = str_starts_with( $btn_raw, 'http' ) ? $btn_raw : home_url( $btn_raw );

$certs = get_posts(
	array(
		'post_type'      => 'rt_certification',
		'posts_per_page' => 12,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--deep' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split rt-split--center">
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow" style="color:var(--rt-color-gold-500)"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $text ) : ?><p class="rt-lead"><?php echo esc_html( $text ); ?></p><?php endif; ?>
			<?php if ( $btn_lbl ) : ?>
				<div><a class="rt-btn rt-btn--gold" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_lbl ); ?></a></div>
			<?php endif; ?>
		</div>
		<div class="rt-row" style="gap:10px;justify-content:flex-start">
			<?php if ( $certs ) : ?>
				<?php foreach ( $certs as $c ) : ?>
					<span class="rt-cert" style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.16);padding:10px 14px;border-radius:10px;font-size:14px;font-weight:600"><?php echo esc_html( $c->post_title ); ?></span>
				<?php endforeach; ?>
			<?php else : ?>
				<span class="rt-cert" style="color:var(--rt-color-olive-100)"><?php esc_html_e( 'Add certifications under Certifications in WP Admin.', 'rakutex' ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</section>

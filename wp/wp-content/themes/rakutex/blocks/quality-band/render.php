<?php
/**
 * Block: rakutex/quality-band
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Quality & compliance' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'From cotton to final finishing,', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'we watch every corner.', 'rakutex' ) );
$text    = (string) rakutex_attr( $attributes, 'text', '' );
$btn_lbl = (string) rakutex_attr( $attributes, 'buttonLabel', __( 'Sustainability & compliance', 'rakutex' ) );
$btn_raw = (string) rakutex_attr( $attributes, 'buttonUrl', '/sustainability/' );
$btn_url = str_starts_with( $btn_raw, 'http' ) ? $btn_raw : home_url( $btn_raw );

$certs = get_posts(
	array(
		'post_type'      => 'rt_certification',
		'posts_per_page' => 17,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--deep' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split rt-split--center">
		<div class="rt-stack" style="--rt-stack-gap:22px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $text ) : ?><p class="rt-lead"><?php echo esc_html( $text ); ?></p><?php endif; ?>
			<?php if ( $btn_lbl ) : ?>
				<div><a class="rt-btn rt-btn--gold rt-btn--sm" href="<?php echo esc_url( $btn_url ); ?>"><?php echo esc_html( $btn_lbl ); ?></a></div>
			<?php endif; ?>
		</div>
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<div style="font-size:14px;color:var(--rt-text-on-brand-muted)"><?php esc_html_e( 'Standards held across our partner factories', 'rakutex' ); ?></div>
			<div style="display:flex;flex-wrap:wrap;gap:10px">
				<?php if ( $certs ) : ?>
					<?php foreach ( $certs as $c ) : ?>
						<span style="border:1px solid rgba(242,183,46,.45);color:#fff;font-family:var(--rt-font-label);font-weight:600;font-size:15px;letter-spacing:.06em;padding:9px 16px;border-radius:999px"><?php echo esc_html( $c->post_title ); ?></span>
					<?php endforeach; ?>
				<?php else : ?>
					<span style="color:var(--rt-text-on-brand-muted)"><?php esc_html_e( 'Add certifications under Certifications in WP Admin.', 'rakutex' ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php
/**
 * Block: rakutex/leaders
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$layout   = 'full' === rakutex_attr( $attributes, 'layout', 'teaser' ) ? 'full' : 'teaser';
$eyebrow  = (string) rakutex_attr( $attributes, 'eyebrow', 'Leadership' );
$heading  = (string) rakutex_attr( $attributes, 'heading', __( 'Four decades of RMG experience,', 'rakutex' ) );
$accent   = (string) rakutex_attr( $attributes, 'accent', __( 'between two people.', 'rakutex' ) );
$lead     = (string) rakutex_attr( $attributes, 'lead', '' );
$link_lbl = (string) rakutex_attr( $attributes, 'linkLabel', __( 'Meet the team', 'rakutex' ) );
$link_raw = (string) rakutex_attr( $attributes, 'linkUrl', '/about/' );
$link_url = str_starts_with( $link_raw, 'http' ) ? $link_raw : home_url( $link_raw );

$leaders = get_posts(
	array(
		'post_type'      => 'rt_leader',
		'posts_per_page' => 10,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'style' => 'border-top:1px solid var(--rt-border)' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:40px">
		<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:24px">
			<div class="rt-stack" style="--rt-stack-gap:12px;max-width:680px">
				<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
				<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			</div>
			<?php if ( 'teaser' === $layout && $link_lbl ) : ?>
				<a class="rt-link-arrow" href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_lbl ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $leaders ) : ?>
			<div class="rt-grid" style="--rt-grid-min:min(460px,100%);gap:24px">
				<?php foreach ( $leaders as $l ) :
					$photo  = (int) rakutex_meta( $l->ID, 'photo', 0 );
					$role   = (string) rakutex_meta( $l->ID, 'role', '' );
					$ja     = (string) rakutex_meta( $l->ID, 'name_ja', '' );
					$career = (string) rakutex_meta( $l->ID, 'career', '' );
					$bio    = (string) rakutex_meta( $l->ID, 'bio', '' );
					$email  = (string) rakutex_meta( $l->ID, 'email', '' );
					$wa     = (string) rakutex_meta( $l->ID, 'whatsapp', '' );
					?>
					<article class="rt-leader">
						<?php if ( $photo ) : ?>
							<?php echo wp_get_attachment_image( $photo, 'rt-portrait', false, array( 'class' => 'rt-leader__photo' ) ); ?>
						<?php else : ?>
							<div class="rt-media-slot rt-leader__photo" style="color:var(--rt-link)"><?php echo rakutex_icon( 'users', 48 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<?php endif; ?>
						<div class="rt-stack" style="--rt-stack-gap:8px">
							<?php if ( $role ) : ?><p class="rt-eyebrow" style="font-size:12px"><?php echo esc_html( $role ); ?></p><?php endif; ?>
							<h3 class="rt-leader__name"><?php echo esc_html( $l->post_title ); ?><?php if ( $ja ) : ?> <span class="rt-small" style="font-weight:400;color:var(--rt-text-muted)">(<?php echo esc_html( $ja ); ?>)</span><?php endif; ?></h3>
							<?php if ( $career ) : ?><p class="rt-small" style="color:var(--rt-link);font-weight:700"><?php echo esc_html( $career ); ?></p><?php endif; ?>
							<?php if ( $bio ) : ?><p class="rt-card__text" style="font-size:15px"><?php echo esc_html( $bio ); ?></p><?php endif; ?>
							<?php if ( 'full' === $layout && ( $email || $wa ) ) : ?>
								<div class="rt-row" style="gap:10px;margin-top:6px">
									<?php if ( $email ) : ?><a class="rt-btn rt-btn--outline rt-btn--sm" href="<?php echo esc_url( 'mailto:' . $email ); ?>" data-rt-event="email_click"><?php echo esc_html( $email ); ?></a><?php endif; ?>
									<?php if ( $wa ) : ?><a class="rt-btn rt-btn--olive rt-btn--sm" href="<?php echo esc_url( rakutex_whatsapp_url( $wa ) ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'WhatsApp', 'rakutex' ); ?></a><?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

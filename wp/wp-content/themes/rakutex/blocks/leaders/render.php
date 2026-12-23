<?php
/**
 * Block: rakutex/leaders
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$layout  = 'full' === rakutex_attr( $attributes, 'layout', 'teaser' ) ? 'full' : 'teaser';
$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Leadership', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );

$leaders = get_posts(
	array(
		'post_type'      => 'rt_leader',
		'posts_per_page' => 10,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<div class="rt-stack" style="--rt-stack-gap:12px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<?php if ( $leaders ) : ?>
			<div class="rt-grid" style="--rt-grid-min:320px">
				<?php foreach ( $leaders as $l ) :
					$photo  = (int) rakutex_meta( $l->ID, 'photo', 0 );
					$role   = (string) rakutex_meta( $l->ID, 'role', '' );
					$ja     = (string) rakutex_meta( $l->ID, 'name_ja', '' );
					$career = (string) rakutex_meta( $l->ID, 'career', '' );
					$bio    = (string) rakutex_meta( $l->ID, 'bio', '' );
					$email  = (string) rakutex_meta( $l->ID, 'email', '' );
					$phone  = (string) rakutex_meta( $l->ID, 'phone', '' );
					$wa     = (string) rakutex_meta( $l->ID, 'whatsapp', '' );
					?>
					<article class="rt-leader rt-card rt-card--paper">
						<?php if ( $photo ) : ?>
							<div class="rt-leader__photo"><?php echo wp_get_attachment_image( $photo, 'rt-portrait' ); ?></div>
						<?php endif; ?>
						<div class="rt-stack" style="--rt-stack-gap:8px">
							<?php if ( $role ) : ?><p class="rt-eyebrow"><?php echo esc_html( $role ); ?></p><?php endif; ?>
							<h3 class="rt-leader__name rt-h4"><?php echo esc_html( $l->post_title ); ?><?php if ( $ja ) : ?> <span class="rt-small" style="font-weight:400;color:var(--rt-text-muted)">(<?php echo esc_html( $ja ); ?>)</span><?php endif; ?></h3>
							<?php if ( $career ) : ?><p class="rt-small" style="color:var(--rt-link);font-weight:700"><?php echo esc_html( $career ); ?></p><?php endif; ?>
							<?php if ( $bio ) : ?><p class="rt-card__text"><?php echo esc_html( 'teaser' === $layout ? wp_trim_words( $bio, 26 ) : $bio ); ?></p><?php endif; ?>
							<?php if ( 'full' === $layout && ( $email || $phone || $wa ) ) : ?>
								<div class="rt-row" style="gap:10px;margin-top:6px">
									<?php if ( $email ) : ?><a class="rt-btn rt-btn--outline rt-btn--sm" href="<?php echo esc_url( 'mailto:' . $email ); ?>" data-rt-event="email_click"><?php echo esc_html( $email ); ?></a><?php endif; ?>
									<?php if ( $wa ) : ?><a class="rt-btn rt-btn--olive rt-btn--sm" href="<?php echo esc_url( rakutex_whatsapp_url( $wa ) ); ?>" data-rt-event="whatsapp_click"><?php esc_html_e( 'WhatsApp', 'rakutex' ); ?></a><?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="rt-alert"><?php esc_html_e( 'Add leadership profiles under Leaders in WP Admin.', 'rakutex' ); ?></p>
		<?php endif; ?>
	</div>
</section>

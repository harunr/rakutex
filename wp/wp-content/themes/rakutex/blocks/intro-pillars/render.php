<?php
/**
 * Block: rakutex/intro-pillars
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading   = (string) rakutex_attr( $attributes, 'heading', __( 'Built on the', 'rakutex' ) );
$accent    = (string) rakutex_attr( $attributes, 'accent', __( 'PQS principle.', 'rakutex' ) );
$text      = (string) rakutex_attr( $attributes, 'text', '' );
$link_lbl  = (string) rakutex_attr( $attributes, 'linkLabel', '' );
$link_raw  = (string) rakutex_attr( $attributes, 'linkUrl', '/about/' );
$link_url  = str_starts_with( $link_raw, 'http' ) ? $link_raw : home_url( $link_raw );
$items     = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:40px">
		<div class="rt-split rt-split--center">
			<div class="rt-stack" style="--rt-stack-gap:14px">
				<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
				<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			</div>
			<div class="rt-stack" style="--rt-stack-gap:16px">
				<?php if ( $text ) : ?><p class="rt-lead"><?php echo esc_html( $text ); ?></p><?php endif; ?>
				<?php if ( $link_lbl ) : ?>
					<div><a class="rt-link-arrow" href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_lbl ); ?></a></div>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:260px">
				<?php foreach ( $items as $item ) : ?>
					<article class="rt-card rt-card--white">
						<div class="rt-card__icon" style="color:var(--rt-link)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'price' ), 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3 class="rt-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

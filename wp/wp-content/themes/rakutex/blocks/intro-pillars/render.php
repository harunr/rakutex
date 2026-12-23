<?php
/**
 * Block: rakutex/intro-pillars
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow  = (string) rakutex_attr( $attributes, 'eyebrow', 'Who we are' );
$heading  = (string) rakutex_attr( $attributes, 'heading', __( 'Your sourcing team, inside', 'rakutex' ) );
$accent   = (string) rakutex_attr( $attributes, 'accent', __( 'Bangladesh.', 'rakutex' ) );
$text     = (string) rakutex_attr( $attributes, 'text', '' );
$link_lbl = (string) rakutex_attr( $attributes, 'linkLabel', '' );
$link_raw = (string) rakutex_attr( $attributes, 'linkUrl', '/about/' );
$link_url = str_starts_with( $link_raw, 'http' ) ? $link_raw : home_url( $link_raw );
$items    = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split" style="align-items:start">
		<div class="rt-stack" style="--rt-stack-gap:22px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $text ) : ?>
				<div class="rt-stack" style="--rt-stack-gap:16px;color:var(--rt-text-muted)">
					<?php echo wp_kses_post( wpautop( $text ) ); ?>
				</div>
			<?php endif; ?>
			<?php if ( $link_lbl ) : ?>
				<div><a class="rt-link-arrow" href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_lbl ); ?></a></div>
			<?php endif; ?>
		</div>
		<?php if ( $items ) : ?>
			<div class="rt-grid" style="--rt-grid-min:min(240px,100%);gap:16px">
				<?php foreach ( $items as $item ) : ?>
					<article class="rt-card rt-card--white" style="padding:26px;gap:12px">
						<div class="rt-card__icon" style="color:var(--rt-link)"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'price' ), 40 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3 class="rt-h3" style="font-size:26px"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( ! empty( $item['text'] ) ) : ?><p class="rt-card__text" style="font-size:15px"><?php echo esc_html( $item['text'] ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

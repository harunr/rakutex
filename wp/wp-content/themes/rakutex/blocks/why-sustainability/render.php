<?php
/**
 * Block: rakutex/why-sustainability
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Why it matters' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Buyers want to know where', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'their clothes come from.', 'rakutex' ) );
$body    = (string) rakutex_attr( $attributes, 'body', '' );
$s1_val  = (string) rakutex_attr( $attributes, 'stat1Value', '~10%' );
$s1_lbl  = (string) rakutex_attr( $attributes, 'stat1Label', '' );
$s2_val  = (string) rakutex_attr( $attributes, 'stat2Value', '~20%' );
$s2_lbl  = (string) rakutex_attr( $attributes, 'stat2Label', '' );
$note    = (string) rakutex_attr( $attributes, 'sourceNote', '' );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split" style="align-items:center">
		<div class="rt-stack" style="--rt-stack-gap:20px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $body ) : ?><div class="rt-stack" style="--rt-stack-gap:16px;color:var(--rt-text-muted)"><?php echo wp_kses_post( wpautop( $body ) ); ?></div><?php endif; ?>
		</div>
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<div class="rt-grid" style="--rt-grid-min:min(220px,100%);gap:16px">
				<div class="rt-card rt-card--white" style="padding:28px;border-top:3px solid var(--rt-color-gold-500)">
					<span class="rt-stat__value" style="font-size:48px"><?php echo esc_html( $s1_val ); ?></span>
					<p class="rt-card__text" style="font-size:14px;margin:0"><?php echo esc_html( $s1_lbl ); ?></p>
				</div>
				<div class="rt-card rt-card--white" style="padding:28px;border-top:3px solid var(--rt-color-gold-500)">
					<span class="rt-stat__value" style="font-size:48px"><?php echo esc_html( $s2_val ); ?></span>
					<p class="rt-card__text" style="font-size:14px;margin:0"><?php echo esc_html( $s2_lbl ); ?></p>
				</div>
			</div>
			<?php if ( $note ) : ?><p class="rt-small" style="margin:0;color:var(--rt-text-subtle)"><?php echo esc_html( $note ); ?></p><?php endif; ?>
		</div>
	</div>
</section>

<?php
/**
 * Block: rakutex/mission-vision
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$items = array_filter( (array) rakutex_attr( $attributes, 'items', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['title'] ) );
if ( ! $items ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'style' => 'border-top:1px solid var(--rt-border)' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container">
		<div class="rt-grid" style="--rt-grid-min:min(280px,100%);gap:20px">
			<?php foreach ( $items as $item ) :
				$hi  = ! empty( $item['highlight'] );
				$cls = $hi ? 'rt-card rt-card--brand' : 'rt-card rt-card--paper';
				$ic  = $hi ? 'var(--rt-color-gold-500)' : 'var(--rt-link)';
				?>
				<article class="<?php echo esc_attr( $cls ); ?>" style="padding:32px;gap:14px">
					<div style="color:<?php echo esc_attr( $ic ); ?>"><?php echo rakutex_icon( (string) ( $item['icon'] ?? 'target' ), 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<h3 class="rt-h3" style="font-size:28px;<?php echo $hi ? 'color:#fff' : ''; ?>"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( ! empty( $item['text'] ) ) : ?>
						<p class="rt-card__text" style="font-size:15px;line-height:1.65;<?php echo $hi ? 'color:var(--rt-text-on-brand-muted)' : ''; ?>"><?php echo esc_html( $item['text'] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

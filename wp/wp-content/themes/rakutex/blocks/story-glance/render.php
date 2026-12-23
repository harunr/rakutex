<?php
/**
 * Block: rakutex/story-glance
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', 'Our story' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'A new company with', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', __( 'two decades', 'rakutex' ) );
$suffix  = (string) rakutex_attr( $attributes, 'headingSuffix', __( 'behind it.', 'rakutex' ) );
$body    = (string) rakutex_attr( $attributes, 'body', '' );
$t_title = (string) rakutex_attr( $attributes, 'tableTitle', __( 'At a glance', 'rakutex' ) );
$rows    = array_filter( (array) rakutex_attr( $attributes, 'rows', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['label'] ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split" style="align-items:start">
		<div class="rt-stack" style="--rt-stack-gap:20px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2">
				<?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $suffix ) : ?> <?php echo esc_html( $suffix ); ?><?php endif; ?>
			</h2>
			<?php if ( $body ) : ?>
				<div class="rt-stack" style="--rt-stack-gap:16px;color:var(--rt-text-muted)">
					<?php echo wp_kses_post( wpautop( $body ) ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php if ( $rows ) : ?>
			<div class="rt-card" style="padding:0;gap:0;overflow:hidden;border-radius:16px">
				<?php if ( $t_title ) : ?>
					<div style="background:var(--rt-surface-tint);padding:16px 24px;border-bottom:1px solid var(--rt-border)">
						<p class="rt-eyebrow" style="margin:0"><?php echo esc_html( $t_title ); ?></p>
					</div>
				<?php endif; ?>
				<dl style="margin:0">
					<?php foreach ( $rows as $row ) : ?>
						<div style="display:grid;grid-template-columns:minmax(120px,155px) 1fr;gap:16px;padding:15px 24px;border-bottom:1px solid var(--rt-border);font-size:15px">
							<dt style="color:var(--rt-text-muted)"><?php echo esc_html( $row['label'] ); ?></dt>
							<dd style="margin:0;font-weight:700;color:var(--rt-text)"><?php echo esc_html( $row['value'] ?? '' ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>
		<?php endif; ?>
	</div>
</section>

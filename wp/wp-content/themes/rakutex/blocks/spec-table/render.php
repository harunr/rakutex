<?php
/**
 * Block: rakutex/spec-table
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading = (string) rakutex_attr( $attributes, 'heading', __( 'Specifications', 'rakutex' ) );
$accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$rows    = array_filter( (array) rakutex_attr( $attributes, 'rows', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['label'] ) );

if ( ! $rows ) {
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split">
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>
		<dl class="rt-card" style="padding:0;gap:0;margin:0;overflow:hidden">
			<?php foreach ( $rows as $row ) : ?>
				<div style="display:grid;grid-template-columns:minmax(120px,180px) 1fr;gap:16px;padding:18px 24px;border-bottom:1px solid var(--rt-border)">
					<dt style="font-weight:700"><?php echo esc_html( $row['label'] ); ?></dt>
					<dd style="margin:0;color:var(--rt-text-muted)"><?php echo esc_html( $row['value'] ?? '' ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

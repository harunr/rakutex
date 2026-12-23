<?php
/**
 * Block: rakutex/stats — only stats marked "Verified by client" are shown.
 *
 * @package rakutex
 * @var array $block      ACF block settings.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_stats = array_filter(
	(array) rakutex_opt( 'stats', array() ),
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['verified'] ) && ! empty( $row['value'] );
	}
);

if ( ! $rakutex_stats ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rt-alert rt-alert--error">' . esc_html__( 'No verified stats yet. Add them in Raku Tex → Company settings → Proof and tick “Verified by client”.', 'rakutex' ) . '</p>';
	}
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section--white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php esc_attr_e( 'Raku Tex in numbers', 'rakutex' ); ?>">
	<div class="rt-container rt-stats" style="padding-block:44px">
		<?php foreach ( $rakutex_stats as $rakutex_row ) : ?>
			<div class="rt-stat">
				<span class="rt-stat__value"><?php echo esc_html( $rakutex_row['value'] ); ?></span>
				<span class="rt-stat__label"><?php echo esc_html( $rakutex_row['label'] ?? '' ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<?php
/**
 * Block: rakutex/stats — only stats marked "Verified" in Company settings are shown.
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_aria  = (string) rakutex_attr( $attributes, 'ariaLabel', __( 'Raku Tex in numbers', 'rakutex' ) );
$rakutex_stats = array_filter(
	(array) rakutex_opt( 'stats', array() ),
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['verified'] ) && ! empty( $row['value'] );
	}
);

if ( ! $rakutex_stats ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="rt-alert rt-alert--error">' . esc_html__( 'No verified stats yet. Add them in Raku Tex → Company settings and tick “Verified”.', 'rakutex' ) . '</p>';
	}
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section--white' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> aria-label="<?php echo esc_attr( $rakutex_aria ); ?>">
	<div class="rt-container rt-stats" style="padding-block:44px">
		<?php foreach ( $rakutex_stats as $rakutex_row ) : ?>
			<div class="rt-stat">
				<span class="rt-stat__value"><?php echo esc_html( $rakutex_row['value'] ); ?></span>
				<span class="rt-stat__label"><?php echo esc_html( $rakutex_row['label'] ?? '' ); ?></span>
			</div>
		<?php endforeach; ?>
	</div>
</section>

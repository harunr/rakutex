<?php
/**
 * Block: rakutex/faq — Services page "Buyer questions". Native <details>, FAQPage JSON-LD.
 *
 * @package rakutex
 * @var array $block      ACF block settings.
 * @var bool  $is_preview True in the editor.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_heading = (string) ( get_field( 'heading' ) ? get_field( 'heading' ) : __( 'Frequently asked', 'rakutex' ) );
$rakutex_items   = array_filter(
	(array) get_field( 'items' ),
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['question'] ) && ! empty( $row['answer'] );
	}
);
if ( ! $rakutex_items ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rt-alert rt-alert--error">' . esc_html__( 'Add at least one question and answer.', 'rakutex' ) . '</p>';
	}
	return;
}
$rakutex_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-split">
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<p class="rt-eyebrow"><?php esc_html_e( 'Buyer questions', 'rakutex' ); ?></p>
			<h2 class="rt-h2"><?php echo esc_html( $rakutex_heading ); ?></h2>
			<p class="rt-lead"><?php esc_html_e( 'Can’t find your answer? Message us on WhatsApp — the CEO and COO answer personally.', 'rakutex' ); ?></p>
		</div>
		<div class="rt-faq">
			<?php
			foreach ( array_values( $rakutex_items ) as $rakutex_i => $rakutex_row ) :
				$rakutex_schema['mainEntity'][] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( $rakutex_row['question'] ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( $rakutex_row['answer'] ),
					),
				);
				?>
				<details class="rt-faq__item" <?php echo 0 === $rakutex_i ? 'open' : ''; ?>>
					<summary><?php echo esc_html( $rakutex_row['question'] ); ?></summary>
					<div class="rt-faq__answer"><?php echo wp_kses_post( wpautop( $rakutex_row['answer'] ) ); ?></div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
	<?php if ( empty( $is_preview ) ) : ?>
		<script type="application/ld+json"><?php echo wp_json_encode( $rakutex_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php endif; ?>
</section>

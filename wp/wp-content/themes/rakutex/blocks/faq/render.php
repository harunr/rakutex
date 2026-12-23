<?php
/**
 * Block: rakutex/faq — Native <details> accordion + FAQPage JSON-LD.
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', __( 'Buyer questions', 'rakutex' ) );
$rakutex_heading = (string) rakutex_attr( $attributes, 'heading', __( 'Frequently asked', 'rakutex' ) );
$rakutex_lead    = (string) rakutex_attr( $attributes, 'lead', __( 'Can’t find your answer? Message us on WhatsApp — the CEO and COO answer personally.', 'rakutex' ) );
$rakutex_items   = array_filter(
	(array) rakutex_attr( $attributes, 'items', array() ),
	static function ( $row ) {
		return is_array( $row ) && ! empty( $row['question'] ) && ! empty( $row['answer'] );
	}
);

if ( ! $rakutex_items ) {
	return;
}

$rakutex_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--paper' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-faq-split">
		<div class="rt-stack" style="--rt-stack-gap:16px">
			<?php if ( $rakutex_eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $rakutex_eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo esc_html( $rakutex_heading ); ?></h2>
			<?php if ( $rakutex_lead ) : ?><p class="rt-lead"><?php echo esc_html( $rakutex_lead ); ?></p><?php endif; ?>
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
	<?php if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) : ?>
		<script type="application/ld+json"><?php echo wp_json_encode( $rakutex_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php endif; ?>
</section>

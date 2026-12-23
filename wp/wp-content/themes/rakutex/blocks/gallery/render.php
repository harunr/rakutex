<?php
/**
 * Block: rakutex/gallery
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$heading = (string) rakutex_attr( $attributes, 'heading', '' );
$images  = array_slice( array_filter( (array) rakutex_attr( $attributes, 'images', array() ), static fn( $r ) => is_array( $r ) && ! empty( $r['id'] ) ), 0, 4 );

if ( ! $images ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="rt-alert">' . esc_html__( 'Select up to 4 images in the Gallery block sidebar.', 'rakutex' ) . '</p>';
	}
	return;
}

$first_id = (int) $images[0]['id'];
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'data-rt-gallery' => '1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:20px">
		<?php if ( $heading ) : ?><h2 class="rt-h3"><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
		<div class="rt-media-slot" style="aspect-ratio:16/9" data-rt-gallery-stage>
			<?php echo wp_get_attachment_image( $first_id, 'large', false, array( 'style' => 'width:100%;height:100%;object-fit:cover' ) ); ?>
		</div>
		<?php if ( count( $images ) > 1 ) : ?>
			<div class="rt-row" style="gap:12px">
				<?php foreach ( $images as $i => $img ) :
					$id  = (int) $img['id'];
					$src = wp_get_attachment_image_url( $id, 'large' );
					?>
					<button type="button" class="rt-media-slot" style="width:96px;aspect-ratio:1;padding:0;cursor:pointer;border:2px solid <?php echo 0 === $i ? 'var(--rt-color-olive-500)' : 'var(--rt-border)'; ?>" data-rt-thumb="<?php echo esc_url( (string) $src ); ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>">
						<?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'style' => 'width:100%;height:100%;object-fit:cover' ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
/**
 * Block: rakutex/page-hero
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_post    = get_post();
$rakutex_eyebrow = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$rakutex_heading = (string) rakutex_attr( $attributes, 'heading', $rakutex_post ? get_the_title( $rakutex_post ) : __( 'Page', 'rakutex' ) );
$rakutex_accent  = (string) rakutex_attr( $attributes, 'accent', '' );
$rakutex_lead    = (string) rakutex_attr( $attributes, 'lead', '' );
$rakutex_parent  = $rakutex_post && $rakutex_post->post_parent ? $rakutex_post->post_parent : 0;
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--brand' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<img class="rt-watermark" src="<?php echo esc_url( RAKUTEX_URI . '/assets/images/logo/rakutex-mark-white.svg' ); ?>" alt="" aria-hidden="true" style="right:-120px;bottom:-200px">
	<div class="rt-container rt-stack" style="position:relative">
		<nav class="rt-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rakutex' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'rakutex' ); ?></a>
			<?php if ( $rakutex_parent ) : ?>
				<span aria-hidden="true">/</span><a href="<?php echo esc_url( get_permalink( $rakutex_parent ) ); ?>"><?php echo esc_html( get_the_title( $rakutex_parent ) ); ?></a>
			<?php endif; ?>
			<?php if ( $rakutex_post ) : ?>
				<span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( get_the_title( $rakutex_post ) ); ?></span>
			<?php endif; ?>
		</nav>
		<?php if ( $rakutex_eyebrow ) : ?>
			<p class="rt-eyebrow"><?php echo esc_html( $rakutex_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="rt-h1" style="max-width:940px"><?php echo rakutex_heading( $rakutex_heading, $rakutex_accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
		<?php if ( $rakutex_lead ) : ?>
			<p class="rt-lead"><?php echo esc_html( $rakutex_lead ); ?></p>
		<?php endif; ?>
	</div>
</section>

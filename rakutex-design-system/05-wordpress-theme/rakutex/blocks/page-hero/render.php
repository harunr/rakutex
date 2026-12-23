<?php
/**
 * Block: rakutex/page-hero — see artboards About / Services / Products / Sustainability / Contact.
 *
 * @package rakutex
 * @var array $block ACF block settings.
 */

defined( 'ABSPATH' ) || exit;

$rakutex_post    = get_post();
$rakutex_eyebrow = (string) get_field( 'eyebrow' );
$rakutex_heading = (string) ( get_field( 'heading' ) ? get_field( 'heading' ) : get_the_title() );
$rakutex_accent  = (string) get_field( 'accent' );
$rakutex_lead    = (string) get_field( 'lead' );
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
			<span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( get_the_title() ); ?></span>
		</nav>
		<?php if ( $rakutex_eyebrow ) : ?>
			<p class="rt-eyebrow"><?php echo esc_html( $rakutex_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="rt-h1" style="max-width:940px"><?php echo rakutex_heading( $rakutex_heading, $rakutex_accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?></h1>
		<?php if ( $rakutex_lead ) : ?>
			<p class="rt-lead"><?php echo esc_html( $rakutex_lead ); ?></p>
		<?php endif; ?>
	</div>
</section>

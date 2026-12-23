<?php
/**
 * Product category template — matches the "Product category template — Knitwear" artboard.
 * Fields: see acf-json/group_rt_category.json. Extra blocks added in the editor render after the checkpoints.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$rakutex_icon    = (string) rakutex_meta( get_the_ID(), 'icon', 'knit' );
	$rakutex_types   = (array) rakutex_meta( get_the_ID(), 'product_types', array() );
	$rakutex_specs   = (array) rakutex_meta( get_the_ID(), 'spec_rows', array() );
	$rakutex_gallery = (array) rakutex_meta( get_the_ID(), 'gallery', array() );
	$rakutex_checks  = (array) rakutex_meta( get_the_ID(), 'checkpoints', array() );
	$rakutex_related = (array) rakutex_meta( get_the_ID(), 'related', array() );
	$rakutex_family  = get_the_terms( get_the_ID(), 'rt_family' );
	?>
	<section class="rt-section rt-section--paper">
		<div class="rt-container rt-split rt-split--center">
			<div class="rt-stack" style="--rt-stack-gap:22px">
				<nav class="rt-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'rakutex' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'rakutex' ); ?></a><span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Products', 'rakutex' ); ?></a><span aria-hidden="true">/</span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>
				<div class="rt-row" style="color:var(--rt-link)">
					<?php echo rakutex_icon( $rakutex_icon ? $rakutex_icon : 'knit', 48 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- local SVG. ?>
					<?php if ( $rakutex_family && ! is_wp_error( $rakutex_family ) ) : ?>
						<span class="rt-eyebrow"><?php echo esc_html( $rakutex_family[0]->name . ' ' . __( 'family', 'rakutex' ) ); ?></span>
					<?php endif; ?>
				</div>
				<h1 class="rt-display"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="rt-lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="rt-row">
					<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
						<?php
						/* translators: %s: category name, lower case. */
						printf( esc_html__( 'Request a %s quote →', 'rakutex' ), esc_html( strtolower( get_the_title() ) ) );
						?>
					</a>
					<a class="rt-btn rt-btn--outline" href="#capabilities"><?php esc_html_e( 'Capabilities', 'rakutex' ); ?></a>
				</div>
			</div>
			<div class="rt-stack" style="--rt-stack-gap:12px">
				<?php if ( $rakutex_gallery ) : ?>
					<?php $rakutex_first_id = is_array( $rakutex_gallery[0] ) ? (int) ( $rakutex_gallery[0]['ID'] ?? 0 ) : (int) $rakutex_gallery[0]; ?>
					<div class="rt-media-slot" style="aspect-ratio:5/4"><?php echo wp_get_attachment_image( $rakutex_first_id, 'large' ); ?></div>
					<?php if ( count( $rakutex_gallery ) > 1 ) : ?>
						<div class="rt-grid" style="--rt-grid-min:80px;gap:12px">
							<?php foreach ( array_slice( $rakutex_gallery, 1 ) as $rakutex_img ) : ?>
								<?php $rakutex_img_id = is_array( $rakutex_img ) ? (int) ( $rakutex_img['ID'] ?? 0 ) : (int) $rakutex_img; ?>
								<div class="rt-media-slot" style="aspect-ratio:1"><?php echo wp_get_attachment_image( $rakutex_img_id, 'thumbnail' ); ?></div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<div class="rt-media-slot" style="aspect-ratio:5/4;color:var(--rt-link)"><?php echo rakutex_icon( $rakutex_icon ? $rakutex_icon : 'knit', 140 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( $rakutex_types ) : ?>
		<section class="rt-section rt-section--white">
			<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
				<h2 class="rt-h2"><?php echo rakutex_heading( __( 'What we make in', 'rakutex' ), strtolower( get_the_title() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<div class="rt-grid" style="--rt-grid-min:180px;gap:14px">
					<?php foreach ( $rakutex_types as $rakutex_type ) : ?>
						<div class="rt-card rt-card--paper" style="padding:20px;gap:6px">
							<strong style="font-size:17px"><?php echo esc_html( $rakutex_type['name'] ?? '' ); ?></strong>
							<span class="rt-card__text" style="font-size:14px"><?php echo esc_html( $rakutex_type['note'] ?? '' ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $rakutex_specs ) : ?>
		<section class="rt-section rt-section--paper" id="capabilities">
			<div class="rt-container rt-split">
				<div class="rt-stack" style="--rt-stack-gap:16px">
					<p class="rt-eyebrow"><?php esc_html_e( 'Capabilities', 'rakutex' ); ?></p>
					<h2 class="rt-h2"><?php echo rakutex_heading( __( 'Fabrics, finishes and', 'rakutex' ), __( 'certified options.', 'rakutex' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<p class="rt-lead"><?php esc_html_e( 'The table is indicative. Your tech pack decides the final construction — we guide you if you need it.', 'rakutex' ); ?></p>
				</div>
				<dl class="rt-card" style="padding:0;gap:0;margin:0;overflow:hidden">
					<?php foreach ( $rakutex_specs as $rakutex_spec ) : ?>
						<div style="display:grid;grid-template-columns:minmax(120px,180px) 1fr;gap:16px;padding:18px 24px;border-bottom:1px solid var(--rt-border)">
							<dt style="font-weight:700"><?php echo esc_html( $rakutex_spec['label'] ?? '' ); ?></dt>
							<dd style="margin:0;color:var(--rt-text-muted)"><?php echo esc_html( $rakutex_spec['value'] ?? '' ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $rakutex_checks ) : ?>
		<section class="rt-section rt-section--brand">
			<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
				<div class="rt-stack" style="--rt-stack-gap:14px">
					<p class="rt-eyebrow"><?php esc_html_e( 'Quality checkpoints', 'rakutex' ); ?></p>
					<h2 class="rt-h2">
						<?php
						/* translators: %s: category name, lower case. */
						printf( esc_html__( 'Where we check your %s', 'rakutex' ), esc_html( strtolower( get_the_title() ) ) );
						?>
					</h2>
				</div>
				<ol class="rt-grid" style="--rt-grid-min:200px;list-style:none;margin:0;padding:0;gap:12px">
					<?php foreach ( array_values( $rakutex_checks ) as $rakutex_n => $rakutex_check ) : ?>
						<li style="border-top:2px solid var(--rt-color-gold-500);padding-top:16px;display:flex;flex-direction:column;gap:6px">
							<span class="rt-stat__value" style="font-size:28px;color:var(--rt-color-gold-500)"><?php echo esc_html( str_pad( (string) ( $rakutex_n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<strong style="font-size:17px"><?php echo esc_html( $rakutex_check['title'] ?? '' ); ?></strong>
							<span style="font-size:14px;line-height:1.55;color:var(--rt-color-olive-100)"><?php echo esc_html( $rakutex_check['text'] ?? '' ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<div class="rt-content is-layout-constrained has-global-padding"><?php the_content(); ?></div>

	<?php if ( $rakutex_related ) : ?>
		<section class="rt-section rt-section--white">
			<div class="rt-container rt-stack" style="--rt-stack-gap:32px">
				<div class="rt-row" style="justify-content:space-between">
					<h2 class="rt-h2"><?php esc_html_e( 'Related categories', 'rakutex' ); ?></h2>
					<a class="rt-link-arrow" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'All products', 'rakutex' ); ?></a>
				</div>
				<div class="rt-grid" style="--rt-grid-min:260px;gap:16px">
					<?php foreach ( $rakutex_related as $rakutex_rel ) : ?>
						<a class="rt-card rt-card--paper rt-card--link" href="<?php echo esc_url( get_permalink( $rakutex_rel ) ); ?>" style="flex-direction:row;align-items:center;gap:16px;padding:22px">
							<span style="color:var(--rt-link)"><?php echo rakutex_icon( (string) rakutex_meta( (int) $rakutex_rel, 'icon', 'knit' ), 48 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="rt-stack" style="--rt-stack-gap:2px"><span class="rt-card__title"><?php echo esc_html( get_the_title( $rakutex_rel ) ); ?></span><span class="rt-card__text" style="font-size:14px"><?php echo esc_html( (string) rakutex_meta( (int) $rakutex_rel, 'summary', '' ) ); ?></span></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	echo do_blocks( '<!-- wp:rakutex/cta-band {"align":"full","heading":"Planning a ' . esc_attr( strtolower( get_the_title() ) ) . ' programme?","accent":"Send the tech pack."} /-->' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered by the block.
endwhile;

get_footer();

<?php
/**
 * Block: rakutex/category-grid
 * Compact mode = Home 5-col grid; Full mode = Products catalogue with photo slot, type chips, typical fabrics, Details & Inquire buttons.
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow      = (string) rakutex_attr( $attributes, 'eyebrow', 'What we source' );
$heading      = (string) rakutex_attr( $attributes, 'heading', __( 'Every category Bangladesh makes well —', 'rakutex' ) );
$accent       = (string) rakutex_attr( $attributes, 'accent', __( '360° coverage.', 'rakutex' ) );
$lead         = (string) rakutex_attr( $attributes, 'lead', '' );
$show_filters = ! empty( $attributes['showFilters'] );
$show_search  = ! empty( $attributes['showSearch'] );
$compact      = ! empty( $attributes['compact'] );
$link_lbl     = (string) rakutex_attr( $attributes, 'linkLabel', __( 'View all products', 'rakutex' ) );
$link_raw     = (string) rakutex_attr( $attributes, 'linkUrl', '/products/' );
$link_url     = str_starts_with( $link_raw, 'http' ) ? $link_raw : home_url( $link_raw );

$categories = get_posts(
	array(
		'post_type'      => 'rt_category',
		'posts_per_page' => 50,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
$families = get_terms( array( 'taxonomy' => 'rt_family', 'hide_empty' => true ) );
$total    = count( $categories );
$sec_cls  = $compact ? 'rt-section rt-section--white' : 'rt-section rt-section--paper';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => $sec_cls, 'style' => $compact ? 'border-top:1px solid var(--rt-border)' : '', 'data-rt-category-grid' => '1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:36px">
		<?php if ( $compact ) : ?>
			<div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:24px">
				<div class="rt-stack" style="--rt-stack-gap:16px;max-width:720px">
					<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
					<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
				</div>
				<?php if ( $link_lbl ) : ?>
					<a class="rt-btn rt-btn--olive rt-btn--sm" href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_lbl ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( ( $show_filters && ! is_wp_error( $families ) && $families ) || $show_search ) : ?>
			<div class="rt-stack" style="--rt-stack-gap:14px">
				<div class="rt-row" style="justify-content:space-between;align-items:center;gap:16px">
					<?php if ( $show_filters && ! is_wp_error( $families ) && $families ) : ?>
						<div class="rt-row" role="group" aria-label="<?php esc_attr_e( 'Filter by product family', 'rakutex' ); ?>">
							<button type="button" class="rt-chip" aria-pressed="true" data-rt-family="all"><?php echo esc_html( 'All ' . $total ); ?></button>
							<?php foreach ( $families as $fam ) : ?>
								<button type="button" class="rt-chip" aria-pressed="false" data-rt-family="<?php echo esc_attr( $fam->slug ); ?>"><?php echo esc_html( $fam->name . ' ' . (int) $fam->count ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( $show_search ) : ?>
						<label class="rt-visually-hidden" for="rt-cat-search"><?php esc_html_e( 'Search products', 'rakutex' ); ?></label>
						<input id="rt-cat-search" type="search" class="rt-input" style="max-width:260px" placeholder="<?php esc_attr_e( 'Search products…', 'rakutex' ); ?>" data-rt-search>
					<?php endif; ?>
				</div>
				<?php if ( ! $compact ) : ?>
					<p class="rt-small" style="margin:0;color:var(--rt-text-muted)" data-rt-count><?php printf( esc_html__( 'Showing %1$d of %2$d categories', 'rakutex' ), (int) $total, (int) $total ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $categories ) : ?>
			<?php if ( $compact ) : ?>
				<div class="rt-grid" style="--rt-grid-min:min(210px,100%);gap:16px">
					<?php foreach ( $categories as $cat ) :
						$icon    = (string) rakutex_meta( $cat->ID, 'icon', 'knit' );
						$summary = (string) rakutex_meta( $cat->ID, 'summary', get_the_excerpt( $cat ) );
						$terms   = get_the_terms( $cat->ID, 'rt_family' );
						$slugs   = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
						?>
						<a class="rt-card rt-card--paper rt-card--link" href="<?php echo esc_url( get_permalink( $cat ) ); ?>" style="padding:24px 22px;min-height:196px" data-rt-card data-families="<?php echo esc_attr( $slugs ); ?>" data-title="<?php echo esc_attr( strtolower( $cat->post_title . ' ' . $summary ) ); ?>">
							<div class="rt-card__icon" style="color:var(--rt-link)"><?php echo rakutex_icon( $icon ? $icon : 'knit', 52 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<h3 class="rt-card__title" style="font-family:var(--rt-font-display);font-weight:500;font-size:24px;line-height:1.15"><?php echo esc_html( $cat->post_title ); ?></h3>
							<?php if ( $summary ) : ?><p class="rt-card__text" style="font-size:14px"><?php echo esc_html( $summary ); ?></p><?php endif; ?>
							<span class="rt-card__more"><?php esc_html_e( 'Inquire →', 'rakutex' ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="rt-grid" style="--rt-grid-min:min(340px,100%);gap:22px">
					<?php foreach ( $categories as $cat ) :
						$icon     = (string) rakutex_meta( $cat->ID, 'icon', 'knit' );
						$summary  = (string) rakutex_meta( $cat->ID, 'summary', get_the_excerpt( $cat ) );
						$types    = (array) rakutex_meta( $cat->ID, 'product_types', array() );
						$fabrics  = (string) rakutex_meta( $cat->ID, 'typical_fabrics', '' );
						$gallery  = (array) rakutex_meta( $cat->ID, 'gallery', array() );
						$terms    = get_the_terms( $cat->ID, 'rt_family' );
						$fam_name = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
						$slugs    = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
						$search_h = strtolower( $cat->post_title . ' ' . $summary . ' ' . $fabrics . ' ' . implode( ' ', wp_list_pluck( $types, 'name' ) ) );
						?>
						<article class="rt-card rt-card--white" style="padding:0;overflow:hidden;gap:0" data-rt-card data-families="<?php echo esc_attr( $slugs ); ?>" data-title="<?php echo esc_attr( $search_h ); ?>">
							<div style="position:relative;aspect-ratio:16/10;background:var(--rt-surface-tint);border-bottom:1px solid var(--rt-border);display:flex;align-items:center;justify-content:center;overflow:hidden">
								<?php if ( ! empty( $gallery[0] ) ) : ?>
									<?php $gid = is_array( $gallery[0] ) ? (int) ( $gallery[0]['ID'] ?? 0 ) : (int) $gallery[0]; ?>
									<?php echo wp_get_attachment_image( $gid, 'rt-card', false, array( 'style' => 'width:100%;height:100%;object-fit:cover' ) ); ?>
								<?php else : ?>
									<span style="color:var(--rt-link);opacity:.85"><?php echo rakutex_icon( $icon ? $icon : 'knit', 68 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<span style="position:absolute;bottom:12px;right:12px;font-size:12px;color:var(--rt-text-subtle);border:1px dashed var(--rt-border-field);border-radius:999px;padding:3px 10px;background:rgba(255,255,255,.7)"><?php esc_html_e( 'Photo slot', 'rakutex' ); ?></span>
								<?php endif; ?>
								<?php if ( $fam_name ) : ?>
									<span class="rt-badge" style="position:absolute;top:14px;left:14px"><?php echo esc_html( $fam_name ); ?></span>
								<?php endif; ?>
							</div>
							<div style="padding:24px;display:flex;flex-direction:column;gap:14px;flex:1">
								<h2 class="rt-h3" style="font-size:26px;margin:0"><?php echo esc_html( $cat->post_title ); ?></h2>
								<?php if ( $types ) : ?>
									<div style="display:flex;flex-wrap:wrap;gap:6px">
										<?php foreach ( $types as $t ) : if ( ! empty( $t['name'] ) ) : ?>
											<span style="background:var(--rt-surface-tint);border:1px solid var(--rt-border);border-radius:999px;padding:4px 11px;font-size:13px;color:var(--rt-text)"><?php echo esc_html( $t['name'] ); ?></span>
										<?php endif; endforeach; ?>
									</div>
								<?php elseif ( $summary ) : ?>
									<p class="rt-card__text" style="font-size:14px;margin:0"><?php echo esc_html( $summary ); ?></p>
								<?php endif; ?>
								<?php if ( $fabrics ) : ?>
									<p style="margin:0;font-size:14px;line-height:1.5;color:var(--rt-text-muted)"><strong style="color:var(--rt-text)"><?php esc_html_e( 'Typical fabrics:', 'rakutex' ); ?></strong> <?php echo esc_html( $fabrics ); ?></p>
								<?php endif; ?>
								<div class="rt-row" style="margin-top:auto;padding-top:12px;border-top:1px solid var(--rt-border);justify-content:space-between;align-items:center">
									<a class="rt-btn rt-btn--outline rt-btn--sm" href="<?php echo esc_url( get_permalink( $cat ) ); ?>"><?php esc_html_e( 'Details', 'rakutex' ); ?></a>
									<a class="rt-btn rt-btn--olive rt-btn--sm" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Inquire →', 'rakutex' ); ?></a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>

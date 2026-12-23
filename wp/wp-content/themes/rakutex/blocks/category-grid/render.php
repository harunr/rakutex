<?php
/**
 * Block: rakutex/category-grid
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow      = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading      = (string) rakutex_attr( $attributes, 'heading', __( 'Product', 'rakutex' ) );
$accent       = (string) rakutex_attr( $attributes, 'accent', __( 'categories.', 'rakutex' ) );
$lead         = (string) rakutex_attr( $attributes, 'lead', '' );
$show_filters = ! isset( $attributes['showFilters'] ) || (bool) $attributes['showFilters'];
$show_search  = ! empty( $attributes['showSearch'] );
$compact      = ! empty( $attributes['compact'] );
$link_lbl     = (string) rakutex_attr( $attributes, 'linkLabel', '' );
$link_raw     = (string) rakutex_attr( $attributes, 'linkUrl', '/products/' );
$link_url     = str_starts_with( $link_raw, 'http' ) ? $link_raw : home_url( $link_raw );

$categories = get_posts(
	array(
		'post_type'      => 'rt_category',
		'posts_per_page' => $compact ? 6 : 50,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
$families = get_terms( array( 'taxonomy' => 'rt_family', 'hide_empty' => true ) );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'data-rt-category-grid' => '1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:32px">
		<div class="rt-split rt-split--center">
			<div class="rt-stack" style="--rt-stack-gap:12px">
				<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
				<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
				<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
			</div>
			<?php if ( $compact && $link_lbl ) : ?>
				<div style="text-align:right"><a class="rt-link-arrow" href="<?php echo esc_url( $link_url ); ?>"><?php echo esc_html( $link_lbl ); ?></a></div>
			<?php endif; ?>
		</div>

		<?php if ( ( $show_filters && ! is_wp_error( $families ) && $families ) || $show_search ) : ?>
			<div class="rt-row" style="justify-content:space-between;align-items:center;gap:16px">
				<?php if ( $show_filters && ! is_wp_error( $families ) && $families ) : ?>
					<div class="rt-row" role="group" aria-label="<?php esc_attr_e( 'Filter by product family', 'rakutex' ); ?>">
						<button type="button" class="rt-chip" aria-pressed="true" data-rt-family="all"><?php esc_html_e( 'All', 'rakutex' ); ?></button>
						<?php foreach ( $families as $fam ) : ?>
							<button type="button" class="rt-chip" aria-pressed="false" data-rt-family="<?php echo esc_attr( $fam->slug ); ?>"><?php echo esc_html( $fam->name ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
				<?php if ( $show_search ) : ?>
					<label class="rt-visually-hidden" for="rt-cat-search"><?php esc_html_e( 'Search categories', 'rakutex' ); ?></label>
					<input id="rt-cat-search" type="search" class="rt-input" style="max-width:260px" placeholder="<?php esc_attr_e( 'Search categories…', 'rakutex' ); ?>" data-rt-search>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $categories ) : ?>
			<div class="rt-grid" style="--rt-grid-min:<?php echo $compact ? '280px' : '240px'; ?>">
				<?php foreach ( $categories as $cat ) :
					$icon    = (string) rakutex_meta( $cat->ID, 'icon', 'knit' );
					$summary = (string) rakutex_meta( $cat->ID, 'summary', get_the_excerpt( $cat ) );
					$terms   = get_the_terms( $cat->ID, 'rt_family' );
					$slugs   = ( $terms && ! is_wp_error( $terms ) ) ? implode( ' ', wp_list_pluck( $terms, 'slug' ) ) : '';
					?>
					<a class="rt-card rt-card--paper rt-card--link" href="<?php echo esc_url( get_permalink( $cat ) ); ?>" data-rt-card data-families="<?php echo esc_attr( $slugs ); ?>" data-title="<?php echo esc_attr( strtolower( $cat->post_title . ' ' . $summary ) ); ?>">
						<div class="rt-card__icon" style="color:var(--rt-link)"><?php echo rakutex_icon( $icon ? $icon : 'knit', 44 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
						<h3 class="rt-card__title"><?php echo esc_html( $cat->post_title ); ?></h3>
						<?php if ( $summary ) : ?><p class="rt-card__text"><?php echo esc_html( $summary ); ?></p><?php endif; ?>
						<span class="rt-card__more"><?php esc_html_e( 'View specs →', 'rakutex' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="rt-alert"><?php esc_html_e( 'No product categories published yet. Add them under Product categories in WP Admin.', 'rakutex' ); ?></p>
		<?php endif; ?>
	</div>
</section>

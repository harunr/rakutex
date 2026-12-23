<?php
/**
 * Block: rakutex/cert-directory
 *
 * @package rakutex
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow      = (string) rakutex_attr( $attributes, 'eyebrow', '' );
$heading      = (string) rakutex_attr( $attributes, 'heading', __( 'Standards directory', 'rakutex' ) );
$accent       = (string) rakutex_attr( $attributes, 'accent', '' );
$lead         = (string) rakutex_attr( $attributes, 'lead', '' );
$show_filters = ! isset( $attributes['showFilters'] ) || (bool) $attributes['showFilters'];

$certs = get_posts(
	array(
		'post_type'      => 'rt_certification',
		'posts_per_page' => 100,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);
$groups = array();
foreach ( $certs as $c ) {
	$g = (string) rakutex_meta( $c->ID, 'group', 'Materials' );
	if ( $g && ! in_array( $g, $groups, true ) ) {
		$groups[] = $g;
	}
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'rt-section rt-section--white', 'data-rt-cert-dir' => '1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="rt-container rt-stack" style="--rt-stack-gap:32px">
		<div class="rt-stack" style="--rt-stack-gap:12px;max-width:760px">
			<?php if ( $eyebrow ) : ?><p class="rt-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
			<h2 class="rt-h2"><?php echo rakutex_heading( $heading, $accent ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<?php if ( $lead ) : ?><p class="rt-lead"><?php echo esc_html( $lead ); ?></p><?php endif; ?>
		</div>

		<?php if ( $show_filters && $groups ) : ?>
			<div class="rt-row" role="group" aria-label="<?php esc_attr_e( 'Filter certifications by group', 'rakutex' ); ?>">
				<button type="button" class="rt-chip" aria-pressed="true" data-rt-group="all"><?php esc_html_e( 'All', 'rakutex' ); ?></button>
				<?php foreach ( $groups as $g ) : ?>
					<button type="button" class="rt-chip" aria-pressed="false" data-rt-group="<?php echo esc_attr( sanitize_title( $g ) ); ?>"><?php echo esc_html( $g ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $certs ) : ?>
			<div class="rt-grid" style="--rt-grid-min:260px">
				<?php foreach ( $certs as $c ) :
					$g    = (string) rakutex_meta( $c->ID, 'group', 'Materials' );
					$desc = (string) rakutex_meta( $c->ID, 'description', '' );
					?>
					<article class="rt-card rt-card--white" data-rt-cert-card data-group="<?php echo esc_attr( sanitize_title( $g ) ); ?>">
						<span class="rt-tag" style="align-self:flex-start"><?php echo esc_html( $g ); ?></span>
						<h3 class="rt-card__title"><?php echo esc_html( $c->post_title ); ?></h3>
						<?php if ( $desc ) : ?><p class="rt-card__text"><?php echo esc_html( $desc ); ?></p><?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="rt-alert"><?php esc_html_e( 'No certifications added yet.', 'rakutex' ); ?></p>
		<?php endif; ?>
	</div>
</section>

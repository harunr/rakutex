<?php
/**
 * Fallback template (blog index, archives, search).
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="rt-section rt-section--paper">
	<div class="rt-container rt-stack">
		<h1 class="rt-h1"><?php echo esc_html( is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="rt-grid" style="--rt-grid-min:320px">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a class="rt-card rt-card--link" href="<?php the_permalink(); ?>">
						<h2 class="rt-card__title"><?php the_title(); ?></h2>
						<p class="rt-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<span class="rt-card__more"><?php esc_html_e( 'Read more →', 'rakutex' ); ?></span>
					</a>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="rt-lead"><?php esc_html_e( 'Nothing here yet.', 'rakutex' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();

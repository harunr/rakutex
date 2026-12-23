<?php
/**
 * Site footer + floating WhatsApp button — matches the "Component — Site footer" artboard.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<footer class="rt-footer">
	<img class="rt-watermark" src="<?php echo esc_url( RAKUTEX_URI . '/assets/images/logo/rakutex-mark-white.svg' ); ?>" alt="" aria-hidden="true" style="right:-80px;bottom:-120px;opacity:.05;width:420px">
	<div class="rt-container">
		<div class="rt-footer__cols">
			<div class="rt-stack" style="--rt-stack-gap:18px">
				<img src="<?php echo esc_url( rakutex_logo( 'gold' ) ); ?>" alt="Raku Tex BD." width="230" height="49">
				<p style="margin:0;font-size:14px;line-height:1.65"><?php esc_html_e( 'A Bangladesh sourcing and buying house serving brands, retailers and importers across Asia, Europe and the USA.', 'rakutex' ); ?></p>
				<p class="rt-eyebrow" style="color:var(--rt-color-gold-500)">PQS — Price · Quality · Service</p>
			</div>
			<nav aria-label="<?php esc_attr_e( 'Footer — explore', 'rakutex' ); ?>">
				<p class="rt-footer__title"><?php esc_html_e( 'Explore', 'rakutex' ); ?></p>
				<?php wp_nav_menu( array( 'theme_location' => 'footer_explore', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
			</nav>
			<nav aria-label="<?php esc_attr_e( 'Footer — products', 'rakutex' ); ?>">
				<p class="rt-footer__title"><?php esc_html_e( 'What we source', 'rakutex' ); ?></p>
				<?php wp_nav_menu( array( 'theme_location' => 'footer_products', 'container' => false, 'depth' => 1, 'fallback_cb' => false ) ); ?>
			</nav>
			<div class="rt-stack" style="--rt-stack-gap:12px;font-size:14px;line-height:1.6">
				<p class="rt-footer__title"><?php esc_html_e( 'Office', 'rakutex' ); ?></p>
				<div><?php echo nl2br( esc_html( (string) rakutex_opt( 'address', 'Friends Rangdhanu, House 50 (1st Floor), Road 03, Sector 12, Uttara, Dhaka 1230, Bangladesh' ) ) ); ?></div>
				<?php
				$rakutex_leaders = get_posts(
					array(
						'post_type'      => 'rt_leader',
						'posts_per_page' => 4,
						'orderby'        => 'menu_order',
						'order'          => 'ASC',
					)
				);
				foreach ( $rakutex_leaders as $rakutex_leader ) :
					$rakutex_role  = function_exists( 'get_field' ) ? (string) get_field( 'role', $rakutex_leader->ID ) : '';
					$rakutex_phone = function_exists( 'get_field' ) ? (string) get_field( 'phone', $rakutex_leader->ID ) : '';
					$rakutex_mail  = function_exists( 'get_field' ) ? (string) get_field( 'email', $rakutex_leader->ID ) : '';
					?>
					<div>
						<strong style="color:#fff"><?php echo esc_html( get_the_title( $rakutex_leader ) . ( $rakutex_role ? ', ' . $rakutex_role : '' ) ); ?></strong><br>
						<?php if ( $rakutex_phone ) : ?><a href="<?php echo esc_url( 'tel:' . $rakutex_phone ); ?>"><?php echo esc_html( $rakutex_phone ); ?></a><?php endif; ?>
						<?php if ( $rakutex_mail ) : ?> · <a style="color:var(--rt-color-gold-500)" href="<?php echo esc_url( 'mailto:' . $rakutex_mail ); ?>"><?php echo esc_html( $rakutex_mail ); ?></a><?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="rt-footer__bottom">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Raku Tex BD. <?php esc_html_e( 'All rights reserved. Est. June 2024.', 'rakutex' ); ?></span>
			<span><?php esc_html_e( 'Partner factory details are shared with buyers on request, under NDA.', 'rakutex' ); ?></span>
			<?php the_privacy_policy_link(); ?>
		</div>
	</div>
</footer>
<a class="rt-fab" href="<?php echo esc_url( rakutex_whatsapp_url() ); ?>" aria-label="<?php esc_attr_e( 'Chat with Raku Tex on WhatsApp', 'rakutex' ); ?>" data-rt-event="whatsapp_click">
	<svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3z"/><path d="M9 8.2c-.4 3.3 3.2 6.9 6.6 6.7l1-1.4-2-1.1-1 .8c-1-.5-2-1.5-2.5-2.5l.8-1-1-2z"/></svg>
</a>
<?php wp_footer(); ?>
</body>
</html>

<?php
/**
 * Site header — matches the "Component — Site header" artboard.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

$rakutex_email    = (string) rakutex_opt( 'email', 'zakaria@rakutex.com' );
$rakutex_whatsapp = (string) rakutex_opt( 'whatsapp', '+8801676792044' );
$rakutex_contact  = home_url( '/contact/' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="rt-skip" href="#main"><?php esc_html_e( 'Skip to content', 'rakutex' ); ?></a>

<header class="rt-header">
	<div class="rt-header__util">
		<div class="rt-container">
			<span><?php esc_html_e( 'Sourcing & buying house · Uttara, Dhaka, Bangladesh', 'rakutex' ); ?></span>
			<div class="rt-row" style="gap:24px">
				<a href="<?php echo esc_url( 'mailto:' . $rakutex_email ); ?>"><?php echo esc_html( $rakutex_email ); ?></a>
				<a class="is-accent" href="<?php echo esc_url( rakutex_whatsapp_url( $rakutex_whatsapp ) ); ?>">WhatsApp <?php echo esc_html( $rakutex_whatsapp ); ?></a>
			</div>
		</div>
	</div>
	<div class="rt-header__bar">
		<div class="rt-container">
			<a class="rt-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Raku Tex BD. — home', 'rakutex' ); ?>">
				<img src="<?php echo esc_url( rakutex_logo( 'gold' ) ); ?>" alt="Raku Tex BD." width="215" height="46">
			</a>
			<nav class="rt-nav" aria-label="<?php esc_attr_e( 'Main', 'rakutex' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => 'rakutex_menu_fallback',
					)
				);
				?>
				<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( $rakutex_contact ); ?>"><?php esc_html_e( 'Request a quote', 'rakutex' ); ?> <span aria-hidden="true">→</span></a>
			</nav>
			<button class="rt-menu-toggle" type="button" aria-expanded="false" aria-controls="rt-mobile-nav" aria-label="<?php esc_attr_e( 'Open menu', 'rakutex' ); ?>" data-label-open="<?php esc_attr_e( 'Open menu', 'rakutex' ); ?>" data-label-close="<?php esc_attr_e( 'Close menu', 'rakutex' ); ?>">
				<svg class="rt-icon-open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7H20M4 12H20M4 17H20"/></svg>
				<svg class="rt-icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6L18 18M18 6L6 18"/></svg>
			</button>
		</div>
	</div>
	<div class="rt-mobile-nav" id="rt-mobile-nav">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'rakutex_menu_fallback',
			)
		);
		?>
		<a class="rt-btn rt-btn--gold" href="<?php echo esc_url( $rakutex_contact ); ?>"><?php esc_html_e( 'Request a quote', 'rakutex' ); ?></a>
		<a class="rt-btn rt-btn--ghost" href="<?php echo esc_url( rakutex_whatsapp_url( $rakutex_whatsapp ) ); ?>"><?php esc_html_e( 'Chat on WhatsApp', 'rakutex' ); ?></a>
	</div>
</header>
<main id="main">

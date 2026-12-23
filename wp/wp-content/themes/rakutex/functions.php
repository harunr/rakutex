<?php
/**
 * Raku Tex BD. theme bootstrap.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;

define( 'RAKUTEX_VERSION', '1.0.0' );
define( 'RAKUTEX_DIR', get_template_directory() );
define( 'RAKUTEX_URI', get_template_directory_uri() );

foreach ( array( 'helpers', 'setup', 'enqueue', 'cpt', 'acf', 'blocks', 'schema', 'security' ) as $rakutex_file ) {
	require_once RAKUTEX_DIR . '/inc/' . $rakutex_file . '.php';
}

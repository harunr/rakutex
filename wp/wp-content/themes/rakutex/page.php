<?php
/**
 * Pages are built entirely from blocks (rakutex/* ACF blocks + core blocks).
 * Raku Tex blocks default to align full and output their own <section>; core blocks are constrained to 760px.
 *
 * @package rakutex
 */

defined( 'ABSPATH' ) || exit;
get_header();

echo '<div class="rt-content is-layout-constrained has-global-padding">';
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
echo '</div>';

get_footer();

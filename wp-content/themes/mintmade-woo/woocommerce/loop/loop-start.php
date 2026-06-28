<?php
/**
 * Product Loop Start
 *
 * @package mintmade
 * @see     https://woo.com/document/template-structure/
 */

defined( 'ABSPATH' ) || exit;
?>
<ul id="products" class="products columns-<?php echo esc_attr( wc_get_loop_prop( 'columns' ) ); ?>">

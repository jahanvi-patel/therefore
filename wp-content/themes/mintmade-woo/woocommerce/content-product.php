<?php
/**
 * The template for displaying product content within loops
 *
 * @package mintmade
 * @see     https://woo.com/document/template-structure/
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility
if ( empty( $product ) || ! $product->is_visible() ) return;
?>

<li <?php wc_product_class( '', $product ); ?>>

	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item
	 * - woocommerce_template_loop_product_link_open (10)
	 */
	do_action( 'woocommerce_before_shop_loop_item' );
	?>

	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item_title
	 * - mintmade_open_image_wrapper  (5)  — opens .mintmade-card-image-wrap
	 * - woocommerce_show_product_loop_sale_flash (10)
	 * - woocommerce_template_loop_product_thumbnail (10)
	 * - mintmade_close_image_wrapper (15) — closes .mintmade-card-image-wrap
	 * - mintmade_open_card_text      (14) — opens .mintmade-card-text (adjusted below)
	 */
	do_action( 'woocommerce_before_shop_loop_item_title' );
	?>

	<?php
	/**
	 * Hook: woocommerce_shop_loop_item_title
	 * - woocommerce_template_loop_product_title (10)
	 */
	do_action( 'woocommerce_shop_loop_item_title' );
	?>

	<?php
	/**
	 * Hook: woocommerce_after_shop_loop_item_title
	 * - woocommerce_template_loop_price (5) — re-ordered in functions.php
	 */
	do_action( 'woocommerce_after_shop_loop_item_title' );
	?>

	<?php
	/**
	 * Hook: woocommerce_after_shop_loop_item
	 * - woocommerce_template_loop_product_link_close (5)
	 * - woocommerce_template_loop_add_to_cart        (10)
	 * - mintmade_close_card_text                     (99)
	 */
	do_action( 'woocommerce_after_shop_loop_item' );
	?>

</li>

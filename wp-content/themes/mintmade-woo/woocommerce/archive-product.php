<?php
/**
 * The Template for displaying product archives, including the main shop page
 * which is a special page.
 *
 * @package mintmade
 * @see     https://woo.com/document/template-structure/
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' ); ?>

<main id="main" class="site-main" role="main">

	<?php
	/**
	 * Hook: woocommerce_before_main_content
	 * - mintmade_woo_before_content (opens .mintmade-shop-body + sidebar + .mintmade-shop-main)
	 */
	do_action( 'woocommerce_before_main_content' );
	?>

	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="visually-hidden"><?php woocommerce_page_title(); ?></h1>
	<?php endif; ?>

	<?php
	/**
	 * Hook: woocommerce_archive_description
	 * - woocommerce_taxonomy_archive_description
	 * - woocommerce_product_archive_description
	 */
	do_action( 'woocommerce_archive_description' );
	?>

	<?php if ( woocommerce_product_loop() ) : ?>

		<?php
		/**
		 * Hook: woocommerce_before_shop_loop
		 * - mintmade_shop_hero        (priority 1  — hero banner)
		 * - mintmade_open_toolbar     (priority 25 — opens toolbar div)
		 * - woocommerce_result_count  (priority 20)
		 * - woocommerce_catalog_ordering (priority 30)
		 * - mintmade_close_toolbar    (priority 35 — closes toolbar div)
		 */
		do_action( 'woocommerce_before_shop_loop' );
		?>

		<?php woocommerce_product_loop_start(); ?>

			<?php if ( wc_get_loop_prop( 'total' ) ) : ?>
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<?php
					/**
					 * Hook: woocommerce_shop_loop
					 */
					do_action( 'woocommerce_shop_loop' );

					wc_get_template_part( 'content', 'product' );
					?>
				<?php endwhile; ?>
			<?php endif; ?>

		<?php woocommerce_product_loop_end(); ?>

		<?php
		/**
		 * Hook: woocommerce_after_shop_loop
		 * - woocommerce_pagination (priority 10)
		 */
		do_action( 'woocommerce_after_shop_loop' );
		?>

	<?php else : ?>

		<?php
		/**
		 * Hook: woocommerce_no_products_found
		 * - wc_no_products_found (priority 10)
		 */
		do_action( 'woocommerce_no_products_found' );
		?>

	<?php endif; ?>

	<?php
	/**
	 * Hook: woocommerce_after_main_content
	 * - mintmade_woo_after_content (closes .mintmade-shop-main + .mintmade-shop-body)
	 */
	do_action( 'woocommerce_after_main_content' );
	?>

</main>

<?php get_footer( 'shop' ); ?>

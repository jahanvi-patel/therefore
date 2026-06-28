<?php
/**
 * Mintmade Shop Sidebar — filter widgets
 *
 * @package mintmade
 */

defined( 'ABSPATH' ) || exit;
?>

<aside class="mintmade-sidebar" id="mintmade-sidebar" aria-label="<?php esc_attr_e( 'Product filters', 'mintmade' ); ?>">

	<button
		class="mintmade-filter-toggle"
		id="mintmade-filter-toggle"
		aria-controls="mintmade-sidebar-inner"
		aria-expanded="false"
	>
		<span><?php esc_html_e( 'Filters', 'mintmade' ); ?></span>
		<svg class="toggle-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
	</button>

	<div id="mintmade-sidebar-inner">

		<?php
		/**
		 * Active filter pills — show what's currently filtered.
		 * Requires WooCommerce Layered Nav Widget to be active.
		 */
		if ( is_active_widget( false, false, 'woocommerce_layered_nav_filters', true ) ) :
			the_widget( 'WC_Widget_Layered_Nav_Filters', array(), array( 'before_widget' => '<div class="widget">', 'after_widget' => '</div>' ) );
		endif;
		?>

		<?php if ( is_active_sidebar( 'shop-filters' ) ) : ?>
			<?php dynamic_sidebar( 'shop-filters' ); ?>
		<?php else : ?>
			<?php /* Fallback: output default WooCommerce filter widgets directly */

			// Product Categories
			the_widget(
				'WC_Widget_Product_Categories',
				array( 'title' => __( 'Categories', 'mintmade' ), 'show_count' => 1, 'hide_empty' => 1 ),
				array(
					'before_widget' => '<div class="widget">',
					'after_widget'  => '</div>',
					'before_title'  => '<p class="widget-title">',
					'after_title'   => '</p>',
				)
			);

			// Price Filter
			the_widget(
				'WC_Widget_Price_Filter',
				array( 'title' => __( 'Price', 'mintmade' ) ),
				array(
					'before_widget' => '<div class="widget">',
					'after_widget'  => '</div>',
					'before_title'  => '<p class="widget-title">',
					'after_title'   => '</p>',
				)
			);

			// Layered Nav — Attribute (e.g. colour)
			$colour_attr = wc_attribute_taxonomy_name( 'colour' );
			if ( taxonomy_exists( $colour_attr ) ) :
				the_widget(
					'WC_Widget_Layered_Nav',
					array( 'title' => __( 'Colour', 'mintmade' ), 'attribute' => 'colour', 'query_type' => 'or' ),
					array(
						'before_widget' => '<div class="widget">',
						'after_widget'  => '</div>',
						'before_title'  => '<p class="widget-title">',
						'after_title'   => '</p>',
					)
				);
			endif;

			// Layered Nav — Size
			$size_attr = wc_attribute_taxonomy_name( 'size' );
			if ( taxonomy_exists( $size_attr ) ) :
				the_widget(
					'WC_Widget_Layered_Nav',
					array( 'title' => __( 'Size', 'mintmade' ), 'attribute' => 'size', 'query_type' => 'or' ),
					array(
						'before_widget' => '<div class="widget">',
						'after_widget'  => '</div>',
						'before_title'  => '<p class="widget-title">',
						'after_title'   => '</p>',
					)
				);
			endif;
			?>
		<?php endif; ?>

	</div><!-- /#mintmade-sidebar-inner -->

</aside><!-- /.mintmade-sidebar -->

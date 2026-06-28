<?php
/**
 * Mintmade Footer
 *
 * @package mintmade
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="mintmade-footer-grid">

	<div class="mintmade-footer-brand-col">
		<p class="mintmade-footer-brand"><?php bloginfo( 'name' ); ?></p>
		<p class="mintmade-footer-tagline"><?php echo esc_html( get_theme_mod( 'mintmade_footer_tagline', __( 'Seasonless essentials made with considered craft.', 'mintmade' ) ) ); ?></p>

		<form class="mintmade-newsletter-form" aria-label="<?php esc_attr_e( 'Newsletter signup', 'mintmade' ); ?>">
			<label for="mintmade-newsletter-email" class="visually-hidden"><?php esc_html_e( 'Email address', 'mintmade' ); ?></label>
			<input
				type="email"
				id="mintmade-newsletter-email"
				name="email"
				placeholder="<?php esc_attr_e( 'Your email', 'mintmade' ); ?>"
				required
			/>
			<button type="submit"><?php esc_html_e( 'Join', 'mintmade' ); ?></button>
			<span class="mintmade-newsletter-feedback" aria-live="polite"></span>
		</form>
	</div>

	<div>
		<p class="mintmade-footer-col-title"><?php esc_html_e( 'Shop', 'mintmade' ); ?></p>
		<?php /*
		<nav class="mintmade-footer-links" aria-label="<?php esc_attr_e( 'Shop links', 'mintmade' ); ?>">
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'New arrivals', 'mintmade' ); ?></a>
			<a href="<?php echo esc_url( get_term_link( 'women', 'product_cat' ) ?: '#' ); ?>"><?php esc_html_e( 'Women', 'mintmade' ); ?></a>
			<a href="<?php echo esc_url( get_term_link( 'men', 'product_cat' ) ?: '#' ); ?>"><?php esc_html_e( 'Men', 'mintmade' ); ?></a>
			<a href="<?php echo esc_url( get_term_link( 'accessories', 'product_cat' ) ?: '#' ); ?>"><?php esc_html_e( 'Accessories', 'mintmade' ); ?></a>
			<?php
			$sale_page = get_option( 'woocommerce_shop_page_id' );
			if ( $sale_page ) :
				echo '<a href="' . esc_url( add_query_arg( 'on_sale', '1', get_permalink( $sale_page ) ) ) . '">' . esc_html__( 'Sale', 'mintmade' ) . '</a>';
			endif;
			?>
		</nav>
		*/?>
	</div>

	<div>
		<p class="mintmade-footer-col-title"><?php esc_html_e( 'Company', 'mintmade' ); ?></p>
		<nav class="mintmade-footer-links" aria-label="<?php esc_attr_e( 'Company links', 'mintmade' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'footer-company',
				'container'      => false,
				'fallback_cb'    => false,
				'items_wrap'     => '%3$s',
				// 'walker'         => new Mintmade_Footer_Walker(),
			) );
			?>
			<?php if ( ! has_nav_menu( 'footer-company' ) ) : ?>
				<a href="#"><?php esc_html_e( 'About', 'mintmade' ); ?></a>
				<a href="#"><?php esc_html_e( 'Sustainability', 'mintmade' ); ?></a>
				<a href="#"><?php esc_html_e( 'Careers', 'mintmade' ); ?></a>
				<a href="#"><?php esc_html_e( 'Press', 'mintmade' ); ?></a>
			<?php endif; ?>
		</nav>
	</div>

	<div>
		<p class="mintmade-footer-col-title"><?php esc_html_e( 'Help', 'mintmade' ); ?></p>
		<nav class="mintmade-footer-links" aria-label="<?php esc_attr_e( 'Help links', 'mintmade' ); ?>">
			<a href="#"><?php esc_html_e( 'Sizing guide', 'mintmade' ); ?></a>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My account', 'mintmade' ); ?></a>
			<a href="#"><?php esc_html_e( 'Shipping & returns', 'mintmade' ); ?></a>
			<a href="#"><?php esc_html_e( 'Care guide', 'mintmade' ); ?></a>
			<a href="#"><?php esc_html_e( 'Contact', 'mintmade' ); ?></a>
		</nav>
	</div>

</div><!-- /.mintmade-footer-grid -->

<div class="mintmade-footer-bottom">
	<p class="mintmade-footer-copy">
		<?php
		printf(
			/* translators: %1$s: year, %2$s: site name */
			esc_html__( '© %1$s %2$s. All rights reserved.', 'mintmade' ),
			date_i18n( 'Y' ),
			get_bloginfo( 'name' )
		);
		?>
	</p>
	<nav class="mintmade-footer-socials" aria-label="<?php esc_attr_e( 'Social links', 'mintmade' ); ?>">
		<?php
		$socials = array(
			'instagram' => get_theme_mod( 'mintmade_instagram', '#' ),
			'pinterest' => get_theme_mod( 'mintmade_pinterest', '#' ),
			'tiktok'    => get_theme_mod( 'mintmade_tiktok', '#' ),
		);
		foreach ( $socials as $label => $url ) :
			if ( $url && $url !== '#' ) :
				echo '<a href="' . esc_url( $url ) . '" rel="noopener noreferrer" target="_blank">' . esc_html( ucfirst( $label ) ) . '</a>';
			else :
				echo '<a href="#">' . esc_html( ucfirst( $label ) ) . '</a>';
			endif;
		endforeach;
		?>
	</nav>
</div>

<?php
/**
 * Minimal nav menu walker that outputs <a> tags only (no <li> wrappers),
 * matching the mintmade-footer-links pattern.
 */
if ( ! class_exists( 'Mintmade_Footer_Walker' ) ) :
class Mintmade_Footer_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$url     = $item->url ?: '#';
		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$output .= '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>';
	}
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}
endif;

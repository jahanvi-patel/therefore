<?php
/**
 * Mintmade Shop Hero Banner
 * Rendered on the main shop page above the product grid.
 *
 * @package mintmade
 */

defined( 'ABSPATH' ) || exit;

$eyebrow  = get_theme_mod( 'mintmade_hero_eyebrow', __( 'New arrivals — SS25', 'mintmade' ) );
$heading  = get_theme_mod( 'mintmade_hero_heading', __( 'Worn well, worn often.', 'mintmade' ) );
$sub      = get_theme_mod( 'mintmade_hero_sub',     __( 'Seasonless pieces for quiet days and considered living. Made to stay with you.', 'mintmade' ) );
$cta_text = get_theme_mod( 'mintmade_hero_cta_text', __( 'Shop the collection', 'mintmade' ) );
$img_id   = get_theme_mod( 'mintmade_hero_image',   '' );

// Split heading at last comma or "," for italic second part
// Convention: add " _italic part_" with underscore wrapping in Customizer
// Simple fallback: make last word italic
$parts = explode( ',', $heading, 2 );
$headline_main   = isset( $parts[0] ) ? esc_html( trim( $parts[0] ) ) . ',' : esc_html( $heading );
$headline_italic = isset( $parts[1] ) ? '<em>' . esc_html( trim( $parts[1] ) ) . '</em>' : '';

?>

<section class="mintmade-shop-hero" aria-label="<?php esc_attr_e( 'Shop hero', 'mintmade' ); ?>">

	<div class="shop-hero-content">
		<?php if ( $eyebrow ) : ?>
			<p class="label-caps shop-hero-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<h2 class="shop-hero-heading">
			<?php echo $headline_main . ' ' . $headline_italic; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</h2>

		<?php if ( $sub ) : ?>
			<p><?php echo esc_html( $sub ); ?></p>
		<?php endif; ?>

		<?php if ( $cta_text ) : ?>
			<a href="#products" class="button">
				<?php echo esc_html( $cta_text ); ?>
				<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
			</a>
		<?php endif; ?>
	</div>

	<div class="shop-hero-media" aria-hidden="true">
		<?php if ( $img_id ) :
			echo wp_get_attachment_image( $img_id, 'full', false, array(
				'class'   => 'shop-hero-img',
				'loading' => 'eager',
				'decoding'=> 'sync',
				'alt'     => '',
			) );
		endif; ?>
	</div>

</section><!-- /.mintmade-shop-hero -->

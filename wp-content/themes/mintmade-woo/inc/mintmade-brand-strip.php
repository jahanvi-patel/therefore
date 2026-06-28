<?php
/**
 * Mintmade Brand Strip — Founder note with portrait
 *
 * Usage: get_template_part( 'inc/mintmade-brand-strip' );
 * Place this call anywhere in a page template, e.g. below the product grid
 * in woocommerce/archive-product.php or in front-page.php.
 *
 * All text is editable via Appearance → Customize → Brand Strip.
 *
 * @package mintmade
 */

defined( 'ABSPATH' ) || exit;

$quote     = get_theme_mod( 'mintmade_strip_quote',    __( 'I started Mintmade because I was tired of choosing between clothes that lasted and clothes that felt right. Everyone deserves both.', 'mintmade' ) );
$body      = get_theme_mod( 'mintmade_strip_body',     __( "Every piece is made in small batches with mills we've visited in person. We take returns seriously — if it doesn\'t fit your life, it comes back, no questions.", 'mintmade' ) );
$name      = get_theme_mod( 'mintmade_strip_name',     __( '', 'mintmade' ) );
$role      = get_theme_mod( 'mintmade_strip_role',     __( '', 'mintmade' ) );
$cta_text  = get_theme_mod( 'mintmade_strip_cta',      __( 'Read the full story', 'mintmade' ) );
$cta_url   = get_theme_mod( 'mintmade_strip_cta_url',  get_permalink( get_page_by_path( 'about' ) ) ?: '#' );
$img_id    = get_theme_mod( 'mintmade_strip_image',    '' );
// $avatar_id = get_theme_mod( 'mintmade_strip_avatar',   '' );

// Initials fallback for avatar
// $initials = implode( '', array_map( fn( $w ) => strtoupper( $w[0] ), array_slice( explode( ' ', trim( $name ) ), 0, 2 ) ) );
?>

<section class="mintmade-brand-strip" aria-label="<?php esc_attr_e( 'About the founder', 'mintmade' ); ?>">

	<?php /* ── Portrait image ── */ ?>
	<div class="brand-strip-media" aria-hidden="true">
		<?php if ( $img_id ) :
			echo wp_get_attachment_image( $img_id, 'large', false, array(
				'class'   => 'brand-strip-portrait',
				'loading' => 'lazy',
				'alt'     => '',
			) );
		else : ?>
			<div class="brand-strip-img-placeholder"></div>
		<?php endif; ?>
	</div>

	<?php /* ── Founder text ── */ ?>
	<div class="brand-strip-text">

		<p class="label-caps brand-strip-eyebrow">
			<span class="brand-strip-rule" aria-hidden="true"></span>
			<?php esc_html_e( 'Our story', 'mintmade' ); ?>
		</p>

		<?php if ( $quote ) : ?>
			<blockquote class="brand-strip-quote">
				<?php echo wp_kses_post( $quote ); ?>
			</blockquote>
		<?php endif; ?>

		

		<div class="brand-strip-divider" aria-hidden="true"></div>

		<?php if ( $body ) : ?>
			<p class="brand-strip-body"><?php echo wp_kses_post( $body ); ?></p>
		<?php endif; ?>

		<?php if ( $cta_text && $cta_url ) : ?>
			<a href="<?php echo esc_url( $cta_url ); ?>" class="brand-strip-link">
				<?php echo esc_html( $cta_text ); ?>
				<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="5" y1="12" x2="19" y2="12"/>
					<polyline points="12 5 19 12 12 19"/>
				</svg>
			</a>
		<?php endif; ?>

	</div><!-- /.brand-strip-text -->

</section><!-- /.mintmade-brand-strip -->

<?php
/**
 * Mintmade child theme functions.
 *
 * @package mintmade
 */

defined( 'ABSPATH' ) || exit;

/* ─────────────────────────────────────────────
   1. Theme Setup
───────────────────────────────────────────── */
add_action( 'after_setup_theme', 'mintmade_setup' );
function mintmade_setup() {
	load_child_theme_textdomain( 'mintmade', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width'         => 600,
		'gallery_thumbnail_image_width' => 100,
		'product_grid'                  => array(
			'default_columns' => 4,
			'min_columns'     => 1,
			'max_columns'     => 6,
			'default_rows'    => 4,
		),
	) );

	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}

/* ─────────────────────────────────────────────
   2. Enqueue Styles & Scripts
───────────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', 'mintmade_enqueue', 20 );
function mintmade_enqueue() {
	// Google Fonts
	wp_enqueue_style(
		'mintmade-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap',
		array(),
		null
	);

	// Child theme stylesheet (depends on parent)
	wp_enqueue_style(
		'mintmade-child',
		get_stylesheet_uri(),
		array( 'storefront-style', 'mintmade-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	// Theme JS
	wp_enqueue_script(
		'mintmade-scripts',
		get_stylesheet_directory_uri() . '/assets/js/mintmade.js',
		array( 'jquery' ),
		wp_get_theme()->get( 'Version' ),
		true
	);

	wp_localize_script( 'mintmade-scripts', 'mintmadeData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'mintmade_nonce' ),
	) );
}

/* ─────────────────────────────────────────────
   3. WooCommerce — Shop Page Layout
───────────────────────────────────────────── */

/**
 * Remove default WooCommerce wrappers and add our own.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar',             'woocommerce_get_sidebar', 10 );

//add_action( 'woocommerce_before_main_content', 'mintmade_woo_before_content', 10 );
function mintmade_woo_before_content() {
	echo '<div class="mintmade-shop-body">';
	get_template_part( 'woocommerce/mintmade-sidebar' ); // render sidebar first (CSS grid places it left)
	echo '<div class="mintmade-shop-main">';
}

//add_action( 'woocommerce_after_main_content', 'mintmade_woo_after_content', 10 );
function mintmade_woo_after_content() {
	echo '</div><!-- /.mintmade-shop-main -->';
	echo '</div><!-- /.mintmade-shop-body -->';
}

/**
 * Shop hero banner — fires before the shop body wrapper.
 */
add_action( 'woocommerce_before_shop_loop', 'mintmade_shop_hero', 1 );
function mintmade_shop_hero() {
	// Only on the main shop archive, not category/search
	if ( ! is_shop() ) return;
	get_template_part( 'woocommerce/mintmade-shop-hero' );
	 get_template_part( 'inc/mintmade-brand-strip' );
}



/* ─────────────────────────────────────────────
   5. WooCommerce — Breadcrumb
───────────────────────────────────────────── */
add_filter( 'woocommerce_breadcrumb_defaults', function( $defaults ) {
	$defaults['delimiter']   = ' / ';
	$defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" aria-label="Breadcrumb">';
	$defaults['wrap_after']  = '</nav>';
	return $defaults;
} );

/* ─────────────────────────────────────────────
   6. Customizer Options
───────────────────────────────────────────── */
add_action( 'customize_register', 'mintmade_customizer' );
function mintmade_customizer( $wp_customize ) {

	$wp_customize->add_section( 'mintmade_shop_hero', array(
		'title'    => __( 'Shop Hero Banner', 'mintmade' ),
		'priority' => 130,
	) );

	// Hero eyebrow text
	$wp_customize->add_setting( 'mintmade_hero_eyebrow', array(
		'default'           => __( 'New arrivals — SS25', 'mintmade' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'mintmade_hero_eyebrow', array(
		'label'   => __( 'Eyebrow text', 'mintmade' ),
		'section' => 'mintmade_shop_hero',
		'type'    => 'text',
	) );

	// Hero heading
	$wp_customize->add_setting( 'mintmade_hero_heading', array(
		'default'           => __( 'Worn well, worn often.', 'mintmade' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'mintmade_hero_heading', array(
		'label'   => __( 'Hero heading', 'mintmade' ),
		'section' => 'mintmade_shop_hero',
		'type'    => 'text',
	) );

	// Hero subtext
	$wp_customize->add_setting( 'mintmade_hero_sub', array(
		'default'           => __( 'Seasonless pieces for quiet days and considered living.', 'mintmade' ),
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'mintmade_hero_sub', array(
		'label'   => __( 'Hero subtext', 'mintmade' ),
		'section' => 'mintmade_shop_hero',
		'type'    => 'textarea',
	) );

	// Hero image
	$wp_customize->add_setting( 'mintmade_hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'mintmade_hero_image', array(
		'label'     => __( 'Hero background image', 'mintmade' ),
		'section'   => 'mintmade_shop_hero',
		'mime_type' => 'image',
	) ) );

	// Hero CTA
	$wp_customize->add_setting( 'mintmade_hero_cta_text', array(
		'default'           => __( 'Shop the collection', 'mintmade' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'mintmade_hero_cta_text', array(
		'label'   => __( 'CTA button text', 'mintmade' ),
		'section' => 'mintmade_shop_hero',
		'type'    => 'text',
	) );

	
$wp_customize->add_section( 'mintmade_brand_strip', array(
    'title'    => __( 'Brand Strip', 'mintmade' ),
    'priority' => 135,
) );

$fields = array(
    'mintmade_strip_quote'   => array( 'label' => 'Pull-quote',       'type' => 'textarea' ),
    'mintmade_strip_body'    => array( 'label' => 'Body text',        'type' => 'textarea' ),
    'mintmade_strip_name'    => array( 'label' => 'Founder name',     'type' => 'text' ),
    'mintmade_strip_role'    => array( 'label' => 'Founder role',     'type' => 'text' ),
    'mintmade_strip_cta'     => array( 'label' => 'CTA label',        'type' => 'text' ),
    'mintmade_strip_cta_url' => array( 'label' => 'CTA URL',          'type' => 'url'  ),
);
foreach ( $fields as $id => $args ) {
    $wp_customize->add_setting( $id, array( 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( $id, array( 'label' => $args['label'], 'section' => 'mintmade_brand_strip', 'type' => $args['type'] ) );
}

// Portrait image
$wp_customize->add_setting( 'mintmade_strip_image',  array( 'sanitize_callback' => 'absint' ) );
$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'mintmade_strip_image', array(
    'label' => 'Portrait photo', 'section' => 'mintmade_brand_strip', 'mime_type' => 'image',
) ) );

// Avatar image
$wp_customize->add_setting( 'mintmade_strip_avatar', array( 'sanitize_callback' => 'absint' ) );
$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'mintmade_strip_avatar', array(
    'label' => 'Founder avatar (small circle)', 'section' => 'mintmade_brand_strip', 'mime_type' => 'image',
) ) );
}

/* ─────────────────────────────────────────────
   7. Footer
───────────────────────────────────────────── */

/**
 * Replace Storefront's default footer with ours.
 */
remove_action( 'storefront_footer', 'storefront_footer_widgets', 10 );
remove_action( 'storefront_footer', 'storefront_credit',         20 );

add_action( 'storefront_footer', 'mintmade_footer_output', 10 );
function mintmade_footer_output() {
	get_template_part( 'inc/mintmade-footer' );
}


/* ─────────────────────────────────────────────
   8. Scroll-aware header via body class
───────────────────────────────────────────── */
// Handled client-side in mintmade.js

/* ─────────────────────────────────────────────
   9. AJAX: Newsletter signup (stub)
───────────────────────────────────────────── */
add_action( 'wp_ajax_mintmade_newsletter',        'mintmade_newsletter_handler' );
add_action( 'wp_ajax_nopriv_mintmade_newsletter', 'mintmade_newsletter_handler' );
function mintmade_newsletter_handler() {
	check_ajax_referer( 'mintmade_nonce', 'nonce' );
	$email = sanitize_email( $_POST['email'] ?? '' );
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email.', 'mintmade' ) ) );
	}
	// TODO: connect to Mailchimp / Klaviyo API here
	wp_send_json_success( array( 'message' => __( 'Youre on the list.', 'mintmade' ) ) );
}

<?php
/**
 * Fresh Consultant Theme Functions & Setup
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * Load modular theme includes.
 */
$fc_includes = array(
	'/inc/template-helpers.php',
	'/inc/customizer.php',
	'/inc/custom-post-types.php',
	'/inc/meta-boxes.php',
	'/inc/ajax-handlers.php',
	'/inc/demo-seeder.php',
);

foreach ( $fc_includes as $fc_file ) {
	$fc_path = FC_THEME_DIR . $fc_file;
	if ( file_exists( $fc_path ) ) {
		require_once $fc_path;
	}
}

/**
 * Setup theme features & navigation menus.
 */
function fc_theme_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 68,
			'width'       => 140,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'fc-card-thumb', 320, 320, true );
	add_image_size( 'fc-detail-hero', 950, 690, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama Header', 'fresh-consultant' ),
			'footer'  => __( 'Menu Navigasi Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Enqueue styles and scripts conditionally per template.
 */
function fc_enqueue_assets() {
	// Google Font: Plus Jakarta Sans (clean geometric sans matching design mockup).
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Core modular stylesheets.
	wp_enqueue_style(
		'fc-variables',
		FC_THEME_URI . '/assets/css/variables.css',
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);
	wp_enqueue_style(
		'fc-base',
		FC_THEME_URI . '/assets/css/base.css',
		array( 'fc-variables' ),
		FC_THEME_VERSION
	);
	wp_enqueue_style(
		'fc-layout',
		FC_THEME_URI . '/assets/css/layout.css',
		array( 'fc-base' ),
		FC_THEME_VERSION
	);

	// Main global JS.
	wp_enqueue_script(
		'fc-main',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);

	$localized = array(
		'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
		'nonce'           => wp_create_nonce( 'fc_ajax_nonce' ),
		'homeUrl'         => home_url( '/' ),
		'registrationUrl' => fc_get_registration_page_url(),
		'i18n'            => array(
			'loading'       => __( 'Memuat data pelatihan...', 'fresh-consultant' ),
			'networkError'  => __( 'Terjadi gangguan koneksi. Silakan coba lagi beberapa saat.', 'fresh-consultant' ),
			'requiredField' => __( 'Kolom ini wajib diisi.', 'fresh-consultant' ),
			'invalidEmail'  => __( 'Format alamat email tidak valid.', 'fresh-consultant' ),
			'invalidPhone'  => __( 'Nomor HP harus berupa angka (minimal 9 digit).', 'fresh-consultant' ),
			'submitting'    => __( 'Mengirim pendaftaran...', 'fresh-consultant' ),
		),
	);

	// Page-specific assets.
	if ( is_front_page() || is_home() || is_post_type_archive( 'pelatihan' ) || is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'jenis_sertifikasi', 'lokasi_pelatihan' ) ) || is_search() ) {
		wp_enqueue_style(
			'fc-catalog',
			FC_THEME_URI . '/assets/css/catalog.css',
			array( 'fc-layout' ),
			FC_THEME_VERSION
		);
		wp_enqueue_script(
			'fc-catalog',
			FC_THEME_URI . '/assets/js/catalog.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);
	}

	if ( is_singular( 'pelatihan' ) ) {
		wp_enqueue_style(
			'fc-catalog',
			FC_THEME_URI . '/assets/css/catalog.css',
			array( 'fc-layout' ),
			FC_THEME_VERSION
		);
		wp_enqueue_style(
			'fc-detail',
			FC_THEME_URI . '/assets/css/detail.css',
			array( 'fc-catalog' ),
			FC_THEME_VERSION
		);
		wp_enqueue_script(
			'fc-detail',
			FC_THEME_URI . '/assets/js/detail.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);
	}

	if ( is_page_template( 'page-pendaftaran.php' ) || is_page( 'pendaftaran' ) ) {
		wp_enqueue_style(
			'fc-registration',
			FC_THEME_URI . '/assets/css/registration.css',
			array( 'fc-layout' ),
			FC_THEME_VERSION
		);
		wp_enqueue_script(
			'fc-registration',
			FC_THEME_URI . '/assets/js/registration.js',
			array( 'fc-main' ),
			FC_THEME_VERSION,
			true
		);
	}

	wp_localize_script( 'fc-main', 'fcData', $localized );
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Add custom body classes for header variant and page layout.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function fc_body_classes( $classes ) {
	if ( fc_is_transparent_header() ) {
		$classes[] = 'fc-has-transparent-header';
	} else {
		$classes[] = 'fc-has-solid-header';
	}

	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );

/**
 * Ensure theme activation runs demo seeder and flushes rewrite rules.
 */
function fc_on_theme_activation() {
	if ( function_exists( 'fc_register_post_types_and_taxonomies' ) ) {
		fc_register_post_types_and_taxonomies();
	}
	if ( function_exists( 'fc_run_demo_seeder' ) ) {
		fc_run_demo_seeder();
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_on_theme_activation' );

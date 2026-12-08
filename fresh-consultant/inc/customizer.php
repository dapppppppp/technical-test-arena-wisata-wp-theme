<?php
/**
 * WordPress Customizer Settings for Fresh Consultant Theme
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme customizer panels, sections, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer object.
 */
function fc_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'fc_theme_panel',
		array(
			'title'       => __( 'Pengaturan Fresh Consultant', 'fresh-consultant' ),
			'description' => __( 'Atur konten Hero, tombol CTA Header, informasi perusahaan, kontak, dan sosial media di Footer.', 'fresh-consultant' ),
			'priority'    => 30,
		)
	);

	// 1. Hero Section
	$wp_customize->add_section(
		'fc_hero_section',
		array(
			'title' => __( 'Hero Katalog Pelatihan', 'fresh-consultant' ),
			'panel' => 'fc_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'fc_hero_eyebrow',
		array(
			'default'           => 'Program Pelatihan',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'fc_hero_eyebrow',
		array(
			'label'   => __( 'Label Atas (Eyebrow)', 'fresh-consultant' ),
			'section' => 'fc_hero_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'fc_hero_title',
		array(
			'default'           => "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional",
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'fc_hero_title',
		array(
			'label'   => __( 'Judul Hero Utama', 'fresh-consultant' ),
			'section' => 'fc_hero_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'fc_hero_image',
		array(
			'default'           => FC_THEME_URI . '/assets/images/hero-training.jpg',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'fc_hero_image',
			array(
				'label'   => __( 'Gambar Slide 1 (Utama)', 'fresh-consultant' ),
				'section' => 'fc_hero_section',
			)
		)
	);

	// Additional Carousel Slides (Slide 2 & Slide 3)
	$extra_slides = array(
		2 => array(
			'eyebrow' => 'Sertifikasi KEMNAKER RI',
			'title'   => "Pembinaan K3 Resmi Bersama\nInstruktur Praktisi Berpengalaman",
			'image'   => FC_THEME_URI . '/assets/images/hero-slide-2.jpg',
		),
		3 => array(
			'eyebrow' => 'In-House & Corporate Training',
			'title'   => "Bangun Budaya Keselamatan dan\nStandar Mutu ISO Perusahaan Anda",
			'image'   => FC_THEME_URI . '/assets/images/hero-slide-3.jpg',
		),
	);

	foreach ( $extra_slides as $num => $cfg ) {
		$wp_customize->add_setting(
			"fc_hero_slide{$num}_eyebrow",
			array(
				'default'           => $cfg['eyebrow'],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			"fc_hero_slide{$num}_eyebrow",
			array(
				'label'   => sprintf( __( 'Label Atas Slide %d', 'fresh-consultant' ), $num ),
				'section' => 'fc_hero_section',
				'type'    => 'text',
			)
		);

		$wp_customize->add_setting(
			"fc_hero_slide{$num}_title",
			array(
				'default'           => $cfg['title'],
				'sanitize_callback' => 'sanitize_textarea_field',
			)
		);
		$wp_customize->add_control(
			"fc_hero_slide{$num}_title",
			array(
				'label'   => sprintf( __( 'Judul Slide %d', 'fresh-consultant' ), $num ),
				'section' => 'fc_hero_section',
				'type'    => 'textarea',
			)
		);

		$wp_customize->add_setting(
			"fc_hero_slide{$num}_image",
			array(
				'default'           => $cfg['image'],
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				"fc_hero_slide{$num}_image",
				array(
					'label'   => sprintf( __( 'Gambar Slide %d', 'fresh-consultant' ), $num ),
					'section' => 'fc_hero_section',
				)
			)
		);
	}

	// 2. Header CTA Section
	$wp_customize->add_section(
		'fc_header_section',
		array(
			'title' => __( 'Tombol CTA Header', 'fresh-consultant' ),
			'panel' => 'fc_theme_panel',
		)
	);

	$wp_customize->add_setting(
		'fc_header_cta_text',
		array(
			'default'           => 'Hubungi Kami',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'fc_header_cta_text',
		array(
			'label'   => __( 'Teks Tombol CTA', 'fresh-consultant' ),
			'section' => 'fc_header_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'fc_header_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'fc_header_cta_url',
		array(
			'label'       => __( 'URL Tombol CTA', 'fresh-consultant' ),
			'description' => __( 'Kosongkan untuk mengarahkan otomatis ke halaman Pendaftaran Pelatihan.', 'fresh-consultant' ),
			'section'     => 'fc_header_section',
			'type'        => 'url',
		)
	);

	// 3. Footer & Contact Section
	$wp_customize->add_section(
		'fc_footer_section',
		array(
			'title' => __( 'Footer, Kontak & Sosial Media', 'fresh-consultant' ),
			'panel' => 'fc_theme_panel',
		)
	);

	$footer_fields = array(
		'company_name'     => array( 'Nama Perusahaan', 'PT FRESH GALANG MANDIRI', 'text' ),
		'company_address'  => array( 'Alamat Lengkap', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'textarea' ),
		'contact_phone'    => array( 'Nomor Telepon', '(0274) 422-1986', 'text' ),
		'contact_email'    => array( 'Alamat Email', 'fresh_consultant@yahoo.com', 'email' ),
		'copyright_text'   => array( 'Teks Copyright', 'Copyright 2026. PT FRESH GALANG MANDIRI', 'text' ),
		'social_linkedin'  => array( 'URL LinkedIn', 'https://linkedin.com', 'url' ),
		'social_instagram' => array( 'URL Instagram', 'https://instagram.com', 'url' ),
		'social_facebook'  => array( 'URL Facebook', 'https://facebook.com', 'url' ),
		'social_youtube'   => array( 'URL YouTube', 'https://youtube.com', 'url' ),
		'social_tiktok'    => array( 'URL TikTok', 'https://tiktok.com', 'url' ),
	);

	foreach ( $footer_fields as $key => $meta ) {
		$sanitize = 'sanitize_text_field';
		if ( 'textarea' === $meta[2] ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'url' === $meta[2] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'email' === $meta[2] ) {
			$sanitize = 'sanitize_email';
		}

		$wp_customize->add_setting(
			'fc_' . $key,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'fc_' . $key,
			array(
				'label'   => $meta[0],
				'section' => 'fc_footer_section',
				'type'    => $meta[2],
			)
		);
	}
}
add_action( 'customize_register', 'fc_customize_register' );

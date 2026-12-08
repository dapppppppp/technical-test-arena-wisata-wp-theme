<?php
/**
 * Template Helper Functions & SVG Icon Library
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get theme image URI safely.
 *
 * @param string $filename Filename inside assets/images/.
 * @return string
 */
function fc_image_uri( $filename ) {
	return esc_url( FC_THEME_URI . '/assets/images/' . ltrim( $filename, '/' ) );
}

/**
 * Determine whether current view uses transparent header over dark hero.
 *
 * @return bool
 */
function fc_is_transparent_header() {
	return is_front_page()
		|| is_home()
		|| is_post_type_archive( 'pelatihan' )
		|| is_tax( array( 'kategori_pelatihan', 'metode_pelatihan', 'jenis_sertifikasi', 'lokasi_pelatihan' ) );
}

/**
 * Get URL of the Pendaftaran Pelatihan page.
 *
 * @param string $training_title Optional training title to prefill.
 * @return string
 */
function fc_get_registration_page_url( $training_title = '' ) {
	$page = get_page_by_path( 'pendaftaran' );
	if ( ! $page ) {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-pendaftaran.php',
				'number'     => 1,
			)
		);
		$page  = ! empty( $pages ) ? $pages[0] : null;
	}

	$url = $page ? get_permalink( $page->ID ) : home_url( '/pendaftaran/' );

	if ( ! empty( $training_title ) ) {
		$url = add_query_arg( 'pelatihan', rawurlencode( $training_title ), $url );
	}

	return $url;
}

/**
 * Get theme mod with sensible default value matching PT Fresh Galang Mandiri design.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Default fallback value.
 * @return mixed
 */
function fc_get_option( $key, $default = '' ) {
	$defaults = array(
		'hero_eyebrow'     => 'Program Pelatihan',
		'hero_title'       => "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional",
		'hero_image'       => FC_THEME_URI . '/assets/images/hero-training.jpg',
		'header_cta_text'  => 'Hubungi Kami',
		'header_cta_url'   => '',
		'company_name'     => 'PT FRESH GALANG MANDIRI',
		'company_address'  => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'contact_phone'    => '(0274) 422-1986',
		'contact_email'    => 'fresh_consultant@yahoo.com',
		'copyright_text'   => 'Copyright 2026. PT FRESH GALANG MANDIRI',
		'social_linkedin'  => 'https://linkedin.com',
		'social_instagram' => 'https://instagram.com',
		'social_facebook'  => 'https://facebook.com',
		'social_youtube'   => 'https://youtube.com',
		'social_tiktok'    => 'https://tiktok.com',
	);

	$fallback = '' !== $default ? $default : ( $defaults[ $key ] ?? '' );
	$value    = get_theme_mod( 'fc_' . $key, $fallback );

	if ( 'header_cta_url' === $key && empty( $value ) ) {
		return fc_get_registration_page_url();
	}

	return '' !== $value ? $value : $fallback;
}

/**
 * Return crisp inline SVG icons.
 *
 * @param string $name  Icon identifier.
 * @param string $class Extra CSS classes.
 * @return string
 */
function fc_icon( $name, $class = '' ) {
	$cls = trim( 'fc-icon ' . $class );

	$icons = array(
		'search'        => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
		'chevron-down'  => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>',
		'chevron-up'    => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>',
		'chevron-left'  => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
		'chevron-right' => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>',
		'calendar'      => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
		'monitor'       => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="12" x="3" y="4" rx="2"/><path d="M2 20h20M12 16v4"/></svg>',
		'map-pin'       => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
		'check-circle'  => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
		'phone'         => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'mail'          => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
		'menu'          => '<svg class="' . esc_attr( $cls ) . '" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
		'close'         => '<svg class="' . esc_attr( $cls ) . '" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
		'alert-circle'  => '<svg class="' . esc_attr( $cls ) . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>',
		'copy'          => '<svg class="' . esc_attr( $cls ) . '" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>',
		'linkedin'      => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z"/></svg>',
		'instagram'     => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>',
		'facebook'      => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>',
		'youtube'       => '<svg class="' . esc_attr( $cls ) . '" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.55A3.02 3.02 0 0 0 .5 6.19 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.81 3.02 3.02 0 0 0 2.12 2.14c1.88.55 9.38.55 9.38.55s7.5 0 9.38-.55a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.81ZM9.55 15.57V8.43L15.82 12l-6.27 3.57Z"/></svg>',
		'tiktok'        => '<svg class="' . esc_attr( $cls ) . '" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>',
	);

	return $icons[ $name ] ?? '';
}

/**
 * Render primary header menu with design-matched fallback.
 */
function fc_render_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'fc-nav-list',
				'depth'          => 2,
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$home_url    = home_url( '/' );
	$reg_url     = fc_get_registration_page_url();
	$tentang_url = get_page_by_path( 'tentang-kami' ) ? get_permalink( get_page_by_path( 'tentang-kami' ) ) : home_url( '/tentang-kami/' );
	$artikel_url = get_page_by_path( 'artikel' ) ? get_permalink( get_page_by_path( 'artikel' ) ) : home_url( '/artikel/' );
	$akt_url     = get_page_by_path( 'aktivitas' ) ? get_permalink( get_page_by_path( 'aktivitas' ) ) : home_url( '/aktivitas/' );
	$kontak_url  = get_page_by_path( 'kontak' ) ? get_permalink( get_page_by_path( 'kontak' ) ) : '#fc-footer';

	$is_catalog = is_front_page() || is_post_type_archive( 'pelatihan' ) || is_singular( 'pelatihan' );
	?>
	<ul class="fc-nav-list">
		<li class="menu-item"><a href="<?php echo esc_url( $home_url ); ?>">Beranda</a></li>
		<li class="menu-item"><a href="<?php echo esc_url( $tentang_url ); ?>">Tentang Kami</a></li>
		<li class="menu-item menu-item-has-children <?php echo $is_catalog ? 'current-menu-item' : ''; ?>">
			<a href="<?php echo esc_url( $home_url ); ?>#section-sertifikasi" aria-haspopup="true" aria-expanded="false">
				Pelatihan <?php echo fc_icon( 'chevron-down', 'fc-nav-caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( $home_url ); ?>#section-sertifikasi">Program Sertifikasi</a></li>
				<li><a href="<?php echo esc_url( $home_url ); ?>#section-non-sertifikasi">Program Non Sertifikasi</a></li>
				<li><a href="<?php echo esc_url( $reg_url ); ?>">Pendaftaran Pelatihan</a></li>
			</ul>
		</li>
		<li class="menu-item"><a href="<?php echo esc_url( $artikel_url ); ?>">Artikel</a></li>
		<li class="menu-item"><a href="<?php echo esc_url( $akt_url ); ?>">Aktivitas</a></li>
		<li class="menu-item"><a href="<?php echo esc_url( $kontak_url ); ?>">Kontak</a></li>
	</ul>
	<?php
}

/**
 * Render footer navigation with design-matched fallback.
 */
function fc_render_footer_nav() {
	if ( has_nav_menu( 'footer' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'fc-footer-links',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$items = array(
		'Beranda'      => home_url( '/' ),
		'Tentang Kami' => get_page_by_path( 'tentang-kami' ) ? get_permalink( get_page_by_path( 'tentang-kami' ) ) : home_url( '/tentang-kami/' ),
		'Kontak'       => get_page_by_path( 'kontak' ) ? get_permalink( get_page_by_path( 'kontak' ) ) : fc_get_registration_page_url(),
		'Artikel'      => get_page_by_path( 'artikel' ) ? get_permalink( get_page_by_path( 'artikel' ) ) : home_url( '/artikel/' ),
		'Aktivitas'    => get_page_by_path( 'aktivitas' ) ? get_permalink( get_page_by_path( 'aktivitas' ) ) : home_url( '/aktivitas/' ),
	);
	echo '<ul class="fc-footer-links">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Helper to fetch first taxonomy term name for a post.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy slug.
 * @param string $fallback Fallback string.
 * @return string
 */
function fc_get_term_name( $post_id, $taxonomy, $fallback = '' ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return $fallback;
}

/**
 * Helper to fetch first taxonomy term slug for a post.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy slug.
 * @param string $fallback Fallback string.
 * @return string
 */
function fc_get_term_slug( $post_id, $taxonomy, $fallback = '' ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		return $terms[0]->slug;
	}
	return $fallback;
}

/**
 * Get Hero Carousel slides for the homepage catalog (customizable via Customizer).
 *
 * @return array
 */
function fc_get_hero_slides() {
	return array(
		array(
			'eyebrow' => fc_get_option( 'hero_eyebrow', 'Program Pelatihan' ),
			'title'   => fc_get_option( 'hero_title', "Kembangkan Kompetensi, Siapkan\nDiri untuk Tantangan Profesional" ),
			'image'   => fc_get_option( 'hero_image', FC_THEME_URI . '/assets/images/hero-training.jpg' ),
		),
		array(
			'eyebrow' => fc_get_option( 'hero_slide2_eyebrow', 'Sertifikasi KEMNAKER RI' ),
			'title'   => fc_get_option( 'hero_slide2_title', "Pembinaan K3 Resmi Bersama\nInstruktur Praktisi Berpengalaman" ),
			'image'   => fc_get_option( 'hero_slide2_image', FC_THEME_URI . '/assets/images/hero-slide-2.jpg' ),
		),
		array(
			'eyebrow' => fc_get_option( 'hero_slide3_eyebrow', 'In-House & Corporate Training' ),
			'title'   => fc_get_option( 'hero_slide3_title', "Bangun Budaya Keselamatan dan\nStandar Mutu ISO Perusahaan Anda" ),
			'image'   => fc_get_option( 'hero_slide3_image', FC_THEME_URI . '/assets/images/hero-slide-3.jpg' ),
		),
	);
}

/**
 * Get training thumbnail URL with guaranteed clean fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 * @return string
 */
function fc_get_training_image_url( $post_id, $size = 'fc-detail-hero' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		$url = get_the_post_thumbnail_url( $post_id, $size );
		if ( $url ) {
			return $url;
		}
	}
	return fc_image_uri( 'training-k3.jpg' );
}

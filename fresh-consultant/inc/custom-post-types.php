<?php
/**
 * Custom Post Types & Taxonomies Registration
 *
 * Registers:
 * - CPT 'pelatihan' (Program Pelatihan) + 4 taxonomies
 * - CPT 'pendaftaran' (Data Pendaftaran) for storing form submissions in WP Admin
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types and taxonomies.
 */
function fc_register_post_types_and_taxonomies() {
	// 1. Custom Post Type: Program Pelatihan
	register_post_type(
		'pelatihan',
		array(
			'labels'             => array(
				'name'               => __( 'Program Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Program Pelatihan Baru', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Program Pelatihan', 'fresh-consultant' ),
				'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Tidak ada program pelatihan ditemukan.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pelatihan di tempat sampah.', 'fresh-consultant' ),
			),
			'public'             => true,
			'has_archive'        => 'pelatihan',
			'rewrite'            => array( 'slug' => 'pelatihan', 'with_front' => false ),
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'       => true,
			'publicly_queryable' => true,
		)
	);

	// 2. Taxonomies for Pelatihan
	register_taxonomy(
		'kategori_pelatihan',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Kategori Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Kategori', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Kategori Baru', 'fresh-consultant' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'kategori-pelatihan' ),
		)
	);

	register_taxonomy(
		'metode_pelatihan',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Metode Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Metode', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Metode Baru', 'fresh-consultant' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'metode-pelatihan' ),
		)
	);

	register_taxonomy(
		'jenis_sertifikasi',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
				'singular_name' => __( 'Sertifikasi', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Jenis Sertifikasi', 'fresh-consultant' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'sertifikasi' ),
		)
	);

	register_taxonomy(
		'lokasi_pelatihan',
		array( 'pelatihan' ),
		array(
			'labels'            => array(
				'name'          => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Lokasi', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Lokasi Baru', 'fresh-consultant' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'lokasi-pelatihan' ),
		)
	);

	// 3. Custom Post Type: Pendaftaran Pelatihan (Backend Records)
	register_post_type(
		'pendaftaran',
		array(
			'labels'          => array(
				'name'          => __( 'Data Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
				'menu_name'     => __( 'Pendaftaran', 'fresh-consultant' ),
				'edit_item'     => __( 'Detail Pendaftaran', 'fresh-consultant' ),
				'search_items'  => __( 'Cari Pendaftar', 'fresh-consultant' ),
				'not_found'     => __( 'Belum ada data pendaftaran.', 'fresh-consultant' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 6,
			'menu_icon'       => 'dashicons-clipboard',
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fc_register_post_types_and_taxonomies' );

/**
 * Customize WP Admin columns for 'pendaftaran' CPT.
 *
 * @param array $columns Default columns.
 * @return array
 */
function fc_pendaftaran_admin_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'title'       => __( 'Pemohon / Referensi', 'fresh-consultant' ),
		'company'     => __( 'Perusahaan', 'fresh-consultant' ),
		'training'    => __( 'Program Pelatihan', 'fresh-consultant' ),
		'contact'     => __( 'Kontak (Email / HP)', 'fresh-consultant' ),
		'source_form' => __( 'Sumber Form', 'fresh-consultant' ),
		'date'        => __( 'Tanggal Daftar', 'fresh-consultant' ),
	);
}
add_filter( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_admin_columns' );

/**
 * Populate custom columns for 'pendaftaran' CPT.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function fc_pendaftaran_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'company':
			echo esc_html( get_post_meta( $post_id, '_fc_reg_company', true ) ?: '-' );
			break;
		case 'training':
			$title = get_post_meta( $post_id, '_fc_reg_training_title', true ) ?: '-';
			$pax   = get_post_meta( $post_id, '_fc_reg_participants', true );
			echo '<strong>' . esc_html( $title ) . '</strong>';
			if ( $pax ) {
				echo '<br><small>' . esc_html( $pax ) . ' peserta</small>';
			}
			break;
		case 'contact':
			$email = get_post_meta( $post_id, '_fc_reg_email', true );
			$phone = get_post_meta( $post_id, '_fc_reg_phone', true );
			if ( $email ) {
				echo esc_html( $email ) . '<br>';
			}
			echo esc_html( $phone ?: '-' );
			break;
		case 'source_form':
			$src = get_post_meta( $post_id, '_fc_reg_source', true );
			echo 'multistep' === $src ? 'Multi-Step (3 Langkah)' : 'Form Detail Pelatihan';
			break;
	}
}
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_admin_column_content', 10, 2 );

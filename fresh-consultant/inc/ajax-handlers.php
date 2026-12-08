<?php
/**
 * AJAX Handlers & Training Query Builder
 *
 * Handles:
 * 1. Dynamic catalog filtering, search, sorting, and independent section pagination
 * 2. Registration form submission (both Detail Quick Form & 3-Step Multi-Step Form)
 *    with CSRF Nonce check, strict validation, sanitization, and database storage.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a WP_Query for training programs for a given certification type.
 *
 * @param array $args Query filter parameters.
 * @return WP_Query
 */
function fc_query_trainings( $args = array() ) {
	$defaults = array(
		'sertifikasi_section' => 'sertifikasi',
		'search'              => '',
		'kategori'            => '',
		'metode'              => '',
		'lokasi'              => '',
		'sort'                => 'default',
		'paged'               => 1,
		'posts_per_page'      => 12,
	);

	$params = wp_parse_args( $args, $defaults );

	$tax_query = array( 'relation' => 'AND' );

	if ( ! empty( $params['sertifikasi_section'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'jenis_sertifikasi',
			'field'    => 'slug',
			'terms'    => sanitize_text_field( $params['sertifikasi_section'] ),
		);
	}

	if ( ! empty( $params['kategori'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => sanitize_text_field( $params['kategori'] ),
		);
	}

	if ( ! empty( $params['metode'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => sanitize_text_field( $params['metode'] ),
		);
	}

	if ( ! empty( $params['lokasi'] ) ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => sanitize_text_field( $params['lokasi'] ),
		);
	}

	$query_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, (int) $params['posts_per_page'] ),
		'paged'          => max( 1, (int) $params['paged'] ),
		'tax_query'      => $tax_query,
	);

	if ( ! empty( $params['search'] ) ) {
		$query_args['s'] = sanitize_text_field( $params['search'] );
	}

	switch ( $params['sort'] ) {
		case 'date_asc':
			$query_args['meta_key'] = '_fc_schedule_sort_date';
			$query_args['orderby']  = 'meta_value';
			$query_args['order']    = 'ASC';
			break;
		case 'date_desc':
			$query_args['meta_key'] = '_fc_schedule_sort_date';
			$query_args['orderby']  = 'meta_value';
			$query_args['order']    = 'DESC';
			break;
		case 'title_asc':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'ASC';
			break;
		case 'title_desc':
			$query_args['orderby'] = 'title';
			$query_args['order']   = 'DESC';
			break;
		default:
			$query_args['orderby'] = array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			);
			break;
	}

	return new WP_Query( $query_args );
}

/**
 * Allowed per-page options for catalog pagination.
 *
 * @return array
 */
function fc_get_allowed_per_page() {
	return array( 10, 12, 15, 20 );
}

/**
 * Sanitize requested per_page value against whitelist.
 *
 * @param mixed $value Requested per-page count.
 * @return int
 */
function fc_sanitize_per_page( $value ) {
	$val = absint( $value );
	return in_array( $val, fc_get_allowed_per_page(), true ) ? $val : 12;
}

/**
 * Format display range string like "1–12 / 45 program".
 *
 * @param int $paged       Current page number.
 * @param int $per_page    Items per page.
 * @param int $found_posts Total matching posts.
 * @return string
 */
function fc_format_range_label( $paged, $per_page, $found_posts ) {
	$found_posts = max( 0, (int) $found_posts );
	if ( 0 === $found_posts ) {
		return '0 / 0 program';
	}
	$start = ( ( max( 1, (int) $paged ) - 1 ) * max( 1, (int) $per_page ) ) + 1;
	$end   = min( $found_posts, $start + max( 1, (int) $per_page ) - 1 );
	if ( $start > $found_posts ) {
		$start = 1;
		$end   = min( $found_posts, $per_page );
	}
	return sprintf( '%d–%d / %d program', $start, $end, $found_posts );
}

/**
 * Render training cards HTML + pagination HTML for a section.
 *
 * @param WP_Query $query    Executed WP_Query.
 * @param string   $section  Section key ('sertifikasi' | 'non-sertifikasi').
 * @param int      $paged    Current page number.
 * @param int      $per_page Items per page.
 * @return array
 */
function fc_render_catalog_section_markup( $query, $section, $paged, $per_page = 12 ) {
	ob_start();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/training-card' );
		}
		wp_reset_postdata();
	} else {
		?>
		<div class="fc-empty-state fc-empty-state--grid">
			<h3><?php esc_html_e( 'Belum ada program pelatihan yang sesuai', 'fresh-consultant' ); ?></h3>
			<p><?php esc_html_e( 'Coba ubah kata kunci pencarian atau atur ulang filter di atas.', 'fresh-consultant' ); ?></p>
		</div>
		<?php
	}
	$cards_html = ob_get_clean();

	ob_start();
	get_template_part(
		'template-parts/pagination',
		null,
		array(
			'current_page' => (int) $paged,
			'total_pages'  => (int) $query->max_num_pages,
			'section'      => $section,
			'per_page'     => (int) $per_page,
			'found_posts'  => (int) $query->found_posts,
		)
	);
	$pagination_html = ob_get_clean();

	return array(
		'cards'       => $cards_html,
		'pagination'  => $pagination_html,
		'found_posts' => (int) $query->found_posts,
		'total_pages' => (int) $query->max_num_pages,
		'per_page'    => (int) $per_page,
		'range_label' => fc_format_range_label( $paged, $per_page, (int) $query->found_posts ),
	);
}

/**
 * AJAX Handler: Filter, search, sort & paginate training catalog.
 */
function fc_ajax_filter_trainings() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$search       = isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
	$kategori     = isset( $_POST['kategori'] ) ? sanitize_text_field( wp_unslash( $_POST['kategori'] ) ) : '';
	$metode       = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '';
	$sertifikasi  = isset( $_POST['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_POST['sertifikasi'] ) ) : '';
	$lokasi       = isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '';
	$sort         = isset( $_POST['sort'] ) ? sanitize_text_field( wp_unslash( $_POST['sort'] ) ) : 'default';
	$per_page     = isset( $_POST['per_page'] ) ? fc_sanitize_per_page( wp_unslash( $_POST['per_page'] ) ) : 12;
	$cert_page    = isset( $_POST['cert_page'] ) ? max( 1, absint( $_POST['cert_page'] ) ) : 1;
	$noncert_page = isset( $_POST['noncert_page'] ) ? max( 1, absint( $_POST['noncert_page'] ) ) : 1;
	$target       = isset( $_POST['target'] ) ? sanitize_text_field( wp_unslash( $_POST['target'] ) ) : 'all';

	$base_args = array(
		'search'         => $search,
		'kategori'       => $kategori,
		'metode'         => $metode,
		'lokasi'         => $lokasi,
		'sort'           => $sort,
		'posts_per_page' => $per_page,
	);

	$response = array(
		'show_sertifikasi'     => ( '' === $sertifikasi || 'sertifikasi' === $sertifikasi ),
		'show_non_sertifikasi' => ( '' === $sertifikasi || 'non-sertifikasi' === $sertifikasi ),
		'per_page'             => $per_page,
	);

	if ( 'all' === $target || 'sertifikasi' === $target ) {
		$q_cert                  = fc_query_trainings(
			array_merge(
				$base_args,
				array(
					'sertifikasi_section' => 'sertifikasi',
					'paged'               => $cert_page,
				)
			)
		);
		$response['sertifikasi'] = fc_render_catalog_section_markup( $q_cert, 'sertifikasi', $cert_page, $per_page );
	}

	if ( 'all' === $target || 'non-sertifikasi' === $target ) {
		$q_noncert                   = fc_query_trainings(
			array_merge(
				$base_args,
				array(
					'sertifikasi_section' => 'non-sertifikasi',
					'paged'               => $noncert_page,
				)
			)
		);
		$response['non_sertifikasi'] = fc_render_catalog_section_markup( $q_noncert, 'non-sertifikasi', $noncert_page, $per_page );
	}

	wp_send_json_success( $response );
}
add_action( 'wp_ajax_fc_filter_trainings', 'fc_ajax_filter_trainings' );
add_action( 'wp_ajax_nopriv_fc_filter_trainings', 'fc_ajax_filter_trainings' );

/**
 * AJAX Handler: Process training registration submissions (Quick Form & Multi-Step Form).
 */
function fc_ajax_submit_registration() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	// Simple honeypot spam check
	$honeypot = isset( $_POST['fc_website'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['fc_website'] ) ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_error(
			array(
				'message' => __( 'Permintaan tidak valid terdeteksi.', 'fresh-consultant' ),
			),
			400
		);
	}

	$source         = isset( $_POST['source'] ) ? sanitize_text_field( wp_unslash( $_POST['source'] ) ) : 'quick';
	$name           = isset( $_POST['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ) ) : '';
	$company        = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
	$position       = isset( $_POST['jabatan'] ) ? sanitize_text_field( wp_unslash( $_POST['jabatan'] ) ) : '';
	$email          = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone          = isset( $_POST['no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['no_hp'] ) ) : '';
	$training_title = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
	$participants   = isset( $_POST['jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) : '';
	$method         = isset( $_POST['metode_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['metode_pelatihan'] ) ) : '';
	$preferred_date = isset( $_POST['rencana_tanggal'] ) ? sanitize_text_field( wp_unslash( $_POST['rencana_tanggal'] ) ) : '';
	$city           = isset( $_POST['kota_lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['kota_lokasi'] ) ) : '';
	$message        = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

	// Server-side validation
	$errors = array();

	if ( empty( $name ) ) {
		$errors['nama_lengkap'] = __( 'Nama lengkap wajib diisi.', 'fresh-consultant' );
	}
	if ( empty( $company ) ) {
		$errors['nama_perusahaan'] = __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' );
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['email'] = __( 'Masukkan alamat email yang valid.', 'fresh-consultant' );
	}
	$phone_digits = preg_replace( '/[^0-9]/', '', $phone );
	if ( strlen( $phone_digits ) < 9 || strlen( $phone_digits ) > 15 ) {
		$errors['no_hp'] = __( 'Nomor HP harus berupa 9–15 digit angka.', 'fresh-consultant' );
	}
	if ( 'quick' === $source ) {
		if ( empty( $training_title ) ) {
			$errors['judul_pelatihan'] = __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' );
		}
		if ( empty( $message ) ) {
			$errors['pesan'] = __( 'Pesan wajib diisi.', 'fresh-consultant' );
		}
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Mohon periksa kembali kolom yang masih belum valid.', 'fresh-consultant' ),
				'errors'  => $errors,
			),
			422
		);
	}

	// Generate readable reference code
	$ref_code   = 'FC-' . wp_date( 'Ymd' ) . '-' . strtoupper( substr( wp_generate_password( 5, false, false ), 0, 5 ) );
	$post_title = sprintf( '%s — %s (%s)', $name, $company, $ref_code );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran',
			'post_status' => 'publish',
			'post_title'  => $post_title,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error(
			array(
				'message' => __( 'Gagal menyimpan data pendaftaran. Silakan coba kembali.', 'fresh-consultant' ),
			),
			500
		);
	}

	update_post_meta( $post_id, '_fc_reg_ref_code', $ref_code );
	update_post_meta( $post_id, '_fc_reg_source', $source );
	update_post_meta( $post_id, '_fc_reg_name', $name );
	update_post_meta( $post_id, '_fc_reg_company', $company );
	update_post_meta( $post_id, '_fc_reg_position', $position );
	update_post_meta( $post_id, '_fc_reg_email', $email );
	update_post_meta( $post_id, '_fc_reg_phone', $phone );
	update_post_meta( $post_id, '_fc_reg_training_title', $training_title ?: 'Konsultasi Program Pelatihan' );
	update_post_meta( $post_id, '_fc_reg_participants', $participants );
	update_post_meta( $post_id, '_fc_reg_method', $method );
	update_post_meta( $post_id, '_fc_reg_preferred_date', $preferred_date );
	update_post_meta( $post_id, '_fc_reg_city', $city );
	update_post_meta( $post_id, '_fc_reg_message', $message );

	// Attempt notification email safely (never fail request if local SMTP is disabled)
	$admin_email = get_option( 'admin_email' );
	if ( is_email( $admin_email ) ) {
		$mail_subject = sprintf( '[Fresh Consultant] Pendaftaran Baru: %s (%s)', $training_title ?: 'Pelatihan', $ref_code );
		$mail_body    = sprintf(
			"Kode Referensi: %s\nNama Lengkap: %s\nPerusahaan: %s\nEmail: %s\nNo HP: %s\nPelatihan: %s\nJumlah Peserta: %s\nMetode: %s\nTanggal: %s\nKota: %s\nPesan: %s\n",
			$ref_code,
			$name,
			$company,
			$email,
			$phone,
			$training_title ?: '-',
			$participants ?: '-',
			$method ?: '-',
			$preferred_date ?: '-',
			$city ?: '-',
			$message ?: '-'
		);
		@wp_mail( $admin_email, $mail_subject, $mail_body ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	wp_send_json_success(
		array(
			'ref_code' => $ref_code,
			'post_id'  => $post_id,
			'message'  => sprintf(
				/* translators: %s: registration reference code */
				__( 'Pendaftaran berhasil dikirim dengan kode referensi %s. Tim Fresh Consultant akan segera menghubungi Anda.', 'fresh-consultant' ),
				$ref_code
			),
		)
	);
}
add_action( 'wp_ajax_fc_submit_registration', 'fc_ajax_submit_registration' );
add_action( 'wp_ajax_nopriv_fc_submit_registration', 'fc_ajax_submit_registration' );

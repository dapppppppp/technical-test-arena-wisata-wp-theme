<?php
/**
 * Native WordPress Meta Boxes for Pelatihan & Pendaftaran
 * Provides structured editing without external plugin dependencies.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register meta boxes.
 */
function fc_register_meta_boxes() {
	add_meta_box(
		'fc_pelatihan_details',
		__( 'Detail Program Pelatihan (Fresh Consultant)', 'fresh-consultant' ),
		'fc_render_pelatihan_meta_box',
		'pelatihan',
		'normal',
		'high'
	);

	add_meta_box(
		'fc_pendaftaran_summary',
		__( 'Rincian Data Pendaftar', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		'pendaftaran',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_register_meta_boxes' );

/**
 * Render meta box for Pelatihan CPT.
 *
 * @param WP_Post $post Current post object.
 */
function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_nonce' );

	$cert_badge     = get_post_meta( $post->ID, '_fc_cert_badge', true );
	$schedule_label = get_post_meta( $post->ID, '_fc_schedule_label', true );
	$sort_date      = get_post_meta( $post->ID, '_fc_schedule_sort_date', true );
	$method_badge   = get_post_meta( $post->ID, '_fc_method_badge', true );
	$curriculum     = get_post_meta( $post->ID, '_fc_curriculum', true );
	$requirements   = get_post_meta( $post->ID, '_fc_requirements', true );
	$facilities     = get_post_meta( $post->ID, '_fc_facilities', true );
	$methods        = get_post_meta( $post->ID, '_fc_methods', true );
	$schedules      = get_post_meta( $post->ID, '_fc_schedules', true );
	?>
	<style>
		.fc-mb-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 16px; }
		.fc-mb-field { margin-bottom: 14px; }
		.fc-mb-field label { display: block; font-weight: 600; margin-bottom: 5px; }
		.fc-mb-field input[type="text"],
		.fc-mb-field input[type="date"],
		.fc-mb-field textarea { width: 100%; }
		.fc-mb-hint { color: #64748b; font-size: 12px; margin-top: 4px; display: block; }
		@media (max-width: 782px) { .fc-mb-grid { grid-template-columns: 1fr; } }
	</style>

	<div class="fc-mb-grid">
		<div class="fc-mb-field">
			<label for="fc_schedule_label"><?php esc_html_e( 'Label Tanggal Tampil', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_schedule_label" name="fc_schedule_label" value="<?php echo esc_attr( $schedule_label ); ?>" placeholder="Contoh: 2 - 4 September 2026">
		</div>
		<div class="fc-mb-field">
			<label for="fc_schedule_sort_date"><?php esc_html_e( 'Tanggal Acuan Urutan (YYYY-MM-DD)', 'fresh-consultant' ); ?></label>
			<input type="date" id="fc_schedule_sort_date" name="fc_schedule_sort_date" value="<?php echo esc_attr( $sort_date ); ?>">
		</div>
		<div class="fc-mb-field">
			<label for="fc_method_badge"><?php esc_html_e( 'Badge Thumbnail Kartu', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_method_badge" name="fc_method_badge" value="<?php echo esc_attr( $method_badge ); ?>" placeholder="Online / Offline / Hybrid">
		</div>
		<div class="fc-mb-field">
			<label for="fc_cert_badge"><?php esc_html_e( 'Info Badge Sertifikat (Hero Detail)', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_cert_badge" name="fc_cert_badge" value="<?php echo esc_attr( $cert_badge ); ?>" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)">
		</div>
	</div>

	<div class="fc-mb-field">
		<label for="fc_curriculum"><?php esc_html_e( 'Modul yang Dipelajari (Kurikulum)', 'fresh-consultant' ); ?></label>
		<textarea id="fc_curriculum" name="fc_curriculum" rows="8" placeholder="[Kelompok Dasar]&#10;Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)&#10;&#10;[Kelompok Inti]&#10;Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)"><?php echo esc_textarea( $curriculum ); ?></textarea>
		<span class="fc-mb-hint"><?php esc_html_e( 'Gunakan [Nama Kelompok] untuk memulai grup akordeon baru, lalu tulis 1 item modul per baris di bawahnya.', 'fresh-consultant' ); ?></span>
	</div>

	<div class="fc-mb-grid">
		<div class="fc-mb-field">
			<label for="fc_requirements"><?php esc_html_e( 'Persyaratan Peserta (1 baris = 1 poin)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_requirements" name="fc_requirements" rows="5"><?php echo esc_textarea( $requirements ); ?></textarea>
		</div>
		<div class="fc-mb-field">
			<label for="fc_facilities"><?php esc_html_e( 'Fasilitas (1 baris = 1 poin)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_facilities" name="fc_facilities" rows="5"><?php echo esc_textarea( $facilities ); ?></textarea>
		</div>
	</div>

	<div class="fc-mb-grid">
		<div class="fc-mb-field">
			<label for="fc_methods"><?php esc_html_e( 'Training Method (1 baris = 1 poin)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_methods" name="fc_methods" rows="5"><?php echo esc_textarea( $methods ); ?></textarea>
		</div>
		<div class="fc-mb-field">
			<label for="fc_schedules"><?php esc_html_e( 'Jadwal Tersedia (Format: Tanggal | Tempat | Kota)', 'fresh-consultant' ); ?></label>
			<textarea id="fc_schedules" name="fc_schedules" rows="5" placeholder="12 - 16 Agustus 2026 | - | Yogyakarta"><?php echo esc_textarea( $schedules ); ?></textarea>
			<span class="fc-mb-hint"><?php esc_html_e( 'Tulis 1 jadwal per baris dipisahkan tanda pipa (|).', 'fresh-consultant' ); ?></span>
		</div>
	</div>
	<?php
}

/**
 * Save Pelatihan meta box fields securely.
 *
 * @param int $post_id Post ID.
 */
function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'fc_cert_badge'         => '_fc_cert_badge',
		'fc_schedule_label'     => '_fc_schedule_label',
		'fc_schedule_sort_date' => '_fc_schedule_sort_date',
		'fc_method_badge'       => '_fc_method_badge',
	);

	foreach ( $text_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}

	$textarea_fields = array(
		'fc_curriculum'   => '_fc_curriculum',
		'fc_requirements' => '_fc_requirements',
		'fc_facilities'   => '_fc_facilities',
		'fc_methods'      => '_fc_methods',
		'fc_schedules'    => '_fc_schedules',
	);

	foreach ( $textarea_fields as $input => $meta_key ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/**
 * Render Pendaftaran summary meta box in WP Admin.
 *
 * @param WP_Post $post Current registration post.
 */
function fc_render_pendaftaran_meta_box( $post ) {
	$rows = array(
		'Sumber Form'       => 'multistep' === get_post_meta( $post->ID, '_fc_reg_source', true ) ? 'Halaman Pendaftaran Multi-Step (3 Langkah)' : 'Form Cepat Halaman Detail',
		'Judul Pelatihan'   => get_post_meta( $post->ID, '_fc_reg_training_title', true ),
		'Jumlah Peserta'    => get_post_meta( $post->ID, '_fc_reg_participants', true ),
		'Nama Perusahaan'   => get_post_meta( $post->ID, '_fc_reg_company', true ),
		'Nama Lengkap'      => get_post_meta( $post->ID, '_fc_reg_name', true ),
		'Jabatan'           => get_post_meta( $post->ID, '_fc_reg_position', true ),
		'Email'             => get_post_meta( $post->ID, '_fc_reg_email', true ),
		'No. HP / WhatsApp' => get_post_meta( $post->ID, '_fc_reg_phone', true ),
		'Preferensi Metode' => get_post_meta( $post->ID, '_fc_reg_method', true ),
		'Rencana Tanggal'   => get_post_meta( $post->ID, '_fc_reg_preferred_date', true ),
		'Kota / Lokasi'     => get_post_meta( $post->ID, '_fc_reg_city', true ),
		'Pesan / Catatan'   => get_post_meta( $post->ID, '_fc_reg_message', true ),
	);

	echo '<table class="widefat striped" style="margin-top:8px;"><tbody>';
	foreach ( $rows as $label => $value ) {
		if ( '' === $value || null === $value ) {
			continue;
		}
		echo '<tr>';
		echo '<th style="width:220px;font-weight:600;">' . esc_html( $label ) . '</th>';
		echo '<td>' . nl2br( esc_html( $value ) ) . '</td>';
		echo '</tr>';
	}
	echo '</tbody></table>';
}

/**
 * Parse curriculum structured text ([Group Title]\nItem 1\nItem 2) into array.
 *
 * @param string $raw Raw curriculum text.
 * @return array
 */
function fc_parse_curriculum( $raw ) {
	$lines  = preg_split( '/\r\n|\r|\n/', trim( (string) $raw ) );
	$groups = array();
	$curr   = null;

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		if ( preg_match( '/^\[(.+)\]$/', $line, $m ) ) {
			$curr = count( $groups );
			$groups[] = array(
				'title' => trim( $m[1] ),
				'items' => array(),
			);
		} else {
			if ( null === $curr ) {
				$curr = 0;
				$groups[] = array(
					'title' => __( 'Materi Pelatihan', 'fresh-consultant' ),
					'items' => array(),
				);
			}
			$groups[ $curr ]['items'][] = $line;
		}
	}

	return $groups;
}

/**
 * Parse newline-separated list into clean non-empty array.
 *
 * @param string $raw Raw text.
 * @return array
 */
function fc_parse_lines( $raw ) {
	$lines = preg_split( '/\r\n|\r|\n/', trim( (string) $raw ) );
	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Parse schedule table lines (Tanggal | Tempat | Kota).
 *
 * @param string $raw Raw schedule text.
 * @return array
 */
function fc_parse_schedules( $raw ) {
	$lines = fc_parse_lines( $raw );
	$rows  = array();
	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		$rows[] = array(
			'date'     => $parts[0] ?? '-',
			'venue'    => $parts[1] ?? '-',
			'city'     => $parts[2] ?? '-',
		);
	}
	return $rows;
}

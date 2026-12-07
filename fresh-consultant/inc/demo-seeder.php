<?php
/**
 * Demo Content Seeder & Admin Utility
 *
 * Populates realistic training programs (Sertifikasi & Non Sertifikasi),
 * taxonomies, and core pages automatically on theme activation so reviewers
 * immediately see a complete, functional website matching the mockups.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed default taxonomies, training posts, and static pages.
 *
 * @param bool $force Force re-seeding even if already seeded.
 * @return array Summary counts.
 */
function fc_run_demo_seeder( $force = false ) {
	if ( ! $force && get_option( 'fc_demo_seeded_v1' ) ) {
		return array( 'status' => 'already_seeded' );
	}

	// Ensure CPTs and taxonomies exist when invoked early.
	if ( ! post_type_exists( 'pelatihan' ) && function_exists( 'fc_register_post_types_and_taxonomies' ) ) {
		fc_register_post_types_and_taxonomies();
	}

	// 1. Seed Taxonomies
	$tax_terms = array(
		'kategori_pelatihan' => array(
			'k3-safety'      => 'K3 & Safety',
			'manajemen-mutu' => 'Manajemen Mutu',
			'lingkungan'     => 'Lingkungan',
			'leadership'     => 'Leadership',
		),
		'metode_pelatihan'   => array(
			'online'  => 'Online',
			'offline' => 'Tatap Muka (Offline)',
			'hybrid'  => 'Hybrid',
		),
		'jenis_sertifikasi'  => array(
			'sertifikasi'     => 'Sertifikasi',
			'non-sertifikasi' => 'Non Sertifikasi',
		),
		'lokasi_pelatihan'   => array(
			'yogyakarta' => 'Yogyakarta',
			'jakarta'    => 'Jakarta',
			'surabaya'   => 'Surabaya',
			'bandung'    => 'Bandung',
		),
	);

	foreach ( $tax_terms as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}

	// 2. Shared default curricula & lists
	$tkbt_curriculum = implode(
		"\n",
		array(
			'[Kelompok Dasar]',
			'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
			'',
			'[Kelompok Inti]',
			'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
			'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
			'Prinsip Penerapan Faktor Jatuh (1JP)',
			'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
			'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Posisi Miring (1JP)',
			'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
			'',
			'[Kelompok Penunjang]',
			'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
		)
	);

	$default_k3_curriculum = implode(
		"\n",
		array(
			'[Kelompok Dasar]',
			'Kebijakan Nasional dan Peraturan Perundang-Undangan K3 (4JP)',
			'Dasar-Dasar Keselamatan dan Kesehatan Kerja di Lingkungan Industri (4JP)',
			'',
			'[Kelompok Inti]',
			'Identifikasi Bahaya, Penilaian Risiko, dan Pengendalian (HIRADC) (6JP)',
			'Sistem Manajemen Keselamatan dan Kesehatan Kerja (SMK3) (6JP)',
			'Keselamatan Kerja Bidang Mekanik, Listrik, dan Penanggulangan Kebakaran (8JP)',
			'Inspeksi K3, Investigasi Insiden, dan Pelaporan Kinerja K3 (4JP)',
			'',
			'[Kelompok Penunjang]',
			'Studi Kasus Lapangan, Seminar Evaluasi, dan Ujian Kompetensi (6JP)',
		)
	);

	$default_non_cert_curriculum = implode(
		"\n",
		array(
			'[Fundamental & Standar]',
			'Pemahaman Kerangka Standar dan Ruang Lingkup Penerapan (3JP)',
			'Analisis Konteks Organisasi dan Kepemimpinan Operasional (3JP)',
			'',
			'[Implementasi Praktis]',
			'Perencanaan Operasional, Penilaian Risiko, dan Pengendalian Mutu (4JP)',
			'Dokumentasi, Monitoring Kinerja, dan Simulasi Studi Kasus (4JP)',
			'',
			'[Evaluasi & Tindak Lanjut]',
			'Penyusunan Rencana Aksi Perbaikan Berkelanjutan di Perusahaan (2JP)',
		)
	);

	$default_requirements = implode(
		"\n",
		array(
			'Berpendidikan sekurang-kurangnya berpendidikan SD',
			'Berbadan sehat',
			'Berkelakuan baik',
			'Bekerja penuh di instansi yang bersangkutan',
		)
	);

	$default_facilities = implode(
		"\n",
		array(
			'Training Kit',
			'Handout',
			'Sertifikat',
			'1x Makan Siang & 2x Coffee Break',
			'Souvenir',
		)
	);

	$default_methods = implode(
		"\n",
		array(
			'Pre Test',
			'Presentation',
			'Discussion',
			'Case Study',
			'Post Test',
			'Evaluation',
		)
	);

	// 3. Seed 15 Sertifikasi + 15 Non Sertifikasi trainings (enables real multi-page pagination!)
	$sertifikasi_items = array(
		array(
			'slug'           => 'pembinaan-sertifikasi-tkbt-tingkat-2-kemnaker-ri',
			'title'          => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'content'        => 'Bekerja pada area ketinggian merupakan salah satu aktivitas operasional dengan tingkat risiko kecelakaan kerja tertinggi di sektor konstruksi maupun perawatan fasilitas gedung. Berbagai pekerjaan sehari-hari seperti pemasangan struktur atap, pemeriksaan tangki industri, pemeliharaan sistem pencahayaan gedung, hingga perbaikan fasad membutuhkan kesiapan teknis dan perlindungan keselamatan yang terukur. Program Pembinaan dan Sertifikasi TKBT Tingkat 2 ini disusun secara komprehensif untuk membekali para pekerja dengan pemahaman regulasi K3, teknik pencegahan jatuh, penggunaan alat pelindung diri secara tepat, serta prosedur penyelamatan darurat sehingga pekerjaan di ketinggian dapat dijalankan secara aman, produktif, dan patuh terhadap standar KEMNAKER RI.',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '2 - 4 September 2026',
			'sort_date'      => '2026-09-02',
			'cert_badge'     => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'curriculum'     => $tkbt_curriculum,
			'schedules'      => "12 - 16 Agustus 2026 | - | Yogyakarta\n2 - 4 September 2026 | Hotel Santika Premiere | Yogyakarta\n14 - 16 Oktober 2026 | Training Center Fresh Consultant | Jakarta",
		),
		array(
			'slug'           => 'pelatihan-ahli-k3-umum-batch-1',
			'title'          => 'Pelatihan Ahli K3 Umum',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '12 September 2026',
			'sort_date'      => '2026-09-12',
		),
		array(
			'slug'           => 'pelatihan-ahli-k3-listrik',
			'title'          => 'Pelatihan Ahli K3 Listrik',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '15 September 2026',
			'sort_date'      => '2026-09-15',
		),
		array(
			'slug'           => 'pelatihan-ahli-k3-konstruksi',
			'title'          => 'Pelatihan Ahli K3 Konstruksi Muda',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'jakarta',
			'schedule_label' => '18 September 2026',
			'sort_date'      => '2026-09-18',
		),
		array(
			'slug'           => 'pelatihan-auditor-smk3-pp-50',
			'title'          => 'Pelatihan Auditor SMK3 PP No. 50 Tahun 2012',
			'category'       => 'manajemen-mutu',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '21 September 2026',
			'sort_date'      => '2026-09-21',
		),
		array(
			'slug'           => 'pelatihan-k3-kebakaran-kelas-d',
			'title'          => 'Pelatihan Petugas Peran Kebakaran Kelas D',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'surabaya',
			'schedule_label' => '24 September 2026',
			'sort_date'      => '2026-09-24',
		),
		array(
			'slug'           => 'pelatihan-petugas-p3k-tempat-kerja',
			'title'          => 'Pembinaan dan Sertifikasi Petugas P3K di Tempat Kerja',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '28 September 2026',
			'sort_date'      => '2026-09-28',
		),
		array(
			'slug'           => 'pelatihan-operator-forklift-kelas-2',
			'title'          => 'Pelatihan dan Sertifikasi Operator Forklift Kelas 2',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'bandung',
			'schedule_label' => '3 Oktober 2026',
			'sort_date'      => '2026-10-03',
		),
		array(
			'slug'           => 'pelatihan-k3-ruang-terbatas',
			'title'          => 'Pelatihan Petugas K3 Ruang Terbatas (Confined Space)',
			'category'       => 'k3-safety',
			'method'         => 'hybrid',
			'method_badge'   => 'Hybrid',
			'location'       => 'yogyakarta',
			'schedule_label' => '7 Oktober 2026',
			'sort_date'      => '2026-10-07',
		),
		array(
			'slug'           => 'pelatihan-k3-kimia-b3',
			'title'          => 'Pembinaan Ahli K3 Kimia & Pengelolaan Bahan Berbahaya',
			'category'       => 'lingkungan',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'jakarta',
			'schedule_label' => '11 Oktober 2026',
			'sort_date'      => '2026-10-11',
		),
		array(
			'slug'           => 'pelatihan-supervisi-perancah-scaffolding',
			'title'          => 'Pembinaan Teknisi & Supervisi Perancah (Scaffolding)',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'yogyakarta',
			'schedule_label' => '15 Oktober 2026',
			'sort_date'      => '2026-10-15',
		),
		array(
			'slug'           => 'pelatihan-hiperkes-paramedis',
			'title'          => 'Pelatihan Hiperkes dan Keselamatan Kerja Perusahaan',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '19 Oktober 2026',
			'sort_date'      => '2026-10-19',
		),
		array(
			'slug'           => 'pelatihan-juru-ikat-rigger-k3',
			'title'          => 'Sertifikasi Juru Ikat (Rigger) Pesawat Angkat Angkut',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'surabaya',
			'schedule_label' => '23 Oktober 2026',
			'sort_date'      => '2026-10-23',
		),
		array(
			'slug'           => 'pelatihan-k3-pesawat-uap-bejana-tekan',
			'title'          => 'Pelatihan Ahli K3 Pesawat Uap dan Bejana Tekan',
			'category'       => 'k3-safety',
			'method'         => 'hybrid',
			'method_badge'   => 'Hybrid',
			'location'       => 'jakarta',
			'schedule_label' => '27 Oktober 2026',
			'sort_date'      => '2026-10-27',
		),
		array(
			'slug'           => 'pelatihan-k3-migas-bnsp',
			'title'          => 'Pembinaan & Sertifikasi K3 Migas Tingkat Operator BNSP',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'bandung',
			'schedule_label' => '2 November 2026',
			'sort_date'      => '2026-11-02',
		),
	);

	$non_sertifikasi_items = array(
		array(
			'slug'           => 'workshop-awareness-iso-45001',
			'title'          => 'Pelatihan Awareness & Implementasi ISO 45001:2018',
			'category'       => 'manajemen-mutu',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '12 September 2026',
			'sort_date'      => '2026-09-12',
		),
		array(
			'slug'           => 'workshop-awareness-iso-9001',
			'title'          => 'Pelatihan Sistem Manajemen Mutu ISO 9001:2015',
			'category'       => 'manajemen-mutu',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '14 September 2026',
			'sort_date'      => '2026-09-14',
		),
		array(
			'slug'           => 'workshop-hiradc-job-safety-analysis',
			'title'          => 'Workshop Penyusunan HIRADC & Job Safety Analysis (JSA)',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '17 September 2026',
			'sort_date'      => '2026-09-17',
		),
		array(
			'slug'           => 'pelatihan-investigasi-kecelakaan-kerja',
			'title'          => 'Pelatihan Investigasi Insiden & Root Cause Analysis K3',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'jakarta',
			'schedule_label' => '20 September 2026',
			'sort_date'      => '2026-09-20',
		),
		array(
			'slug'           => 'pelatihan-safety-leadership-supervisor',
			'title'          => 'Pelatihan Safety Leadership untuk Supervisor & Manager',
			'category'       => 'leadership',
			'method'         => 'hybrid',
			'method_badge'   => 'Hybrid',
			'location'       => 'yogyakarta',
			'schedule_label' => '23 September 2026',
			'sort_date'      => '2026-09-23',
		),
		array(
			'slug'           => 'pelatihan-tanggap-darurat-evakuasi',
			'title'          => 'Pelatihan Kesiapsiagaan Tanggap Darurat & Evakuasi',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'yogyakarta',
			'schedule_label' => '26 September 2026',
			'sort_date'      => '2026-09-26',
		),
		array(
			'slug'           => 'pelatihan-lockout-tagout-loto',
			'title'          => 'Pelatihan Lockout Tagout (LOTO) & Isolasi Energi Aman',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'surabaya',
			'schedule_label' => '30 September 2026',
			'sort_date'      => '2026-09-30',
		),
		array(
			'slug'           => 'pelatihan-pengelolaan-limbah-b3',
			'title'          => 'Pelatihan Pengelolaan Limbah B3 & Lingkungan ISO 14001',
			'category'       => 'lingkungan',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'bandung',
			'schedule_label' => '4 Oktober 2026',
			'sort_date'      => '2026-10-04',
		),
		array(
			'slug'           => 'pelatihan-ergonomi-industri-perkantoran',
			'title'          => 'Workshop Ergonomi Kerja Industri dan Perkantoran',
			'category'       => 'k3-safety',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '8 Oktober 2026',
			'sort_date'      => '2026-10-08',
		),
		array(
			'slug'           => 'pelatihan-contractor-safety-csms',
			'title'          => 'Pelatihan Contractor Safety Management System (CSMS)',
			'category'       => 'manajemen-mutu',
			'method'         => 'hybrid',
			'method_badge'   => 'Hybrid',
			'location'       => 'jakarta',
			'schedule_label' => '12 Oktober 2026',
			'sort_date'      => '2026-10-12',
		),
		array(
			'slug'           => 'pelatihan-defensive-driving-safety',
			'title'          => 'Pelatihan Defensive Driving & Keselamatan Armada',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'yogyakarta',
			'schedule_label' => '16 Oktober 2026',
			'sort_date'      => '2026-10-16',
		),
		array(
			'slug'           => 'workshop-audit-internal-integrasi',
			'title'          => 'Workshop Audit Internal Terintegrasi ISO 9001 & 45001',
			'category'       => 'manajemen-mutu',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'yogyakarta',
			'schedule_label' => '20 Oktober 2026',
			'sort_date'      => '2026-10-20',
		),
		array(
			'slug'           => 'pelatihan-basic-fire-fighting',
			'title'          => 'Pelatihan Basic Fire Fighting & Penggunaan APAR',
			'category'       => 'k3-safety',
			'method'         => 'offline',
			'method_badge'   => 'Offline',
			'location'       => 'surabaya',
			'schedule_label' => '24 Oktober 2026',
			'sort_date'      => '2026-10-24',
		),
		array(
			'slug'           => 'pelatihan-behavior-based-safety',
			'title'          => 'Pelatihan Behavior Based Safety (BBS) & Budaya K3',
			'category'       => 'leadership',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'jakarta',
			'schedule_label' => '28 Oktober 2026',
			'sort_date'      => '2026-10-28',
		),
		array(
			'slug'           => 'pelatihan-manajemen-risiko-iso-31000',
			'title'          => 'Pelatihan Manajemen Risiko Perusahaan ISO 31000',
			'category'       => 'manajemen-mutu',
			'method'         => 'online',
			'method_badge'   => 'Online',
			'location'       => 'bandung',
			'schedule_label' => '3 November 2026',
			'sort_date'      => '2026-11-03',
		),
	);

	$created = 0;

	$seed_group = function ( $items, $cert_slug, $default_curriculum, $cert_text ) use ( &$created, $default_requirements, $default_facilities, $default_methods ) {
		foreach ( $items as $idx => $item ) {
			$existing = get_page_by_path( $item['slug'], OBJECT, 'pelatihan' );
			if ( $existing ) {
				continue;
			}

			$body = $item['content'] ?? sprintf(
				'Program %s dirancang secara terstruktur oleh tim instruktur berpengalaman PT Fresh Galang Mandiri (Fresh Consultant) untuk meningkatkan kompetensi praktis peserta sesuai standar regulasi dan kebutuhan industri terkini. Materi memadukan pemahaman konseptual, studi kasus aktual di tempat kerja, serta evaluasi terukur agar peserta mampu mengimplementasikan praktik keselamatan dan mutu kerja secara efektif di instansinya.',
				$item['title']
			);

			$post_id = wp_insert_post(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_name'    => $item['slug'],
					'post_title'   => $item['title'],
					'post_content' => $body,
					'menu_order'   => $idx,
				)
			);

			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}

			wp_set_object_terms( $post_id, array( $item['category'] ), 'kategori_pelatihan' );
			wp_set_object_terms( $post_id, array( $item['method'] ), 'metode_pelatihan' );
			wp_set_object_terms( $post_id, array( $cert_slug ), 'jenis_sertifikasi' );
			wp_set_object_terms( $post_id, array( $item['location'] ), 'lokasi_pelatihan' );

			$city_label = ucfirst( $item['location'] );
			update_post_meta( $post_id, '_fc_cert_badge', $item['cert_badge'] ?? $cert_text );
			update_post_meta( $post_id, '_fc_schedule_label', $item['schedule_label'] );
			update_post_meta( $post_id, '_fc_schedule_sort_date', $item['sort_date'] );
			update_post_meta( $post_id, '_fc_method_badge', $item['method_badge'] );
			update_post_meta( $post_id, '_fc_curriculum', $item['curriculum'] ?? $default_curriculum );
			update_post_meta( $post_id, '_fc_requirements', $default_requirements );
			update_post_meta( $post_id, '_fc_facilities', $default_facilities );
			update_post_meta( $post_id, '_fc_methods', $default_methods );
			update_post_meta( $post_id, '_fc_schedules', $item['schedules'] ?? ( $item['schedule_label'] . ' | - | ' . $city_label ) );

			$created++;
		}
	};

	$seed_group( $sertifikasi_items, 'sertifikasi', $default_k3_curriculum, 'Termasuk Sertifikat Kompetensi Resmi (Lulus Ujian Evaluasi)' );
	$seed_group( $non_sertifikasi_items, 'non-sertifikasi', $default_non_cert_curriculum, 'Termasuk Sertifikat Pelatihan Resmi PT Fresh Galang Mandiri' );

	// 4. Create Required Pages (Pendaftaran Multi-Step + Supporting Navigation Pages)
	$pages = array(
		'pendaftaran'  => array(
			'title'    => 'Pendaftaran Pelatihan',
			'template' => 'page-pendaftaran.php',
			'content'  => '',
		),
		'tentang-kami' => array(
			'title'    => 'Tentang Kami',
			'template' => '',
			'content'  => '<p><strong>PT Fresh Galang Mandiri (Fresh Consultant)</strong> adalah perusahaan penyedia jasa pembinaan, konsultansi, dan pelatihan Keselamatan & Kesehatan Kerja (K3) serta sistem manajemen mutu berstandar nasional dan internasional yang berbasis di Yogyakarta.</p><p>Terdaftar sebagai anggota ALPK3 Indonesia serta tersertifikasi ISO 9001:2015 dan ISO 45001:2018, kami berkomitmen membantu perusahaan membangun SDM kompeten dan budaya kerja yang aman.</p>',
		),
		'artikel'      => array(
			'title'    => 'Artikel & Wawasan K3',
			'template' => '',
			'content'  => '<p>Temukan artikel terbaru seputar regulasi K3 KEMNAKER RI, penerapan ISO 45001 & ISO 9001, serta praktik terbaik keselamatan kerja di lingkungan industri.</p>',
		),
		'aktivitas'    => array(
			'title'    => 'Aktivitas & Dokumentasi Pelatihan',
			'template' => '',
			'content'  => '<p>Dokumentasi kegiatan pembinaan sertifikasi, in-house training perusahaan, dan praktik lapangan bersama para instruktur profesional Fresh Consultant di berbagai kota di Indonesia.</p>',
		),
		'kontak'       => array(
			'title'    => 'Kontak Kami',
			'template' => '',
			'content'  => '<p>Butuh penawaran in-house training atau konsultasi jadwal sertifikasi untuk perusahaan Anda? Hubungi tim Fresh Consultant melalui telepon <strong>(0274) 422-1986</strong>, email <strong>fresh_consultant@yahoo.com</strong>, atau langsung lengkapi formulir di halaman <a href="' . esc_url( home_url( '/pendaftaran/' ) ) . '">Pendaftaran Pelatihan</a>.</p>',
		),
	);

	foreach ( $pages as $slug => $cfg ) {
		$existing_page = get_page_by_path( $slug );
		if ( ! $existing_page ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => $slug,
					'post_title'   => $cfg['title'],
					'post_content' => $cfg['content'],
				)
			);
			if ( ! is_wp_error( $pid ) && $pid && ! empty( $cfg['template'] ) ) {
				update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
			}
		} elseif ( ! empty( $cfg['template'] ) ) {
			update_post_meta( $existing_page->ID, '_wp_page_template', $cfg['template'] );
		}
	}

	update_option( 'fc_demo_seeded_v1', current_time( 'mysql' ) );

	return array(
		'status'  => 'seeded',
		'created' => $created,
	);
}

/**
 * Add WP Admin submenu under Appearance to manually seed/refresh demo data.
 */
function fc_register_demo_admin_page() {
	add_theme_page(
		__( 'Fresh Consultant Demo Data', 'fresh-consultant' ),
		__( 'Demo Data Tema', 'fresh-consultant' ),
		'manage_options',
		'fc-demo-seeder',
		'fc_render_demo_admin_page'
	);
}
add_action( 'admin_menu', 'fc_register_demo_admin_page' );

/**
 * Render admin seeder utility page.
 */
function fc_render_demo_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['fc_seed_action'] ) && check_admin_referer( 'fc_run_seeder_action', 'fc_seeder_nonce' ) ) {
		$result = fc_run_demo_seeder( true );
		flush_rewrite_rules();
		$notice = sprintf(
			/* translators: %d: number of trainings created */
			__( 'Demo data berhasil dijalankan! (%d program pelatihan baru ditambahkan, halaman pendaftaran & taksonomi terverifikasi).', 'fresh-consultant' ),
			(int) ( $result['created'] ?? 0 )
		);
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Fresh Consultant — Demo Data Generator', 'fresh-consultant' ); ?></h1>
		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Klik tombol di bawah ini untuk membuat atau melengkapi data demo program pelatihan (Sertifikasi & Non Sertifikasi), taksonomi filter, serta halaman Pendaftaran 3 Langkah.', 'fresh-consultant' ); ?></p>
		<form method="post">
			<?php wp_nonce_field( 'fc_run_seeder_action', 'fc_seeder_nonce' ); ?>
			<input type="hidden" name="fc_seed_action" value="1">
			<?php submit_button( __( 'Generate / Lengkapi Demo Data Sekarang', 'fresh-consultant' ), 'primary' ); ?>
		</form>
	</div>
	<?php
}

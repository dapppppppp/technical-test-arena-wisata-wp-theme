<?php
/**
 * Single Training Detail Page Template (Design 1.2)
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$post_id        = get_the_ID();
	$title          = get_the_title();
	$hero_img       = fc_get_training_image_url( $post_id, 'fc-detail-hero' );
	$cert_badge     = get_post_meta( $post_id, '_fc_cert_badge', true ) ?: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
	$schedule_label = get_post_meta( $post_id, '_fc_schedule_label', true ) ?: '2 - 4 September 2026';
	$method_name    = fc_get_term_name( $post_id, 'metode_pelatihan', 'Tatap Muka (Offline)' );
	$location_name  = fc_get_term_name( $post_id, 'lokasi_pelatihan', 'Yogyakarta' );
	$category_slug  = fc_get_term_slug( $post_id, 'kategori_pelatihan', '' );

	$curriculum_groups = fc_parse_curriculum( get_post_meta( $post_id, '_fc_curriculum', true ) );
	$requirements      = fc_parse_lines( get_post_meta( $post_id, '_fc_requirements', true ) );
	$facilities        = fc_parse_lines( get_post_meta( $post_id, '_fc_facilities', true ) );
	$methods           = fc_parse_lines( get_post_meta( $post_id, '_fc_methods', true ) );
	$schedules         = fc_parse_schedules( get_post_meta( $post_id, '_fc_schedules', true ) );
	$multistep_url     = fc_get_registration_page_url( $title );

	// Related trainings query (3 items)
	$related_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ),
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	);
	if ( $category_slug ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'kategori_pelatihan',
				'field'    => 'slug',
				'terms'    => $category_slug,
			),
		);
	}
	$related_query = new WP_Query( $related_args );
	?>

	<!-- Detail Hero -->
	<section class="fc-detail-hero">
		<div class="fc-container fc-detail-hero__grid">
			<div class="fc-detail-hero__info fc-reveal">
				<h1 class="fc-detail-hero__title"><?php echo esc_html( $title ); ?></h1>

				<?php if ( $cert_badge ) : ?>
					<div class="fc-detail-cert-badge">
						<?php echo fc_icon( 'check-circle', 'fc-detail-cert-badge__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $cert_badge ); ?></span>
					</div>
				<?php endif; ?>

				<div class="fc-detail-hero__actions">
					<a href="#fc-quick-register-card" class="fc-btn fc-btn--primary fc-scroll-to-form">
						<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>

			<div class="fc-detail-hero__media fc-reveal">
				<div class="fc-detail-hero__frame">
					<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php echo esc_attr( $title ); ?>" width="950" height="690">
				</div>
			</div>
		</div>
	</section>

	<!-- Info Strip (Date, Method, Location) -->
	<section class="fc-info-strip" aria-label="<?php esc_attr_e( 'Ringkasan Jadwal dan Lokasi', 'fresh-consultant' ); ?>">
		<div class="fc-container">
			<div class="fc-info-strip__items">
				<div class="fc-info-strip__item">
					<span class="fc-info-strip__icon"><?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="fc-info-strip__text"><?php echo esc_html( $schedule_label ); ?></span>
				</div>
				<div class="fc-info-strip__item">
					<span class="fc-info-strip__icon"><?php echo fc_icon( 'monitor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="fc-info-strip__text"><?php echo esc_html( $method_name ); ?></span>
				</div>
				<div class="fc-info-strip__item">
					<span class="fc-info-strip__icon"><?php echo fc_icon( 'map-pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="fc-info-strip__text"><?php echo esc_html( $location_name ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Sticky Sub-Navigation Tabs -->
	<nav class="fc-detail-tabs" aria-label="<?php esc_attr_e( 'Navigasi Bagian Pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container">
			<ul class="fc-detail-tabs__list">
				<li><a href="#overview" class="fc-tab-link is-active" data-target="overview"><?php esc_html_e( 'Overview', 'fresh-consultant' ); ?></a></li>
				<li><a href="#kurikulum" class="fc-tab-link" data-target="kurikulum"><?php esc_html_e( 'Kurikulum', 'fresh-consultant' ); ?></a></li>
				<li><a href="#persyaratan" class="fc-tab-link" data-target="persyaratan"><?php esc_html_e( 'Persyaratan', 'fresh-consultant' ); ?></a></li>
				<li><a href="#fasilitas" class="fc-tab-link" data-target="fasilitas"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></a></li>
				<li><a href="#training-method" class="fc-tab-link" data-target="training-method"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></a></li>
				<li><a href="#jadwal" class="fc-tab-link" data-target="jadwal"><?php esc_html_e( 'Jadwal', 'fresh-consultant' ); ?></a></li>
			</ul>
		</div>
	</nav>

	<!-- Main Two-Column Content & Sticky Form -->
	<section class="fc-detail-main">
		<div class="fc-container fc-detail-main__grid">
			<!-- Left Content Column -->
			<div class="fc-detail-content">
				<!-- 1. Overview -->
				<div id="overview" class="fc-detail-block fc-reveal">
					<h2 class="fc-detail-block__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="fc-detail-prose">
						<?php the_content(); ?>
					</div>
				</div>

				<!-- 2. Kurikulum / Modul yang Dipelajari -->
				<?php if ( ! empty( $curriculum_groups ) ) : ?>
					<div id="kurikulum" class="fc-detail-block fc-reveal">
						<h2 class="fc-detail-block__title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<div class="fc-accordion-list">
							<?php foreach ( $curriculum_groups as $idx => $group ) : ?>
								<div class="fc-accordion is-open">
									<button
										type="button"
										class="fc-accordion__trigger"
										aria-expanded="true"
										aria-controls="fc-acc-panel-<?php echo esc_attr( $idx ); ?>"
									>
										<span><?php echo esc_html( $group['title'] ); ?></span>
										<?php echo fc_icon( 'chevron-up', 'fc-accordion__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</button>
									<div id="fc-acc-panel-<?php echo esc_attr( $idx ); ?>" class="fc-accordion__panel">
										<div class="fc-accordion__panel-inner">
											<ul class="fc-check-list">
												<?php foreach ( $group['items'] as $module_item ) : ?>
													<li>
														<?php echo fc_icon( 'check-circle', 'fc-check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
														<span><?php echo esc_html( $module_item ); ?></span>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- 3. Persyaratan Peserta -->
				<?php if ( ! empty( $requirements ) ) : ?>
					<div id="persyaratan" class="fc-detail-block fc-reveal">
						<h2 class="fc-detail-block__title"><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-check-list">
								<?php foreach ( $requirements as $item ) : ?>
									<li>
										<?php echo fc_icon( 'check-circle', 'fc-check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<!-- 4. Fasilitas -->
				<?php if ( ! empty( $facilities ) ) : ?>
					<div id="fasilitas" class="fc-detail-block fc-reveal">
						<h2 class="fc-detail-block__title"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-check-list">
								<?php foreach ( $facilities as $item ) : ?>
									<li>
										<?php echo fc_icon( 'check-circle', 'fc-check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<!-- 5. Training Method -->
				<?php if ( ! empty( $methods ) ) : ?>
					<div id="training-method" class="fc-detail-block fc-reveal">
						<h2 class="fc-detail-block__title"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-check-list">
								<?php foreach ( $methods as $item ) : ?>
									<li>
										<?php echo fc_icon( 'check-circle', 'fc-check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<!-- 6. Jadwal Pelatihan Tersedia -->
				<?php if ( ! empty( $schedules ) ) : ?>
					<div id="jadwal" class="fc-detail-block fc-reveal">
						<h2 class="fc-detail-block__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<div class="fc-table-wrap">
							<table class="fc-schedule-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
										<th><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
										<th><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $schedules as $row ) : ?>
										<tr>
											<td class="fc-schedule-table__date"><?php echo esc_html( $row['date'] ); ?></td>
											<td><?php echo esc_html( $row['venue'] ); ?></td>
											<td><?php echo esc_html( $row['city'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Right Sticky Registration Card -->
			<aside class="fc-detail-sidebar">
				<div id="fc-quick-register-card" class="fc-quick-card fc-reveal">
					<div id="fc-quick-form-alert" class="fc-form-feedback" aria-live="polite"></div>

					<form id="fc-quick-register-form" class="fc-quick-form" novalidate>
						<input type="hidden" name="source" value="quick">
						<div class="fc-sr-only" aria-hidden="true">
							<label for="fc_q_website">Website</label>
							<input type="text" id="fc_q_website" name="fc_website" tabindex="-1" autocomplete="off">
						</div>

						<div class="fc-field">
							<label for="fc_q_name" class="fc-label">
								<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?><span class="fc-req">*</span>
							</label>
							<input type="text" id="fc_q_name" name="nama_lengkap" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc_q_company" class="fc-label">
								<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?><span class="fc-req">*</span>
							</label>
							<input type="text" id="fc_q_company" name="nama_perusahaan" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc_q_email" class="fc-label">
								<?php esc_html_e( 'Email', 'fresh-consultant' ); ?><span class="fc-req">*</span>
							</label>
							<input type="email" id="fc_q_email" name="email" class="fc-input" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc_q_phone" class="fc-label">
								<?php esc_html_e( 'No Hp', 'fresh-consultant' ); ?><span class="fc-req">*</span>
							</label>
							<input type="tel" id="fc_q_phone" name="no_hp" class="fc-input" data-validate="phone" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc_q_training" class="fc-label">
								<?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?><span class="fc-req">*</span>
							</label>
							<input type="text" id="fc_q_training" name="judul_pelatihan" class="fc-input" value="<?php echo esc_attr( $title ); ?>" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<div class="fc-field">
							<label for="fc_q_message" class="fc-label">
								<?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?><span class="fc-req">*</span>
							</label>
							<input type="text" id="fc_q_message" name="pesan" class="fc-input" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh-consultant' ); ?>" required>
							<span class="fc-field__error"></span>
						</div>

						<button type="submit" id="fc-quick-submit" class="fc-btn fc-btn--primary fc-btn--full">
							<span class="fc-btn__label"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></span>
						</button>
					</form>

					<p class="fc-quick-card__alt">
						<?php esc_html_e( 'Ingin mendaftarkan tim / in-house?', 'fresh-consultant' ); ?>
						<a href="<?php echo esc_url( $multistep_url ); ?>"><?php esc_html_e( 'Gunakan Formulir Bertahap →', 'fresh-consultant' ); ?></a>
					</p>
				</div>
			</aside>
		</div>
	</section>

	<!-- Related Trainings Section -->
	<?php if ( $related_query->have_posts() ) : ?>
		<section class="fc-related-section">
			<div class="fc-container">
				<h2 class="fc-section-title" style="margin-bottom: 26px;">
					<?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?>
				</h2>
				<div class="fc-training-grid">
					<?php
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
						get_template_part( 'template-parts/training-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();

<?php
/**
 * Template Name: Pendaftaran Pelatihan (Multi-Step 3 Langkah)
 * Description: Formulir pendaftaran kebutuhan pelatihan 3 langkah sesuai Design 1.3.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$prefill_training = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : '';

// Load published trainings for datalist autocomplete suggestions
$training_options = get_posts(
	array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'fields'         => 'ids',
	)
);
?>

<section class="fc-reg-section">
	<div class="fc-container">
		<div class="fc-reg-card fc-reveal">
			<!-- Left Dark Navy Visual Panel -->
			<div class="fc-reg-side">
				<div class="fc-reg-side__copy">
					<h1 class="fc-reg-side__title"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
					<p class="fc-reg-side__subtitle"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant' ); ?></p>
				</div>
				<div class="fc-reg-side__media">
					<img src="<?php echo fc_image_uri( 'register-worker.jpg' ); ?>" alt="<?php esc_attr_e( 'Peserta Pelatihan Fresh Consultant', 'fresh-consultant' ); ?>" width="750" height="715">
				</div>
			</div>

			<!-- Right 3-Step Form Panel -->
			<div class="fc-reg-body">
				<div id="fc-multistep-shell">
					<h2 class="fc-reg-body__title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

					<!-- 3-Segment Clickable Progress Indicator -->
					<div class="fc-progress" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" aria-label="<?php esc_attr_e( 'Kemajuan pendaftaran', 'fresh-consultant' ); ?>">
						<div class="fc-progress__bars">
							<button type="button" class="fc-progress__bar is-active" data-step-bar="1" aria-label="<?php esc_attr_e( 'Langkah 1: Kebutuhan Pelatihan', 'fresh-consultant' ); ?>"></button>
							<button type="button" class="fc-progress__bar" data-step-bar="2" aria-label="<?php esc_attr_e( 'Langkah 2: Data Pemohon', 'fresh-consultant' ); ?>"></button>
							<button type="button" class="fc-progress__bar" data-step-bar="3" aria-label="<?php esc_attr_e( 'Langkah 3: Jadwal dan Konfirmasi', 'fresh-consultant' ); ?>"></button>
						</div>
						<div class="fc-progress__meta">
							<span id="fc-step-counter"><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
							<div class="fc-progress__right">
								<span id="fc-draft-badge" class="fc-draft-badge" hidden><?php esc_html_e( 'Draft tersimpan', 'fresh-consultant' ); ?></span>
								<span id="fc-step-label"><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
							</div>
						</div>
					</div>

					<div id="fc-reg-form-alert" class="fc-form-feedback" aria-live="polite"></div>

					<form id="fc-multistep-form" class="fc-multistep-form" novalidate>
						<input type="hidden" name="source" value="multistep">
						<div class="fc-sr-only" aria-hidden="true">
							<label for="fc_m_website">Website</label>
							<input type="text" id="fc_m_website" name="fc_website" tabindex="-1" autocomplete="off">
						</div>

						<!-- STEP 1: Informasi Pelatihan (Exact Match to Design 1.3) -->
						<div class="fc-step is-active" data-step="1" data-step-label="<?php esc_attr_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?>">
							<h3 class="fc-step__heading"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>

							<div class="fc-step__grid fc-step__grid--2">
								<div class="fc-field">
									<label for="fc_m_training" class="fc-label"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
									<input
										type="text"
										id="fc_m_training"
										name="judul_pelatihan"
										class="fc-input"
										list="fc-training-datalist"
										value="<?php echo esc_attr( $prefill_training ); ?>"
										placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>"
									>
									<datalist id="fc-training-datalist">
										<?php foreach ( $training_options as $tid ) : ?>
											<option value="<?php echo esc_attr( get_the_title( $tid ) ); ?>"></option>
										<?php endforeach; ?>
									</datalist>
									<span class="fc-field__error"></span>
								</div>

								<div class="fc-field">
									<label for="fc_m_participants" class="fc-label"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
									<input
										type="text"
										id="fc_m_participants"
										name="jumlah_peserta"
										class="fc-input"
										data-validate="positive-int"
										placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh-consultant' ); ?>"
									>
									<span class="fc-field__error"></span>
								</div>
							</div>

							<div class="fc-field" style="margin-top: 18px;">
								<label for="fc_m_company" class="fc-label">
									<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?><span class="fc-req">*</span>
								</label>
								<input
									type="text"
									id="fc_m_company"
									name="nama_perusahaan"
									class="fc-input"
									placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>"
									required
								>
								<span class="fc-field__error"></span>
							</div>

							<div class="fc-step__actions fc-step__actions--end">
								<button type="button" class="fc-btn fc-btn--primary fc-next-step">
									<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
									<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>

						<!-- STEP 2: Data Pemohon / PIC -->
						<div class="fc-step" data-step="2" data-step-label="<?php esc_attr_e( 'Data Pemohon', 'fresh-consultant' ); ?>">
							<h3 class="fc-step__heading"><?php esc_html_e( 'Data Pemohon / Kontak PIC', 'fresh-consultant' ); ?></h3>

							<div class="fc-step__grid fc-step__grid--2">
								<div class="fc-field">
									<label for="fc_m_name" class="fc-label">
										<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?><span class="fc-req">*</span>
									</label>
									<input
										type="text"
										id="fc_m_name"
										name="nama_lengkap"
										class="fc-input"
										placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh-consultant' ); ?>"
										required
									>
									<span class="fc-field__error"></span>
								</div>

								<div class="fc-field">
									<label for="fc_m_position" class="fc-label"><?php esc_html_e( 'Jabatan / Divisi', 'fresh-consultant' ); ?></label>
									<input
										type="text"
										id="fc_m_position"
										name="jabatan"
										class="fc-input"
										placeholder="<?php esc_attr_e( 'Contoh : HRD / HSE Supervisor', 'fresh-consultant' ); ?>"
									>
									<span class="fc-field__error"></span>
								</div>

								<div class="fc-field">
									<label for="fc_m_email" class="fc-label">
										<?php esc_html_e( 'Email Perusahaan / Pribadi', 'fresh-consultant' ); ?><span class="fc-req">*</span>
									</label>
									<input
										type="email"
										id="fc_m_email"
										name="email"
										class="fc-input"
										placeholder="<?php esc_attr_e( 'nama@perusahaan.co.id', 'fresh-consultant' ); ?>"
										required
									>
									<span class="fc-field__error"></span>
								</div>

								<div class="fc-field">
									<label for="fc_m_phone" class="fc-label">
										<?php esc_html_e( 'No. HP / WhatsApp', 'fresh-consultant' ); ?><span class="fc-req">*</span>
									</label>
									<input
										type="tel"
										id="fc_m_phone"
										name="no_hp"
										class="fc-input"
										data-validate="phone"
										placeholder="<?php esc_attr_e( 'Contoh : 081234567890', 'fresh-consultant' ); ?>"
										required
									>
									<span class="fc-field__error"></span>
								</div>
							</div>

							<div class="fc-step__actions">
								<button type="button" class="fc-btn fc-btn--outline fc-prev-step">
									<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></span>
								</button>
								<button type="button" class="fc-btn fc-btn--primary fc-next-step">
									<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
									<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</button>
							</div>
						</div>

						<!-- STEP 3: Preferensi Jadwal & Konfirmasi -->
						<div class="fc-step" data-step="3" data-step-label="<?php esc_attr_e( 'Jadwal & Konfirmasi', 'fresh-consultant' ); ?>">
							<h3 class="fc-step__heading"><?php esc_html_e( 'Preferensi Jadwal & Konfirmasi', 'fresh-consultant' ); ?></h3>

							<div class="fc-step__grid fc-step__grid--3">
								<div class="fc-field">
									<label for="fc_m_method" class="fc-label"><?php esc_html_e( 'Metode Pelatihan', 'fresh-consultant' ); ?></label>
									<select id="fc_m_method" name="metode_pelatihan" class="fc-select">
										<option value="Online"><?php esc_html_e( 'Online', 'fresh-consultant' ); ?></option>
										<option value="Tatap Muka (Offline)"><?php esc_html_e( 'Tatap Muka (Offline)', 'fresh-consultant' ); ?></option>
										<option value="Hybrid"><?php esc_html_e( 'Hybrid', 'fresh-consultant' ); ?></option>
										<option value="In-House Training"><?php esc_html_e( 'In-House Training', 'fresh-consultant' ); ?></option>
									</select>
								</div>

								<div class="fc-field">
									<label for="fc_m_date" class="fc-label"><?php esc_html_e( 'Rencana Tanggal', 'fresh-consultant' ); ?></label>
									<input type="date" id="fc_m_date" name="rencana_tanggal" class="fc-input">
								</div>

								<div class="fc-field">
									<label for="fc_m_city" class="fc-label"><?php esc_html_e( 'Kota / Lokasi', 'fresh-consultant' ); ?></label>
									<input type="text" id="fc_m_city" name="kota_lokasi" class="fc-input" placeholder="<?php esc_attr_e( 'Contoh : Yogyakarta', 'fresh-consultant' ); ?>">
								</div>
							</div>

							<div class="fc-field" style="margin-top: 16px;">
								<label for="fc_m_message" class="fc-label"><?php esc_html_e( 'Catatan Tambahan', 'fresh-consultant' ); ?></label>
								<textarea id="fc_m_message" name="pesan" class="fc-textarea" rows="3" placeholder="<?php esc_attr_e( 'Tuliskan kebutuhan khusus, pertanyaan jadwal, atau permintaan penawaran...', 'fresh-consultant' ); ?>"></textarea>
							</div>

							<!-- Live Review Summary -->
							<div class="fc-summary-box">
								<div class="fc-summary-box__title"><?php esc_html_e( 'Ringkasan Pendaftaran', 'fresh-consultant' ); ?></div>
								<dl id="fc-reg-summary" class="fc-summary-list"></dl>
							</div>

							<div class="fc-step__actions">
								<button type="button" class="fc-btn fc-btn--outline fc-prev-step">
									<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></span>
								</button>
								<button type="submit" id="fc-multistep-submit" class="fc-btn fc-btn--primary">
									<span class="fc-btn__label"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></span>
								</button>
							</div>
						</div>
					</form>
				</div>

				<!-- Success State Panel (shown after AJAX submit succeeds) -->
				<div id="fc-reg-success" class="fc-reg-success" hidden>
					<div class="fc-reg-success__icon">
						<span class="fc-reg-success__ring" aria-hidden="true"></span>
						<?php echo fc_icon( 'check-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<h3><?php esc_html_e( 'Pendaftaran Berhasil Dikirim!', 'fresh-consultant' ); ?></h3>
					<p id="fc-reg-success-msg"></p>
					<div class="fc-reg-success__ref">
						<span><?php esc_html_e( 'Kode Referensi:', 'fresh-consultant' ); ?></span>
						<strong id="fc-reg-success-code"></strong>
						<button type="button" id="fc-copy-ref-btn" class="fc-copy-btn" aria-label="<?php esc_attr_e( 'Salin kode referensi', 'fresh-consultant' ); ?>">
							<?php echo fc_icon( 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Salin', 'fresh-consultant' ); ?></span>
						</button>
					</div>
					<div class="fc-reg-success__actions">
						<button type="button" id="fc-reg-new-btn" class="fc-btn fc-btn--primary">
							<?php esc_html_e( 'Daftarkan Pelatihan Lainnya', 'fresh-consultant' ); ?>
						</button>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn--outline">
							<?php esc_html_e( 'Kembali ke Katalog', 'fresh-consultant' ); ?>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

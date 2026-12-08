<?php
/**
 * Front Page / Program Pelatihan Catalog Template (Design 1.1)
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Read initial URL filters (graceful non-JS fallback + deep linking support)
$current_search   = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$current_kategori = isset( $_GET['kategori'] ) ? sanitize_text_field( wp_unslash( $_GET['kategori'] ) ) : '';
$current_metode   = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
$current_sert     = isset( $_GET['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$current_lokasi   = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
$current_sort     = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : 'default';
$current_per_page = isset( $_GET['per_page'] ) ? fc_sanitize_per_page( wp_unslash( $_GET['per_page'] ) ) : 12;

$cert_page    = isset( $_GET['cert_page'] ) ? max( 1, absint( $_GET['cert_page'] ) ) : 1;
$noncert_page = isset( $_GET['noncert_page'] ) ? max( 1, absint( $_GET['noncert_page'] ) ) : 1;

$hero_slides      = fc_get_hero_slides();
$per_page_options = fc_get_allowed_per_page();

$terms_kategori = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$terms_metode   = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$terms_sert     = get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) );
$terms_lokasi   = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

$base_filter_args = array(
	'search'         => $current_search,
	'kategori'       => $current_kategori,
	'metode'         => $current_metode,
	'lokasi'         => $current_lokasi,
	'sort'           => $current_sort,
	'posts_per_page' => $current_per_page,
);

$q_cert    = fc_query_trainings( array_merge( $base_filter_args, array( 'sertifikasi_section' => 'sertifikasi', 'paged' => $cert_page ) ) );
$q_noncert = fc_query_trainings( array_merge( $base_filter_args, array( 'sertifikasi_section' => 'non-sertifikasi', 'paged' => $noncert_page ) ) );

$show_cert    = ( '' === $current_sert || 'sertifikasi' === $current_sert );
$show_noncert = ( '' === $current_sert || 'non-sertifikasi' === $current_sert );
?>

<!-- Hero Carousel Banner -->
<section class="fc-hero fc-hero-carousel" id="fc-hero-carousel" aria-roledescription="carousel" aria-label="<?php esc_attr_e( 'Sorotan Program Pelatihan', 'fresh-consultant' ); ?>" data-autoplay="6000">
	<div class="fc-hero-slides">
		<?php foreach ( $hero_slides as $idx => $slide ) : ?>
			<?php $is_first = ( 0 === $idx ); ?>
			<div
				class="fc-hero-slide <?php echo $is_first ? 'is-active' : ''; ?>"
				role="group"
				aria-roledescription="slide"
				aria-label="<?php echo esc_attr( sprintf( '%d dari %d', $idx + 1, count( $hero_slides ) ) ); ?>"
				aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>"
			>
				<div class="fc-hero-slide__bg" style="background-image: url('<?php echo esc_url( $slide['image'] ); ?>');"></div>
				<div class="fc-hero__overlay"></div>
				<div class="fc-container fc-hero__content">
					<span class="fc-hero__eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></span>
					<?php if ( $is_first ) : ?>
						<h1 class="fc-hero__title">
							<span class="fc-hero__accent" aria-hidden="true"></span>
							<span><?php echo nl2br( esc_html( $slide['title'] ) ); ?></span>
						</h1>
					<?php else : ?>
						<h2 class="fc-hero__title">
							<span class="fc-hero__accent" aria-hidden="true"></span>
							<span><?php echo nl2br( esc_html( $slide['title'] ) ); ?></span>
						</h2>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- Carousel Controls & Progress Dots -->
	<div class="fc-hero-controls">
		<div class="fc-container fc-hero-controls__inner">
			<div class="fc-hero-dots" role="tablist" aria-label="<?php esc_attr_e( 'Pilih slide hero', 'fresh-consultant' ); ?>">
				<?php foreach ( $hero_slides as $idx => $slide ) : ?>
					<button
						type="button"
						class="fc-hero-dot <?php echo 0 === $idx ? 'is-active' : ''; ?>"
						role="tab"
						aria-selected="<?php echo 0 === $idx ? 'true' : 'false'; ?>"
						aria-label="<?php echo esc_attr( sprintf( 'Slide %d: %s', $idx + 1, $slide['eyebrow'] ) ); ?>"
						data-slide-to="<?php echo esc_attr( $idx ); ?>"
					>
						<span class="fc-hero-dot__fill"></span>
					</button>
				<?php endforeach; ?>
				<span class="fc-hero-counter" id="fc-hero-counter" aria-live="off">01 / <?php echo esc_html( sprintf( '%02d', count( $hero_slides ) ) ); ?></span>
			</div>

			<div class="fc-hero-arrows">
				<button type="button" class="fc-hero-arrow" data-hero-prev aria-label="<?php esc_attr_e( 'Slide sebelumnya', 'fresh-consultant' ); ?>">
					<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="button" class="fc-hero-arrow" data-hero-next aria-label="<?php esc_attr_e( 'Slide berikutnya', 'fresh-consultant' ); ?>">
					<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>
	</div>
</section>

<!-- Search & Filter Controls -->
<section class="fc-filter-bar" aria-label="<?php esc_attr_e( 'Pencarian dan Filter Pelatihan', 'fresh-consultant' ); ?>">
	<div class="fc-container">
		<form id="fc-catalog-filter-form" class="fc-filter-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="fc-search-row">
				<div class="fc-search-input-wrap fc-search-row__input">
					<?php echo fc_icon( 'search', 'fc-search-input-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<input
						type="search"
						id="fc-filter-search"
						name="q"
						class="fc-input"
						value="<?php echo esc_attr( $current_search ); ?>"
						placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
						autocomplete="off"
					>
				</div>
				<button type="submit" class="fc-btn fc-btn--primary fc-search-row__btn">
					<?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?>
				</button>
			</div>

			<div class="fc-filter-pills">
				<div class="fc-select-pill">
					<select name="kategori" id="fc-filter-kategori" aria-label="<?php esc_attr_e( 'Filter Kategori', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Kategori', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_kategori ) ) : ?>
							<?php foreach ( $terms_kategori as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $current_kategori, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<div class="fc-select-pill">
					<select name="metode" id="fc-filter-metode" aria-label="<?php esc_attr_e( 'Filter Metode', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Metode', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_metode ) ) : ?>
							<?php foreach ( $terms_metode as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $current_metode, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<div class="fc-select-pill">
					<select name="sertifikasi" id="fc-filter-sertifikasi" aria-label="<?php esc_attr_e( 'Filter Sertifikasi', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_sert ) ) : ?>
							<?php foreach ( $terms_sert as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $current_sert, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<div class="fc-select-pill">
					<select name="lokasi" id="fc-filter-lokasi" aria-label="<?php esc_attr_e( 'Filter Lokasi', 'fresh-consultant' ); ?>">
						<option value=""><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></option>
						<?php if ( ! is_wp_error( $terms_lokasi ) ) : ?>
							<?php foreach ( $terms_lokasi as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $current_lokasi, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<div class="fc-select-pill">
					<select name="sort" id="fc-filter-sort" aria-label="<?php esc_attr_e( 'Urutkan Pelatihan', 'fresh-consultant' ); ?>">
						<option value="default" <?php selected( $current_sort, 'default' ); ?>><?php esc_html_e( 'Urutkan', 'fresh-consultant' ); ?></option>
						<option value="date_asc" <?php selected( $current_sort, 'date_asc' ); ?>><?php esc_html_e( 'Jadwal Terdekat', 'fresh-consultant' ); ?></option>
						<option value="date_desc" <?php selected( $current_sort, 'date_desc' ); ?>><?php esc_html_e( 'Jadwal Terbaru', 'fresh-consultant' ); ?></option>
						<option value="title_asc" <?php selected( $current_sort, 'title_asc' ); ?>><?php esc_html_e( 'Nama (A – Z)', 'fresh-consultant' ); ?></option>
						<option value="title_desc" <?php selected( $current_sort, 'title_desc' ); ?>><?php esc_html_e( 'Nama (Z – A)', 'fresh-consultant' ); ?></option>
					</select>
					<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<button type="button" id="fc-filter-reset" class="fc-filter-reset" hidden>
					<?php esc_html_e( 'Reset Filter', 'fresh-consultant' ); ?>
				</button>
			</div>

			<!-- Active Filter Chips (rendered dynamically when filters are applied) -->
			<div id="fc-active-chips" class="fc-active-chips" aria-live="polite" hidden></div>
		</form>
	</div>
</section>

<!-- Section 1: Sertifikasi (White Background) -->
<section id="section-sertifikasi" class="fc-catalog-section fc-catalog-section--light" <?php echo $show_cert ? '' : 'hidden'; ?>>
	<div class="fc-container">
		<div class="fc-section-head">
			<h2 class="fc-section-title"><?php esc_html_e( 'Sertifikasi', 'fresh-consultant' ); ?></h2>
			<div class="fc-section-controls">
				<span class="fc-section-count" id="fc-count-sertifikasi" aria-live="polite">
					<?php echo esc_html( fc_format_range_label( $cert_page, $current_per_page, (int) $q_cert->found_posts ) ); ?>
				</span>
				<label class="fc-per-page-wrap">
					<span class="fc-per-page-wrap__label"><?php esc_html_e( 'Tampilkan', 'fresh-consultant' ); ?></span>
					<span class="fc-select-pill fc-select-pill--sm">
						<select class="fc-per-page-select" data-per-page-select aria-label="<?php esc_attr_e( 'Jumlah pelatihan per halaman', 'fresh-consultant' ); ?>">
							<?php foreach ( $per_page_options as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $current_per_page, $opt ); ?>>
									<?php echo esc_html( $opt . ' / halaman' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</label>
			</div>
		</div>

		<div id="fc-grid-sertifikasi" class="fc-training-grid" data-section="sertifikasi">
			<?php
			if ( $q_cert->have_posts() ) :
				while ( $q_cert->have_posts() ) :
					$q_cert->the_post();
					get_template_part( 'template-parts/training-card' );
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div class="fc-empty-state fc-empty-state--grid">
					<h3><?php esc_html_e( 'Belum ada program sertifikasi yang sesuai', 'fresh-consultant' ); ?></h3>
					<p><?php esc_html_e( 'Coba ubah filter atau kata kunci pencarian Anda.', 'fresh-consultant' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<div id="fc-pagination-sertifikasi" class="fc-pagination-wrap">
			<?php
			get_template_part(
				'template-parts/pagination',
				null,
				array(
					'current_page' => $cert_page,
					'total_pages'  => $q_cert->max_num_pages,
					'section'      => 'sertifikasi',
					'per_page'     => $current_per_page,
					'found_posts'  => (int) $q_cert->found_posts,
				)
			);
			?>
		</div>
	</div>
</section>

<!-- Section 2: Non Sertifikasi (Soft Blue Background with Decorative Curves) -->
<section id="section-non-sertifikasi" class="fc-catalog-section fc-catalog-section--tinted" <?php echo $show_noncert ? '' : 'hidden'; ?>>
	<div class="fc-catalog-ornament" aria-hidden="true"></div>
	<div class="fc-container">
		<div class="fc-section-head">
			<h2 class="fc-section-title"><?php esc_html_e( 'Non Sertifikasi', 'fresh-consultant' ); ?></h2>
			<div class="fc-section-controls">
				<span class="fc-section-count" id="fc-count-non-sertifikasi" aria-live="polite">
					<?php echo esc_html( fc_format_range_label( $noncert_page, $current_per_page, (int) $q_noncert->found_posts ) ); ?>
				</span>
				<label class="fc-per-page-wrap">
					<span class="fc-per-page-wrap__label"><?php esc_html_e( 'Tampilkan', 'fresh-consultant' ); ?></span>
					<span class="fc-select-pill fc-select-pill--sm">
						<select class="fc-per-page-select" data-per-page-select aria-label="<?php esc_attr_e( 'Jumlah pelatihan per halaman', 'fresh-consultant' ); ?>">
							<?php foreach ( $per_page_options as $opt ) : ?>
								<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $current_per_page, $opt ); ?>>
									<?php echo esc_html( $opt . ' / halaman' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-pill__caret' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</label>
			</div>
		</div>

		<div id="fc-grid-non-sertifikasi" class="fc-training-grid" data-section="non-sertifikasi">
			<?php
			if ( $q_noncert->have_posts() ) :
				while ( $q_noncert->have_posts() ) :
					$q_noncert->the_post();
					get_template_part( 'template-parts/training-card' );
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<div class="fc-empty-state fc-empty-state--grid">
					<h3><?php esc_html_e( 'Belum ada program non sertifikasi yang sesuai', 'fresh-consultant' ); ?></h3>
					<p><?php esc_html_e( 'Coba ubah filter atau kata kunci pencarian Anda.', 'fresh-consultant' ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<div id="fc-pagination-non-sertifikasi" class="fc-pagination-wrap">
			<?php
			get_template_part(
				'template-parts/pagination',
				null,
				array(
					'current_page' => $noncert_page,
					'total_pages'  => $q_noncert->max_num_pages,
					'section'      => 'non-sertifikasi',
					'per_page'     => $current_per_page,
					'found_posts'  => (int) $q_noncert->found_posts,
				)
			);
			?>
		</div>
	</div>
</section>

<?php
get_footer();

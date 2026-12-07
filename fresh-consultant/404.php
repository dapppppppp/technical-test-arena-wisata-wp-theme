<?php
/**
 * 404 Not Found Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="fc-page-section">
	<div class="fc-container">
		<div class="fc-page-card" style="text-align: center; max-width: 600px;">
			<div style="font-size: 4rem; font-weight: 800; color: var(--fc-primary); line-height: 1; margin-bottom: 12px;">404</div>
			<h1 style="margin-bottom: 12px;"><?php esc_html_e( 'Halaman Tidak Ditemukan', 'fresh-consultant' ); ?></h1>
			<p style="color: var(--fc-text-muted); margin-bottom: 28px;">
				<?php esc_html_e( 'Maaf, halaman yang Anda cari mungkin telah dipindahkan atau sudah tidak tersedia.', 'fresh-consultant' ); ?>
			</p>
			<div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn--primary">
					<?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?>
				</a>
				<a href="<?php echo esc_url( fc_get_registration_page_url() ); ?>" class="fc-btn fc-btn--outline">
					<?php esc_html_e( 'Daftar Pelatihan', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * Search Results Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$search_query = get_search_query();
?>

<section class="fc-page-section">
	<div class="fc-container">
		<div class="fc-search-header" style="margin-bottom: 28px;">
			<h1 style="font-size: 1.75rem; margin-bottom: 8px;">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Hasil Pencarian: "%s"', 'fresh-consultant' ),
					esc_html( $search_query )
				);
				?>
			</h1>
			<p style="color: var(--fc-text-muted); margin: 0;">
				<?php
				global $wp_query;
				printf(
					/* translators: %d: number of results */
					esc_html__( 'Ditemukan %d program pelatihan yang sesuai.', 'fresh-consultant' ),
					(int) $wp_query->found_posts
				);
				?>
			</p>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="fc-training-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/training-card' );
				endwhile;
				?>
			</div>
		<?php else : ?>
			<div class="fc-empty-state">
				<h3><?php esc_html_e( 'Pelatihan tidak ditemukan', 'fresh-consultant' ); ?></h3>
				<p><?php esc_html_e( 'Coba kata kunci lain atau jelajahi seluruh katalog program pelatihan kami.', 'fresh-consultant' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn--primary" style="margin-top: 12px;">
					<?php esc_html_e( 'Kembali ke Katalog Pelatihan', 'fresh-consultant' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

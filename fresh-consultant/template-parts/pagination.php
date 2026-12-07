<?php
/**
 * Reusable Circular Pagination Component
 * Matches Design1.1 pagination (< 1 2 3 4 5 >).
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_page = isset( $args['current_page'] ) ? max( 1, (int) $args['current_page'] ) : 1;
$total_pages  = isset( $args['total_pages'] ) ? max( 1, (int) $args['total_pages'] ) : 1;
$section      = isset( $args['section'] ) ? sanitize_key( $args['section'] ) : 'sertifikasi';

if ( $total_pages <= 1 ) {
	return;
}

$prev_page = max( 1, $current_page - 1 );
$next_page = min( $total_pages, $current_page + 1 );
?>
<nav class="fc-pagination" aria-label="<?php echo esc_attr( 'Navigasi Halaman ' . ucfirst( $section ) ); ?>" data-section="<?php echo esc_attr( $section ); ?>">
	<button
		type="button"
		class="fc-page-btn fc-page-btn--arrow"
		data-page="<?php echo esc_attr( $prev_page ); ?>"
		<?php disabled( $current_page <= 1 ); ?>
		aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh-consultant' ); ?>"
	>
		<?php echo fc_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>

	<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
		<button
			type="button"
			class="fc-page-btn <?php echo $i === $current_page ? 'is-active' : ''; ?>"
			data-page="<?php echo esc_attr( $i ); ?>"
			<?php echo $i === $current_page ? 'aria-current="page"' : ''; ?>
		>
			<?php echo esc_html( $i ); ?>
		</button>
	<?php endfor; ?>

	<button
		type="button"
		class="fc-page-btn fc-page-btn--arrow"
		data-page="<?php echo esc_attr( $next_page ); ?>"
		<?php disabled( $current_page >= $total_pages ); ?>
		aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh-consultant' ); ?>"
	>
		<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</button>
</nav>

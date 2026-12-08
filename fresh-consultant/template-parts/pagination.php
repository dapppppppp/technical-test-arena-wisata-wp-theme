<?php
/**
 * Reusable Circular Pagination Component
 * Matches Design1.1 pagination (< 1 2 3 4 5 >) with smart ellipsis & item range summary.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_page = isset( $args['current_page'] ) ? max( 1, (int) $args['current_page'] ) : 1;
$total_pages  = isset( $args['total_pages'] ) ? max( 1, (int) $args['total_pages'] ) : 1;
$section      = isset( $args['section'] ) ? sanitize_key( $args['section'] ) : 'sertifikasi';
$per_page     = isset( $args['per_page'] ) ? max( 1, (int) $args['per_page'] ) : 12;
$found_posts  = isset( $args['found_posts'] ) ? max( 0, (int) $args['found_posts'] ) : 0;

if ( $found_posts <= 0 ) {
	return;
}

$start = ( ( $current_page - 1 ) * $per_page ) + 1;
$end   = min( $found_posts, $start + $per_page - 1 );
if ( $start > $found_posts ) {
	$start = 1;
	$end   = min( $found_posts, $per_page );
}

$prev_page = max( 1, $current_page - 1 );
$next_page = min( $total_pages, $current_page + 1 );

// Build smart page list (show all if <= 7, else window around current page)
$pages = array();
if ( $total_pages <= 7 ) {
	for ( $i = 1; $i <= $total_pages; $i++ ) {
		$pages[] = $i;
	}
} else {
	$pages[] = 1;
	$left    = max( 2, $current_page - 1 );
	$right   = min( $total_pages - 1, $current_page + 1 );
	if ( $left > 2 ) {
		$pages[] = '...';
	}
	for ( $i = $left; $i <= $right; $i++ ) {
		$pages[] = $i;
	}
	if ( $right < $total_pages - 1 ) {
		$pages[] = '...';
	}
	$pages[] = $total_pages;
}
?>
<div class="fc-pagination-block">
	<?php if ( $total_pages > 1 ) : ?>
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

			<?php foreach ( $pages as $p ) : ?>
				<?php if ( '...' === $p ) : ?>
					<span class="fc-page-ellipsis" aria-hidden="true">&hellip;</span>
				<?php else : ?>
					<button
						type="button"
						class="fc-page-btn <?php echo $p === $current_page ? 'is-active' : ''; ?>"
						data-page="<?php echo esc_attr( $p ); ?>"
						<?php echo $p === $current_page ? 'aria-current="page"' : ''; ?>
					>
						<?php echo esc_html( $p ); ?>
					</button>
				<?php endif; ?>
			<?php endforeach; ?>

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
	<?php endif; ?>

	<p class="fc-pagination-meta">
		<?php
		printf(
			/* translators: 1: range start, 2: range end, 3: total items, 4: current page, 5: total pages */
			esc_html__( 'Menampilkan %1$d–%2$d dari %3$d program · Halaman %4$d dari %5$d', 'fresh-consultant' ),
			(int) $start,
			(int) $end,
			(int) $found_posts,
			(int) $current_page,
			(int) $total_pages
		);
		?>
	</p>
</div>

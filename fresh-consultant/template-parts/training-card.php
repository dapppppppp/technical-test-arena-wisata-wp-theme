<?php
/**
 * Reusable Training Card Component
 * Matches the horizontal rounded card layout from Design1.1 and Design1.2.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id        = get_the_ID();
$thumb_url      = fc_get_training_image_url( $post_id, 'fc-card-thumb' );
$method_badge   = get_post_meta( $post_id, '_fc_method_badge', true ) ?: fc_get_term_name( $post_id, 'metode_pelatihan', 'Online' );
$category_name  = fc_get_term_name( $post_id, 'kategori_pelatihan', 'K3 & Safety' );
$location_name  = fc_get_term_name( $post_id, 'lokasi_pelatihan', 'Yogyakarta' );
$schedule_label = get_post_meta( $post_id, '_fc_schedule_label', true ) ?: '12 September 2026';
?>
<article class="fc-card fc-reveal">
	<a href="<?php the_permalink(); ?>" class="fc-card__link" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<div class="fc-card__thumb">
			<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="110" height="110" loading="lazy">
			<span class="fc-card__badge"><?php echo esc_html( $method_badge ); ?></span>
		</div>

		<div class="fc-card__body">
			<h3 class="fc-card__title"><?php the_title(); ?></h3>
			<div class="fc-card__meta-row">
				<span><?php echo esc_html( $category_name ); ?></span>
				<span class="fc-card__sep" aria-hidden="true">|</span>
				<span><?php echo esc_html( $location_name ); ?></span>
			</div>
			<div class="fc-card__date">
				<?php echo fc_icon( 'calendar', 'fc-card__date-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php echo esc_html( $schedule_label ); ?></span>
			</div>
		</div>
	</a>
</article>

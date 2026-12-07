<?php
/**
 * Standard Static Page Template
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
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'fc-page-card fc-reveal' ); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="fc-page-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * Theme Header Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_transparent = fc_is_transparent_header();
$header_class   = $is_transparent ? 'fc-header fc-header--transparent' : 'fc-header fc-header--solid';
$cta_text       = fc_get_option( 'header_cta_text', 'Hubungi Kami' );
$cta_url        = fc_get_option( 'header_cta_url' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="fc-skip-link" href="#main-content"><?php esc_html_e( 'Lewati ke konten utama', 'fresh-consultant' ); ?></a>

<header id="fc-site-header" class="<?php echo esc_attr( $header_class ); ?>" data-transparent="<?php echo $is_transparent ? 'true' : 'false'; ?>">
	<div class="fc-container fc-header__inner">
		<div class="fc-header__left">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					$logo_id  = get_theme_mod( 'custom_logo' );
					$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
					?>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="fc-brand__img fc-brand__img--custom">
				<?php else : ?>
					<img src="<?php echo fc_image_uri( 'logo-white.png' ); ?>" alt="Fresh Consultant" class="fc-brand__img fc-brand__img--white" width="112" height="58">
					<img src="<?php echo fc_image_uri( 'logo-blue.png' ); ?>" alt="Fresh Consultant" class="fc-brand__img fc-brand__img--blue" width="112" height="58">
				<?php endif; ?>
			</a>

			<nav class="fc-nav" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'fresh-consultant' ); ?>">
				<?php fc_render_primary_nav(); ?>
			</nav>
		</div>

		<div class="fc-header__actions">
			<button type="button" class="fc-icon-btn fc-search-trigger" aria-label="<?php esc_attr_e( 'Buka Pencarian', 'fresh-consultant' ); ?>" aria-controls="fc-search-modal" aria-expanded="false">
				<?php echo fc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<a href="<?php echo esc_url( $cta_url ); ?>" class="fc-btn fc-btn--primary fc-header__cta">
				<?php echo esc_html( $cta_text ); ?>
			</a>

			<button type="button" class="fc-icon-btn fc-mobile-toggle" aria-label="<?php esc_attr_e( 'Buka Menu', 'fresh-consultant' ); ?>" aria-controls="fc-mobile-drawer" aria-expanded="false">
				<?php echo fc_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Slide-Out Drawer -->
<div id="fc-mobile-drawer" class="fc-drawer" aria-hidden="true">
	<div class="fc-drawer__backdrop" data-close-drawer></div>
	<div class="fc-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu Navigasi', 'fresh-consultant' ); ?>">
		<div class="fc-drawer__head">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-brand">
				<img src="<?php echo fc_image_uri( 'logo-blue.png' ); ?>" alt="Fresh Consultant" width="104" height="54">
			</a>
			<button type="button" class="fc-icon-btn fc-drawer__close" data-close-drawer aria-label="<?php esc_attr_e( 'Tutup Menu', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<nav class="fc-drawer__nav" aria-label="<?php esc_attr_e( 'Menu Mobile', 'fresh-consultant' ); ?>">
			<?php fc_render_primary_nav(); ?>
		</nav>
		<div class="fc-drawer__footer">
			<a href="<?php echo esc_url( $cta_url ); ?>" class="fc-btn fc-btn--primary fc-btn--full">
				<?php echo esc_html( $cta_text ); ?>
			</a>
		</div>
	</div>
</div>

<!-- Global Search Modal -->
<div id="fc-search-modal" class="fc-modal" aria-hidden="true">
	<div class="fc-modal__backdrop" data-close-modal></div>
	<div class="fc-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="fc-search-modal-title">
		<div class="fc-modal__head">
			<h2 id="fc-search-modal-title" class="fc-modal__title"><?php esc_html_e( 'Cari Program Pelatihan', 'fresh-consultant' ); ?></h2>
			<button type="button" class="fc-icon-btn fc-modal__close" data-close-modal aria-label="<?php esc_attr_e( 'Tutup Pencarian', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<form role="search" method="get" class="fc-modal-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="fc-search-input-wrap">
				<?php echo fc_icon( 'search', 'fc-search-input-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<input type="search" name="s" class="fc-input fc-input--pill" placeholder="<?php esc_attr_e( 'Ketik nama pelatihan, kompetensi, atau kategori...', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" required>
				<input type="hidden" name="post_type" value="pelatihan">
			</div>
			<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
		</form>
		<div class="fc-modal__hints">
			<span><?php esc_html_e( 'Populer:', 'fresh-consultant' ); ?></span>
			<a href="<?php echo esc_url( home_url( '/?s=Ahli+K3+Umum&post_type=pelatihan' ) ); ?>" class="fc-chip">Ahli K3 Umum</a>
			<a href="<?php echo esc_url( home_url( '/?s=TKBT&post_type=pelatihan' ) ); ?>" class="fc-chip">TKBT Tingkat 2</a>
			<a href="<?php echo esc_url( home_url( '/?s=ISO&post_type=pelatihan' ) ); ?>" class="fc-chip">ISO 45001</a>
		</div>
	</div>
</div>

<main id="main-content" class="fc-main">

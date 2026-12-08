<?php
/**
 * Theme Footer Template
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company_name    = fc_get_option( 'company_name' );
$company_address = fc_get_option( 'company_address' );
$contact_phone   = fc_get_option( 'contact_phone' );
$contact_email   = fc_get_option( 'contact_email' );
$copyright_text  = fc_get_option( 'copyright_text' );
$phone_href      = preg_replace( '/[^0-9+]/', '', $contact_phone );

$socials = array(
	'linkedin'  => array( 'label' => 'LinkedIn', 'url' => fc_get_option( 'social_linkedin' ) ),
	'instagram' => array( 'label' => 'Instagram', 'url' => fc_get_option( 'social_instagram' ) ),
	'facebook'  => array( 'label' => 'Facebook', 'url' => fc_get_option( 'social_facebook' ) ),
	'youtube'   => array( 'label' => 'YouTube', 'url' => fc_get_option( 'social_youtube' ) ),
	'tiktok'    => array( 'label' => 'TikTok', 'url' => fc_get_option( 'social_tiktok' ) ),
);
?>
</main><!-- #main-content -->

<footer id="fc-footer" class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__top">
			<!-- Column 1: Company Info & Certifications -->
			<div class="fc-footer__brand-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-footer__logo" aria-label="Fresh Consultant">
					<img src="<?php echo fc_image_uri( 'logo-white.png' ); ?>" alt="Fresh Consultant" width="120" height="62" loading="lazy">
				</a>

				<h2 class="fc-footer__company"><?php echo esc_html( $company_name ); ?></h2>
				<p class="fc-footer__address"><?php echo esc_html( $company_address ); ?></p>

				<hr class="fc-footer__divider">

				<div class="fc-footer__certs">
					<div class="fc-cert-group">
						<span class="fc-cert-group__label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
						<div class="fc-cert-pill">
							<img src="<?php echo fc_image_uri( 'badge-alpk3.png' ); ?>" alt="ALPK3 Indonesia" height="32" loading="lazy">
						</div>
					</div>
					<div class="fc-cert-group">
						<span class="fc-cert-group__label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
						<div class="fc-cert-circles">
							<div class="fc-cert-circle" title="ISO 9001:2015">
								<img src="<?php echo fc_image_uri( 'badge-iso-9001.png' ); ?>" alt="ISO 9001:2015" width="32" height="32" loading="lazy">
							</div>
							<div class="fc-cert-circle" title="ISO 45001:2018">
								<img src="<?php echo fc_image_uri( 'badge-iso-45001.png' ); ?>" alt="ISO 45001:2018" width="32" height="32" loading="lazy">
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Column 2: Navigation -->
			<div class="fc-footer__nav-col">
				<h3 class="fc-footer__heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h3>
				<?php fc_render_footer_nav(); ?>
			</div>

			<!-- Column 3: Contact Help -->
			<div class="fc-footer__contact-col">
				<h3 class="fc-footer__heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h3>
				<div class="fc-footer__contacts">
					<a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="fc-contact-item">
						<span class="fc-contact-item__icon">
							<?php echo fc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="fc-contact-item__text">
							<span class="fc-contact-item__label"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></span>
							<span class="fc-contact-item__value"><?php echo esc_html( $contact_phone ); ?></span>
						</span>
					</a>

					<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="fc-contact-item">
						<span class="fc-contact-item__icon">
							<?php echo fc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="fc-contact-item__text">
							<span class="fc-contact-item__label"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></span>
							<span class="fc-contact-item__value"><?php echo esc_html( $contact_email ); ?></span>
						</span>
					</a>
				</div>
			</div>
		</div>

		<div class="fc-footer__bottom">
			<p class="fc-footer__copyright"><?php echo esc_html( $copyright_text ); ?></p>
			<div class="fc-social-list" aria-label="<?php esc_attr_e( 'Media Sosial', 'fresh-consultant' ); ?>">
				<?php foreach ( $socials as $key => $social ) : ?>
					<?php if ( ! empty( $social['url'] ) ) : ?>
						<a href="<?php echo esc_url( $social['url'] ); ?>" class="fc-social-btn" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $social['label'] ); ?>">
							<?php echo fc_icon( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</footer>

<!-- Floating Back to Top Button -->
<button type="button" id="fc-back-to-top" class="fc-back-to-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'fresh-consultant' ); ?>">
	<?php echo fc_icon( 'chevron-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>

<!-- Floating Back to Top Button -->
<button type="button" id="fc-back-to-top" class="fc-back-to-top" aria-label="<?php esc_attr_e( 'Kembali ke atas', 'fresh-consultant' ); ?>">
	<?php echo fc_icon( 'chevron-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>

<!-- Live Toast Notification Region -->
<div id="fc-toast-container" class="fc-toast-container" aria-live="polite" aria-atomic="true"></div>

<?php wp_footer(); ?>
</body>
</html>

<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_uri = get_stylesheet_directory_uri();
?>
<?php if ( ! ( ( function_exists( 'visa_saudi_is_application_page' ) && visa_saudi_is_application_page() ) || ( function_exists( 'visa_saudi_is_success_page' ) && visa_saudi_is_success_page() ) || ( function_exists( 'visa_saudi_is_track_application_page' ) && visa_saudi_is_track_application_page() ) ) ) : ?>
	<footer class="site-footer">
		<div class="footer-glow"></div>
		<div class="container footer-grid">
			<div class="footer-brand-col">
				<div class="footer-brand-head">
					<img src="<?php echo esc_url( $theme_uri . '/img/logo-white.png' ); ?>" alt="Saudi Arabia eVisa logo" class="footer-main-logo" />
				</div>
				<p class="footer-desc">Your trusted partner for seamless Saudi Arabia visa applications. Making your travel dreams a reality.</p>
				<!-- <img src="<?php //echo esc_url( $theme_uri . '/src/assets/543027cbda9bc527d17f1a5e7487bb1869785495.png' ); ?>" alt="Saudi Welcome to Arabia" class="footer-logo" /> -->
			</div>

			<div class="footer-col">
				<h4>About</h4>
				<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="footer-link">About us</a>
				<a href="<?php echo esc_url( home_url( '/#visa-form' ) ); ?>" class="footer-link">Services</a>
				<a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>" class="footer-link">Faqs</a>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="footer-link">Contact us</a>
				
			</div>

			<div class="footer-col">
				<h4>Contact</h4>
				<ul class="footer-contact-list">
					<li>
						<span class="contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="3.5" y="6" width="17" height="12" rx="2"></rect>
								<path d="M4.5 8l7.5 5.5L19.5 8"></path>
							</svg>
						</span>
						<a href="mailto:info@sae.com" class="footer-link">info@evisasaudia.com</a>
					</li>
					<li>
						<span class="contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2 4.2 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1.8.4 1.5.7 2.2a2 2 0 0 1-.4 2.1L8 9.4a16 16 0 0 0 6.6 6.6l1.4-1.4a2 2 0 0 1 2.1-.4c.7.3 1.4.6 2.2.7A2 2 0 0 1 22 16.9z"></path>
							</svg>
						</span>
						<a href="tel:+971501046677" class="footer-link">+971 50 104 6677</a>
					</li>
					<li>
						<span class="contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="currentColor" stroke="none">
								<path d="M20.52 3.48A11.86 11.86 0 0 0 12.03 0C5.43 0 .06 5.37.06 11.97c0 2.11.55 4.17 1.59 5.98L0 24l6.22-1.63a11.9 11.9 0 0 0 5.8 1.49h.01c6.6 0 11.97-5.37 11.97-11.97 0-3.2-1.24-6.2-3.48-8.41zM12.03 21.8h-.01a9.8 9.8 0 0 1-4.99-1.37l-.36-.21-3.69.97.98-3.6-.23-.37a9.84 9.84 0 0 1-1.51-5.25c0-5.43 4.4-9.84 9.82-9.84 2.63 0 5.09 1.03 6.95 2.89a9.8 9.8 0 0 1 2.87 6.95c0 5.42-4.41 9.83-9.83 9.83zm5.39-7.35c-.3-.15-1.78-.88-2.06-.98-.27-.1-.47-.15-.67.15-.2.3-.77.98-.94 1.18-.17.2-.35.22-.65.07-.3-.15-1.28-.47-2.43-1.5-.9-.8-1.5-1.8-1.67-2.1-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.03 1-1.03 2.44 0 1.43 1.05 2.82 1.19 3.01.15.2 2.05 3.13 4.97 4.39.7.3 1.24.48 1.66.61.7.22 1.34.19 1.84.12.56-.08 1.78-.73 2.03-1.43.25-.7.25-1.3.17-1.43-.07-.12-.27-.2-.57-.35z" />
							</svg>
						</span>
						<a href="https://api.whatsapp.com/send/?phone=971501046677&amp;text=Hi%2C+I+would+like+to+get+information+about+Saudi+Visa&amp;type=phone_number&amp;app_absent=0" class="footer-link" target="_blank" rel="noopener noreferrer">+971 50 104 6677</a>
					</li>
					<li>
						<span class="contact-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
								<path d="M12 21s6.5-5.1 6.5-11a6.5 6.5 0 1 0-13 0c0 5.9 6.5 11 6.5 11z"></path>
								<circle cx="12" cy="10" r="2.2"></circle>
							</svg>
						</span>
						<span class="footer-link">Riyadh, Saudi Arabia</span>
					</li>
				</ul>
			</div>

			<div class="footer-col">
				<h4>Quick Links</h4>
				<a href="https://edubaivisa.ae/" class="footer-link">Dubai Visa</a>
				<a href="https://onlytourism.com/uk-visa/" class="footer-link">UK Visa</a>
				<a href="https://onlytourism.com/only-tourism-holidays/" class="footer-link">Holiday Packages</a>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>" class="footer-link">Feedback</a>
			</div>
		</div>

		<div class="container">
			<nav class="footer-legal-menu" aria-label="Footer legal links">
				<a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>" class="footer-legal-link">Cookie Policy</a>
				<a href="<?php echo esc_url( home_url( '/digital-services-act/' ) ); ?>" class="footer-legal-link">Digital Services Act</a>
				<a href="<?php echo esc_url( home_url( '/legal-agreements/' ) ); ?>" class="footer-legal-link">Legal Agreements</a>
				<a href="<?php echo esc_url( home_url( '/legal-disclaimer/' ) ); ?>" class="footer-legal-link">Legal Disclaimer</a>
				<a href="<?php echo esc_url( home_url( '/payment-guidelines/' ) ); ?>" class="footer-legal-link">Payment Guidelines</a>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" class="footer-legal-link">Privacy Policy</a>
				<a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>" class="footer-legal-link">Terms and Conditions</a>
			</nav>
		</div>

		<div class="container footer-bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Saudi Arabia eVisa Portal. All rights reserved.</p>
			<div class="social-list">
				<a href="#" aria-label="Facebook">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M15 8h-2a2 2 0 0 0-2 2v2H9v3h2v5h3v-5h2.2l.8-3H14v-1.6c0-.6.2-.9.8-.9H17V7.2A24 24 0 0 0 15 7z"></path>
					</svg>
				</a>
				<a href="#" aria-label="Twitter">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M23 4.8a8.7 8.7 0 0 1-2.5.7 4.3 4.3 0 0 0 1.9-2.4 8.6 8.6 0 0 1-2.8 1.1 4.3 4.3 0 0 0-7.4 3c0 .3 0 .7.1 1A12.2 12.2 0 0 1 3 3.7a4.3 4.3 0 0 0 1.3 5.7 4.2 4.2 0 0 1-2-.6v.1a4.3 4.3 0 0 0 3.5 4.2 4.3 4.3 0 0 1-2 .1 4.3 4.3 0 0 0 4 3A8.7 8.7 0 0 1 2 18a12.3 12.3 0 0 0 6.6 1.9c7.9 0 12.2-6.6 12.2-12.3v-.6A8.7 8.7 0 0 0 23 4.8z"></path>
					</svg>
				</a>
				<a href="#" aria-label="Instagram">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
						<rect x="3.5" y="3.5" width="17" height="17" rx="5"></rect>
						<circle cx="12" cy="12" r="4"></circle>
						<circle cx="17.5" cy="6.5" r="1"></circle>
					</svg>
				</a>
				<a href="#" aria-label="LinkedIn">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M7 10v10"></path>
						<path d="M12 20v-6a3 3 0 0 1 6 0v6"></path>
						<circle cx="7" cy="6.8" r="1.5"></circle>
						<path d="M12 10h6"></path>
					</svg>
				</a>
			</div>
		</div>
	</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>

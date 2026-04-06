<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_uri = get_stylesheet_directory_uri();
$countries = array();
$countries_file = trailingslashit( get_stylesheet_directory() ) . 'inc/all_country.php';

if ( file_exists( $countries_file ) ) {
	require $countries_file;
}

/* translators: %s: highlighted word "Tourist". */
$tourist_visa_heading = sprintf(
	__( 'Find out what type of %s you need to Saudi Arabia.', 'eligibility-check' ),
	'<span class="tourist-highlight">' . esc_html__( 'Tourist Visa', 'eligibility-check' ) . '</span>'
);

get_header();
?>

<main>
	<section id="home" class="hero">
		<div class="hero-overlay"></div>
		<img src="<?php echo esc_url( $theme_uri . '/src/assets/hero-bg.webp' ); ?>" alt="<?php echo esc_attr__( 'Saudi Arabia', 'eligibility-check' ); ?>" class="hero-bg" />
		<div class="container hero-content">
			<h1>
				<span class="hero-line"><?php esc_html_e( 'WELCOME TO THE', 'eligibility-check' ); ?></span>
				<span class="hero-line"><span class="hero-accent"><?php esc_html_e( 'SAUDI ARABIA', 'eligibility-check' ); ?></span> <?php esc_html_e( 'VISA', 'eligibility-check' ); ?></span>
				<span class="hero-line"><?php esc_html_e( 'PORTAL', 'eligibility-check' ); ?></span>
			</h1>
			<p><?php esc_html_e( 'Your gateway to extraordinary experiences', 'eligibility-check' ); ?></p>
			<a href="#visa-form" class="hero-btn"><?php esc_html_e( 'Apply for eVisa Now', 'eligibility-check' ); ?></a>
		</div>
		<div class="hero-scroll" aria-hidden="true">
			<span></span>
		</div>
	</section>

	<section id="visa-form" class="section visa-section">
		<div class="container">
			<div class="card visa-card-shell">
				<h2><?php echo wp_kses_post( $tourist_visa_heading ); ?></h2>
				<p class="section-sub"><?php esc_html_e( 'Select your details below to get started with your application.', 'eligibility-check' ); ?></p>

					<form id="quick-visa-form" class="quick-form" action="<?php echo esc_url( home_url( '/application/' ) ); ?>" method="get" autocomplete="off">
					<div class="field-row">
						<label><?php esc_html_e( 'Select your tourist visa type', 'eligibility-check' ); ?></label>
						<div class="nationality-wrap">
								<select id="visa-type" name="wpf14_185" class="nationality-select" required>
								<option value=""><?php esc_html_e( 'Choose your visa type', 'eligibility-check' ); ?></option>
								<option value="30 days single entry"><?php esc_html_e( '30 days single entry', 'eligibility-check' ); ?></option>
								<option value="1 year multiple entry"><?php esc_html_e( '1 year multiple entry', 'eligibility-check' ); ?></option>
							</select>
							<span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
						</div>
					</div>

					<div class="field-row">
						<label for="nationality"><?php esc_html_e( "What's your nationality?", 'eligibility-check' ); ?></label>
						<div class="nationality-wrap">
								<select id="nationality" name="wpf14_5" class="nationality-select" required>
								<option value=""><?php esc_html_e( 'Choose your nationality', 'eligibility-check' ); ?></option>
								<?php if ( is_array( $countries ) ) : ?>
									<?php foreach ( $countries as $country_code => $country_name ) : ?>
											<option value="<?php echo esc_attr( strtolower( (string) $country_name ) ); ?>" data-code="<?php echo esc_attr( $country_code ); ?>">
											<?php echo esc_html( $country_name ); ?>
										</option>
									<?php endforeach; ?>
								<?php endif; ?>
							</select>
							<span class="dashicons dashicons-arrow-down-alt2" aria-hidden="true"></span>
						</div>
					</div>

					<div id="alternate-visa-wrap" class="field-row alternate-visa-wrap hidden-field" aria-hidden="true">
						<label><?php esc_html_e( 'Do you have these visas?', 'eligibility-check' ); ?></label>
						<div class="alternate-visa-options" role="radiogroup" aria-label="<?php echo esc_attr__( 'Do you have these visas?', 'eligibility-check' ); ?>">
							<label class="alternate-visa-option">
								<input type="radio" name="alt_visa_status" value="uk_visa" />
								<span><?php esc_html_e( 'UK Visa', 'eligibility-check' ); ?></span>
							</label>
							<label class="alternate-visa-option">
								<input type="radio" name="alt_visa_status" value="us_visa" />
								<span><?php esc_html_e( 'US Visa', 'eligibility-check' ); ?></span>
							</label>
							<label class="alternate-visa-option">
								<input type="radio" name="alt_visa_status" value="schengen_visa" />
								<span><?php esc_html_e( 'Schengen Visa', 'eligibility-check' ); ?></span>
							</label>
							<label class="alternate-visa-option">
								<input type="radio" name="alt_visa_status" value="gcc_resident_visa" />
								<span><?php esc_html_e( 'GCC Residents Visa', 'eligibility-check' ); ?></span>
							</label>
							<label class="alternate-visa-option">
								<input type="radio" name="alt_visa_status" value="no_supported_visa" />
								<span><?php esc_html_e( "I don't have any above visa", 'eligibility-check' ); ?></span>
							</label>
						</div>
						<p id="alternate-visa-message" class="alternate-visa-message hidden-field" aria-live="polite">
							<?php esc_html_e( 'Please contact the nearest Saudi Arabia Embassy', 'eligibility-check' ); ?>
						</p>
					</div>

					<button id="continue-btn" type="submit" class="btn-primary full quick-continue" disabled>
						<span><?php esc_html_e( 'Continue Application', 'eligibility-check' ); ?></span>
						<span aria-hidden="true">&#8594;</span>
					</button>
				</form>
			</div>
		</div>
	</section>

	<section id="countries" class="section countries-section">
		<div class="container">
			<div class="title-block">
				<h2><?php esc_html_e( 'Countries Needs eVisa for Saudi', 'eligibility-check' ); ?></h2>
				<p><?php esc_html_e( 'Select a region to view eligible countries.', 'eligibility-check' ); ?></p>
			</div>

			<div class="countries-layout">
				<aside class="card regions-card" id="region-list">
					<h3><?php esc_html_e( 'Select Region', 'eligibility-check' ); ?></h3>
					<button class="region-btn is-active" data-region="Asia">
						<span class="region-name"><?php esc_html_e( 'Asia', 'eligibility-check' ); ?></span>
						<span class="region-check" aria-hidden="true">&#10003;</span>
					</button>
					<button class="region-btn" data-region="Africa">
						<span class="region-name"><?php esc_html_e( 'Africa', 'eligibility-check' ); ?></span>
						<span class="region-check" aria-hidden="true">&#10003;</span>
					</button>
					<button class="region-btn" data-region="Oceania">
						<span class="region-name"><?php esc_html_e( 'Oceania', 'eligibility-check' ); ?></span>
						<span class="region-check" aria-hidden="true">&#10003;</span>
					</button>
					<button class="region-btn" data-region="Europe">
						<span class="region-name"><?php esc_html_e( 'Europe', 'eligibility-check' ); ?></span>
						<span class="region-check" aria-hidden="true">&#10003;</span>
					</button>
					<button class="region-btn" data-region="North America">
						<span class="region-name"><?php esc_html_e( 'North America', 'eligibility-check' ); ?></span>
						<span class="region-check" aria-hidden="true">&#10003;</span>
					</button>
				</aside>

				<div id="country-grid" class="country-grid"></div>
			</div>
		</div>
	</section>

	<section id="how-to-apply" class="section how-section">
		<div class="container">
			<div class="title-block how-title">
				<h2><?php esc_html_e( 'How To Apply', 'eligibility-check' ); ?></h2>
				<p><?php esc_html_e( 'Three simple steps to get your Saudi Arabia eVisa', 'eligibility-check' ); ?></p>
			</div>

			<div class="steps-grid how-cards-shell">
				<span class="how-connector" aria-hidden="true"></span>
				<article class="card step-card">
					<span class="step-number step-number-lime step-tilt-left">01</span>
					<span class="step-icon step-icon-lime" aria-hidden="true">&#128196;</span>
					<h3><?php esc_html_e( 'Choose Your eVisa', 'eligibility-check' ); ?></h3>
					<p><?php esc_html_e( 'Select the type of visa that matches your travel purpose and duration', 'eligibility-check' ); ?></p>
				</article>
				<article class="card step-card">
					<span class="step-number step-number-deep step-tilt-mid">02</span>
					<span class="step-icon step-icon-deep" aria-hidden="true">&#8682;</span>
					<h3><?php esc_html_e( 'Upload Documents & Pay Online', 'eligibility-check' ); ?></h3>
					<p><?php esc_html_e( 'Submit required documents and make secure online payment', 'eligibility-check' ); ?></p>
				</article>
				<article class="card step-card">
					<span class="step-number step-number-lime step-tilt-right">03</span>
					<span class="step-icon step-icon-lime" aria-hidden="true">&#9993;</span>
					<h3><?php esc_html_e( 'Receive your visa on email', 'eligibility-check' ); ?></h3>
					<p><?php esc_html_e( 'Get your approved eVisa delivered directly to your inbox', 'eligibility-check' ); ?></p>
				</article>
			</div>

			<div class="center-row how-cta-row">
				<a href="#visa-form" class="btn-primary how-cta"><?php esc_html_e( 'Start Your Application', 'eligibility-check' ); ?></a>
			</div>
		</div>
	</section>

	<section class="section partners-section">
		<div class="container">
			<div class="title-block small">
				<h2><?php esc_html_e( 'Trusted Partners', 'eligibility-check' ); ?></h2>
				<p><?php esc_html_e( 'Working with leading organizations across Saudi Arabia.', 'eligibility-check' ); ?></p>
			</div>
			<div class="partners-grid">
				<div class="card partner-card"><img src="<?php echo esc_url( $theme_uri . '/src/assets/b2ae322b5a69820e09b8d2ecbab13b70180699e3.png' ); ?>" alt="<?php echo esc_attr__( 'Partner 1', 'eligibility-check' ); ?>" /></div>
				<div class="card partner-card"><img src="<?php echo esc_url( $theme_uri . '/src/assets/7e39ba6713ade9d6861fc07c6299fcd1dcdc5a06.png' ); ?>" alt="<?php echo esc_attr__( 'Al Rajhi Bank', 'eligibility-check' ); ?>" /></div>
				<div class="card partner-card"><img src="<?php echo esc_url( $theme_uri . '/src/assets/6fe8c607a1d5f07456d64b46576631b1b9e5d1f4.png' ); ?>" alt="<?php echo esc_attr__( 'STC', 'eligibility-check' ); ?>" /></div>
				<div class="card partner-card"><img src="<?php echo esc_url( $theme_uri . '/src/assets/b8a4776d44ba64ce10497236f52ba80710e975af.png' ); ?>" alt="<?php echo esc_attr__( 'Almarai', 'eligibility-check' ); ?>" /></div>
			</div>
		</div>
	</section>

	<section id="faq" class="section faq-section">
		<div class="container">
			<div class="title-block">
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'eligibility-check' ); ?></h2>
				<p><?php esc_html_e( 'Everything you need to know about the eVisa application process.', 'eligibility-check' ); ?></p>
			</div>

			<div class="faq-list" id="faq-list">
				<article class="faq-item is-open">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'How can I obtain a visit visa?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'A visa application can be submitted through the visa platform via the following link "Platform Link". After submitting your visa application, you may get one of the following results: visa approval with a notification sent to your email, or application rejection with notification and a refund for the fees paid.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'What is the expected time to receive the refund for the fees paid through the platform?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'In the event of rejection or cancellation, an automatic refund request will be submitted and processed within 45-60 business days.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'Can I apply for another tourist visa?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'The tourist visa is valid for one full year, so you can apply for another visa after the current visa expires.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'Can I perform Umrah during my stay?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'Yes, you can perform Umrah during your stay.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'What body must provide the attestation when the employer is an individual?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'Attestation is done through the Visa platform via https://visa.mofa.gov.sa by entering the platform and choosing the application authentication service.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'How can I inquire about the status of my visa application?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'You can follow up on your request through the main page of the platform through the “Track your application” option by entering the data required from you through the service and then choosing the “Inquiry” option and the status of your request will appear to you.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'What is the next step if the work visa is cancelled?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'After canceling a work visa through the granting body, the cancellation request is sent to the Ministry of Foreign Affairs through the National Information Center. The Ministry then verifies that the visa has not been used. If it is unused, cancellation is confirmed by the Ministry of Foreign Affairs.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'Is there a specific period for processing the visa application?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'Upon completion of submitting the application and paying the fees, processing may take a maximum of 3 working days, and in some exceptional cases it may take longer.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'Is it possible to refund the visa fees after issuance?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'After the visa is issued, its fees cannot be refunded and the visa cannot be cancelled.', 'eligibility-check' ); ?></p>
					</div>
				</article>
				<article class="faq-item">
					<button type="button" class="faq-btn">
						<span><?php esc_html_e( 'Is it possible to amend personal information after submitting the visa application?', 'eligibility-check' ); ?></span>
						<span class="faq-icon"></span>
					</button>
					<div class="faq-answer">
						<p><?php esc_html_e( 'The application can be amended unless the application is completed and the fees are paid.', 'eligibility-check' ); ?></p>
					</div>
				</article>
			</div>

			<div class="support-box card">
				<h3><?php esc_html_e( 'Still have questions?', 'eligibility-check' ); ?></h3>
				<p><?php esc_html_e( 'Our support team is here to help you 24/7.', 'eligibility-check' ); ?></p>
				<a href="#" class="btn-primary"><?php esc_html_e( 'Contact Support', 'eligibility-check' ); ?></a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>

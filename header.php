<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$theme_uri = get_stylesheet_directory_uri();
$services_link  = is_front_page() ? '#visa-form' : home_url( '/#visa-form' );
$countries_link = is_front_page() ? '#countries' : home_url( '/#countries' );
$faq_link       = is_front_page() ? '#faq' : home_url( '/#faq' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<!-- Google tag (gtag.js) -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=AW-18051864388"></script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());

		gtag('config', 'AW-18051864388');
	</script>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="description" content="Saudi Arabia eVisa Portal" />
	<title>Saudi Arabia eVisa Portal</title>
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;600;700;800&family=Duru+Sans&display=swap" rel="stylesheet" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'home-page' ); ?>>
<?php wp_body_open(); ?>
<?php if ( ! ( ( function_exists( 'visa_saudi_is_application_page' ) && visa_saudi_is_application_page() ) || ( function_exists( 'visa_saudi_is_success_page' ) && visa_saudi_is_success_page() ) || ( function_exists( 'visa_saudi_is_track_application_page' ) && visa_saudi_is_track_application_page() ) ) ) : ?>
	<header id="site-header" class="site-header">
		<div class="container header-row">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Saudi Arabia eVisa">
				<img src="<?php echo esc_url( $theme_uri . '/img/logo-white.png' ); ?>" alt="Saudi Arabia eVisa logo" class="brand-logo brand-logo-white" />
				<img src="<?php echo esc_url( $theme_uri . '/img/logo-black.png' ); ?>" alt="Saudi Arabia eVisa logo" class="brand-logo brand-logo-black" />
			</a>
			<button id="nav-toggle" class="nav-toggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-nav-panel">
				<span></span>
				<span></span>
				<span></span>
			</button>
			<nav class="site-nav" aria-label="Main">
				<a href="#home" class="nav-link is-active" data-nav-link>HOME</a>
				<a href="<?php echo esc_url( $services_link ); ?>" class="nav-link" data-nav-link>SERVICES</a>
				<a href="<?php echo esc_url( $countries_link ); ?>" class="nav-link" data-nav-link>COUNTRIES</a>
				<a href="<?php echo esc_url( $faq_link ); ?>" class="nav-link" data-nav-link>FAQ</a>
				<a href="<?php echo esc_url( home_url( '/track-application/' ) ); ?>" class="nav-link">TRACK APPLICATION</a>
				<a href="#visa-form" class="cta-link">Apply Now</a>
			</nav>
		</div>
		<div id="mobile-nav-backdrop" class="mobile-nav-backdrop"></div>
		<nav id="mobile-nav-panel" class="mobile-nav-panel" aria-label="Mobile main">
			<a href="#home" class="mobile-nav-link is-active" data-nav-link>HOME</a>
			<a href="<?php echo esc_url( $services_link ); ?>" class="mobile-nav-link" data-nav-link>SERVICES</a>
			<a href="<?php echo esc_url( $countries_link ); ?>" class="mobile-nav-link" data-nav-link>COUNTRIES</a>
			<a href="<?php echo esc_url( $faq_link ); ?>" class="mobile-nav-link" data-nav-link>FAQ</a>
			<a href="<?php echo esc_url( home_url( '/track-application/' ) ); ?>" class="mobile-nav-link">TRACK APPLICATION</a>
			<a href="#visa-form" class="mobile-cta-link">Apply Now</a>
		</nav>
	</header>
<?php endif; ?>

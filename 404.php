<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
	<style>
		.error404-no-header-footer {
			margin: 0;
			min-height: 100vh;
			padding: 20px;
			display: flex;
			align-items: center;
			justify-content: center;
			background: #f5f6f7;
		}
		.error404-shell {
			width: 100%;
			max-width: 850px;
			margin: 0 auto;
			background: transparent;
			padding: 0;
			border-radius: 0;
		}
		.ast-separate-container .error-404,
		.ast-separate-container .no-results,
		.error404-shell .error-404,
		.error404-shell .no-results {
			max-width: 850px;
			background: #ddd !important;
			padding: 20px;
			border-radius: 20px;
			margin: 0 auto;
		}
		.error404-shell .search-form {
			display: block;
			margin-bottom: 14px;
		}
		.error404-shell .search-form > label {
			display: flex;
			align-items: center;
			border: 1px solid #d8d8d8;
			border-radius: 6px;
			overflow: hidden;
			background: #ffffff;
		}
		.error404-shell .search-field {
			flex: 1;
			min-height: 42px;
			padding: 0 12px;
			border: 0;
		}
		.error404-shell .search-field:focus {
			outline: none;
		}
		.error404-shell .search-submit.ast-search-submit {
			width: 42px;
			height: 42px;
			border: 0;
			border-left: 1px solid #e2e2e2;
			background: #ffffff;
			color: #000000;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 0;
			cursor: pointer;
		}
		.error404-shell .search-submit.ast-search-submit i,
		.error404-shell .search-submit.ast-search-submit svg {
			color: #000000;
			fill: currentColor;
		}
		.error404-shell .search-form > input.search-submit {
			display: none;
		}
		.error404-home-link {
			margin: 0;
		}
	</style>
</head>
<body <?php body_class( 'error404-no-header-footer' ); ?>>
<?php wp_body_open(); ?>

<div id="primary" class="content-area error404-shell">
	<main id="main" class="site-main">
		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'astra' ); ?></h1>
			</header>

			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'astra' ); ?></p>
				<?php get_search_form( array( 'show_input_submit' => false ) ); ?>
				<p class="error404-home-link">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Home', 'astra' ); ?></a>
				</p>
			</div>
		</section>
	</main>
</div>

<?php wp_footer(); ?>
</body>
</html>

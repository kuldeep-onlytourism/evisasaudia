<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="inner-page-main">
	<section class="section inner-page-section">
		<div class="container inner-page-container">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<!-- <header class="inner-page-header">
					<h1><?php // the_title(); ?></h1>
				</header> -->
				<div class="inner-page-content">
					<?php the_content(); ?>
				</div>
			<?php endwhile; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>

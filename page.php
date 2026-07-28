<?php
/**
 * The template for displaying regular static pages (e.g. Terms and
 * Conditions, Contact Us) that don't use a more specific template
 * like front-page.php or page-apply.php.
 *
 * @package MA_Talent
 */

get_header();
?>

<section class="apply-hero">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1><?php the_title(); ?></h1>
		<?php endwhile; ?>
	</div>
</section>

<section class="apply-section">
	<div class="container">
		<div class="apply-form">
			<?php
			rewind_posts();
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</div>
</section>

<?php
get_footer();

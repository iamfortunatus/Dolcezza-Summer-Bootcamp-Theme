<?php
/**
 * The main template file. Required by WordPress for every theme.
 *
 * This theme is built around two purpose-made templates —
 * front-page.php (the landing page) and page-apply.php (the
 * application form) — so this file is a simple fallback used for
 * anything else (search results, 404s, archives) that doesn't have
 * a more specific template.
 *
 * @package MA_Talent
 */

get_header();
?>

<section class="apply-section">
	<div class="container">
		<div class="apply-form" style="text-align:center;">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<h1><?php the_title(); ?></h1>
					<div><?php the_content(); ?></div>
					<?php
				endwhile;
				?>
			<?php else : ?>
				<h1><?php esc_html_e( 'Nothing found', 'ma-talent' ); ?></h1>
				<p><?php esc_html_e( "We couldn't find what you were looking for.", 'ma-talent' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--dark"><?php esc_html_e( 'Back to home', 'ma-talent' ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();

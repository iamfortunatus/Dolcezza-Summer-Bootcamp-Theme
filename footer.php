</main><!-- #main-content -->

<footer class="site-footer">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo">
			<?php
			$logo_image = matalent_get_setting( 'logo_image' );
			$logo_alt   = matalent_get_setting( 'logo_alt_text' );
			?>
			<?php if ( $logo_image ) : ?>
				<img src="<?php echo esc_url( $logo_image ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>" style="width:140px;height:auto;">
			<?php else : ?>
				<svg width="30" height="30" viewBox="0 0 34 34" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
					<path d="M0 34V0C9.4 0 17 7.6 17 17C17 7.6 24.6 0 34 0V34H0Z" fill="var(--white)"/>
					<path d="M17 0C26.4 0 34 7.6 34 17C34 26.4 26.4 34 17 34V0Z" fill="var(--gold)"/>
				</svg>
			<?php endif; ?>
		</a>

		<?php
		$socials = array(
			'Twitter'   => matalent_get_setting( 'footer_twitter_url' ),
			'Instagram' => matalent_get_setting( 'footer_instagram_url' ),
			'LinkedIn'  => matalent_get_setting( 'footer_linkedin_url' ),
		);
		$socials = array_filter( $socials );
		?>
		<?php if ( $socials ) : ?>
			<ul class="footer-socials">
				<?php foreach ( $socials as $label => $url ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<ul class="footer-quicklinks">
			<li><a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>"><?php esc_html_e( 'Register Free', 'ma-talent' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'ma-talent' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'ma-talent' ); ?></a></li>
		</ul>

		<p class="footer-copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'ma-talent' ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

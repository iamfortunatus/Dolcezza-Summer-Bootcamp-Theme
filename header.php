<?php
/**
 * The header for the Dolcezza Summer Bootcamp theme.
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'ma-talent' ); ?></a>

<div class="announce-bar">
	<div class="container">
		<p><?php echo esc_html( matalent_get_setting( 'announcement_text' ) ); ?></p>
	</div>
</div>

<header class="site-header">
	<div class="container">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
			<?php
			$logo_image = matalent_get_setting( 'logo_image' );
			$logo_width = matalent_get_setting( 'logo_width' );
			$logo_alt   = matalent_get_setting( 'logo_alt_text' );
			?>
			<?php if ( $logo_image ) : ?>
				<img src="<?php echo esc_url( $logo_image ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>" style="width:<?php echo esc_attr( absint( $logo_width ) ); ?>px;height:auto;display:block;">
			<?php else : ?>
				<svg class="site-logo-mark" width="34" height="34" viewBox="0 0 34 34" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
					<path d="M0 34V0C9.4 0 17 7.6 17 17C17 7.6 24.6 0 34 0V34H0Z" fill="var(--navy)"/>
					<path d="M17 0C26.4 0 34 7.6 34 17C34 26.4 26.4 34 17 34V0Z" fill="var(--blue)"/>
				</svg>
				Dolcezza<span>Africa</span>
			<?php endif; ?>
		</a>

		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-menu" aria-label="<?php esc_attr_e( 'Toggle menu', 'ma-talent' ); ?>">
			&#9776;
		</button>

		<nav class="main-nav" id="primary-menu" aria-label="<?php esc_attr_e( 'Primary', 'ma-talent' ); ?>">
			<?php matalent_nav_menu( 'primary' ); ?>
			<a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>" class="btn btn--primary btn--sm"><?php esc_html_e( 'Register Free', 'ma-talent' ); ?></a>
		</nav>
	</div>
</header>

<main id="main-content">

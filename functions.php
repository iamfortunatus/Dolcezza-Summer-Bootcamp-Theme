<?php
/**
 * Dolcezza Summer Bootcamp -- Theme functions
 *
 * Sets up theme support, enqueues assets, registers the navigation menu,
 * creates the custom database table used to store scholarship applications,
 * and loads the form handler + admin screen.
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'MATALENT_VERSION', '3.0.0' );
define( 'MATALENT_DIR', get_template_directory() );
define( 'MATALENT_URI', get_template_directory_uri() );

/**
 * Theme setup: title tag, menus, featured images, HTML5 markup.
 */
function matalent_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'ma-talent' ),
			'footer'  => __( 'Footer Menu', 'ma-talent' ),
		)
	);
}
add_action( 'after_setup_theme', 'matalent_setup' );

/**
 * Enqueue styles and scripts.
 */
function matalent_assets() {
	// Google Fonts: Poppins (display) + Nunito (body) -- a rounder, friendlier
	// pairing that reads well for a teen audience.
	wp_enqueue_style(
		'matalent-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Dashicons is bundled with WordPress core but only auto-loads on the
	// front end for logged-in users with the admin toolbar showing -- the
	// theme uses dashicons throughout for section icons, so enqueue it
	// explicitly to make sure anonymous visitors see them too.
	wp_enqueue_style( 'dashicons' );

	wp_enqueue_style( 'matalent-main', MATALENT_URI . '/assets/css/main.css', array(), MATALENT_VERSION );
	// WordPress requires the theme's style.css to be enqueued too (theme header lives there).
	wp_enqueue_style( 'matalent-style', get_stylesheet_uri(), array( 'matalent-main' ), MATALENT_VERSION );

	wp_enqueue_script( 'matalent-main', MATALENT_URI . '/assets/js/main.js', array(), MATALENT_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'matalent_assets' );

/**
 * Register widget areas (kept minimal -- theme is landing-page focused).
 */
function matalent_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer Widgets', 'ma-talent' ),
			'id'            => 'footer-1',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'matalent_widgets_init' );

/**
 * ------------------------------------------------------------------
 * CUSTOM DATABASE TABLE FOR SUMMER BOOTCAMP REGISTRATIONS
 * ------------------------------------------------------------------
 * Created on theme activation via `after_switch_theme`, and also
 * checked on init in case the theme was already active when this
 * version shipped (covers updates without reactivation).
 */
function matalent_create_applications_table() {
	global $wpdb;

	$table_name      = $wpdb->prefix . 'matalent_applications';
	$charset_collate = $wpdb->get_charset_collate();

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	// Drop any stale UNIQUE KEY on scholar_id from the pre-3.0 schema
	// before running dbDelta. Only runs if the table already exists.
	$table_exists = $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) );
	if ( $table_exists ) {
		$key_exists = $wpdb->get_results( "SHOW INDEX FROM {$table_name} WHERE Key_name = 'scholar_id' AND Non_unique = 0" );
		if ( $key_exists ) {
			$wpdb->query( "ALTER TABLE {$table_name} DROP INDEX scholar_id" );
		}
	}

	$sql = "CREATE TABLE {$table_name} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		registration_id VARCHAR(30) DEFAULT '',
		registration_status VARCHAR(30) NOT NULL DEFAULT 'registered',
		submitted_at DATETIME NOT NULL,
		student_name VARCHAR(191) NOT NULL,
		student_dob VARCHAR(30) NOT NULL,
		student_age VARCHAR(10) NOT NULL,
		student_gender VARCHAR(30) NOT NULL,
		school_name VARCHAR(191) NOT NULL,
		grade_level VARCHAR(120) NOT NULL,
		student_phone VARCHAR(60) DEFAULT '',
		student_email VARCHAR(191) DEFAULT '',
		state_city VARCHAR(191) NOT NULL,
		guardian_name VARCHAR(191) NOT NULL,
		guardian_relationship VARCHAR(120) NOT NULL,
		guardian_phone VARCHAR(60) NOT NULL,
		guardian_email VARCHAR(191) NOT NULL,
		emergency_contact VARCHAR(60) DEFAULT '',
		track VARCHAR(60) NOT NULL,
		device_type VARCHAR(120) NOT NULL,
		internet_confirmed VARCHAR(10) NOT NULL,
		referral_source VARCHAR(191) DEFAULT '',
		consent_name VARCHAR(191) NOT NULL,
		consent_signature VARCHAR(191) NOT NULL,
		consent_date VARCHAR(30) NOT NULL,
		consent_accepted TINYINT(1) NOT NULL DEFAULT 0,
		cohort_start VARCHAR(60) NOT NULL,
		ip_address VARCHAR(100) DEFAULT '',
		PRIMARY KEY  (id),
		KEY registration_id (registration_id)
	) {$charset_collate};";

	dbDelta( $sql );

	update_option( 'matalent_db_version', MATALENT_VERSION );
}
add_action( 'after_switch_theme', 'matalent_create_applications_table' );

/**
 * Safety net: if the table is somehow missing (e.g. theme files updated
 * without a reactivation), create it on init as well. dbDelta is safe
 * to call repeatedly -- it only applies the diff.
 */
function matalent_maybe_upgrade_db() {
	if ( get_option( 'matalent_db_version' ) !== MATALENT_VERSION ) {
		matalent_create_applications_table();

		// Force-update the success modal text to the current version's copy.
		// Using update_option() ensures the DB value is always current even if
		// an older version already saved different text to wp_options.
		$settings = get_option( 'matalent_settings', array() );
		$settings['apply_success_title'] = "You're Registered!";
		$settings['apply_success_text']  = "Thanks for registering for Dolcezza Summer Bootcamp. We've sent a confirmation to the email you provided. Joining details and the virtual classroom link will follow closer to the start date.";
		update_option( 'matalent_settings', $settings );

		update_option( 'matalent_db_version', MATALENT_VERSION );
	}
}
add_action( 'init', 'matalent_maybe_upgrade_db', 1 );

/**
 * Generate a unique registration ID in the format DSB-YYYY-XXXX.
 * Assigned immediately on successful registration -- this program has
 * no payment or admission gate, so there is no later "admitted" step
 * to assign it at.
 */
function matalent_generate_registration_id() {
	global $wpdb;
	$table  = $wpdb->prefix . 'matalent_applications';
	$year   = gmdate( 'Y' );
	$prefix = "DSB-{$year}-";

	do {
		$num       = wp_rand( 1000, 9999 );
		$candidate = $prefix . $num;
		$exists    = $wpdb->get_var( $wpdb->prepare(
			"SELECT id FROM {$table} WHERE registration_id = %s",
			$candidate
		) );
	} while ( $exists );

	return $candidate;
}

/**
 * Load the form handler (processes POST submissions), the wp-admin
 * screen that lists submitted applications, the theme settings panel,
 * and the referral module.
 */
require_once MATALENT_DIR . '/inc/theme-settings.php';
require_once MATALENT_DIR . '/inc/form-handler.php';
require_once MATALENT_DIR . '/inc/admin-applications.php';
require_once MATALENT_DIR . '/inc/referral-module.php';

/**
 * Custom excerpt length / cleanup of default WP cruft is intentionally
 * skipped -- this theme is built around two static templates
 * (front-page.php and page-apply.php) rather than a blog loop.
 */

/**
 * Helper: render the main nav menu, or a sensible fallback list of
 * page anchors if no menu has been assigned yet in Appearance > Menus.
 */
function matalent_nav_menu( $location = 'primary' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'       => false,
				'menu_class'      => '',
				'depth'           => 1,
				'fallback_cb'     => false,
			)
		);
		return;
	}

	// Fallback menu so the theme looks complete out of the box.
	$apply_page = matalent_get_apply_page_url();
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/#about' ) ); ?>"><?php esc_html_e( 'Overview', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#why' ) ); ?>"><?php esc_html_e( 'Why Join', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#tracks' ) ); ?>"><?php esc_html_e( 'Tracks', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#goals' ) ); ?>"><?php esc_html_e( 'Goals', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( $apply_page ); ?>"><?php esc_html_e( 'Register Free', 'ma-talent' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Helper: resolve the URL of the page using page-apply.php, falling
 * back to /apply/ if no such page exists yet (e.g. fresh install).
 */
function matalent_get_apply_page_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-apply.php',
		)
	);

	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID );
	}

	return home_url( '/apply/' );
}

/**
 * Cache-friendly CSRF token for the public application form.
 *
 * A standard wp_nonce() rotates too fast for pages served from a full-page
 * cache (visitors can load a page cached hours or days earlier and submit
 * a now-stale nonce, hitting a false "session expired" error). Instead we
 * derive a token from wp_hash(), which is an HMAC keyed on the site's
 * AUTH_KEY/AUTH_SALT secrets -- an attacker cannot compute a valid value
 * without those secrets, unlike the previous base64(time()) placeholder.
 * The token only changes once per day (via $bucket), so a cached page
 * keeps working all day, and verification also accepts yesterday's bucket
 * to cover pages cached right at the boundary.
 */
function matalent_get_apply_token( $bucket = null ) {
	if ( null === $bucket ) {
		$bucket = (int) floor( time() / DAY_IN_SECONDS );
	}
	return wp_hash( 'dolcezza_apply_form|' . $bucket );
}

/**
 * Verify a submitted application-form token against today's and
 * yesterday's valid values.
 */
function matalent_verify_apply_token( $submitted_token ) {
	if ( empty( $submitted_token ) ) {
		return false;
	}
	$today_bucket = (int) floor( time() / DAY_IN_SECONDS );
	foreach ( array( $today_bucket, $today_bucket - 1 ) as $bucket ) {
		if ( hash_equals( matalent_get_apply_token( $bucket ), $submitted_token ) ) {
			return true;
		}
	}
	return false;
}

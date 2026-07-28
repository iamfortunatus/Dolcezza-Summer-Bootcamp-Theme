<?php
/**
 * Dolcezza Summer Bootcamp -- Theme Settings
 *
 * A single admin screen (Appearance > Theme Settings) where the site
 * owner can edit every piece of landing-page copy, swap images, and
 * change the brand colors, without touching code.
 *
 * Everything is stored as one serialized option (`matalent_settings`)
 * so the whole site reads from one source of truth via
 * matalent_get_setting( $key ).
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MATALENT_SETTINGS_OPTION', 'matalent_settings' );

/**
 * Default values for every setting. This doubles as the canonical
 * list of every key the theme understands -- if a key isn't in here,
 * matalent_get_setting() won't return anything useful for it.
 */
function matalent_setting_defaults() {
	return array(
		// Brand colors.
		'color_navy'          => '#08143c',
		'color_blue'          => '#07278c',
		'color_gold'          => '#be8c47',

		// Logo.
		'logo_image'          => '',
		'logo_width'          => '160',
		'logo_alt_text'       => 'Dolcezza Africa',

		// Announcement bar.
		'announcement_text'      => 'Dolcezza Summer Bootcamp 2026 &middot; 5 Saturdays starting August 8 &middot; Register free today.',

		// About the Program section: overview text on the left, a
		// redesigned "quick facts" tile grid on the right (reuses the
		// fee-card + mini-stat keys below as six small info tiles).
		'about_eyebrow'          => 'PROGRAM OVERVIEW',
		'about_heading'          => 'A Free Summer Program Built for Teens Who Want to Build Real Skills',
		'about_paragraph_1'      => 'Dolcezza Summer Bootcamp is a free, virtual five week program for teenagers aged 13 to 18 who want to build real skills over the summer. Students choose one track to focus on for the full program: Web Development, Finance and Investing, or Product Design (UI/UX). Every track is practical, beginner friendly, and led live by an instructor.',
		'about_paragraph_2'      => 'The bootcamp runs for five consecutive Saturdays, a structured but light touch summer commitment that will not interfere with other holiday plans. No prior experience is required. Every track starts from the basics, so any curious teen can jump right in.',

		// Program Background section (optional -- hidden automatically when
		// all three paragraphs are left blank, which is the default here).
		'bg_eyebrow'             => '',
		'bg_paragraph_1'         => '',
		'bg_paragraph_2'         => '',
		'bg_paragraph_3'         => '',

		'about_fee_label_value'  => "Who It's For",
		'about_fee_value_full'   => 'Teens 13&ndash;18',
		'about_fee_label_cover'  => 'Cost',
		'about_fee_value_cover'  => '$0 &middot; Free',
		'about_fee_label_pay'    => 'What You Need',
		'about_fee_value_pay'    => 'A Device + Internet',
		'about_fee_sublabel'     => 'Laptop, tablet, or phone',

		// About quick-fact tiles (3 more small cards alongside the three above).
		'about_stat_1_number'    => '3',
		'about_stat_1_label'     => 'Tracks to Choose From',
		'about_stat_2_number'    => '5',
		'about_stat_2_label'     => 'Live Saturday Sessions',
		'about_stat_3_number'    => '100%',
		'about_stat_3_label'     => 'Live, Instructor-Led',

		// About photo grid (5 uploadable photos + a fixed brand tile).
		// Leave any of these empty to show a neutral placeholder tile.
		'about_photo_1'          => '',
		'about_photo_2'          => '',
		'about_photo_3'          => '',
		'about_photo_4'          => '',
		'about_photo_5'          => '',

		// Cohort date (single source of truth, used across hero/CTA/form).
		'cohort_date'         => 'August 8, 2026',

		// Hero section (full-bleed background photo with a dark overlay --
		// upload one in Design & Images, or leave empty for a brand-color
		// gradient background).
		'hero_bg_image'       => '',
		'hero_badge_text'     => 'Registration Open &middot; Summer 2026',
		'hero_heading'        => 'Give Your Teen a Summer That Builds Their Future',
		'hero_heading_highlight' => 'Builds Their Future',
		'hero_subtext'        => 'Dolcezza Summer Bootcamp is a free, live virtual program for teens aged 13 to 18. Choose Web Development, Finance and Investing, or Product Design (UI/UX). Five Saturdays. Zero cost.',
		'hero_button_text'    => 'Register Free Now',
		'hero_secondary_button_text' => 'See How It Works',
		'hero_tag_1'          => 'Starts Saturday, August 8 &mdash; limited spots',
		'hero_tag_2'          => 'Ages 13&ndash;18 &middot; 100% Free &middot; Fully Virtual',

		// Stat rail.
		'stat_1_number'       => 'Free',
		'stat_1_label'        => 'TO JOIN, NO CATCH',
		'stat_2_number'       => '5',
		'stat_2_label'        => 'SATURDAYS THIS SUMMER',
		'stat_3_number'       => '3',
		'stat_3_label'        => 'TRACKS TO CHOOSE FROM',
		'stat_4_number'       => '13&ndash;18',
		'stat_4_label'        => 'AGES WELCOME',

		// Why-join section.
		'why_eyebrow'         => 'WHY JOIN',
		'why_heading'         => 'Six Reasons Parents & Teens Say Yes',
		'why_card_1_title'    => '100% Free',
		'why_card_1_text'     => 'No tuition, no hidden costs, ever. Dolcezza Summer Bootcamp is completely free to join.',
		'why_card_2_title'    => 'Join From Anywhere',
		'why_card_2_text'     => "It's fully virtual, so your teen can join live from home, no matter where you live.",
		'why_card_3_title'    => 'Just 5 Saturdays',
		'why_card_3_text'     => 'One light touch commitment: five Saturdays, 10am to 12pm. Summer stays summer.',
		'why_card_4_title'    => 'Pick Your Track',
		'why_card_4_text'     => 'Web Development, Finance and Investing, or Product Design (UI/UX). Choose the one that fits your teen.',
		'why_card_5_title'    => 'Live, Not Recorded',
		'why_card_5_text'     => 'Every session is led live by a real instructor. No passive pre-recorded videos.',
		'why_card_6_title'    => 'Certificate Included',
		'why_card_6_text'     => 'Every student who completes the program earns a certificate of completion.',

		// Tracks section.
		'tracks_eyebrow'      => 'PICK YOUR TRACK',
		'tracks_heading'      => 'Three Tracks. One Amazing Summer.',
		'tracks_subtext'      => 'Choose one track and stick with it for all five Saturdays. Every track starts from the basics, so no experience is needed.',

		'track_1_title'       => 'Web Development',
		'track_1_desc'        => 'Learn how websites are built from scratch. Over five Saturdays, students go from a blank page to a live personal website, learning HTML, CSS, and JavaScript along the way.',
		'track_1_skill_1'     => 'Build with HTML, CSS & JavaScript',
		'track_1_skill_2'     => 'Style pages that look great on any screen',
		'track_1_skill_3'     => 'Launch & present your own mini website',
		'track_1_image'       => '',

		'track_2_title'       => 'Finance and Investing',
		'track_2_desc'        => 'Learn how money really works. Over five Saturdays, students explore budgeting, saving, banking, and the basics of investing, and finish by building their own simple investment plan.',
		'track_2_skill_1'     => 'Budgeting, saving & smart money habits',
		'track_2_skill_2'     => 'How banks & the stock market work',
		'track_2_skill_3'     => 'Build your own investment plan',
		'track_2_image'       => '',

		'track_3_title'       => 'Product Design (UI/UX)',
		'track_3_desc'        => 'Learn how great apps and websites are designed. Over five Saturdays, students explore user research, wireframing, and prototyping in Figma, and finish by designing and presenting their own app or website prototype.',
		'track_3_skill_1'     => 'User research & wireframing basics',
		'track_3_skill_2'     => 'Design in Figma, a free pro tool',
		'track_3_skill_3'     => 'Prototype & present your own app',
		'track_3_image'       => '',

		// Program Goals section ("what your teen walks away with").
		'ledger_eyebrow'      => 'WHY WE BUILT THIS',
		'ledger_heading'      => 'What Your Teen Walks Away With',
		'ledger_subtext'      => 'Every part of Dolcezza Summer Bootcamp is designed around five simple goals.',
		'scholarship_1'       => 'Real-World Skills',
		'scholarship_1_desc'  => 'A structured, guided introduction to a real world skill during summer break, not just busywork.',
		'scholarship_2'       => 'Real Confidence',
		'scholarship_2_desc'  => 'Hands-on practice builds genuine confidence in web development, finance and investing, or product design.',
		'scholarship_3'       => 'Early Career Exposure',
		'scholarship_3_desc'  => 'Early, low-pressure exposure to tech and finance career paths, years before college applications.',
		'scholarship_4'       => 'A Real Classroom',
		'scholarship_4_desc'  => 'A supportive, live virtual classroom experience: real instructors, real feedback, not passive video lessons.',
		'scholarship_5'       => 'A Real Certificate',
		'scholarship_5_desc'  => 'Every student who completes the program earns a certificate of completion to show for it.',

		// Timeline section ("how it works").
		'timeline_eyebrow'    => 'HOW IT WORKS',
		'timeline_heading'    => 'From Registration to Certificate in 6 Steps',
		'timeline_1_title'    => 'Register Free',
		'timeline_1_text'     => "Sign up in minutes. It costs nothing to reserve your teen's spot.",
		'timeline_2_title'    => 'Choose a Track',
		'timeline_2_text'     => 'Pick Web Development, Finance and Investing, or Product Design (UI/UX) at registration.',
		'timeline_3_title'    => 'Show Up Live',
		'timeline_3_text'     => 'Join live every Saturday, 10am to 12pm, for five weeks straight.',
		'timeline_4_title'    => 'Learn by Doing',
		'timeline_4_text'     => 'Hands-on lessons each week: writing real code, building real plans, designing real prototypes.',
		'timeline_5_title'    => 'Build & Present',
		'timeline_5_text'     => 'In the final week, every student presents a personal project built across the program.',
		'timeline_6_title'    => 'Get Certified',
		'timeline_6_text'     => 'Complete the program and receive an official certificate of completion.',

		// Programme Schedule section.
		'schedule_eyebrow'    => 'SCHEDULE AT A GLANCE',
		'schedule_heading'    => '5 Saturdays. 1 Track. 2 Hours a Week.',
		'schedule_1_label'    => 'Duration',
		'schedule_1_value'    => '5 consecutive Saturdays, August 8 to September 5, 2026.',
		'schedule_2_label'    => 'Weekly Time',
		'schedule_2_value'    => '10am to 12pm every Saturday.',
		'schedule_3_label'    => 'Format',
		'schedule_3_value'    => 'Fully virtual, live sessions. Join from anywhere.',
		'schedule_4_label'    => 'What You Need',
		'schedule_4_value'    => 'A laptop, tablet, or phone with internet access.',

		// FAQ section.
		'faq_eyebrow'         => 'FAQS',
		'faq_heading'         => 'Frequently Asked Questions',
		'faq_1_q'             => 'Is it really free?',
		'faq_1_a'             => 'Yes. Dolcezza Summer Bootcamp is completely free to join.',
		'faq_2_q'             => 'Do I need any experience?',
		'faq_2_a'             => 'No. Every track is designed for complete beginners.',
		'faq_3_q'             => 'Is it in person or online?',
		'faq_3_a'             => 'The entire program is virtual. Students join live sessions from home.',
		'faq_4_q'             => 'Can my teen switch tracks halfway?',
		'faq_4_a'             => 'No. Students choose one track at registration and stay on that track for all five sessions, since every track runs at the same time.',
		'faq_5_q'             => 'What do students need to join?',
		'faq_5_a'             => 'A device with internet access. A laptop, tablet, or phone all work.',
		'faq_6_q'             => 'Will there be a certificate?',
		'faq_6_a'             => 'Yes. Students who attend and complete the five sessions receive a certificate of completion.',
		'faq_7_q'             => '',
		'faq_7_a'             => '',
		'faq_8_q'             => '',
		'faq_8_a'             => '',
		'faq_9_q'             => '',
		'faq_9_a'             => '',

		// Closing CTA.
		'closing_eyebrow'     => 'SUMMER 2026 &mdash; REGISTRATION OPEN',
		'closing_heading'     => 'Spaces Are Limited',
		'closing_text'        => "Reserve your teen's spot in Dolcezza Summer Bootcamp today and choose their track: Web Development, Finance and Investing, or Product Design (UI/UX).",
		'closing_check_1'     => '100% free, always',
		'closing_check_2'     => '5 live Saturdays this summer',
		'closing_check_3'     => '3 tracks to choose from',
		'closing_check_4'     => 'Certificate of completion included',
		'closing_button_text' => 'Register Free Now',

		// Footer.
		'footer_tagline'         => 'Dolcezza Summer Bootcamp: a free summer of real skills for teens aged 13 to 18.',
		'footer_twitter_url'     => '',
		'footer_instagram_url'   => '',
		'footer_linkedin_url'    => '',

		// Apply page.
		'apply_heading'       => 'Register for Dolcezza Summer Bootcamp',
		'apply_subtext'       => "Fill out the form below to reserve your teen's spot. It takes about 5 minutes. A parent or guardian must provide contact details and consent.",
		'apply_success_title' => "You're Registered!",
		'apply_success_text'  => "Thanks for registering for Dolcezza Summer Bootcamp. We've sent a confirmation to the email you provided. Joining details and the virtual classroom link will follow closer to the start date.",

		// Email -- guardian confirmation.
		'email_applicant_enabled' => '1',
		'email_applicant_from_name'  => 'Dolcezza Summer Bootcamp',
		'email_applicant_from_email' => '', // empty = use the site's admin email.
		'email_applicant_subject'    => "You're In! {student_name} is Registered for Dolcezza Summer Bootcamp",
		'email_applicant_body'       => "Hi {guardian_name},\n\n{student_name} is officially registered for Dolcezza Summer Bootcamp. Here's a quick confirmation of what you signed up for.\n\nRegistration ID: {registration_id}\nTrack: {track}\nSchedule: 5 Saturdays starting {cohort_date}, 10am to 12pm\nFormat: Fully virtual — {student_name} will need a {device_type} with a stable internet connection\n\nWhat happens next:\nWe'll email the joining details and virtual classroom link to this address a few days before the first session. No further action is needed from you right now.\n\nIf anything about {student_name}'s registration needs to change — track, contact details, or availability — just reply to this email and let us know.\n\nWe can't wait to see what {student_name} builds this summer.\n\nThe Dolcezza Summer Bootcamp Team",

		// Email -- admin notification.
		'email_admin_enabled'     => '1',
		'email_admin_to'          => '', // empty = use the site's admin email.
		'email_admin_subject'     => 'New registration: {student_name} ({track})',
		'email_admin_body'        => "A new registration has been submitted for Dolcezza Summer Bootcamp.\n\nRegistration ID: #{registration_id}\nTrack: {track}\n\nSTUDENT\nName: {student_name}\nDate of birth: {student_dob}\nAge: {student_age}\nGender: {student_gender}\nSchool: {school_name}\nClass / grade level: {grade_level}\nPhone: {student_phone}\nEmail: {student_email}\nLocation: {state_city}\n\nPARENT OR GUARDIAN\nName: {guardian_name}\nRelationship: {guardian_relationship}\nPhone: {guardian_phone}\nEmail: {guardian_email}\nEmergency contact: {emergency_contact}\n\nACCESS\nDevice: {device_type}\nConfirmed stable internet: {internet_confirmed}\nHeard about us via: {referral_source}\n\nReferral code used: {referral_code}\n\nView all registrations: {applications_url}",
	);
}

/**
 * Replace {merge_tags} in a subject or body string with real values
 * from a submitted application. Used by both the applicant and admin
 * email templates so the available tag set stays identical for both.
 */
function matalent_render_email_template( $template, $tags ) {
	$replacements = array();
	foreach ( $tags as $tag => $value ) {
		$replacements[ '{' . $tag . '}' ] = $value;
	}
	return strtr( $template, $replacements );
}

/**
 * Read one setting, falling back to its default if not yet saved.
 * This is the single function the rest of the theme should call.
 *
 * The result is cached in a static variable for the lifetime of the
 * request, since the front-end may call this dozens of times per
 * page load. In wp-admin, where the settings page reads its own
 * values right after saving them in the same request, the static
 * cache is skipped so freshly saved values show up immediately
 * instead of the stale pre-save copy.
 */
function matalent_get_setting( $key ) {
	static $settings = null;

	if ( null === $settings || is_admin() ) {
		$defaults = matalent_setting_defaults();
		$saved    = get_option( MATALENT_SETTINGS_OPTION, array() );
		$settings = wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	}

	if ( 'cohort_date' !== $key && isset( $settings[ $key ] ) && is_string( $settings[ $key ] ) && false !== strpos( $settings[ $key ], '{cohort_date}' ) ) {
		return str_replace( '{cohort_date}', $settings['cohort_date'], $settings[ $key ] );
	}

	return isset( $settings[ $key ] ) ? $settings[ $key ] : '';
}

/**
 * Register the admin menu page under Appearance.
 */
function matalent_register_settings_page() {
	add_theme_page(
		__( 'Theme Settings', 'ma-talent' ),
		__( 'Theme Settings', 'ma-talent' ),
		'manage_options',
		'matalent-theme-settings',
		'matalent_render_settings_page'
	);
}
add_action( 'admin_menu', 'matalent_register_settings_page' );

/**
 * Enqueue the color picker + media uploader scripts only on our
 * settings screen.
 */
function matalent_settings_assets( $hook ) {
	if ( 'appearance_page_matalent-theme-settings' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_enqueue_media();
	wp_enqueue_script( 'matalent-settings-admin', MATALENT_URI . '/assets/js/admin-settings.js', array( 'wp-color-picker', 'jquery' ), MATALENT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'matalent_settings_assets' );

/**
 * Handle the settings form submission.
 */
function matalent_handle_settings_save() {
	if ( empty( $_POST['matalent_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['matalent_settings_nonce'] ) ), 'matalent_save_settings' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$defaults = matalent_setting_defaults();
	$new      = array();

	// Checkbox fields: WordPress/HTML forms omit a checkbox from $_POST
	// entirely when it's unchecked, so these need special handling --
	// "not present" means "0", not "leave whatever was saved before".
	$checkbox_keys = array(
		'email_applicant_enabled',
		'email_admin_enabled',
	);

	// Fields rendered with matalent_settings_textarea_row() need
	// sanitize_textarea_field() (preserves line breaks); every other
	// field is a single-line text input and uses sanitize_text_field().
	$textarea_keys = array(
		'hero_subtext',
		'tracks_subtext',
		'ledger_subtext',
		'closing_text',
		'apply_subtext',
		'apply_success_text',
		'footer_tagline',
		'why_card_1_text',
		'why_card_2_text',
		'why_card_3_text',
		'why_card_4_text',
		'why_card_5_text',
		'why_card_6_text',
		'timeline_1_text',
		'timeline_2_text',
		'timeline_3_text',
		'timeline_4_text',
		'timeline_5_text',
		'timeline_6_text',
		'track_1_desc',
		'track_2_desc',
		'track_3_desc',
		'scholarship_1_desc',
		'scholarship_2_desc',
		'scholarship_3_desc',
		'scholarship_4_desc',
		'scholarship_5_desc',
		'faq_1_a',
		'faq_2_a',
		'faq_3_a',
		'faq_4_a',
		'faq_5_a',
		'faq_6_a',
		'faq_7_a',
		'faq_8_a',
		'faq_9_a',
		'email_applicant_body',
		'email_admin_body',
		'about_paragraph_1',
		'about_paragraph_2',
		'bg_eyebrow',
		'bg_paragraph_1',
		'bg_paragraph_2',
		'bg_paragraph_3',
	);

	// This save handler only ever processes the fields visible on the
	// active tab (other tabs' fields simply won't be in $_POST['matalent']
	// at all, not just checkboxes/images) -- track which tab was active
	// to set checkbox defaults only when that section was actually
	// the one being saved.
	$saved_from_tab = isset( $_POST['matalent_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['matalent_active_tab'] ) ) : '';

	foreach ( $defaults as $key => $default_value ) {
		if ( in_array( $key, $checkbox_keys, true ) && 'emails' === $saved_from_tab ) {
			$new[ $key ] = isset( $_POST['matalent'][ $key ] ) ? '1' : '0';
			continue;
		}

		if ( ! isset( $_POST['matalent'][ $key ] ) ) {
			// Image fields and unchecked items may legitimately be absent;
			// keep whatever was already saved rather than wiping it.
			$existing    = get_option( MATALENT_SETTINGS_OPTION, array() );
			$new[ $key ] = isset( $existing[ $key ] ) ? $existing[ $key ] : $default_value;
			continue;
		}

		$raw = wp_unslash( $_POST['matalent'][ $key ] );

		if ( in_array( $key, $textarea_keys, true ) ) {
			$new[ $key ] = sanitize_textarea_field( $raw );
		} elseif ( 0 === strpos( $key, 'color_' ) ) {
			$new[ $key ] = sanitize_hex_color( $raw ) ? sanitize_hex_color( $raw ) : $default_value;
		} elseif ( false !== strpos( $key, '_image' ) ) {
			$new[ $key ] = esc_url_raw( $raw );
		} elseif ( 'logo_width' === $key ) {
			$width       = absint( $raw );
			$new[ $key ] = ( $width >= 40 && $width <= 400 ) ? (string) $width : $default_value;
		} else {
			$new[ $key ] = sanitize_text_field( $raw );
		}
	}

	update_option( MATALENT_SETTINGS_OPTION, $new );

	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Theme settings saved.', 'ma-talent' ) . '</p></div>';
		}
	);
}
add_action( 'admin_init', 'matalent_handle_settings_save' );

/**
 * Small helper to render a text input row.
 */
function matalent_settings_text_row( $key, $label, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="text" class="regular-text" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a textarea row.
 */
function matalent_settings_textarea_row( $key, $label, $hint = '', $rows = 3 ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<textarea class="large-text" rows="<?php echo esc_attr( $rows ); ?>" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a single checkbox row (used for the email
 * on/off toggles).
 */
function matalent_settings_checkbox_row( $key, $label, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><?php echo esc_html( $label ); ?></th>
		<td>
			<label>
				<input type="checkbox" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( '1', $value ); ?>>
				<?php esc_html_e( 'Enabled', 'ma-talent' ); ?>
			</label>
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a number input row (used for the logo width).
 */
function matalent_settings_number_row( $key, $label, $min = 0, $max = 1000, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="number" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" style="width:100px;"> px
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a color picker row.
 */
function matalent_settings_color_row( $key, $label ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="text" class="matalent-color-field" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" data-default-color="<?php echo esc_attr( $value ); ?>">
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render an image upload row (media library button + preview).
 */
function matalent_settings_image_row( $key, $label, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label><?php echo esc_html( $label ); ?></label></th>
		<td>
			<div class="matalent-image-field" data-target="matalent_<?php echo esc_attr( $key ); ?>">
				<div class="matalent-image-preview" style="margin-bottom:8px;<?php echo $value ? '' : 'display:none;'; ?>">
					<img src="<?php echo esc_url( $value ); ?>" style="max-width:240px;height:auto;display:block;border:1px solid #ddd;border-radius:6px;">
				</div>
				<input type="hidden" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
				<button type="button" class="button matalent-upload-button"><?php esc_html_e( 'Select Image', 'ma-talent' ); ?></button>
				<button type="button" class="button matalent-remove-button" <?php echo $value ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remove', 'ma-talent' ); ?></button>
				<?php if ( $hint ) : ?>
					<p class="description"><?php echo esc_html( $hint ); ?></p>
				<?php endif; ?>
			</div>
		</td>
	</tr>
	<?php
}

/**
 * Render the full settings page, organized into tabs.
 */
function matalent_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs = array(
		'content' => __( 'Content', 'ma-talent' ),
		'tracks'  => __( 'Tracks & Goals', 'ma-talent' ),
		'design'  => __( 'Design & Images', 'ma-talent' ),
		'emails'  => __( 'Emails', 'ma-talent' ),
	);
	$active_tab = isset( $_GET['tab'] ) && array_key_exists( sanitize_key( $_GET['tab'] ), $tabs ) ? sanitize_key( $_GET['tab'] ) : 'content';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Dolcezza Summer Bootcamp -- Theme Settings', 'ma-talent' ); ?></h1>
		<p><?php esc_html_e( 'Edit your landing page content, images, and brand colors. Changes apply across the whole site immediately after saving.', 'ma-talent' ); ?></p>

		<h2 class="nav-tab-wrapper">
			<?php foreach ( $tabs as $tab_key => $tab_label ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'page' => 'matalent-theme-settings', 'tab' => $tab_key ), admin_url( 'themes.php' ) ) ); ?>" class="nav-tab <?php echo $active_tab === $tab_key ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $tab_label ); ?>
				</a>
			<?php endforeach; ?>
		</h2>

		<form method="post" action="">
			<?php wp_nonce_field( 'matalent_save_settings', 'matalent_settings_nonce' ); ?>

			<?php if ( 'content' === $active_tab ) : ?>

				<h2><?php esc_html_e( 'Announcement & Cohort', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'cohort_date', __( 'Training start date', 'ma-talent' ), __( 'Used across the hero, timeline, schedule, and the application form.', 'ma-talent' ) );
					matalent_settings_text_row( 'announcement_text', __( 'Announcement bar text', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Hero Section', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'hero_badge_text', __( 'Badge / eyebrow pill text', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_heading', __( 'Headline', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_heading_highlight', __( 'Word/phrase in the headline to highlight in gold', 'ma-talent' ), __( 'Must match text inside the headline exactly (case-sensitive).', 'ma-talent' ) );
					matalent_settings_textarea_row( 'hero_subtext', __( 'Subtext', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_button_text', __( 'Primary button text', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_secondary_button_text', __( 'Secondary button text', 'ma-talent' ), __( 'Links to the About section.', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_tag_1', __( 'Tag 1', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_tag_2', __( 'Tag 2', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'About Section', 'ma-talent' ); ?></h2>
				<p class="description" style="margin-bottom:12px;"><?php esc_html_e( 'This section appears between the stat rail and the Why Join cards. The paragraphs run alongside a "quick facts" tile grid built from the fields below (who it is for, cost, what you need, and three more).', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'about_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_heading', __( 'Heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'about_paragraph_1', __( 'Paragraph 1', 'ma-talent' ) );
					matalent_settings_textarea_row( 'about_paragraph_2', __( 'Paragraph 2', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_label_value', __( 'Quick fact tile 1: label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_value_full', __( 'Quick fact tile 1: value', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_label_cover', __( 'Quick fact tile 2: label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_value_cover', __( 'Quick fact tile 2: value', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_label_pay', __( 'Quick fact tile 3: label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_value_pay', __( 'Quick fact tile 3: value', 'ma-talent' ) );
					matalent_settings_text_row( 'about_fee_sublabel', __( 'Quick fact tile 3: sub-label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_stat_1_number', __( 'Quick fact tile 4: value', 'ma-talent' ) );
					matalent_settings_text_row( 'about_stat_1_label', __( 'Quick fact tile 4: label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_stat_2_number', __( 'Quick fact tile 5: value', 'ma-talent' ) );
					matalent_settings_text_row( 'about_stat_2_label', __( 'Quick fact tile 5: label', 'ma-talent' ) );
					matalent_settings_text_row( 'about_stat_3_number', __( 'Quick fact tile 6: value', 'ma-talent' ) );
					matalent_settings_text_row( 'about_stat_3_label', __( 'Quick fact tile 6: label', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'About Photo Grid (not currently shown)', 'ma-talent' ); ?></h2>
				<p class="description" style="margin-bottom:12px;"><?php esc_html_e( 'Up to 5 photos you can upload for future use. The current home page design does not display a photo grid, so these are not shown on the front end yet.', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_image_row( 'about_photo_1', __( 'Photo 1', 'ma-talent' ) );
					matalent_settings_image_row( 'about_photo_2', __( 'Photo 2', 'ma-talent' ) );
					matalent_settings_image_row( 'about_photo_3', __( 'Photo 3', 'ma-talent' ) );
					matalent_settings_image_row( 'about_photo_4', __( 'Photo 4', 'ma-talent' ) );
					matalent_settings_image_row( 'about_photo_5', __( 'Photo 5', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Program Background (optional)', 'ma-talent' ); ?></h2>
				<p class="description" style="margin-bottom:12px;"><?php esc_html_e( 'An optional extra section between About and Why Us. Leave all three paragraphs blank (the default) to hide it entirely.', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'bg_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_textarea_row( 'bg_paragraph_1', __( 'Paragraph 1', 'ma-talent' ) );
					matalent_settings_textarea_row( 'bg_paragraph_2', __( 'Paragraph 2', 'ma-talent' ) );
					matalent_settings_textarea_row( 'bg_paragraph_3', __( 'Paragraph 3', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Impact Stats', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'stat_1_number', __( 'Stat 1 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_1_label', __( 'Stat 1 label', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_2_number', __( 'Stat 2 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_2_label', __( 'Stat 2 label', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_3_number', __( 'Stat 3 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_3_label', __( 'Stat 3 label', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_4_number', __( 'Stat 4 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_4_label', __( 'Stat 4 label', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Why Us Cards', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'why_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'why_heading', __( 'Heading', 'ma-talent' ) );
					for ( $i = 1; $i <= 6; $i++ ) :
						matalent_settings_text_row( "why_card_{$i}_title", sprintf( __( 'Card %d title', 'ma-talent' ), $i ) );
						matalent_settings_textarea_row( "why_card_{$i}_text", sprintf( __( 'Card %d text', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

				<h2><?php esc_html_e( 'How It Works Timeline', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'timeline_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'timeline_heading', __( 'Heading', 'ma-talent' ) );
					for ( $i = 1; $i <= 6; $i++ ) :
						matalent_settings_text_row( "timeline_{$i}_title", sprintf( __( 'Step %d title', 'ma-talent' ), $i ) );
						matalent_settings_textarea_row( "timeline_{$i}_text", sprintf( __( 'Step %d text', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

				<h2><?php esc_html_e( 'Programme Schedule', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'schedule_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'schedule_heading', __( 'Heading', 'ma-talent' ) );
					for ( $i = 1; $i <= 4; $i++ ) :
						matalent_settings_text_row( "schedule_{$i}_label", sprintf( __( 'Item %d label', 'ma-talent' ), $i ) );
						matalent_settings_text_row( "schedule_{$i}_value", sprintf( __( 'Item %d value', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

				<h2><?php esc_html_e( 'FAQ', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'faq_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'faq_heading', __( 'Heading', 'ma-talent' ) );
					for ( $i = 1; $i <= 9; $i++ ) :
						matalent_settings_text_row( "faq_{$i}_q", sprintf( __( 'Question %d', 'ma-talent' ), $i ) );
						matalent_settings_textarea_row( "faq_{$i}_a", sprintf( __( 'Answer %d', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

				<h2><?php esc_html_e( 'Closing CTA', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'closing_eyebrow', __( 'Eyebrow / badge text', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_heading', __( 'Heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'closing_text', __( 'Text', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_check_1', __( 'Checklist item 1', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_check_2', __( 'Checklist item 2', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_check_3', __( 'Checklist item 3', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_check_4', __( 'Checklist item 4', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_button_text', __( 'Button text', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Footer', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_textarea_row( 'footer_tagline', __( 'Footer tagline', 'ma-talent' ) );
					matalent_settings_text_row( 'footer_twitter_url', __( 'Twitter / X URL', 'ma-talent' ), __( 'Leave empty to hide this icon.', 'ma-talent' ) );
					matalent_settings_text_row( 'footer_instagram_url', __( 'Instagram URL', 'ma-talent' ), __( 'Leave empty to hide this icon.', 'ma-talent' ) );
					matalent_settings_text_row( 'footer_linkedin_url', __( 'LinkedIn URL', 'ma-talent' ), __( 'Leave empty to hide this icon.', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Apply Page', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'apply_heading', __( 'Page heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'apply_subtext', __( 'Page subtext', 'ma-talent' ) );
					matalent_settings_text_row( 'apply_success_title', __( 'Success message title', 'ma-talent' ) );
					matalent_settings_textarea_row( 'apply_success_text', __( 'Success message text', 'ma-talent' ) );
					?>
				</table>

			<?php elseif ( 'tracks' === $active_tab ) : ?>

				<h2><?php esc_html_e( 'Tracks Section Intro', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'tracks_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'tracks_heading', __( 'Heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'tracks_subtext', __( 'Subtext', 'ma-talent' ) );
					?>
				</table>

				<?php
				$track_headings = array(
					1 => __( 'Track 1 -- Web Development', 'ma-talent' ),
					2 => __( 'Track 2 -- Finance and Investing', 'ma-talent' ),
					3 => __( 'Track 3 -- Product Design (UI/UX)', 'ma-talent' ),
				);
				foreach ( $track_headings as $i => $track_heading ) :
					?>
					<h2><?php echo esc_html( $track_heading ); ?></h2>
					<table class="form-table" role="presentation">
						<?php
						matalent_settings_text_row( "track_{$i}_title", __( 'Title', 'ma-talent' ) );
						matalent_settings_textarea_row( "track_{$i}_desc", __( 'Description', 'ma-talent' ) );
						matalent_settings_text_row( "track_{$i}_skill_1", __( 'Skill 1', 'ma-talent' ) );
						matalent_settings_text_row( "track_{$i}_skill_2", __( 'Skill 2', 'ma-talent' ) );
						matalent_settings_text_row( "track_{$i}_skill_3", __( 'Skill 3', 'ma-talent' ) );
						?>
					</table>
				<?php endforeach; ?>

				<h2><?php esc_html_e( 'Program Goals', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'ledger_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'ledger_heading', __( 'Heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'ledger_subtext', __( 'Subtext', 'ma-talent' ) );
					for ( $i = 1; $i <= 5; $i++ ) :
						matalent_settings_text_row( "scholarship_{$i}", sprintf( __( 'Goal %d name', 'ma-talent' ), $i ) );
						matalent_settings_textarea_row( "scholarship_{$i}_desc", sprintf( __( 'Goal %d description', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

			<?php elseif ( 'design' === $active_tab ) : ?>

				<h2><?php esc_html_e( 'Logo', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_image_row( 'logo_image', __( 'Logo image', 'ma-talent' ), __( 'Leave empty to use the built-in "Dolcezza Africa" text wordmark.', 'ma-talent' ) );
					matalent_settings_number_row( 'logo_width', __( 'Logo width', 'ma-talent' ), 40, 400, __( 'Height scales automatically to keep the logo in proportion.', 'ma-talent' ) );
					matalent_settings_text_row( 'logo_alt_text', __( 'Logo alt text', 'ma-talent' ), __( 'Describes the logo for screen readers and search engines.', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Brand Colors', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_color_row( 'color_navy', __( 'Navy', 'ma-talent' ) );
					matalent_settings_color_row( 'color_blue', __( 'Blue', 'ma-talent' ) );
					matalent_settings_color_row( 'color_gold', __( 'Gold (accent)', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Images', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_image_row( 'hero_bg_image', __( 'Hero background photo', 'ma-talent' ), __( 'Full-bleed background behind the hero text, with a dark overlay applied automatically. Leave empty for a brand-color gradient background.', 'ma-talent' ) );
					matalent_settings_image_row( 'track_1_image', __( 'Track 1 image', 'ma-talent' ), __( 'Leave empty to use a plain icon placeholder.', 'ma-talent' ) );
					matalent_settings_image_row( 'track_2_image', __( 'Track 2 image', 'ma-talent' ), __( 'Leave empty to use a plain icon placeholder.', 'ma-talent' ) );
					matalent_settings_image_row( 'track_3_image', __( 'Track 3 image', 'ma-talent' ), __( 'Leave empty to use a plain icon placeholder.', 'ma-talent' ) );
					?>
				</table>

			<?php elseif ( 'emails' === $active_tab ) : ?>

				<div class="notice notice-info" style="margin:16px 0;padding:12px 16px;">
					<p style="margin:0.5em 0;"><strong><?php esc_html_e( 'Available merge tags', 'ma-talent' ); ?></strong></p>
					<p style="margin:0.5em 0;"><?php esc_html_e( 'Use these in either subject line or body -- they\'re replaced with the actual registration details when each email is sent.', 'ma-talent' ); ?></p>
					<code>{student_name} {student_dob} {student_age} {student_gender} {school_name} {grade_level} {student_phone} {student_email} {state_city} {guardian_name} {guardian_relationship} {guardian_phone} {guardian_email} {emergency_contact} {track} {device_type} {internet_confirmed} {referral_source} {cohort_date} {registration_id} {referral_code} {application_id} {applications_url}</code>
				</div>

				<h2><?php esc_html_e( 'Parent / Guardian Confirmation Email', 'ma-talent' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Sent automatically to the parent or guardian email address right after they submit the registration form.', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_checkbox_row( 'email_applicant_enabled', __( 'Send this email', 'ma-talent' ), __( 'Turn off to stop sending a confirmation to applicants.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_applicant_from_name', __( 'From name', 'ma-talent' ) );
					matalent_settings_text_row( 'email_applicant_from_email', __( 'From email', 'ma-talent' ), __( 'Leave empty to use your site\'s admin email address.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_applicant_subject', __( 'Subject line', 'ma-talent' ) );
					matalent_settings_textarea_row( 'email_applicant_body', __( 'Email body', 'ma-talent' ), '', 12 );
					?>
				</table>

				<h2><?php esc_html_e( 'Admin Notification Email', 'ma-talent' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Sent automatically to you (or whoever you choose) every time someone registers.', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_checkbox_row( 'email_admin_enabled', __( 'Send this email', 'ma-talent' ), __( 'Turn off to stop receiving a notification for every new application.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_admin_to', __( 'Send to', 'ma-talent' ), __( 'Leave empty to use your site\'s admin email address. Separate multiple addresses with commas.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_admin_subject', __( 'Subject line', 'ma-talent' ) );
					matalent_settings_textarea_row( 'email_admin_body', __( 'Email body', 'ma-talent' ), '', 16 );
					?>
				</table>

			<?php endif; ?>

			<input type="hidden" name="matalent_active_tab" value="<?php echo esc_attr( $active_tab ); ?>">
			<?php submit_button( __( 'Save Settings', 'ma-talent' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Output brand colors as CSS custom properties, overriding the
 * defaults baked into main.css, using whatever is saved in settings.
 */
function matalent_output_dynamic_colors() {
	$navy = matalent_get_setting( 'color_navy' );
	$blue = matalent_get_setting( 'color_blue' );
	$gold = matalent_get_setting( 'color_gold' );
	?>
	<style id="matalent-dynamic-colors">
		:root {
			--navy: <?php echo esc_html( $navy ); ?>;
			--blue: <?php echo esc_html( $blue ); ?>;
			--gold: <?php echo esc_html( $gold ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'matalent_output_dynamic_colors', 20 );

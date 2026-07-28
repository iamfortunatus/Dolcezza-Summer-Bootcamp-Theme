<?php
/**
 * Dolcezza Summer Bootcamp -- Registration form handler
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MATALENT_FORM_ACTION', 'matalent_submit_application' );

function matalent_track_options() {
	return array(
		'web_development'   => 'Web Development',
		'finance_investing' => 'Finance and Investing',
		'product_design'    => 'Product Design (UI/UX)',
	);
}

function matalent_gender_options() {
	return array(
		'male'   => 'Male',
		'female' => 'Female',
		'na'     => 'Prefer not to say',
	);
}

function matalent_relationship_options() {
	return array(
		'mother'   => 'Mother',
		'father'   => 'Father',
		'guardian' => 'Guardian',
		'other'    => 'Other',
	);
}

function matalent_device_options() {
	return array(
		'laptop' => 'Laptop',
		'phone'  => 'Phone',
		'tablet' => 'Tablet',
		'other'  => 'Other',
	);
}

function matalent_referral_source_options() {
	return array(
		'social_media'      => 'Social media',
		'friend_or_family'  => 'Friend or family',
		'school'            => 'School',
		'search_engine'     => 'Search engine',
		'other'             => 'Other',
	);
}

function matalent_old( $old, $key, $default = '' ) {
	return isset( $old[ $key ] ) ? esc_attr( $old[ $key ] ) : $default;
}

function matalent_old_selected( $old, $key, $value ) {
	return ( isset( $old[ $key ] ) && $old[ $key ] === $value ) ? ' checked' : '';
}

/**
 * Get the clean apply page URL -- no query params, no hash.
 * Always use this for redirects rather than wp_get_referer(),
 * which can carry stale fsk/application params from previous attempts.
 */
function matalent_apply_page_clean_url() {
	$url = matalent_get_apply_page_url();
	// Strip any query params that might have accumulated.
	$url = strtok( $url, '?' );
	return rtrim( $url, '/' ) . '/';
}

/**
 * Handle the POST submission.
 */
function matalent_handle_application_submit() {
	if ( empty( $_POST['matalent_action'] ) || MATALENT_FORM_ACTION !== $_POST['matalent_action'] ) {
		return;
	}

	// Always redirect back to the clean apply page URL.
	// Never use wp_get_referer() -- it carries stale URL params.
	$apply_url = matalent_apply_page_clean_url();

	global $wpdb;

	// Verify the CSRF token -- a real HMAC-derived value (see
	// matalent_verify_apply_token() in functions.php), not a guessable
	// timestamp. It rotates daily rather than every 12 hours like a
	// standard wp_nonce, so it keeps working on fully cached pages.
	$token       = isset( $_POST['matalent_token'] ) ? sanitize_text_field( wp_unslash( $_POST['matalent_token'] ) ) : '';
	$token_valid = matalent_verify_apply_token( $token );
	if ( ! $token_valid ) {
		// Token missing or too old -- redirect to a fresh form silently.
		wp_safe_redirect( $apply_url . '?application=nonce_retry#apply-form' );
		exit;
	}

	// Honeypot.
	if ( ! empty( $_POST['matalent_website'] ) ) {
		wp_safe_redirect( $apply_url . '?application=success#apply-form' );
		exit;
	}

	$errors = array();
	$data   = array();

	// --- 1. Student information -----------------------------------------
	$data['student_name'] = isset( $_POST['student_name'] ) ? sanitize_text_field( wp_unslash( $_POST['student_name'] ) ) : '';
	if ( '' === $data['student_name'] ) {
		$errors['student_name'] = __( "Student's full name is required.", 'ma-talent' );
	}

	$data['student_dob'] = isset( $_POST['student_dob'] ) ? sanitize_text_field( wp_unslash( $_POST['student_dob'] ) ) : '';
	if ( '' === $data['student_dob'] ) {
		$errors['student_dob'] = __( 'Date of birth is required.', 'ma-talent' );
	}

	$data['student_age'] = isset( $_POST['student_age'] ) ? sanitize_text_field( wp_unslash( $_POST['student_age'] ) ) : '';
	$age_num              = (int) $data['student_age'];
	if ( '' === $data['student_age'] || $age_num < 13 || $age_num > 18 ) {
		$errors['student_age'] = __( 'Age must be between 13 and 18.', 'ma-talent' );
	}

	$gender_choices              = matalent_gender_options();
	$data['student_gender']      = isset( $_POST['student_gender'] ) ? sanitize_text_field( wp_unslash( $_POST['student_gender'] ) ) : '';
	if ( '' === $data['student_gender'] || ! array_key_exists( $data['student_gender'], $gender_choices ) ) {
		$errors['student_gender'] = __( "Please select the student's gender.", 'ma-talent' );
	}

	$data['school_name'] = isset( $_POST['school_name'] ) ? sanitize_text_field( wp_unslash( $_POST['school_name'] ) ) : '';
	if ( '' === $data['school_name'] ) {
		$errors['school_name'] = __( 'School name is required.', 'ma-talent' );
	}

	$data['grade_level'] = isset( $_POST['grade_level'] ) ? sanitize_text_field( wp_unslash( $_POST['grade_level'] ) ) : '';
	if ( '' === $data['grade_level'] ) {
		$errors['grade_level'] = __( 'Class or grade level is required.', 'ma-talent' );
	}

	// Optional.
	$data['student_phone'] = isset( $_POST['student_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['student_phone'] ) ) : '';
	$data['student_email'] = isset( $_POST['student_email'] ) ? sanitize_email( wp_unslash( $_POST['student_email'] ) ) : '';
	if ( '' !== $data['student_email'] && ! is_email( $data['student_email'] ) ) {
		$errors['student_email'] = __( "That doesn't look like a valid email address.", 'ma-talent' );
	}

	$data['state_city'] = isset( $_POST['state_city'] ) ? sanitize_text_field( wp_unslash( $_POST['state_city'] ) ) : '';
	if ( '' === $data['state_city'] ) {
		$errors['state_city'] = __( 'State and city of residence is required.', 'ma-talent' );
	}

	// --- 2. Parent or guardian information -------------------------------
	$data['guardian_name'] = isset( $_POST['guardian_name'] ) ? sanitize_text_field( wp_unslash( $_POST['guardian_name'] ) ) : '';
	if ( '' === $data['guardian_name'] ) {
		$errors['guardian_name'] = __( "Parent or guardian's full name is required.", 'ma-talent' );
	}

	$relationship_choices              = matalent_relationship_options();
	$data['guardian_relationship']     = isset( $_POST['guardian_relationship'] ) ? sanitize_text_field( wp_unslash( $_POST['guardian_relationship'] ) ) : '';
	if ( '' === $data['guardian_relationship'] || ! array_key_exists( $data['guardian_relationship'], $relationship_choices ) ) {
		$errors['guardian_relationship'] = __( 'Please select the relationship to the student.', 'ma-talent' );
	}

	$data['guardian_phone'] = isset( $_POST['guardian_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['guardian_phone'] ) ) : '';
	if ( '' === $data['guardian_phone'] ) {
		$errors['guardian_phone'] = __( "Parent or guardian's phone number is required.", 'ma-talent' );
	}

	$data['guardian_email'] = isset( $_POST['guardian_email'] ) ? sanitize_email( wp_unslash( $_POST['guardian_email'] ) ) : '';
	if ( '' === $data['guardian_email'] || ! is_email( $data['guardian_email'] ) ) {
		$errors['guardian_email'] = __( "A valid parent or guardian email address is required.", 'ma-talent' );
	}

	// Optional.
	$data['emergency_contact'] = isset( $_POST['emergency_contact'] ) ? sanitize_text_field( wp_unslash( $_POST['emergency_contact'] ) ) : '';

	// --- 3. Track selection ------------------------------------------------
	$track_choices  = matalent_track_options();
	$data['track']  = isset( $_POST['track'] ) ? sanitize_text_field( wp_unslash( $_POST['track'] ) ) : '';
	if ( '' === $data['track'] || ! array_key_exists( $data['track'], $track_choices ) ) {
		$errors['track'] = __( 'Please choose one track.', 'ma-talent' );
	}
	$data['cohort_start'] = matalent_get_setting( 'cohort_date' );

	// --- 4. Access and availability ---------------------------------------
	$device_choices        = matalent_device_options();
	$data['device_type']   = isset( $_POST['device_type'] ) ? sanitize_text_field( wp_unslash( $_POST['device_type'] ) ) : '';
	if ( '' === $data['device_type'] || ! array_key_exists( $data['device_type'], $device_choices ) ) {
		$errors['device_type'] = __( 'Please select the device the student will use.', 'ma-talent' );
	}

	$data['internet_confirmed'] = isset( $_POST['internet_confirmed'] ) ? sanitize_text_field( wp_unslash( $_POST['internet_confirmed'] ) ) : '';
	if ( ! in_array( $data['internet_confirmed'], array( 'yes', 'no' ), true ) ) {
		$errors['internet_confirmed'] = __( 'Please confirm access to stable internet on Saturdays.', 'ma-talent' );
	}

	// Optional.
	$data['referral_source'] = isset( $_POST['referral_source'] ) ? sanitize_text_field( wp_unslash( $_POST['referral_source'] ) ) : '';

	// --- 5. Consent and declaration -----------------------------------------
	$data['consent_name'] = isset( $_POST['consent_name'] ) ? sanitize_text_field( wp_unslash( $_POST['consent_name'] ) ) : '';
	if ( '' === $data['consent_name'] ) {
		$errors['consent_name'] = __( 'Name of the parent or guardian giving consent is required.', 'ma-talent' );
	}

	$data['consent_signature'] = isset( $_POST['consent_signature'] ) ? sanitize_text_field( wp_unslash( $_POST['consent_signature'] ) ) : '';
	if ( '' === $data['consent_signature'] ) {
		$errors['consent_signature'] = __( 'Signature is required.', 'ma-talent' );
	}

	$data['consent_date'] = isset( $_POST['consent_date'] ) ? sanitize_text_field( wp_unslash( $_POST['consent_date'] ) ) : '';
	if ( '' === $data['consent_date'] ) {
		$errors['consent_date'] = __( 'Date is required.', 'ma-talent' );
	}

	$data['consent_accepted'] = ! empty( $_POST['consent_accepted'] ) ? 1 : 0;
	if ( ! $data['consent_accepted'] ) {
		$errors['consent_accepted'] = __( 'You must confirm your consent to register the student.', 'ma-talent' );
	}

	// --- Referral code (optional) ---------------------------------------
	$data['referral_code'] = '';
	if ( matalent_referral_module_enabled() ) {
		$raw_referral = isset( $_POST['referral_code'] ) ? sanitize_text_field( wp_unslash( $_POST['referral_code'] ) ) : '';
		if ( '' !== $raw_referral ) {
			$normalized = matalent_normalize_referral_code( $raw_referral );
			$referral   = null;
			try {
				$wpdb->suppress_errors( true );
				$referral = matalent_get_referral_by_code( $normalized );
				$db_err   = $wpdb->last_error;
				$wpdb->suppress_errors( false );
			} catch ( \Throwable $e ) {
				$db_err = $e->getMessage();
				$wpdb->suppress_errors( false );
			}

			if ( ! empty( $db_err ) ) {
				// DB issue -- accept code as-is, don't block submission.
				$data['referral_code'] = $normalized;
			} elseif ( ! $referral ) {
				$errors['referral_code'] = __( "We couldn't find that referral ID. Double-check it or leave it blank.", 'ma-talent' );
			} elseif ( ! $referral->is_active ) {
				$errors['referral_code'] = __( 'That referral ID is no longer active. Leave it blank to continue without one.', 'ma-talent' );
			} else {
				$data['referral_code'] = $referral->code;
			}
		}
	}

	// --- If any validation failed, redirect back with errors -----------
	if ( ! empty( $errors ) ) {
		matalent_redirect_with_errors( $apply_url, $errors, $data );
		// matalent_redirect_with_errors always exits, but be explicit:
		exit;
	}

	// --- Insert into DB ------------------------------------------------
	$table_name = $wpdb->prefix . 'matalent_applications';

	$gender_label       = $gender_choices[ $data['student_gender'] ];
	$relationship_label = $relationship_choices[ $data['guardian_relationship'] ];
	$track_label        = $track_choices[ $data['track'] ];
	$device_label       = $device_choices[ $data['device_type'] ];
	$referral_source_choices = matalent_referral_source_options();
	$referral_source_label   = isset( $referral_source_choices[ $data['referral_source'] ] ) ? $referral_source_choices[ $data['referral_source'] ] : '';

	$registration_id = matalent_generate_registration_id();

	$insert_data = array(
		'registration_id'        => $registration_id,
		'registration_status'    => 'registered',
		'submitted_at'           => current_time( 'mysql' ),
		'student_name'           => $data['student_name'],
		'student_dob'            => $data['student_dob'],
		'student_age'            => $data['student_age'],
		'student_gender'         => $gender_label,
		'school_name'            => $data['school_name'],
		'grade_level'            => $data['grade_level'],
		'student_phone'          => $data['student_phone'],
		'student_email'          => $data['student_email'],
		'state_city'             => $data['state_city'],
		'guardian_name'          => $data['guardian_name'],
		'guardian_relationship'  => $relationship_label,
		'guardian_phone'         => $data['guardian_phone'],
		'guardian_email'         => $data['guardian_email'],
		'emergency_contact'      => $data['emergency_contact'],
		'track'                  => $track_label,
		'device_type'            => $device_label,
		'internet_confirmed'     => $data['internet_confirmed'],
		'referral_source'        => $referral_source_label,
		'consent_name'           => $data['consent_name'],
		'consent_signature'      => $data['consent_signature'],
		'consent_date'           => $data['consent_date'],
		'consent_accepted'       => $data['consent_accepted'],
		'cohort_start'           => $data['cohort_start'],
		'ip_address'             => matalent_get_client_ip(),
	);

	$insert_formats = array(
		'%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s',
		'%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s',
		'%d', '%s', '%s',
	);

	// Only include referral_code if the column exists (handles fresh installs).
	$has_referral_col = $wpdb->get_results(
		$wpdb->prepare( "SHOW COLUMNS FROM {$table_name} LIKE %s", 'referral_code' )
	);
	if ( ! empty( $has_referral_col ) ) {
		$insert_data['referral_code'] = $data['referral_code'];
		$insert_formats[]             = '%s';
	}

	$inserted = $wpdb->insert( $table_name, $insert_data, $insert_formats );

	if ( false === $inserted ) {
		matalent_redirect_with_errors(
			$apply_url,
			array( 'general' => __( 'Something went wrong saving your registration. Please try again.', 'ma-talent' ) ),
			$data
		);
		exit;
	}

	$application_id = $wpdb->insert_id;

	// Clear session data now that we have a successful insert.
	matalent_clear_form_session();

	// --- Build merge tags for emails -----------------------------------
	$merge_tags = array(
		'student_name'          => $data['student_name'],
		'student_dob'           => $data['student_dob'],
		'student_age'           => $data['student_age'],
		'student_gender'        => $gender_label,
		'school_name'           => $data['school_name'],
		'grade_level'           => $data['grade_level'],
		'student_phone'         => $data['student_phone'] ?: __( 'Not provided', 'ma-talent' ),
		'student_email'         => $data['student_email'] ?: __( 'Not provided', 'ma-talent' ),
		'state_city'            => $data['state_city'],
		'guardian_name'         => $data['guardian_name'],
		'guardian_relationship' => $relationship_label,
		'guardian_phone'        => $data['guardian_phone'],
		'guardian_email'        => $data['guardian_email'],
		'emergency_contact'     => $data['emergency_contact'] ?: __( 'Not provided', 'ma-talent' ),
		'track'                 => $track_label,
		'device_type'           => $device_label,
		'internet_confirmed'    => 'yes' === $data['internet_confirmed'] ? __( 'Yes', 'ma-talent' ) : __( 'No', 'ma-talent' ),
		'referral_source'       => $referral_source_label ?: __( 'Not provided', 'ma-talent' ),
		'cohort_date'           => $data['cohort_start'],
		'registration_id'       => $registration_id,
		'referral_code'         => ! empty( $data['referral_code'] ) ? $data['referral_code'] : __( 'None', 'ma-talent' ),
		'application_id'        => (string) $application_id,
		'applications_url'      => admin_url( 'admin.php?page=matalent-applications' ),
	);

	// --- Email the parent/guardian --------------------------------------
	if ( '1' === matalent_get_setting( 'email_applicant_enabled' ) ) {
		try {
			$applicant_body = function_exists( 'mat_build_applicant_email' )
				? mat_build_applicant_email( $merge_tags )
				: matalent_render_email_template( matalent_get_setting( 'email_applicant_body' ), $merge_tags );
			matalent_send_templated_email(
				$data['guardian_email'],
				matalent_render_email_template( matalent_get_setting( 'email_applicant_subject' ), $merge_tags ),
				$applicant_body,
				matalent_get_setting( 'email_applicant_from_name' ),
				matalent_get_setting( 'email_applicant_from_email' )
			);
		} catch ( \Throwable $e ) {
			if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
				error_log( 'Dolcezza Summer Bootcamp: guardian email failed for registration #' . $application_id . ': ' . $e->getMessage() );
			}
		}
	}

	// --- Email the admin ----------------------------------------------
	if ( '1' === matalent_get_setting( 'email_admin_enabled' ) ) {
		$admin_to = matalent_get_setting( 'email_admin_to' ) ?: get_option( 'admin_email' );
		try {
			$admin_body = function_exists( 'mat_build_admin_email' )
				? mat_build_admin_email( $merge_tags )
				: matalent_render_email_template( matalent_get_setting( 'email_admin_body' ), $merge_tags );
			matalent_send_templated_email(
				$admin_to,
				matalent_render_email_template( matalent_get_setting( 'email_admin_subject' ), $merge_tags ),
				$admin_body,
				get_bloginfo( 'name' ),
				''
			);
		} catch ( \Throwable $e ) {
			if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
				error_log( 'Dolcezza Summer Bootcamp: admin email failed for registration #' . $application_id . ': ' . $e->getMessage() );
			}
		}
	}

	// --- Fire post-submission hooks -----------------------------------
	try {
		do_action( 'matalent_application_submitted', $application_id );
	} catch ( \Throwable $e ) {
		if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
			error_log( 'Dolcezza Summer Bootcamp: post-submission action failed for registration #' . $application_id . ': ' . $e->getMessage() );
		}
	}

	// Clear the referral cookie -- it has been attributed to this registration
	// and must not carry over to the next person using the same browser.
	if ( ! headers_sent() ) {
		setcookie( 'matalent_ref', '', time() - YEAR_IN_SECONDS, ( COOKIEPATH ? COOKIEPATH : '/' ), COOKIE_DOMAIN, is_ssl(), true );
	}
	unset( $_COOKIE['matalent_ref'] );

	// Redirect to clean success URL -- no stale params.
	wp_safe_redirect( $apply_url . '?application=success#apply-form' );
	exit;
}
add_action( 'init', 'matalent_handle_application_submit', 20 );

/* ------------------------------------------------------------------
 * SESSION: store/retrieve per-visitor form error data via cookie only.
 * No URL params. The cookie is set early (page view) not mid-request.
 * ------------------------------------------------------------------ */

function matalent_get_form_session_key() {
	if ( ! empty( $_COOKIE['matalent_session'] ) ) {
		$k = sanitize_text_field( wp_unslash( $_COOKIE['matalent_session'] ) );
		if ( preg_match( '/^[A-Za-z0-9]{20}$/', $k ) ) {
			return $k;
		}
	}
	// Generate and store a new key. This path runs on page VIEW (not on
	// POST processing), so headers are not yet sent.
	$key = wp_generate_password( 20, false, false );
	setcookie( 'matalent_session', $key, time() + DAY_IN_SECONDS, ( COOKIEPATH ? COOKIEPATH : '/' ), COOKIE_DOMAIN, is_ssl(), true );
	$_COOKIE['matalent_session'] = $key;
	return $key;
}

function matalent_redirect_with_errors( $apply_url, $errors, $data ) {
	// Write the session key cookie as early as possible during the POST
	// redirect cycle. On PHP + Apache/Nginx, wp_safe_redirect hasn't
	// fired yet so headers are still open at this point.
	$key = matalent_get_form_session_key();
	set_transient( 'matalent_form_errors_' . $key, $errors, 10 * MINUTE_IN_SECONDS );
	set_transient( 'matalent_form_data_' . $key, $data, 10 * MINUTE_IN_SECONDS );
	// Redirect to the clean apply URL with only the error flag.
	wp_safe_redirect( $apply_url . '?application=error#apply-form' );
	exit;
}

function matalent_clear_form_session() {
	$key = matalent_get_form_session_key();
	delete_transient( 'matalent_form_errors_' . $key );
	delete_transient( 'matalent_form_data_' . $key );
}

/* ------------------------------------------------------------------
 * HELPERS
 * ------------------------------------------------------------------ */

function matalent_get_client_ip() {
	// REMOTE_ADDR is set by the web server from the actual TCP connection
	// and cannot be spoofed by the client, unlike the X-Forwarded-For /
	// Client-IP headers (which are only trustworthy behind a known,
	// configured proxy). Use it as the sole source so logged IPs are
	// meaningful for auditing.
	if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		return trim( explode( ',', sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) )[0] );
	}
	return '';
}

function matalent_send_templated_email( $to, $subject, $body, $from_name = '', $from_email = '' ) {
	$from_name  = $from_name  ?: get_bloginfo( 'name' );
	$from_email = $from_email ?: get_option( 'admin_email' );
	$from_name  = preg_replace( '/[<>,\r\n"\'\\\\]/', '', $from_name );
	$from_email = sanitize_email( $from_email );
	$is_html    = ( false !== strpos( $body, '<!DOCTYPE' ) || false !== strpos( $body, '<html' ) );
	$headers    = array(
		'Content-Type: ' . ( $is_html ? 'text/html' : 'text/plain' ) . '; charset=UTF-8',
		'From: ' . $from_name . ' <' . $from_email . '>',
	);
	wp_mail( $to, $subject, $body, $headers );
}

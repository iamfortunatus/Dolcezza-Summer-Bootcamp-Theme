<?php
/**
 * Dolcezza Summer Bootcamp -- Referral Module
 *
 * Lets the site owner create referral codes, assign a payout amount per
 * referral, track how many applications used each code, and turn the
 * whole module on/off from Theme Settings.
 *
 * Data model:
 *  - wp_matalent_referrals: one row per referral code.
 *  - wp_matalent_applications.referral_code: which code (if any) was
 *    used on a given application -- added as a column on that existing
 *    table so usage can be tracked without a separate join table.
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the referral module is currently switched on. Everything
 * else in this file checks this before doing anything user-facing.
 */
function matalent_referral_module_enabled() {
	return (bool) get_option( 'matalent_referral_enabled', false );
}

/**
 * ------------------------------------------------------------------
 * DATABASE: referrals table + the extra column on applications.
 * ------------------------------------------------------------------
 */
function matalent_create_referrals_table() {
	global $wpdb;

	$table_name      = $wpdb->prefix . 'matalent_referrals';
	$charset_collate = $wpdb->get_charset_collate();

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$sql = "CREATE TABLE {$table_name} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		code VARCHAR(40) NOT NULL,
		owner_name VARCHAR(191) NOT NULL,
		owner_email VARCHAR(191) DEFAULT '',
		amount_per_referral DECIMAL(12,2) NOT NULL DEFAULT 0,
		currency VARCHAR(10) NOT NULL DEFAULT 'NGN',
		is_active TINYINT(1) NOT NULL DEFAULT 1,
		created_at DATETIME NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY code (code)
	) {$charset_collate};";

	dbDelta( $sql );

	// Add the referral_code column to the existing applications table,
	// if it isn't already there (dbDelta handles new tables well but
	// column additions to an existing table need an explicit check).
	$applications_table = $wpdb->prefix . 'matalent_applications';
	$column_exists      = $wpdb->get_results(
		$wpdb->prepare(
			"SHOW COLUMNS FROM {$applications_table} LIKE %s",
			'referral_code'
		)
	);

	if ( empty( $column_exists ) ) {
		$wpdb->query( "ALTER TABLE {$applications_table} ADD COLUMN referral_code VARCHAR(40) DEFAULT '' AFTER terms_accepted" );
	}

	update_option( 'matalent_referrals_db_version', MATALENT_VERSION );
}
add_action( 'after_switch_theme', 'matalent_create_referrals_table' );

function matalent_maybe_upgrade_referrals_db() {
	if ( get_option( 'matalent_referrals_db_version' ) !== MATALENT_VERSION ) {
		matalent_create_referrals_table();
	}
}
add_action( 'init', 'matalent_maybe_upgrade_referrals_db', 1 );

/**
 * ------------------------------------------------------------------
 * ADMIN MENU: Referrals screen + the on/off toggle living in it.
 * ------------------------------------------------------------------
 */
function matalent_register_referrals_menu() {
	add_menu_page(
		__( 'Referrals', 'ma-talent' ),
		__( 'Referrals', 'ma-talent' ),
		'manage_options',
		'matalent-referrals',
		'matalent_render_referrals_page',
		'dashicons-tickets-alt',
		26
	);
}
add_action( 'admin_menu', 'matalent_register_referrals_menu' );

/**
 * Handle the enable/disable toggle, posted from the Referrals screen.
 */
function matalent_handle_referral_toggle() {
	if ( empty( $_POST['matalent_referral_toggle_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['matalent_referral_toggle_nonce'] ) ), 'matalent_referral_toggle' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$enabled = ! empty( $_POST['matalent_referral_enabled'] ) ? 1 : 0;
	update_option( 'matalent_referral_enabled', $enabled );

	add_action(
		'admin_notices',
		function () use ( $enabled ) {
			$message = $enabled
				? __( 'Referral module enabled. The Referral ID field now appears on the application form.', 'ma-talent' )
				: __( 'Referral module disabled. The Referral ID field is hidden from the application form.', 'ma-talent' );
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $message ) . '</p></div>';
		}
	);
}
add_action( 'admin_init', 'matalent_handle_referral_toggle' );

/**
 * Handle creating a new referral code.
 */
function matalent_handle_create_referral() {
	if ( empty( $_POST['matalent_create_referral_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['matalent_create_referral_nonce'] ) ), 'matalent_create_referral' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_referrals';

	$owner_name  = isset( $_POST['owner_name'] ) ? sanitize_text_field( wp_unslash( $_POST['owner_name'] ) ) : '';
	$owner_email = isset( $_POST['owner_email'] ) ? sanitize_email( wp_unslash( $_POST['owner_email'] ) ) : '';
	$amount      = isset( $_POST['amount_per_referral'] ) ? (float) wp_unslash( $_POST['amount_per_referral'] ) : 0;
	$currency    = isset( $_POST['currency'] ) ? sanitize_text_field( wp_unslash( $_POST['currency'] ) ) : 'NGN';
	$custom_code = isset( $_POST['custom_code'] ) ? sanitize_text_field( wp_unslash( $_POST['custom_code'] ) ) : '';

	if ( '' === $owner_name ) {
		matalent_add_admin_notice( __( 'Please enter a name for the referral code owner.', 'ma-talent' ), 'error' );
		return;
	}

	$code = '' !== $custom_code ? matalent_normalize_referral_code( $custom_code ) : matalent_generate_referral_code( $owner_name );

	// Make sure the code is unique, regenerating if there's a collision.
	$attempts = 0;
	while ( matalent_referral_code_exists( $code ) && $attempts < 5 ) {
		$code = matalent_generate_referral_code( $owner_name );
		$attempts++;
	}

	if ( matalent_referral_code_exists( $code ) ) {
		matalent_add_admin_notice( __( 'That referral code already exists. Please choose a different one.', 'ma-talent' ), 'error' );
		return;
	}

	$wpdb->insert(
		$table_name,
		array(
			'code'                => $code,
			'owner_name'          => $owner_name,
			'owner_email'         => $owner_email,
			'amount_per_referral' => $amount,
			'currency'            => $currency ? $currency : 'NGN',
			'is_active'           => 1,
			'created_at'          => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%f', '%s', '%d', '%s' )
	);

	matalent_add_admin_notice(
		sprintf(
			/* translators: %s: the generated referral code */
			__( 'Referral code "%s" created.', 'ma-talent' ),
			$code
		),
		'success'
	);
}
add_action( 'admin_init', 'matalent_handle_create_referral' );

/**
 * Handle editing an existing referral code (amount, active status, owner).
 */
function matalent_handle_update_referral() {
	if ( empty( $_POST['matalent_update_referral_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['matalent_update_referral_nonce'] ) ), 'matalent_update_referral' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_referrals';

	$id = isset( $_POST['referral_id'] ) ? absint( $_POST['referral_id'] ) : 0;
	if ( ! $id ) {
		return;
	}

	$owner_name  = isset( $_POST['owner_name'] ) ? sanitize_text_field( wp_unslash( $_POST['owner_name'] ) ) : '';
	$owner_email = isset( $_POST['owner_email'] ) ? sanitize_email( wp_unslash( $_POST['owner_email'] ) ) : '';
	$amount      = isset( $_POST['amount_per_referral'] ) ? (float) wp_unslash( $_POST['amount_per_referral'] ) : 0;
	$currency    = isset( $_POST['currency'] ) ? sanitize_text_field( wp_unslash( $_POST['currency'] ) ) : 'NGN';
	$is_active   = ! empty( $_POST['is_active'] ) ? 1 : 0;

	$wpdb->update(
		$table_name,
		array(
			'owner_name'          => $owner_name,
			'owner_email'         => $owner_email,
			'amount_per_referral' => $amount,
			'currency'            => $currency ? $currency : 'NGN',
			'is_active'           => $is_active,
		),
		array( 'id' => $id ),
		array( '%s', '%s', '%f', '%s', '%d' ),
		array( '%d' )
	);

	matalent_add_admin_notice( __( 'Referral code updated.', 'ma-talent' ), 'success' );
}
add_action( 'admin_init', 'matalent_handle_update_referral' );

/**
 * Handle deleting a referral code.
 */
function matalent_handle_delete_referral() {
	if ( empty( $_GET['matalent_delete_referral'] ) || empty( $_GET['_wpnonce'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'matalent_delete_referral' ) ) {
		return;
	}

	global $wpdb;
	$id = absint( $_GET['matalent_delete_referral'] );
	if ( $id ) {
		$wpdb->delete( $wpdb->prefix . 'matalent_referrals', array( 'id' => $id ), array( '%d' ) );
		matalent_add_admin_notice( __( 'Referral code deleted.', 'ma-talent' ), 'success' );
		wp_safe_redirect( remove_query_arg( array( 'matalent_delete_referral', '_wpnonce' ) ) );
		exit;
	}
}
add_action( 'admin_init', 'matalent_handle_delete_referral' );

/**
 * Small helper to queue an admin notice.
 */
function matalent_add_admin_notice( $message, $type = 'success' ) {
	add_action(
		'admin_notices',
		function () use ( $message, $type ) {
			printf(
				'<div class="notice notice-%s is-dismissible"><p>%s</p></div>',
				esc_attr( $type ),
				esc_html( $message )
			);
		}
	);
}

/**
 * Generate a referral code from the owner's name plus a short random
 * suffix, e.g. "JOHN-4F2A".
 */
function matalent_generate_referral_code( $owner_name ) {
	$base = strtoupper( preg_replace( '/[^A-Za-z]/', '', $owner_name ) );
	$base = substr( $base, 0, 8 );
	if ( '' === $base ) {
		$base = 'REF';
	}
	$suffix = strtoupper( substr( wp_generate_password( 6, false, false ), 0, 4 ) );
	return $base . '-' . $suffix;
}

/**
 * Normalize a manually entered referral code: uppercase, alphanumeric
 * and hyphens only.
 */
function matalent_normalize_referral_code( $code ) {
	$code = strtoupper( sanitize_text_field( $code ) );
	$code = preg_replace( '/[^A-Z0-9\-]/', '', $code );
	return $code;
}

/**
 * ------------------------------------------------------------------
 * REFERRAL LINK: generate a shareable URL for a given code. Points to
 * the home page (not the apply page directly) -- the ?ref=CODE cookie
 * capture below still runs on this page load, so the referral is
 * attributed and auto-filled whenever the visitor eventually applies.
 * ------------------------------------------------------------------
 */
function matalent_get_referral_link( $code ) {
	return add_query_arg( 'ref', rawurlencode( $code ), home_url( '/' ) );
}

/**
 * ------------------------------------------------------------------
 * COOKIE: capture ?ref=CODE on any page load and store it as a
 * 30-day cookie so it auto-fills the application form even if the
 * visitor navigates away and comes back later.
 * ------------------------------------------------------------------
 */
function matalent_capture_referral_cookie() {
	if ( empty( $_GET['ref'] ) ) {
		return;
	}
	$code = matalent_normalize_referral_code( sanitize_text_field( wp_unslash( $_GET['ref'] ) ) );
	if ( '' === $code ) {
		return;
	}
	// Validate the code exists and is active before storing.
	$referral = matalent_get_referral_by_code( $code );
	if ( ! $referral || ! $referral->is_active ) {
		return;
	}
	// Store in a 30-day cookie. setcookie must be called before any output.
	if ( ! headers_sent() ) {
		setcookie( 'matalent_ref', $code, time() + ( 30 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
		$_COOKIE['matalent_ref'] = $code;
	}
}
add_action( 'init', 'matalent_capture_referral_cookie', 5 );

/**
 * Get the referral code stored in the cookie (if any).
 */
function matalent_get_referral_from_cookie() {
	if ( ! empty( $_GET['ref'] ) ) {
		return matalent_normalize_referral_code( sanitize_text_field( wp_unslash( $_GET['ref'] ) ) );
	}
	if ( ! empty( $_COOKIE['matalent_ref'] ) ) {
		return matalent_normalize_referral_code( sanitize_text_field( wp_unslash( $_COOKIE['matalent_ref'] ) ) );
	}
	return '';
}

/**
 * Whether a given code already exists in the referrals table.
 */
function matalent_referral_code_exists( $code ) {
	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_referrals';
	$existing   = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table_name} WHERE code = %s", $code ) );
	return ! empty( $existing );
}

/**
 * Look up a referral code (for validating form submissions). Returns
 * the row object or null. Matching is case-insensitive.
 */
function matalent_get_referral_by_code( $code ) {
	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_referrals';
	$code       = matalent_normalize_referral_code( $code );
	if ( '' === $code ) {
		return null;
	}
	return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table_name} WHERE code = %s", $code ) );
}

/**
 * Count how many applications used a given referral code.
 */
function matalent_count_referral_uses( $code ) {
	global $wpdb;
	$applications_table = $wpdb->prefix . 'matalent_applications';
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$applications_table} WHERE referral_code = %s", $code ) );
}

/**
 * ------------------------------------------------------------------
 * ADMIN UI: the Referrals screen itself.
 * ------------------------------------------------------------------
 */
function matalent_render_referrals_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wpdb;
	$table_name   = $wpdb->prefix . 'matalent_referrals';
	$enabled      = matalent_referral_module_enabled();

	$per_page     = 25;
	$current_page = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$offset       = ( $current_page - 1 ) * $per_page;
	$total        = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table_name}" );
	$total_pages  = (int) ceil( $total / $per_page );

	$referrals = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM {$table_name} ORDER BY created_at DESC LIMIT %d OFFSET %d",
			$per_page,
			$offset
		)
	);

	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Referral Program', 'ma-talent' ); ?></h1>

		<div class="card" style="max-width:680px;padding:16px 20px;margin-top:16px;">
			<form method="post" action="">
				<?php wp_nonce_field( 'matalent_referral_toggle', 'matalent_referral_toggle_nonce' ); ?>
				<label style="font-size:14px;font-weight:600;">
					<input type="checkbox" name="matalent_referral_enabled" value="1" <?php checked( $enabled ); ?> onchange="this.form.submit()">
					<?php esc_html_e( 'Enable the referral program', 'ma-talent' ); ?>
				</label>
				<p class="description">
					<?php esc_html_e( 'When enabled, a "Referral ID" field appears on the application form (optional, near the end). When disabled, the field is hidden everywhere and no validation runs.', 'ma-talent' ); ?>
				</p>
			</form>
		</div>

		<?php if ( ! $enabled ) : ?>
			<div class="notice notice-warning" style="margin-top:16px;"><p><?php esc_html_e( 'The referral module is currently disabled. Codes below are preserved, but the form field is hidden and codes are not being tracked on new applications.', 'ma-talent' ); ?></p></div>
		<?php endif; ?>

		<h2 style="margin-top:32px;"><?php esc_html_e( 'Create a Referral Code', 'ma-talent' ); ?></h2>
		<form method="post" action="" style="max-width:680px;">
			<?php wp_nonce_field( 'matalent_create_referral', 'matalent_create_referral_nonce' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="owner_name"><?php esc_html_e( 'Referrer name', 'ma-talent' ); ?></label></th>
					<td><input type="text" class="regular-text" id="owner_name" name="owner_name" required></td>
				</tr>
				<tr>
					<th scope="row"><label for="owner_email"><?php esc_html_e( 'Referrer email (optional)', 'ma-talent' ); ?></label></th>
					<td><input type="email" class="regular-text" id="owner_email" name="owner_email"></td>
				</tr>
				<tr>
					<th scope="row"><label for="amount_per_referral"><?php esc_html_e( 'Amount per referral', 'ma-talent' ); ?></label></th>
					<td>
						<input type="number" step="0.01" min="0" id="amount_per_referral" name="amount_per_referral" value="0">
						<input type="text" name="currency" value="NGN" style="width:70px;" maxlength="6">
						<p class="description"><?php esc_html_e( 'How much this person is owed for each application that uses their code.', 'ma-talent' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="custom_code"><?php esc_html_e( 'Custom code (optional)', 'ma-talent' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="custom_code" name="custom_code" placeholder="<?php esc_attr_e( 'Leave blank to auto-generate', 'ma-talent' ); ?>">
						<p class="description"><?php esc_html_e( 'Letters, numbers, and hyphens only. Leave blank to generate one automatically.', 'ma-talent' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Create Referral Code', 'ma-talent' ) ); ?>
		</form>

		<h2 style="margin-top:32px;"><?php esc_html_e( 'All Referral Codes', 'ma-talent' ); ?></h2>

		<?php if ( empty( $referrals ) ) : ?>
			<p><?php esc_html_e( 'No referral codes yet. Create one above.', 'ma-talent' ); ?></p>
		<?php else : ?>
			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Code', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Referral Link', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Referrer', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Amount / Referral', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Uses', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Total Owed', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Status', 'ma-talent' ); ?></th>
						<th><?php esc_html_e( 'Actions', 'ma-talent' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $referrals as $referral ) : ?>
						<?php
						$uses         = matalent_count_referral_uses( $referral->code );
						$total_owed   = $uses * (float) $referral->amount_per_referral;
						$referral_url = matalent_get_referral_link( $referral->code );
						$delete_url   = wp_nonce_url(
							add_query_arg( 'matalent_delete_referral', $referral->id ),
							'matalent_delete_referral'
						);
						?>
						<tr>
							<td><code><?php echo esc_html( $referral->code ); ?></code></td>
							<td>
								<div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
									<input type="text"
										id="matalent-ref-link-<?php echo esc_attr( $referral->id ); ?>"
										value="<?php echo esc_attr( $referral_url ); ?>"
										readonly
										style="flex:1;min-width:160px;max-width:300px;font-size:12px;padding:4px 6px;border:1px solid #c3c4c7;border-radius:3px;background:#f9f9f9;cursor:pointer;"
										onclick="this.select();">
									<button type="button"
										class="button button-small matalent-copy-ref-btn"
										data-target="matalent-ref-link-<?php echo esc_attr( $referral->id ); ?>"
										data-url="<?php echo esc_attr( $referral_url ); ?>">
										&#128203; <?php esc_html_e( 'Copy', 'ma-talent' ); ?>
									</button>
								</div>
							</td>
							<td>
								<?php echo esc_html( $referral->owner_name ); ?>
								<?php if ( $referral->owner_email ) : ?>
									<br><a href="mailto:<?php echo esc_attr( $referral->owner_email ); ?>"><?php echo esc_html( $referral->owner_email ); ?></a>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( number_format( (float) $referral->amount_per_referral, 2 ) . ' ' . $referral->currency ); ?></td>
							<td><?php echo esc_html( $uses ); ?></td>
							<td><strong><?php echo esc_html( number_format( $total_owed, 2 ) . ' ' . $referral->currency ); ?></strong></td>
							<td>
								<?php if ( $referral->is_active ) : ?>
									<span style="color:#1a7d3a;font-weight:600;"><?php esc_html_e( 'Active', 'ma-talent' ); ?></span>
								<?php else : ?>
									<span style="color:#999;"><?php esc_html_e( 'Inactive', 'ma-talent' ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<button type="button" class="button button-small matalent-edit-referral-btn" data-id="<?php echo esc_attr( $referral->id ); ?>"><?php esc_html_e( 'Edit', 'ma-talent' ); ?></button>
								<a href="<?php echo esc_url( $delete_url ); ?>" class="button button-small" onclick="return confirm('<?php echo esc_js( __( 'Delete this referral code? This cannot be undone.', 'ma-talent' ) ); ?>');"> <?php esc_html_e( 'Delete', 'ma-talent' ); ?></a>
							</td>
						</tr>
						<tr class="matalent-edit-referral-row" id="matalent-edit-row-<?php echo esc_attr( $referral->id ); ?>" style="display:none;">
							<td colspan="8" style="background:#f6f7f7;">
								<form method="post" action="" style="padding:12px 4px;">
									<?php wp_nonce_field( 'matalent_update_referral', 'matalent_update_referral_nonce' ); ?>
									<input type="hidden" name="referral_id" value="<?php echo esc_attr( $referral->id ); ?>">
									<table class="form-table" role="presentation" style="margin:0;">
										<tr>
											<th scope="row"><?php esc_html_e( 'Referrer name', 'ma-talent' ); ?></th>
											<td><input type="text" class="regular-text" name="owner_name" value="<?php echo esc_attr( $referral->owner_name ); ?>"></td>
										</tr>
										<tr>
											<th scope="row"><?php esc_html_e( 'Referrer email', 'ma-talent' ); ?></th>
											<td><input type="email" class="regular-text" name="owner_email" value="<?php echo esc_attr( $referral->owner_email ); ?>"></td>
										</tr>
										<tr>
											<th scope="row"><?php esc_html_e( 'Amount / referral', 'ma-talent' ); ?></th>
											<td>
												<input type="number" step="0.01" min="0" name="amount_per_referral" value="<?php echo esc_attr( $referral->amount_per_referral ); ?>">
												<input type="text" name="currency" value="<?php echo esc_attr( $referral->currency ); ?>" style="width:70px;" maxlength="6">
											</td>
										</tr>
										<tr>
											<th scope="row"><?php esc_html_e( 'Active', 'ma-talent' ); ?></th>
											<td><label><input type="checkbox" name="is_active" value="1" <?php checked( $referral->is_active ); ?>> <?php esc_html_e( 'Code can be used on new applications', 'ma-talent' ); ?></label></td>
										</tr>
									</table>
									<?php submit_button( __( 'Update', 'ma-talent' ), 'secondary', 'submit', false ); ?>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php if ( $total_pages > 1 ) : ?>
				<div class="tablenav bottom"><div class="tablenav-pages">
					<?php
					echo wp_kses_post( paginate_links( array(
						'base'      => add_query_arg( 'paged', '%#%' ),
						'format'    => '',
						'prev_text' => '&laquo;',
						'next_text' => '&raquo;',
						'total'     => $total_pages,
						'current'   => $current_page,
					) ) );
					?>
				</div></div>
			<?php endif; ?>

		<?php endif; ?>
	</div>

	<script>
	document.addEventListener('DOMContentLoaded', function () {

		// Edit row toggle
		document.querySelectorAll('.matalent-edit-referral-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var id = btn.getAttribute('data-id');
				var row = document.getElementById('matalent-edit-row-' + id);
				if (row) {
					row.style.display = row.style.display === 'none' ? '' : 'none';
				}
			});
		});

		// Copy referral link to clipboard
		document.querySelectorAll('.matalent-copy-ref-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var url = btn.getAttribute('data-url');
				var original = btn.innerHTML;

				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( url ).then(function () {
						btn.innerHTML = '&#10003; Copied!';
						btn.style.color = '#1a7d3a';
						setTimeout(function () {
							btn.innerHTML = original;
							btn.style.color = '';
						}, 2000);
					});
				} else {
					// Fallback for older browsers
					var inputId = btn.getAttribute('data-target');
					var input = document.getElementById( inputId );
					if ( input ) {
						input.select();
						document.execCommand('copy');
						btn.innerHTML = '&#10003; Copied!';
						btn.style.color = '#1a7d3a';
						setTimeout(function () {
							btn.innerHTML = original;
							btn.style.color = '';
						}, 2000);
					}
				}
			});
		});

	});
	</script>
	<?php
}

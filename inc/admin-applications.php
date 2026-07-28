<?php
/**
 * Dolcezza Summer Bootcamp -- Admin: view, inspect, and manage registrations
 *
 * Adds a top-level admin menu page that lists every row in
 * wp_matalent_applications, newest first, with CSV export, a full
 * detail view per registration, and the ability to delete a
 * registration entirely.
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the admin menu page.
 */
function matalent_register_admin_menu() {
	add_menu_page(
		__( 'Registrations', 'ma-talent' ),
		__( 'Registrations', 'ma-talent' ),
		'manage_options',
		'matalent-applications',
		'matalent_render_applications_page',
		'dashicons-welcome-learn-more',
		25
	);
}
add_action( 'admin_menu', 'matalent_register_admin_menu' );

/**
 * Handle CSV export, before any HTML is sent.
 */
function matalent_maybe_export_csv() {
	if ( empty( $_GET['page'] ) || 'matalent-applications' !== $_GET['page'] ) {
		return;
	}
	if ( empty( $_GET['matalent_export'] ) || 'csv' !== $_GET['matalent_export'] ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'matalent_export_csv' ) ) {
		wp_die( esc_html__( 'Security check failed. Please reload the registrations page and try exporting again.', 'ma-talent' ) );
	}

	global $wpdb;
	$table = $wpdb->prefix . 'matalent_applications';

	// Apply the same filters as the list view.
	$f_search    = isset( $_GET['s'] )               ? sanitize_text_field( wp_unslash( $_GET['s'] ) )               : '';
	$f_track     = isset( $_GET['f_track'] )         ? sanitize_text_field( wp_unslash( $_GET['f_track'] ) )         : '';
	$f_gender    = isset( $_GET['f_gender'] )        ? sanitize_text_field( wp_unslash( $_GET['f_gender'] ) )        : '';
	$f_device    = isset( $_GET['f_device'] )        ? sanitize_text_field( wp_unslash( $_GET['f_device'] ) )        : '';
	$f_internet  = isset( $_GET['f_internet'] )      ? sanitize_text_field( wp_unslash( $_GET['f_internet'] ) )      : '';
	$f_referral  = isset( $_GET['f_referral'] )      ? sanitize_text_field( wp_unslash( $_GET['f_referral'] ) )      : '';
	$f_referral_code = isset( $_GET['f_referral_code'] ) ? sanitize_text_field( wp_unslash( $_GET['f_referral_code'] ) ) : '';

	$where  = array( '1=1' );
	$params = array();

	if ( $f_search ) {
		$like    = '%' . $wpdb->esc_like( $f_search ) . '%';
		$where[] = '( student_name LIKE %s OR guardian_name LIKE %s OR guardian_email LIKE %s OR registration_id LIKE %s )';
		$params  = array_merge( $params, array( $like, $like, $like, $like ) );
	}
	if ( $f_track )    { $where[] = 'track = %s';               $params[] = $f_track; }
	if ( $f_gender )   { $where[] = 'student_gender = %s';       $params[] = $f_gender; }
	if ( $f_device )   { $where[] = 'device_type = %s';          $params[] = $f_device; }
	if ( $f_internet ) { $where[] = 'internet_confirmed = %s';   $params[] = $f_internet; }
	if ( 'with' === $f_referral )    { $where[] = "referral_code != '' AND referral_code IS NOT NULL"; }
	elseif ( 'without' === $f_referral ) { $where[] = "( referral_code = '' OR referral_code IS NULL )"; }
	if ( $f_referral_code ) { $where[] = 'referral_code LIKE %s'; $params[] = '%' . $wpdb->esc_like( $f_referral_code ) . '%'; }

	$where_sql = implode( ' AND ', $where );
	$sql       = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY submitted_at DESC";
	$rows      = $params
		? $wpdb->get_results( $wpdb->prepare( $sql, ...$params ), ARRAY_A )
		: $wpdb->get_results( $sql, ARRAY_A );

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=matalent-registrations-' . gmdate( 'Y-m-d' ) . '.csv' );

	$output = fopen( 'php://output', 'w' );
	// UTF-8 BOM so Excel opens it correctly.
	fwrite( $output, "\xEF\xBB\xBF" );

	$headers = array(
		'ID', 'Registration ID', 'Status', 'Submitted At',
		'Student Name', 'Date of Birth', 'Age', 'Gender', 'School Name', 'Grade Level',
		'Student Phone', 'Student Email', 'State / City',
		'Guardian Name', 'Guardian Relationship', 'Guardian Phone', 'Guardian Email', 'Emergency Contact',
		'Track', 'Cohort Start',
		'Device Type', 'Internet Confirmed', 'Referral Source',
		'Consent Name', 'Consent Signature', 'Consent Date', 'Consent Accepted',
		'Referral Code', 'IP Address',
	);
	fputcsv( $output, $headers );

	$col_map = array(
		'id', 'registration_id', 'registration_status', 'submitted_at',
		'student_name', 'student_dob', 'student_age', 'student_gender', 'school_name', 'grade_level',
		'student_phone', 'student_email', 'state_city',
		'guardian_name', 'guardian_relationship', 'guardian_phone', 'guardian_email', 'emergency_contact',
		'track', 'cohort_start',
		'device_type', 'internet_confirmed', 'referral_source',
		'consent_name', 'consent_signature', 'consent_date', 'consent_accepted',
		'referral_code', 'ip_address',
	);

	foreach ( $rows as $row ) {
		$line = array();
		foreach ( $col_map as $col ) {
			$line[] = $row[ $col ] ?? '';
		}
		fputcsv( $output, $line );
	}

	if ( empty( $rows ) ) {
		fputcsv( $output, array( 'No registrations match the current filters.' ) );
	}

	fclose( $output );
	exit;
}
add_action( 'admin_init', 'matalent_maybe_export_csv' );

/**
 * Handle deleting a single registration. Runs on admin_init so it can
 * redirect cleanly before any HTML has been sent.
 */
function matalent_maybe_delete_application() {
	if ( empty( $_GET['page'] ) || 'matalent-applications' !== $_GET['page'] ) {
		return;
	}
	if ( empty( $_GET['matalent_delete_application'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'matalent_delete_application' ) ) {
		wp_die( esc_html__( 'Security check failed. Please go back to the registrations list and try again.', 'ma-talent' ) );
	}

	global $wpdb;
	$id = absint( $_GET['matalent_delete_application'] );

	if ( $id ) {
		$table_name = $wpdb->prefix . 'matalent_applications';
		$wpdb->delete( $table_name, array( 'id' => $id ), array( '%d' ) );

		add_action(
			'admin_notices',
			function () {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Registration deleted.', 'ma-talent' ) . '</p></div>';
			}
		);
	}

	wp_safe_redirect( remove_query_arg( array( 'matalent_delete_application', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'matalent_maybe_delete_application' );

/**
 * Router: show either the list view or a single registration's detail
 * view, depending on whether ?view_application=ID is present.
 */
function matalent_render_applications_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! empty( $_GET['view_application'] ) ) {
		matalent_render_application_detail( absint( $_GET['view_application'] ) );
		return;
	}

	matalent_render_applications_list();
}

/**
 * The list view: a table of every registration, newest first, with
 * pagination, a link to view full details, and a delete link.
 */
function matalent_render_applications_list() {
	global $wpdb;
	$table = $wpdb->prefix . 'matalent_applications';

	/* ------ read all active filter params ------ */
	$f_search    = isset( $_GET['s'] )               ? sanitize_text_field( wp_unslash( $_GET['s'] ) )               : '';
	$f_track     = isset( $_GET['f_track'] )         ? sanitize_text_field( wp_unslash( $_GET['f_track'] ) )         : '';
	$f_gender    = isset( $_GET['f_gender'] )        ? sanitize_text_field( wp_unslash( $_GET['f_gender'] ) )        : '';
	$f_device    = isset( $_GET['f_device'] )        ? sanitize_text_field( wp_unslash( $_GET['f_device'] ) )        : '';
	$f_internet  = isset( $_GET['f_internet'] )      ? sanitize_text_field( wp_unslash( $_GET['f_internet'] ) )      : '';
	$f_referral  = isset( $_GET['f_referral'] )      ? sanitize_text_field( wp_unslash( $_GET['f_referral'] ) )      : '';
	$f_referral_code = isset( $_GET['f_referral_code'] ) ? sanitize_text_field( wp_unslash( $_GET['f_referral_code'] ) ) : '';
	$per_page    = 25;
	$current_page = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$offset      = ( $current_page - 1 ) * $per_page;

	/* ------ build dynamic WHERE clause ------ */
	$where   = array( '1=1' );
	$params  = array();

	if ( $f_search ) {
		$like     = '%' . $wpdb->esc_like( $f_search ) . '%';
		$where[]  = '( student_name LIKE %s OR guardian_name LIKE %s OR guardian_email LIKE %s OR registration_id LIKE %s )';
		$params   = array_merge( $params, array( $like, $like, $like, $like ) );
	}
	if ( $f_track ) {
		$where[]  = 'track = %s';
		$params[] = $f_track;
	}
	if ( $f_gender ) {
		$where[]  = 'student_gender = %s';
		$params[] = $f_gender;
	}
	if ( $f_device ) {
		$where[]  = 'device_type = %s';
		$params[] = $f_device;
	}
	if ( $f_internet ) {
		$where[]  = 'internet_confirmed = %s';
		$params[] = $f_internet;
	}
	if ( 'with' === $f_referral ) {
		$where[] = "referral_code != '' AND referral_code IS NOT NULL";
	} elseif ( 'without' === $f_referral ) {
		$where[] = "( referral_code = '' OR referral_code IS NULL )";
	}
	if ( $f_referral_code ) {
		$where[]  = 'referral_code LIKE %s';
		$params[] = '%' . $wpdb->esc_like( $f_referral_code ) . '%';
	}

	$where_sql = implode( ' AND ', $where );

	/* ------ counts for summary cards ------ */
	$total_all = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );

	$track_choices = matalent_track_options();
	$track_counts  = array();
	foreach ( $track_choices as $track_label ) {
		$track_counts[ $track_label ] = (int) $wpdb->get_var(
			$wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE track = %s", $track_label )
		);
	}

	/* ------ filtered count + rows ------ */
	$count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
	$total     = (int) ( $params ? $wpdb->get_var( $wpdb->prepare( $count_sql, ...$params ) ) : $wpdb->get_var( $count_sql ) );
	$total_pages = max( 1, (int) ceil( $total / $per_page ) );

	$data_sql = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY submitted_at DESC LIMIT %d OFFSET %d";
	$data_params = array_merge( $params, array( $per_page, $offset ) );
	$rows = $wpdb->get_results( $wpdb->prepare( $data_sql, ...$data_params ) );

	/* ------ distinct values for filter dropdowns ------ */
	$all_tracks  = $wpdb->get_col( "SELECT DISTINCT track FROM {$table} WHERE track != '' ORDER BY track ASC" );
	$gender_choices = matalent_gender_options();
	$device_choices = matalent_device_options();

	/* ------ export URL (carries active filters) ------ */
	$export_args = array_filter( array(
		'page'            => 'matalent-applications',
		'matalent_export' => 'csv',
		's'               => $f_search,
		'f_track'         => $f_track,
		'f_gender'        => $f_gender,
		'f_device'        => $f_device,
		'f_internet'      => $f_internet,
		'f_referral'      => $f_referral,
		'f_referral_code' => $f_referral_code,
	) );
	$export_url = wp_nonce_url( add_query_arg( $export_args, admin_url( 'admin.php' ) ), 'matalent_export_csv' );

	$any_filter = $f_search || $f_track || $f_gender || $f_device || $f_internet || $f_referral || $f_referral_code;
	$clear_url  = admin_url( 'admin.php?page=matalent-applications' );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Registrations', 'ma-talent' ); ?></h1>
		<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action">&#11015; <?php esc_html_e( 'Export CSV', 'ma-talent' ); ?></a>
		<hr class="wp-header-end">

		<!-- Summary cards -->
		<div style="display:flex;gap:12px;flex-wrap:wrap;margin:14px 0 20px;">
			<?php
			$cards   = array();
			$cards[] = array( 'label' => 'Total Registrations', 'val' => $total_all, 'color' => '#08143c', 'filter' => '' );
			$track_colors = array( '#2271b1', '#8244a7', '#1a7d3a' );
			$i = 0;
			foreach ( $track_counts as $track_label => $track_val ) {
				$cards[] = array(
					'label'  => $track_label,
					'val'    => $track_val,
					'color'  => $track_colors[ $i % count( $track_colors ) ],
					'filter' => $track_label,
				);
				$i++;
			}
			foreach ( $cards as $card ) :
				$href = $card['filter']
					? admin_url( 'admin.php?page=matalent-applications&f_track=' . rawurlencode( $card['filter'] ) )
					: $clear_url;
			?>
			<a href="<?php echo esc_url( $href ); ?>" style="text-decoration:none;">
				<div style="background:#fff;border:1px solid #c3c4c7;border-left:4px solid <?php echo esc_attr( $card['color'] ); ?>;border-radius:3px;padding:10px 18px;min-width:110px;">
					<div style="font-size:26px;font-weight:800;color:<?php echo esc_attr( $card['color'] ); ?>;"><?php echo esc_html( $card['val'] ); ?></div>
					<div style="font-size:12px;color:#6b7280;"><?php echo esc_html( $card['label'] ); ?></div>
				</div>
			</a>
			<?php endforeach; ?>
		</div>

		<!-- Filter form -->
		<form method="get" action="" style="background:#fff;border:1px solid #c3c4c7;border-radius:4px;padding:14px 16px;margin-bottom:16px;">
			<input type="hidden" name="page" value="matalent-applications">
			<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:flex-end;">

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Search</label>
					<input type="text" name="s" value="<?php echo esc_attr( $f_search ); ?>" placeholder="Student, guardian, email, Reg. ID..." style="width:210px;"></div>

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Track</label>
					<select name="f_track">
						<option value="">All tracks</option>
						<?php foreach ( $all_tracks as $t ) : ?>
							<option value="<?php echo esc_attr( $t ); ?>" <?php selected( $f_track, $t ); ?>><?php echo esc_html( $t ); ?></option>
						<?php endforeach; ?>
					</select></div>

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Gender</label>
					<select name="f_gender">
						<option value="">Any</option>
						<?php foreach ( $gender_choices as $g_label ) : ?>
							<option value="<?php echo esc_attr( $g_label ); ?>" <?php selected( $f_gender, $g_label ); ?>><?php echo esc_html( $g_label ); ?></option>
						<?php endforeach; ?>
					</select></div>

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Device</label>
					<select name="f_device">
						<option value="">Any</option>
						<?php foreach ( $device_choices as $d_label ) : ?>
							<option value="<?php echo esc_attr( $d_label ); ?>" <?php selected( $f_device, $d_label ); ?>><?php echo esc_html( $d_label ); ?></option>
						<?php endforeach; ?>
					</select></div>

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Internet Confirmed</label>
					<select name="f_internet">
						<option value="">Any</option>
						<option value="yes" <?php selected( $f_internet, 'yes' ); ?>>Yes</option>
						<option value="no" <?php selected( $f_internet, 'no' ); ?>>No</option>
					</select></div>

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Referral Code</label>
					<input type="text" name="f_referral_code" value="<?php echo esc_attr( $f_referral_code ); ?>" placeholder="e.g. JOHN-4F2A" style="width:120px;"></div>

				<div><label style="display:block;font-size:11px;font-weight:600;margin-bottom:3px;color:#50575e;">Referral</label>
					<select name="f_referral">
						<option value="">Any</option>
						<option value="with" <?php selected( $f_referral, 'with' ); ?>>Has referral</option>
						<option value="without" <?php selected( $f_referral, 'without' ); ?>>No referral</option>
					</select></div>

				<div style="padding-bottom:1px;">
					<button type="submit" class="button button-primary">Filter</button>
					<?php if ( $any_filter ) : ?>
						<a href="<?php echo esc_url( $clear_url ); ?>" class="button">Clear</a>
					<?php endif; ?>
				</div>
			</div>
		</form>

		<p style="margin:0 0 10px;color:#50575e;font-size:13px;">
			<?php
			if ( $any_filter ) {
				printf( '<strong>%d</strong> of %d registrations match your filters.', (int) $total, (int) $total_all );
			} else {
				printf( '<strong>%d</strong> total registrations.', (int) $total_all );
			}
			?>
		</p>

		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th style="width:110px;"><?php esc_html_e( 'Registration ID', 'ma-talent' ); ?></th>
					<th style="width:80px;"><?php esc_html_e( 'Status', 'ma-talent' ); ?></th>
					<th style="width:95px;"><?php esc_html_e( 'Submitted', 'ma-talent' ); ?></th>
					<th style="width:150px;"><?php esc_html_e( 'Student Name', 'ma-talent' ); ?></th>
					<th style="width:50px;"><?php esc_html_e( 'Age', 'ma-talent' ); ?></th>
					<th style="width:130px;"><?php esc_html_e( 'Track', 'ma-talent' ); ?></th>
					<th style="width:140px;"><?php esc_html_e( 'Guardian Name', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Guardian Phone / Email', 'ma-talent' ); ?></th>
					<th style="width:110px;"><?php esc_html_e( 'Location', 'ma-talent' ); ?></th>
					<th style="width:80px;"><?php esc_html_e( 'Internet', 'ma-talent' ); ?></th>
					<th style="width:90px;"><?php esc_html_e( 'Actions', 'ma-talent' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="11" style="padding:20px;">
						<?php echo $any_filter ? esc_html__( 'No registrations match your filters.', 'ma-talent' ) : esc_html__( 'No registrations yet.', 'ma-talent' ); ?>
					</td></tr>
				<?php else : ?>
					<?php
					foreach ( $rows as $row ) :
						$view_url = add_query_arg( array( 'page' => 'matalent-applications', 'view_application' => $row->id ), admin_url( 'admin.php' ) );
						$del_url  = wp_nonce_url( add_query_arg( array( 'page' => 'matalent-applications', 'matalent_delete_application' => $row->id ), admin_url( 'admin.php' ) ), 'matalent_delete_application' );
						$status   = ! empty( $row->registration_status ) ? $row->registration_status : 'registered';
					?>
					<tr>
						<td><code style="font-size:11px;"><?php echo ! empty( $row->registration_id ) ? esc_html( $row->registration_id ) : '--'; ?></code></td>
						<td><span style="color:#1a7d3a;font-weight:600;text-transform:capitalize;font-size:12px;"><?php echo esc_html( $status ); ?></span></td>
						<td style="font-size:12px;"><?php echo esc_html( mysql2date( 'F j \a\t g:ia', $row->submitted_at ) ); ?></td>
						<td><a href="<?php echo esc_url( $view_url ); ?>"><strong><?php echo esc_html( $row->student_name ); ?></strong></a></td>
						<td style="font-size:12px;"><?php echo esc_html( $row->student_age ); ?></td>
						<td style="font-size:12px;"><?php echo esc_html( $row->track ); ?></td>
						<td style="font-size:12px;"><?php echo esc_html( $row->guardian_name ); ?></td>
						<td style="word-break:break-all;font-size:12px;">
							<?php echo esc_html( $row->guardian_phone ); ?><br>
							<a href="mailto:<?php echo esc_attr( $row->guardian_email ); ?>"><?php echo esc_html( $row->guardian_email ); ?></a>
						</td>
						<td style="font-size:12px;"><?php echo esc_html( $row->state_city ); ?></td>
						<td style="font-size:12px;text-transform:capitalize;"><?php echo esc_html( $row->internet_confirmed ); ?></td>
						<td>
							<a href="<?php echo esc_url( $view_url ); ?>" class="button button-small">View</a>
							<a href="<?php echo esc_url( $del_url ); ?>" class="button button-small" style="color:#b32d2e;" onclick="return confirm('Delete this registration?');">&#10005;</a>
						</td>
					</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php if ( $total_pages > 1 ) : ?>
		<div class="tablenav bottom"><div class="tablenav-pages" style="float:none;text-align:left;padding:8px 0;">
			<?php
			$paginate_args = array_filter( array(
				'page'            => 'matalent-applications',
				's'               => $f_search,
				'f_track'         => $f_track,
				'f_gender'        => $f_gender,
				'f_device'        => $f_device,
				'f_internet'      => $f_internet,
				'f_referral'      => $f_referral,
				'f_referral_code' => $f_referral_code,
			) );
			echo wp_kses_post( paginate_links( array(
				'base'    => add_query_arg( array_merge( $paginate_args, array( 'paged' => '%#%' ) ), admin_url( 'admin.php' ) ),
				'format'  => '',
				'total'   => $total_pages,
				'current' => $current_page,
			) ) );
			?>
		</div></div>
		<?php endif; ?>

	</div>
	<?php
}

/**
 * The detail view: every field captured for a single registration,
 * laid out as a readable record, with Delete and Back actions.
 */
function matalent_render_application_detail( $id ) {
	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_applications';

	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table_name} WHERE id = %d", $id ) );

	$list_url = remove_query_arg( 'view_application' );

	if ( ! $row ) {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Registration Not Found', 'ma-talent' ); ?></h1>
			<p><?php esc_html_e( 'This registration may have already been deleted.', 'ma-talent' ); ?></p>
			<a href="<?php echo esc_url( $list_url ); ?>" class="button"><?php esc_html_e( '&larr; Back to all registrations', 'ma-talent' ); ?></a>
		</div>
		<?php
		return;
	}

	$delete_url = wp_nonce_url(
		add_query_arg(
			array(
				'page'                        => 'matalent-applications',
				'matalent_delete_application' => $row->id,
			),
			admin_url( 'admin.php' )
		),
		'matalent_delete_application'
	);

	$groups = array(
		__( 'Student Information', 'ma-talent' ) => array(
			array( 'label' => __( 'Full Name', 'ma-talent' ), 'value' => $row->student_name, 'type' => 'text' ),
			array( 'label' => __( 'Date of Birth', 'ma-talent' ), 'value' => $row->student_dob, 'type' => 'text' ),
			array( 'label' => __( 'Age', 'ma-talent' ), 'value' => $row->student_age, 'type' => 'text' ),
			array( 'label' => __( 'Gender', 'ma-talent' ), 'value' => $row->student_gender, 'type' => 'text' ),
			array( 'label' => __( 'School Name', 'ma-talent' ), 'value' => $row->school_name, 'type' => 'text' ),
			array( 'label' => __( 'Class / Grade Level', 'ma-talent' ), 'value' => $row->grade_level, 'type' => 'text' ),
			array( 'label' => __( 'Student Phone', 'ma-talent' ), 'value' => $row->student_phone ? $row->student_phone : __( 'Not provided', 'ma-talent' ), 'type' => 'text' ),
			array( 'label' => __( 'Student Email', 'ma-talent' ), 'value' => $row->student_email ? $row->student_email : __( 'Not provided', 'ma-talent' ), 'type' => $row->student_email ? 'email' : 'text' ),
			array( 'label' => __( 'State / City of Residence', 'ma-talent' ), 'value' => $row->state_city, 'type' => 'text' ),
		),
		__( 'Parent or Guardian Information', 'ma-talent' ) => array(
			array( 'label' => __( 'Full Name', 'ma-talent' ), 'value' => $row->guardian_name, 'type' => 'text' ),
			array( 'label' => __( 'Relationship to Student', 'ma-talent' ), 'value' => $row->guardian_relationship, 'type' => 'text' ),
			array( 'label' => __( 'Phone Number', 'ma-talent' ), 'value' => $row->guardian_phone, 'type' => 'text' ),
			array( 'label' => __( 'Email Address', 'ma-talent' ), 'value' => $row->guardian_email, 'type' => 'email' ),
			array( 'label' => __( 'Emergency Contact', 'ma-talent' ), 'value' => $row->emergency_contact ? $row->emergency_contact : __( 'Not provided', 'ma-talent' ), 'type' => 'text' ),
		),
		__( 'Track Selection', 'ma-talent' ) => array(
			array( 'label' => __( 'Track', 'ma-talent' ), 'value' => $row->track, 'type' => 'text' ),
			array( 'label' => __( 'Cohort Start', 'ma-talent' ), 'value' => $row->cohort_start, 'type' => 'text' ),
		),
		__( 'Access and Availability', 'ma-talent' ) => array(
			array( 'label' => __( 'Device to be Used', 'ma-talent' ), 'value' => $row->device_type, 'type' => 'text' ),
			array( 'label' => __( 'Stable Internet on Saturdays', 'ma-talent' ), 'value' => 'yes' === $row->internet_confirmed ? __( 'Yes', 'ma-talent' ) : __( 'No', 'ma-talent' ), 'type' => 'text' ),
			array( 'label' => __( 'How They Heard About Us', 'ma-talent' ), 'value' => $row->referral_source ? $row->referral_source : __( 'Not provided', 'ma-talent' ), 'type' => 'text' ),
		),
		__( 'Consent and Declaration', 'ma-talent' ) => array(
			array( 'label' => __( 'Parent/Guardian Name', 'ma-talent' ), 'value' => $row->consent_name, 'type' => 'text' ),
			array( 'label' => __( 'Signature', 'ma-talent' ), 'value' => $row->consent_signature, 'type' => 'text' ),
			array( 'label' => __( 'Date', 'ma-talent' ), 'value' => $row->consent_date, 'type' => 'text' ),
			array( 'label' => __( 'Consent Accepted', 'ma-talent' ), 'value' => $row->consent_accepted ? __( 'Yes', 'ma-talent' ) : __( 'No', 'ma-talent' ), 'type' => 'text' ),
		),
	);

	if ( ! empty( $row->referral_code ) ) {
		$groups[ __( 'Referral', 'ma-talent' ) ] = array(
			array( 'label' => __( 'Referral code used', 'ma-talent' ), 'value' => $row->referral_code, 'type' => 'text' ),
		);
	}

	$groups[ __( 'Submission Details', 'ma-talent' ) ] = array(
		array( 'label' => __( 'Record ID', 'ma-talent' ), 'value' => '#' . $row->id, 'type' => 'text' ),
		array( 'label' => __( 'Registration ID', 'ma-talent' ), 'value' => ! empty( $row->registration_id ) ? $row->registration_id : __( 'Not assigned', 'ma-talent' ), 'type' => 'text' ),
		array( 'label' => __( 'Registration Status', 'ma-talent' ), 'value' => ! empty( $row->registration_status ) ? ucfirst( $row->registration_status ) : 'Registered', 'type' => 'text' ),
		array( 'label' => __( 'Submitted', 'ma-talent' ), 'value' => mysql2date( 'F j, Y \a\t g:ia', $row->submitted_at ), 'type' => 'text' ),
		array( 'label' => __( 'IP address', 'ma-talent' ), 'value' => $row->ip_address ? $row->ip_address : '--', 'type' => 'text' ),
	);

	?>
	<div class="wrap">
		<h1 class="wp-heading-inline">
			<?php echo esc_html( $row->student_name ); ?>
		</h1>
		<a href="<?php echo esc_url( $list_url ); ?>" class="page-title-action"><?php esc_html_e( '&larr; Back to all registrations', 'ma-talent' ); ?></a>
		<a href="<?php echo esc_url( $delete_url ); ?>" class="page-title-action" style="color:#b32d2e;" onclick="return confirm('<?php echo esc_js( __( 'Delete this registration? This cannot be undone.', 'ma-talent' ) ); ?>');"><?php esc_html_e( 'Delete Registration', 'ma-talent' ); ?></a>
		<hr class="wp-header-end">

		<div style="max-width:760px;">
			<?php foreach ( $groups as $group_title => $fields ) : ?>
				<div class="card" style="max-width:100%;margin-top:16px;padding:16px 20px;">
					<h2 style="font-size:14px;text-transform:uppercase;letter-spacing:0.5px;color:#646970;margin:0 0 12px;"><?php echo esc_html( $group_title ); ?></h2>
					<table class="form-table" role="presentation" style="margin:0;">
						<?php foreach ( $fields as $field ) : ?>
							<tr>
								<th scope="row" style="width:220px;padding:10px 10px 10px 0;"><?php echo esc_html( $field['label'] ); ?></th>
								<td style="padding:10px 0;">
									<?php if ( 'email' === $field['type'] ) : ?>
										<a href="mailto:<?php echo esc_attr( $field['value'] ); ?>"><?php echo esc_html( $field['value'] ); ?></a>
									<?php elseif ( 'multiline' === $field['type'] ) : ?>
										<span style="white-space:pre-wrap;"><?php echo esc_html( $field['value'] ); ?></span>
									<?php else : ?>
										<?php echo esc_html( $field['value'] ); ?>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

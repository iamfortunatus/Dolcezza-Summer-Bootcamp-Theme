<?php
/**
 * Template Name: Apply Page (Registration Form)
 *
 * The Dolcezza Summer Bootcamp registration form: student information,
 * parent/guardian information, track selection, access and availability,
 * and consent and declaration -- in that order, matching the program's
 * registration form structure.
 *
 * Assign this template to a page (e.g. "Register") from the Page
 * Attributes panel in the block editor, or it is used automatically
 * as the fallback /apply/ URL via matalent_get_apply_page_url().
 *
 * @package MA_Talent
 */

get_header();

$session_key = matalent_get_form_session_key();
$errors      = get_transient( 'matalent_form_errors_' . $session_key );
$old         = get_transient( 'matalent_form_data_' . $session_key );
$errors      = is_array( $errors ) ? $errors : array();
$old         = is_array( $old ) ? $old : array();

// Delete transients immediately after reading.
if ( ! empty( $errors ) || ! empty( $old ) ) {
	delete_transient( 'matalent_form_errors_' . $session_key );
	delete_transient( 'matalent_form_data_' . $session_key );
}

$status = isset( $_GET['application'] ) ? sanitize_text_field( wp_unslash( $_GET['application'] ) ) : '';

// Nonce retry: page was cached with a stale nonce — just show a gentle nudge.
if ( 'nonce_retry' === $status ) {
	$status = 'error';
	if ( empty( $errors ) ) {
		$errors = array( 'general' => __( 'Something went wrong. Your form has been reset — please fill it in and submit again.', 'ma-talent' ) );
	}
}

// Allow the track to be pre-selected via ?track=... from the front page CTAs.
$preselected_track = isset( $_GET['track'] ) ? sanitize_text_field( wp_unslash( $_GET['track'] ) ) : '';
if ( $preselected_track && ! isset( $old['track'] ) ) {
	$old['track'] = $preselected_track;
}
?>

<section class="apply-hero">
	<div class="container">
		<h1><?php echo esc_html( matalent_get_setting( 'apply_heading' ) ); ?></h1>
		<p><?php echo esc_html( matalent_get_setting( 'apply_subtext' ) ); ?></p>
	</div>
</section>

<?php if ( 'success' === $status ) : ?>
<div class="matalent-modal-overlay" id="matalent-success-modal" role="dialog" aria-modal="true" aria-labelledby="matalent-success-modal-title">
	<div class="matalent-modal">
		<div class="matalent-modal-icon">
			<svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
				<circle cx="28" cy="28" r="28" fill="#FF7A3D"/>
				<path d="M17 29L24 36L39 20" stroke="#211447" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</div>
		<h2 id="matalent-success-modal-title"><?php echo esc_html( matalent_get_setting( 'apply_success_title' ) ); ?></h2>
		<p><?php echo esc_html( matalent_get_setting( 'apply_success_text' ) ); ?></p>
		<button type="button" class="btn btn--primary matalent-modal-close"><?php esc_html_e( 'Done', 'ma-talent' ); ?></button>
	</div>
</div>
<?php endif; ?>

<section class="apply-section" id="apply-form">
	<div class="container">
		<div class="apply-form">

			<?php if ( ! empty( $errors ) ) : ?>
				<div class="form-feedback form-feedback--error">
					<strong><?php esc_html_e( 'Please fix the following before submitting:', 'ma-talent' ); ?></strong>
					<ul>
						<?php foreach ( $errors as $error_message ) : ?>
							<li><?php echo esc_html( $error_message ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php
			// Submit straight back to the current page; the `init` hook in
			// inc/form-handler.php intercepts the POST before any output.
			?>
			<form method="post" action="<?php echo esc_url( get_permalink() ); ?>" novalidate>
		<!-- Simple form-load token: proves the HTML was rendered, not injected blindly. -->
		<input type="hidden" name="matalent_action" value="matalent_submit_application">
		<input type="hidden" name="matalent_token" value="<?php echo esc_attr( matalent_get_apply_token() ); ?>">
		<?php // matalent_get_apply_token() returns an HMAC-derived value (see functions.php) — // unguessable without the site's secret keys, and stable for 24h so it // survives full-page caching without a real wp_nonce's "session expired" issue. ?>

				<!-- Honeypot field — hidden from real users via CSS, bots tend to fill every field. -->
				<div style="position:absolute;left:-9999px;" aria-hidden="true">
					<label for="matalent_website">Website</label>
					<input type="text" id="matalent_website" name="matalent_website" tabindex="-1" autocomplete="off">
				</div>

					<!-- ============== 1. STUDENT INFORMATION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '1. Student Information', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="student_name"><?php esc_html_e( 'Full Name of Student', 'ma-talent' ); ?> <span class="req">*</span></label>
							<input type="text" id="student_name" name="student_name" value="<?php echo matalent_old( $old, 'student_name' ); ?>" required>
						</div>

						<div class="field-row">
							<div class="field">
								<label for="student_dob"><?php esc_html_e( 'Date of Birth', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="date" id="student_dob" name="student_dob" value="<?php echo matalent_old( $old, 'student_dob' ); ?>" required>
							</div>
							<div class="field">
								<label for="student_age"><?php esc_html_e( 'Age (13 to 18)', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="number" id="student_age" name="student_age" min="13" max="18" value="<?php echo matalent_old( $old, 'student_age' ); ?>" required>
							</div>
						</div>

						<div class="field">
							<label><?php esc_html_e( 'Gender', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid" style="grid-template-columns:repeat(3,1fr);">
								<?php foreach ( matalent_gender_options() as $value => $label ) : ?>
									<label class="radio-option">
										<input type="radio" name="student_gender" value="<?php echo esc_attr( $value ); ?>" <?php echo matalent_old_selected( $old, 'student_gender', $value ); ?> required>
										<?php echo esc_html( $label ); ?>
									</label>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="field-row">
							<div class="field">
								<label for="school_name"><?php esc_html_e( 'School Name', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="text" id="school_name" name="school_name" value="<?php echo matalent_old( $old, 'school_name' ); ?>" required>
							</div>
							<div class="field">
								<label for="grade_level"><?php esc_html_e( 'Class or Grade Level', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="text" id="grade_level" name="grade_level" value="<?php echo matalent_old( $old, 'grade_level' ); ?>" required>
							</div>
						</div>

						<div class="field-row">
							<div class="field">
								<label for="student_phone"><?php esc_html_e( 'Student Phone Number (if any)', 'ma-talent' ); ?></label>
								<input type="tel" id="student_phone" name="student_phone" value="<?php echo matalent_old( $old, 'student_phone' ); ?>">
							</div>
							<div class="field">
								<label for="student_email"><?php esc_html_e( 'Student Email Address (if any)', 'ma-talent' ); ?></label>
								<input type="email" id="student_email" name="student_email" value="<?php echo matalent_old( $old, 'student_email' ); ?>">
							</div>
						</div>

						<div class="field">
							<label for="state_city"><?php esc_html_e( 'State and City of Residence', 'ma-talent' ); ?> <span class="req">*</span></label>
							<input type="text" id="state_city" name="state_city" value="<?php echo matalent_old( $old, 'state_city' ); ?>" required>
						</div>
					</div>

					<!-- ============== 2. PARENT OR GUARDIAN INFORMATION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '2. Parent or Guardian Information', 'ma-talent' ); ?></span>
						<p class="field-hint" style="margin-bottom:16px;"><?php esc_html_e( 'Since this program is for teenagers aged 13 to 18, a parent or guardian must provide contact details and consent below.', 'ma-talent' ); ?></p>

						<div class="field">
							<label for="guardian_name"><?php esc_html_e( 'Full Name of Parent or Guardian', 'ma-talent' ); ?> <span class="req">*</span></label>
							<input type="text" id="guardian_name" name="guardian_name" value="<?php echo matalent_old( $old, 'guardian_name' ); ?>" required>
						</div>

						<div class="field">
							<label for="guardian_relationship"><?php esc_html_e( 'Relationship to Student', 'ma-talent' ); ?> <span class="req">*</span></label>
							<select id="guardian_relationship" name="guardian_relationship" required>
								<option value=""><?php esc_html_e( '— Select relationship —', 'ma-talent' ); ?></option>
								<?php foreach ( matalent_relationship_options() as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matalent_old( $old, 'guardian_relationship' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div class="field-row">
							<div class="field">
								<label for="guardian_phone"><?php esc_html_e( 'Parent or Guardian Phone Number', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="tel" id="guardian_phone" name="guardian_phone" value="<?php echo matalent_old( $old, 'guardian_phone' ); ?>" required>
							</div>
							<div class="field">
								<label for="guardian_email"><?php esc_html_e( 'Parent or Guardian Email Address', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="email" id="guardian_email" name="guardian_email" value="<?php echo matalent_old( $old, 'guardian_email' ); ?>" required>
							</div>
						</div>

						<div class="field">
							<label for="emergency_contact"><?php esc_html_e( 'Alternative or Emergency Contact Number', 'ma-talent' ); ?></label>
							<input type="tel" id="emergency_contact" name="emergency_contact" value="<?php echo matalent_old( $old, 'emergency_contact' ); ?>">
						</div>
					</div>

					<!-- ============== 3. TRACK SELECTION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '3. Track Selection', 'ma-talent' ); ?></span>

						<div class="field">
							<label><?php esc_html_e( 'Please select only one track.', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid">
								<?php foreach ( matalent_track_options() as $value => $label ) : ?>
									<label class="radio-option">
										<input type="radio" name="track" value="<?php echo esc_attr( $value ); ?>" <?php echo matalent_old_selected( $old, 'track', $value ); ?> required>
										<?php echo esc_html( $label ); ?>
									</label>
								<?php endforeach; ?>
							</div>
							<p class="field-hint"><?php esc_html_e( 'The student will stay on this track for all five sessions — tracks cannot be changed after registration.', 'ma-talent' ); ?></p>
						</div>
					</div>

					<!-- ============== 4. ACCESS AND AVAILABILITY ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '4. Access and Availability', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="device_type"><?php esc_html_e( 'Device to be Used', 'ma-talent' ); ?> <span class="req">*</span></label>
							<select id="device_type" name="device_type" required>
								<option value=""><?php esc_html_e( '— Select a device —', 'ma-talent' ); ?></option>
								<?php foreach ( matalent_device_options() as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matalent_old( $old, 'device_type' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div class="field">
							<label><?php esc_html_e( 'Confirm Access to Stable Internet on Saturdays', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid" style="grid-template-columns:1fr 1fr;">
								<label class="radio-option">
									<input type="radio" name="internet_confirmed" value="yes" <?php echo matalent_old_selected( $old, 'internet_confirmed', 'yes' ); ?> required>
									<?php esc_html_e( 'Yes, confirmed', 'ma-talent' ); ?>
								</label>
								<label class="radio-option">
									<input type="radio" name="internet_confirmed" value="no" <?php echo matalent_old_selected( $old, 'internet_confirmed', 'no' ); ?>>
									<?php esc_html_e( 'Not sure yet', 'ma-talent' ); ?>
								</label>
							</div>
						</div>

						<div class="field">
							<label for="referral_source"><?php esc_html_e( 'How Did You Hear About Dolcezza Summer Bootcamp', 'ma-talent' ); ?></label>
							<select id="referral_source" name="referral_source">
								<option value=""><?php esc_html_e( '— Select an option —', 'ma-talent' ); ?></option>
								<?php foreach ( matalent_referral_source_options() as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matalent_old( $old, 'referral_source' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<?php if ( matalent_referral_module_enabled() ) : ?>
					<!-- ============== REFERRAL ID (optional, shown only while the referral module is enabled) ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( 'Referral', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="referral_code"><?php esc_html_e( 'Referral ID', 'ma-talent' ); ?></label>
							<input type="text" id="referral_code" name="referral_code"
								value="<?php
									// On validation replay use the submitted value; on fresh load use cookie/URL.
									if ( $old ) {
										echo esc_attr( matalent_old( $old, 'referral_code' ) );
									} elseif ( function_exists( 'matalent_get_referral_from_cookie' ) ) {
										echo esc_attr( matalent_get_referral_from_cookie() );
									}
								?>"
								placeholder="<?php esc_attr_e( 'e.g. JOHN-4F2A', 'ma-talent' ); ?>">
							<p class="field-hint"><?php esc_html_e( 'If someone referred you, enter their referral ID here. Optional — leave blank if you don\'t have one.', 'ma-talent' ); ?></p>
						</div>
					</div>
					<?php endif; ?>

					<!-- ============== 5. CONSENT AND DECLARATION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '5. Consent and Declaration', 'ma-talent' ); ?></span>

						<p class="consent-line">
							<?php
							printf(
								/* translators: %s: cohort date */
								esc_html__( 'I confirm that the information provided above is correct, and I give permission for the student named above to take part in Dolcezza Summer Bootcamp, a free virtual program running every Saturday from %s, 10am to 12pm.', 'ma-talent' ),
								esc_html( matalent_get_setting( 'cohort_date' ) )
							);
							?>
						</p>

						<div class="field-row">
							<div class="field">
								<label for="consent_name"><?php esc_html_e( 'Name of Parent or Guardian Giving Consent', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="text" id="consent_name" name="consent_name" value="<?php echo matalent_old( $old, 'consent_name' ); ?>" required>
							</div>
							<div class="field">
								<label for="consent_signature"><?php esc_html_e( 'Signature (type full name)', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="text" id="consent_signature" name="consent_signature" value="<?php echo matalent_old( $old, 'consent_signature' ); ?>" required>
							</div>
						</div>

						<div class="field">
							<label for="consent_date"><?php esc_html_e( 'Date', 'ma-talent' ); ?> <span class="req">*</span></label>
							<input type="date" id="consent_date" name="consent_date" value="<?php echo matalent_old( $old, 'consent_date' ) ?: esc_attr( gmdate( 'Y-m-d' ) ); ?>" required>
						</div>

						<div class="field">
							<label class="checkbox-option">
								<input type="checkbox" id="consent_accepted" name="consent_accepted" value="1" <?php checked( matalent_old( $old, 'consent_accepted' ), '1' ); ?> required>
								<?php esc_html_e( 'I have read the declaration above and give my consent.', 'ma-talent' ); ?>
							</label>
						</div>
					</div>

					<div class="apply-submit-row">
						<button type="submit" class="btn btn--primary" id="mat-apply-btn"><?php esc_html_e( 'Register Free Now', 'ma-talent' ); ?></button>
					</div>

				</form>

		</div>
	</div>
</section>

<style>
.mat-field-error{display:block;margin-top:5px;font-size:13px;color:#c0392b;font-weight:500;}
.mat-field-invalid input,.mat-field-invalid select,.mat-field-invalid textarea{border-color:#c0392b!important;background:#fff8f8!important;}
.mat-field-invalid .radio-grid{outline:2px solid #c0392b;outline-offset:4px;border-radius:4px;}
</style>

<script>
(function(){
var form=document.querySelector('.apply-section form');
if(!form)return;

var rules=[
  {name:'student_name',          type:'text',     msg:"Student's full name is required."},
  {name:'student_dob',           type:'text',     msg:'Date of birth is required.'},
  {name:'student_age',           type:'text',     msg:'Age must be between 13 and 18.'},
  {name:'student_gender',        type:'radio',    msg:"Please select the student's gender."},
  {name:'school_name',           type:'text',     msg:'School name is required.'},
  {name:'grade_level',           type:'text',     msg:'Class or grade level is required.'},
  {name:'state_city',            type:'text',     msg:'State and city of residence is required.'},
  {name:'guardian_name',         type:'text',     msg:"Parent or guardian's full name is required."},
  {name:'guardian_relationship', type:'select',   msg:'Please select the relationship to the student.'},
  {name:'guardian_phone',        type:'text',     msg:"Parent or guardian's phone number is required."},
  {name:'guardian_email',        type:'email',    msg:'A valid parent or guardian email address is required.'},
  {name:'track',                 type:'radio',    msg:'Please choose one track.'},
  {name:'device_type',           type:'select',   msg:'Please select the device the student will use.'},
  {name:'internet_confirmed',    type:'radio',    msg:'Please confirm access to stable internet on Saturdays.'},
  {name:'consent_name',          type:'text',     msg:'Name of parent or guardian giving consent is required.'},
  {name:'consent_signature',     type:'text',     msg:'Signature is required.'},
  {name:'consent_date',          type:'text',     msg:'Date is required.'},
  {name:'consent_accepted',      type:'checkbox', msg:'You must confirm your consent to register the student.'},
];

function getEl(name,type){
  if(type==='radio')return form.querySelector('input[name="'+name+'"]');
  return form.querySelector('[name="'+name+'"]');
}
function getWrap(name,type){
  var el=getEl(name,type);
  if(!el)return null;
  return el.closest('.field')||el.parentElement;
}
function getValue(name,type){
  if(type==='radio'){
    var c=form.querySelector('input[name="'+name+'"]:checked');
    return c?c.value.trim():'';
  }
  if(type==='checkbox'){
    var cb=form.querySelector('input[name="'+name+'"]');
    return cb&&cb.checked?'1':'';
  }
  var el=form.querySelector('[name="'+name+'"]');
  return el?el.value.trim():'';
}
function validEmail(v){return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);}

function showErr(name,type,msg){
  var w=getWrap(name,type);
  if(!w)return;
  w.classList.add('mat-field-invalid');
  if(w.querySelector('.mat-field-error'))return;
  var s=document.createElement('span');
  s.className='mat-field-error';
  s.setAttribute('role','alert');
  s.textContent=msg;
  var rg=w.querySelector('.radio-grid');
  var a=rg||w.querySelector('select,textarea,input[type="text"],input[type="email"],input[type="tel"],input[type="date"],input[type="number"]');
  if(a&&a.parentNode)a.parentNode.insertBefore(s,a.nextSibling);
  else w.appendChild(s);
}
function clearErr(name,type){
  var w=getWrap(name,type);
  if(!w)return;
  w.classList.remove('mat-field-invalid');
  var e=w.querySelector('.mat-field-error');
  if(e)e.remove();
}

rules.forEach(function(r){
  if(r.type==='radio'){
    form.querySelectorAll('input[name="'+r.name+'"]').forEach(function(el){
      el.addEventListener('change',function(){clearErr(r.name,r.type);});
    });
  } else {
    var el=form.querySelector('[name="'+r.name+'"]');
    if(el){
      el.addEventListener('input',function(){clearErr(r.name,r.type);});
      el.addEventListener('change',function(){clearErr(r.name,r.type);});
    }
  }
});

form.addEventListener('submit',function(e){
  var first=null;
  rules.forEach(function(r){
    if(!getEl(r.name,r.type))return;
    clearErr(r.name,r.type);
    var v=getValue(r.name,r.type);
    var bad=!v||(r.type==='email'&&!validEmail(v));
    var msg=r.msg;
    if(r.type==='email'&&v&&!validEmail(v))msg='Please enter a valid email address.';
    if(bad){showErr(r.name,r.type,msg);if(!first)first=r;}
  });
  if(first){
    e.preventDefault();
    var w=getWrap(first.name,first.type);
    if(w){
      w.scrollIntoView({behavior:'smooth',block:'center'});
      var f=w.querySelector('select,textarea,input');
      if(f)f.focus();
    }
  }
});
})();
</script>

<?php
get_footer();

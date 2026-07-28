<?php
/**
 * The front page template for the Dolcezza Summer Bootcamp.
 *
 * Every piece of copy on this page is pulled from matalent_get_setting(),
 * which is editable from Appearance > Theme Settings. Defaults live in
 * inc/theme-settings.php so the page still looks complete before anyone
 * touches the settings screen.
 *
 * @package MA_Talent
 */

get_header();

$hero_bg_image = matalent_get_setting( 'hero_bg_image' );

$hero_heading   = matalent_get_setting( 'hero_heading' );
$hero_highlight = matalent_get_setting( 'hero_heading_highlight' );
if ( $hero_highlight && false !== strpos( $hero_heading, $hero_highlight ) ) {
	$hero_heading_html = esc_html( $hero_highlight );
	$parts             = explode( $hero_highlight, $hero_heading, 2 );
	$hero_heading_html = esc_html( $parts[0] ) . '<span class="accent">' . esc_html( $hero_highlight ) . '</span>' . esc_html( $parts[1] );
} else {
	$hero_heading_html = esc_html( $hero_heading );
}

$track_icons = array(
	'dashicons-editor-code',
	'dashicons-chart-line',
	'dashicons-art',
);
?>

<!-- ============================= HERO ============================= -->
<section class="hero" id="home" <?php if ( $hero_bg_image ) : ?>style="background-image:url(<?php echo esc_url( $hero_bg_image ); ?>);"<?php endif; ?>>
	<div class="hero-overlay"></div>
	<div class="container hero-columns">
		<div class="hero-copy">
			<span class="hero-badge"><?php echo wp_kses_post( matalent_get_setting( 'hero_badge_text' ) ); ?></span>
			<h1><?php echo wp_kses_post( $hero_heading_html ); ?></h1>
			<p class="hero-lead"><?php echo esc_html( matalent_get_setting( 'hero_subtext' ) ); ?></p>

			<div class="hero-actions">
				<a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>" class="btn btn--primary"><?php echo esc_html( matalent_get_setting( 'hero_button_text' ) ); ?></a>
				<a href="#about" class="btn btn--outline"><?php echo esc_html( matalent_get_setting( 'hero_secondary_button_text' ) ); ?></a>
			</div>

			<div class="hero-tags">
				<span class="hero-tag hero-tag--a"><?php echo esc_html( matalent_get_setting( 'hero_tag_1' ) ); ?></span>
				<span class="hero-tag hero-tag--b"><?php echo esc_html( matalent_get_setting( 'hero_tag_2' ) ); ?></span>
			</div>
		</div>

		<div class="hero-visual" aria-hidden="true">
			<div class="hero-visual-card">
				<span class="hero-visual-label">Pick your path this summer</span>
				<div class="hero-track-chip hero-track-chip--1">
					<span class="hero-track-chip-icon dashicons dashicons-editor-code"></span>
					<span>Web Development</span>
				</div>
				<div class="hero-track-chip hero-track-chip--2">
					<span class="hero-track-chip-icon dashicons dashicons-chart-line"></span>
					<span>Finance and Investing</span>
				</div>
				<div class="hero-track-chip hero-track-chip--3">
					<span class="hero-track-chip-icon dashicons dashicons-art"></span>
					<span>Product Design (UI/UX)</span>
				</div>
				<div class="hero-visual-schedule">
					<div class="hero-visual-dots">
						<span></span><span></span><span></span><span></span><span></span>
					</div>
					<span class="hero-visual-schedule-label">5 Saturdays &middot; Aug 8 &rarr; Sep 5</span>
				</div>
				<span class="hero-visual-badge">100% Free</span>
			</div>
		</div>
	</div>
</section>

<!-- ============================= STAT RAIL ============================= -->
<section class="stat-rail">
	<div class="container stat-rail-grid">
		<?php for ( $s = 1; $s <= 4; $s++ ) : ?>
			<div class="stat">
				<div class="stat-number"><?php echo esc_html( matalent_get_setting( "stat_{$s}_number" ) ); ?></div>
				<div class="stat-label"><?php echo esc_html( matalent_get_setting( "stat_{$s}_label" ) ); ?></div>
			</div>
		<?php endfor; ?>
	</div>
</section>

<!-- ============================= ABOUT ============================= -->
<section class="about-program" id="about">
	<div class="container">
		<div class="about-program-inner">
			<div class="about-program-text">
				<span class="eyebrow"><?php echo esc_html( matalent_get_setting( 'about_eyebrow' ) ); ?></span>
				<h2><?php echo esc_html( matalent_get_setting( 'about_heading' ) ); ?></h2>
				<p><?php echo esc_html( matalent_get_setting( 'about_paragraph_1' ) ); ?></p>
				<p><?php echo esc_html( matalent_get_setting( 'about_paragraph_2' ) ); ?></p>
			</div>

			<div class="quick-facts">
				<?php
				$quick_facts = array(
					array(
						'icon'  => 'dashicons-groups',
						'label' => matalent_get_setting( 'about_fee_label_value' ),
						'value' => matalent_get_setting( 'about_fee_value_full' ),
					),
					array(
						'icon'  => 'dashicons-money-alt',
						'label' => matalent_get_setting( 'about_fee_label_cover' ),
						'value' => matalent_get_setting( 'about_fee_value_cover' ),
					),
					array(
						'icon'  => 'dashicons-laptop',
						'label' => matalent_get_setting( 'about_fee_label_pay' ),
						'value' => matalent_get_setting( 'about_fee_value_pay' ),
						'sub'   => matalent_get_setting( 'about_fee_sublabel' ),
					),
					array(
						'icon'  => 'dashicons-networking',
						'label' => matalent_get_setting( 'about_stat_1_label' ),
						'value' => matalent_get_setting( 'about_stat_1_number' ),
					),
					array(
						'icon'  => 'dashicons-calendar-alt',
						'label' => matalent_get_setting( 'about_stat_2_label' ),
						'value' => matalent_get_setting( 'about_stat_2_number' ),
					),
					array(
						'icon'  => 'dashicons-video-alt3',
						'label' => matalent_get_setting( 'about_stat_3_label' ),
						'value' => matalent_get_setting( 'about_stat_3_number' ),
					),
				);
				foreach ( $quick_facts as $qi => $fact ) :
					?>
					<div class="quick-fact quick-fact--<?php echo esc_attr( ( $qi % 3 ) + 1 ); ?>">
						<span class="quick-fact-icon dashicons <?php echo esc_attr( $fact['icon'] ); ?>"></span>
						<span class="quick-fact-value"><?php echo esc_html( $fact['value'] ); ?></span>
						<span class="quick-fact-label"><?php echo esc_html( $fact['label'] ); ?></span>
						<?php if ( ! empty( $fact['sub'] ) ) : ?>
							<span class="quick-fact-sub"><?php echo esc_html( $fact['sub'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ========================= PROGRAM BACKGROUND (optional) ========================= -->
<?php
$bg_p1 = matalent_get_setting( 'bg_paragraph_1' );
$bg_p2 = matalent_get_setting( 'bg_paragraph_2' );
$bg_p3 = matalent_get_setting( 'bg_paragraph_3' );
if ( $bg_p1 || $bg_p2 || $bg_p3 ) :
?>
<section class="program-background-section" style="background:var(--paper);padding:64px 0;">
	<div class="container" style="max-width:800px;margin:0 auto;padding:0 24px;">
		<span class="eyebrow" style="display:block;margin-bottom:12px;"><?php echo esc_html( matalent_get_setting( 'bg_eyebrow' ) ); ?></span>
		<?php if ( $bg_p1 ) : ?>
			<p style="font-size:16px;line-height:1.75;color:#374151;margin:0 0 20px;"><?php echo esc_html( $bg_p1 ); ?></p>
		<?php endif; ?>
		<?php if ( $bg_p2 ) : ?>
			<p style="font-size:16px;line-height:1.75;color:#374151;margin:0 0 20px;"><?php echo esc_html( $bg_p2 ); ?></p>
		<?php endif; ?>
		<?php if ( $bg_p3 ) : ?>
			<p style="font-size:16px;line-height:1.75;color:#374151;margin:0 0 20px;"><?php echo esc_html( $bg_p3 ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<!-- ============================= PROGRAM BENEFITS ============================= -->
<section class="why-section" id="why">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow eyebrow--pill"><?php echo esc_html( matalent_get_setting( 'why_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'why_heading' ) ); ?></h2>
		</div>

		<div class="why-grid">
			<?php
			$why_icons = array( 'dashicons-money-alt', 'dashicons-cloud', 'dashicons-calendar-alt', 'dashicons-networking', 'dashicons-video-alt3', 'dashicons-awards' );
			for ( $i = 1; $i <= 6; $i++ ) :
				?>
				<div class="why-card">
					<div class="why-card-top">
						<div class="why-icon"><span class="dashicons <?php echo esc_attr( $why_icons[ $i - 1 ] ); ?>"></span></div>
						<span class="why-card-num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
					</div>
					<h3><?php echo esc_html( matalent_get_setting( "why_card_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( matalent_get_setting( "why_card_{$i}_text" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= TRACKS ============================= -->
<section class="tracks-section" id="tracks">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow eyebrow--pill"><?php echo esc_html( matalent_get_setting( 'tracks_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'tracks_heading' ) ); ?></h2>
			<p><?php echo esc_html( matalent_get_setting( 'tracks_subtext' ) ); ?></p>
		</div>

		<div class="tracks-grid tracks-grid--three">
			<?php for ( $t = 1; $t <= 3; $t++ ) : ?>
				<?php
				$track_image = matalent_get_setting( "track_{$t}_image" );
				$track_title = matalent_get_setting( "track_{$t}_title" );
				$track_slug  = sanitize_title( $track_title );
				?>
				<article class="track-card track-card--<?php echo esc_attr( $t ); ?>">
					<?php if ( $track_image ) : ?>
						<img src="<?php echo esc_url( $track_image ); ?>" alt="<?php echo esc_attr( $track_title ); ?>" loading="lazy">
					<?php else : ?>
						<div class="track-placeholder">
							<span class="dashicons <?php echo esc_attr( $track_icons[ $t - 1 ] ); ?>"></span>
						</div>
					<?php endif; ?>
					<div class="track-body">
						<span class="track-eyebrow"><?php echo esc_html( sprintf( __( 'TRACK %02d', 'ma-talent' ), $t ) ); ?></span>
						<h3><?php echo esc_html( $track_title ); ?></h3>
						<p class="track-desc"><?php echo esc_html( matalent_get_setting( "track_{$t}_desc" ) ); ?></p>
						<ul class="track-skills">
							<li><?php echo esc_html( matalent_get_setting( "track_{$t}_skill_1" ) ); ?></li>
							<li><?php echo esc_html( matalent_get_setting( "track_{$t}_skill_2" ) ); ?></li>
							<li><?php echo esc_html( matalent_get_setting( "track_{$t}_skill_3" ) ); ?></li>
						</ul>
						<a href="<?php echo esc_url( add_query_arg( 'track', $track_slug, matalent_get_apply_page_url() ) ); ?>" class="btn btn--dark btn--sm"><?php esc_html_e( 'Apply for this track', 'ma-talent' ); ?></a>
					</div>
				</article>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= PROGRAM GOALS ============================= -->
<section class="goals-section" id="goals">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow eyebrow--pill"><?php echo esc_html( matalent_get_setting( 'ledger_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'ledger_heading' ) ); ?></h2>
			<p><?php echo esc_html( matalent_get_setting( 'ledger_subtext' ) ); ?></p>
		</div>

		<div class="goals-grid">
			<?php
			$goal_icons = array( 'dashicons-hammer', 'dashicons-smiley', 'dashicons-lightbulb', 'dashicons-groups', 'dashicons-awards' );
			for ( $i = 1; $i <= 5; $i++ ) :
				?>
				<div class="goal-card">
					<span class="goal-num"><?php echo esc_html( sprintf( '0%d', $i ) ); ?></span>
					<div class="goal-icon"><span class="dashicons <?php echo esc_attr( $goal_icons[ $i - 1 ] ); ?>"></span></div>
					<h3><?php echo esc_html( matalent_get_setting( "scholarship_{$i}" ) ); ?></h3>
					<p><?php echo esc_html( matalent_get_setting( "scholarship_{$i}_desc" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= HOW IT WORKS (STEP-BY-STEP) ============================= -->
<section class="how-section">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow eyebrow--pill"><?php echo esc_html( matalent_get_setting( 'timeline_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'timeline_heading' ) ); ?></h2>
		</div>

		<div class="how-steps">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<div class="how-step">
					<span class="how-step-num"><?php echo esc_html( sprintf( '%02d', $i ) ); ?></span>
					<div class="how-step-body">
						<h3><?php echo esc_html( matalent_get_setting( "timeline_{$i}_title" ) ); ?></h3>
						<p><?php echo esc_html( matalent_get_setting( "timeline_{$i}_text" ) ); ?></p>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= PROGRAMME SCHEDULE ============================= -->
<section class="schedule-section" id="schedule">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow eyebrow--pill"><?php echo esc_html( matalent_get_setting( 'schedule_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'schedule_heading' ) ); ?></h2>
		</div>

		<div class="session-strip">
			<?php
			$sessions = array(
				array( 'num' => 1, 'date' => 'Aug 8' ),
				array( 'num' => 2, 'date' => 'Aug 15' ),
				array( 'num' => 3, 'date' => 'Aug 22' ),
				array( 'num' => 4, 'date' => 'Aug 29' ),
				array( 'num' => 5, 'date' => 'Sep 5' ),
			);
			foreach ( $sessions as $session ) :
				?>
				<div class="session-chip">
					<span class="session-chip-num"><?php echo esc_html( sprintf( __( 'Session %d', 'ma-talent' ), $session['num'] ) ); ?></span>
					<span class="session-chip-date"><?php echo esc_html( $session['date'] ); ?></span>
				</div>
				<?php if ( $session['num'] < 5 ) : ?><span class="session-arrow" aria-hidden="true">&#8594;</span><?php endif; ?>
			<?php endforeach; ?>
		</div>

		<div class="schedule-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<div class="schedule-item">
					<span class="schedule-label"><?php echo esc_html( matalent_get_setting( "schedule_{$i}_label" ) ); ?></span>
					<p class="schedule-value"><?php echo esc_html( matalent_get_setting( "schedule_{$i}_value" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= FAQ ============================= -->
<section class="faq-section" id="faq">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow eyebrow--pill"><?php echo esc_html( matalent_get_setting( 'faq_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'faq_heading' ) ); ?></h2>
		</div>

		<div class="faq-list">
			<?php for ( $i = 1; $i <= 9; $i++ ) : ?>
				<?php $question = matalent_get_setting( "faq_{$i}_q" ); ?>
				<?php if ( $question ) : ?>
					<details class="faq-item">
						<summary><?php echo esc_html( $question ); ?></summary>
						<p><?php echo esc_html( matalent_get_setting( "faq_{$i}_a" ) ); ?></p>
					</details>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= CLOSING CTA ============================= -->
<section class="closing-cta">
	<div class="container closing-cta-inner">
		<span class="eyebrow eyebrow--pill eyebrow--on-navy"><?php echo esc_html( matalent_get_setting( 'closing_eyebrow' ) ); ?></span>
		<h2><?php echo esc_html( matalent_get_setting( 'closing_heading' ) ); ?></h2>
		<p><?php echo esc_html( matalent_get_setting( 'closing_text' ) ); ?></p>

		<div class="closing-checklist">
			<?php for ( $c = 1; $c <= 4; $c++ ) : ?>
				<span class="closing-check-item">
					<span class="dashicons dashicons-yes-alt"></span>
					<?php echo esc_html( matalent_get_setting( "closing_check_{$c}" ) ); ?>
				</span>
			<?php endfor; ?>
		</div>

		<a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>" class="btn btn--primary"><?php echo esc_html( matalent_get_setting( 'closing_button_text' ) ); ?></a>
	</div>
</section>

<?php
get_footer();

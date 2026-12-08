<?php
/**
 * Plugin Name: Everwell Clinic Website
 * Description: A code-first demonstration homepage for the fictional Everwell Clinic.
 * Version: 1.1.0
 * Author: Portfolio Demonstration
 * Text Domain: everwell-clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SEO metadata for the fictional Everwell Clinic demonstration.
 *
 * If a dedicated SEO plugin is active, let it own titles and social metadata
 * to avoid duplicate tags.
 */
function everwell_clinic_has_seo_plugin() {
	return (
		defined( 'WPSEO_VERSION' ) ||
		defined( 'RANK_MATH_VERSION' ) ||
		defined( 'AIOSEO_VERSION' ) ||
		defined( 'SEOPRESS_VERSION' ) ||
		class_exists( 'RankMath' ) ||
		function_exists( 'wpseo_init' ) ||
		function_exists( 'aioseo' ) ||
		function_exists( 'seopress_init' )
	);
}

/**
 * Return the SEO title and description for the current public page.
 */
function everwell_clinic_get_seo_data() {
	$seo = array(
		'title'       => 'Everwell Clinic | Thoughtful Healthcare Demo',
		'description' => 'Explore Everwell Clinic, a fictional healthcare website demonstration featuring service information, sample team profiles and an appointment enquiry workflow.',
	);

	if ( is_front_page() ) {
		return $seo;
	}

	if ( is_page() ) {
		$page = get_queried_object();
		$slug = ( $page && isset( $page->post_name ) ) ? $page->post_name : '';

		$pages = array(
			'about-us' => array(
				'title'       => 'About Everwell Clinic | Healthcare Website Demo',
				'description' => 'Learn about the fictional Everwell Clinic concept, its patient-first approach and the design principles behind this healthcare website demonstration.',
			),
			'our-services' => array(
				'title'       => 'Sample Services | Everwell Clinic Demo',
				'description' => 'Explore sample general care, specialist consultation, diagnostic support and preventive healthcare sections in the Everwell Clinic portfolio demo.',
			),
			'our-doctors' => array(
				'title'       => 'Sample Care Team | Everwell Clinic Demo',
				'description' => 'View fictional sample professional profiles created to demonstrate the team section of the Everwell Clinic website.',
			),
			'contact' => array(
				'title'       => 'Contact Page | Everwell Clinic Demo',
				'description' => 'Preview the contact page layout for Everwell Clinic, a fictional healthcare website demonstration with placeholder contact information.',
			),
			'appointments' => array(
				'title'       => 'Appointment Enquiry | Everwell Clinic Demo',
				'description' => 'Explore the appointment enquiry form in the fictional Everwell Clinic WordPress portfolio project. It does not book a real medical appointment.',
			),
		);

		if ( isset( $pages[ $slug ] ) ) {
			return $pages[ $slug ];
		}

		if ( $page && isset( $page->post_title ) ) {
			$seo['title'] = sanitize_text_field( $page->post_title ) . ' | Everwell Clinic Demo';
			$seo['description'] = 'Explore ' . sanitize_text_field( $page->post_title ) . ' on the fictional Everwell Clinic healthcare website demonstration.';
		}
	}

	return $seo;
}

/**
 * Customize the document title when no dedicated SEO plugin is active.
 */
function everwell_clinic_document_title( $title_parts ) {
	if ( is_admin() || everwell_clinic_has_seo_plugin() ) {
		return $title_parts;
	}

	$seo = everwell_clinic_get_seo_data();

	$title_parts['title'] = $seo['title'];
	unset( $title_parts['tagline'] );

	return $title_parts;
}
add_filter( 'document_title_parts', 'everwell_clinic_document_title', 20 );

/**
 * Add description and social sharing metadata.
 */
function everwell_clinic_output_seo_metadata() {
	if (
		is_admin() ||
		is_feed() ||
		is_robots() ||
		is_trackback() ||
		everwell_clinic_has_seo_plugin() ||
		! is_singular()
	) {
		return;
	}

	$seo       = everwell_clinic_get_seo_data();
	$title     = $seo['title'];
	$desc      = $seo['description'];
	$canonical = wp_get_canonical_url();

	if ( ! $canonical ) {
		$canonical = get_permalink();
	}

	if ( ! $canonical ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );

	echo "\n" . '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
}
add_action( 'wp_head', 'everwell_clinic_output_seo_metadata', 5 );

/**
 * Load the stylesheet only on pages managed by this plugin.
 */
function everwell_clinic_enqueue_assets() {
	if ( is_admin() || ! is_singular() ) {
		return;
	}

	$queried_post = get_queried_object();

	if ( ! ( $queried_post instanceof WP_Post ) ) {
		return;
	}

	$everwell_slugs = array( 'home', 'about-us', 'our-services', 'our-doctors', 'contact', 'appointments' );

	$has_everwell_shortcode = (
		has_shortcode( $queried_post->post_content, 'everwell_homepage' ) ||
		has_shortcode( $queried_post->post_content, 'everwell_page' )
	);

	$is_everwell_page = (
		'page' === $queried_post->post_type &&
		in_array( $queried_post->post_name, $everwell_slugs, true )
	);

	if ( ! $has_everwell_shortcode && ! $is_everwell_page ) {
		return;
	}

	$css_file    = plugin_dir_path( __FILE__ ) . 'assets/css/everwell-clinic.css';
	$css_version = file_exists( $css_file ) ? (string) filemtime( $css_file ) : '1.1.0';

	wp_enqueue_style(
		'everwell-clinic-style',
		plugin_dir_url( __FILE__ ) . 'assets/css/everwell-clinic.css',
		array(),
		$css_version
	);
}
add_action( 'wp_enqueue_scripts', 'everwell_clinic_enqueue_assets' );

/**
 * Render the homepage.
 */
function everwell_clinic_homepage_shortcode() {
	ob_start();
	?>
	<div class="everwell-site">
		<header class="everwell-header">
			<a class="everwell-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Everwell Clinic home">
				<span class="everwell-brand-mark" aria-hidden="true">+</span>
				<span>everwell<span class="everwell-brand-light">clinic</span></span>
			</a>

			<nav class="everwell-nav" aria-label="Main navigation">
				<a href="<?php echo esc_url( home_url( '/#about' ) ); ?>">About</a>
				<a href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>">Services</a>
				<a href="<?php echo esc_url( home_url( '/our-doctors/' ) ); ?>">Our doctors</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
			</nav>

			<a class="everwell-button everwell-button-small" href="<?php echo esc_url( home_url( '/appointments/' ) ); ?>">
				Request a visit <span aria-hidden="true">↗</span>
			</a>
		</header>

		<main>
			<section class="everwell-hero">
				<div class="everwell-hero-copy">
					<p class="everwell-eyebrow"><span></span> A MORE THOUGHTFUL KIND OF CARE</p>
					<h1>Care that puts <em>you</em> first.</h1>
					<p class="everwell-lead">Thoughtful healthcare, experienced professionals and a welcoming environment for every stage of life.</p>
					<div class="everwell-actions">
						<a class="everwell-button" href="<?php echo esc_url( home_url( '/appointments/' ) ); ?>">Request an appointment <span aria-hidden="true">↗</span></a>
						<a class="everwell-text-link" href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>">Explore our services <span aria-hidden="true">→</span></a>
					</div>
					<div class="everwell-proof">
						<div class="everwell-proof-icon" aria-hidden="true">✳</div>
						<p><strong>Care built around people.</strong><br><span>A welcoming clinic experience, from the first visit.</span></p>
					</div>
				</div>

				<div class="everwell-hero-visual">
					<img
						src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1100&q=85"
						alt="Healthcare professional in a bright clinical setting"
						loading="eager" fetchpriority="high" decoding="async"
					/>
					<div class="everwell-image-note">
						<span class="everwell-note-icon" aria-hidden="true">✚</span>
						<span><strong>Here for your health</strong><small>Thoughtful care, every step</small></span>
					</div>
					<div class="everwell-image-index">01 <span>/ 03</span></div>
				</div>
			</section>

			<section class="everwell-trust" aria-label="Our approach">
				<p>HEALTHCARE, WITH A HUMAN TOUCH</p>
				<div><span>✳</span> Patient-first approach</div>
				<div><span>✳</span> Clear communication</div>
				<div><span>✳</span> Care at every stage</div>
			</section>

			<section class="everwell-section everwell-services" id="services">
				<div class="everwell-section-heading">
					<div>
						<p class="everwell-eyebrow">HOW WE CAN HELP</p>
						<h2>Care for your<br><em>whole</em> wellbeing.</h2>
					</div>
					<p>Explore a range of care experiences designed to help you feel informed, supported and confident about your health.</p>
				</div>

				<div class="everwell-service-grid">
					<article class="everwell-service-card">
						<div class="everwell-service-icon" aria-hidden="true">＋</div>
						<p class="everwell-card-number">01 / EVERYDAY HEALTH</p>
						<h3>General care</h3>
						<p>Routine consultations and preventive health conversations for everyday wellbeing.</p>
						<a href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>">Discover more <span aria-hidden="true">↗</span></a>
					</article>
					<article class="everwell-service-card everwell-service-featured">
						<div class="everwell-service-icon" aria-hidden="true">⌁</div>
						<p class="everwell-card-number">02 / SPECIALIST SUPPORT</p>
						<h3>Specialist care</h3>
						<p>Focused consultations to help you understand your health needs and next steps.</p>
						<a href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>">Discover more <span aria-hidden="true">↗</span></a>
					</article>
					<article class="everwell-service-card">
						<div class="everwell-service-icon" aria-hidden="true">◈</div>
						<p class="everwell-card-number">03 / INFORMED DECISIONS</p>
						<h3>Diagnostics</h3>
						<p>Information-led diagnostic support as part of a considered care journey.</p>
						<a href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>">Discover more <span aria-hidden="true">↗</span></a>
					</article>
				</div>
			</section>

			<section class="everwell-about" id="about">
				<div class="everwell-about-image">
					<img
						src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1000&q=85"
						alt="Healthcare team discussing patient care"
						loading="lazy" decoding="async"
					/>
				</div>
				<div class="everwell-about-copy">
					<p class="everwell-eyebrow">A CLINIC THAT LISTENS</p>
					<h2>Your health deserves <em>thoughtful</em> attention.</h2>
					<p>We believe a better healthcare experience begins with listening. Our demonstration clinic is built around clear information, respectful conversations and care that sees the whole person.</p>
					<ul>
						<li><span>✓</span> A welcoming, patient-first experience</li>
						<li><span>✓</span> Clear and considerate communication</li>
						<li><span>✓</span> Support to understand your next steps</li>
					</ul>
					<a class="everwell-text-link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">More about Everwell <span aria-hidden="true">→</span></a>
				</div>
			</section>

			<section class="everwell-doctors everwell-section">
				<div class="everwell-section-heading">
					<div>
						<p class="everwell-eyebrow">MEET THE TEAM</p>
						<h2>People behind<br>the <em>care.</em></h2>
					</div>
					<p>Meet our sample care team. These fictional profiles are included to demonstrate the design and should be replaced with verified clinic information before any real-world use.</p>
				</div>
				<div class="everwell-doctor-grid">
					<article class="everwell-doctor-card">
						<img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=700&q=80" alt="Portrait representing a fictional doctor profile" loading="lazy" decoding="async">
						<div><p>GENERAL MEDICINE · SAMPLE PROFILE</p><h3>Dr. Aarav Mehta</h3><span>Fictional demonstration profile</span></div>
					</article>
					<article class="everwell-doctor-card">
						<img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=700&q=80" alt="Portrait representing a fictional doctor profile" loading="lazy" decoding="async">
						<div><p>FAMILY HEALTH · SAMPLE PROFILE</p><h3>Dr. Maya Sen</h3><span>Fictional demonstration profile</span></div>
					</article>
					<article class="everwell-doctor-card">
						<img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=700&q=80" alt="Portrait representing a fictional doctor profile" loading="lazy" decoding="async">
						<div><p>WELLNESS · SAMPLE PROFILE</p><h3>Dr. Riya Kapoor</h3><span>Fictional demonstration profile</span></div>
					</article>
				</div>
			</section>

			<section class="everwell-cta">
				<div>
					<p class="everwell-eyebrow">YOUR NEXT STEP STARTS HERE</p>
					<h2>A little more care<br>can go a <em>long way.</em></h2>
				</div>
				<a class="everwell-button everwell-button-light" href="<?php echo esc_url( home_url( '/appointments/' ) ); ?>">Request an appointment <span aria-hidden="true">↗</span></a>
			</section>
		</main>

		<footer class="everwell-footer">
			<a class="everwell-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="everwell-brand-mark" aria-hidden="true">+</span>
				<span>everwell<span class="everwell-brand-light">clinic</span></span>
			</a>
			<p>Thoughtful care. Healthier lives.</p>
			<span class="everwell-demo-label">FICTIONAL PORTFOLIO DEMONSTRATION · NOT A REAL CLINIC</span>
		</footer>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'everwell_homepage', 'everwell_clinic_homepage_shortcode' );

/**
 * Render all secondary pages through one shortcode.
 */
function everwell_clinic_page_shortcode( $atts ) {
	$atts = shortcode_atts(
		array( 'page' => 'about' ),
		$atts,
		'everwell_page'
	);

	$pages = array(
		'about' => array(
			'eyebrow' => 'GET TO KNOW US',
			'title'   => 'Healthcare with a more human touch.',
			'intro'   => 'We believe great healthcare begins with listening, understanding and treating every individual with respect.',
			'sections' => array(
				array( 'title' => 'Our story', 'text' => 'Everwell Clinic is a fictional healthcare brand created to demonstrate a modern, welcoming digital experience. Our concept puts people, thoughtful communication and accessible health information at the centre of care.' ),
				array( 'title' => 'Our philosophy', 'text' => 'We believe healthcare should feel approachable. Every conversation should be respectful, every decision should be explained clearly, and every individual should feel heard.' ),
				array( 'title' => 'Our commitment', 'text' => 'Our vision is a more welcoming healthcare experience, built around patient-first thinking, clear communication and thoughtful support.' ),
			),
		),
		'services' => array(
			'eyebrow' => 'WHAT WE OFFER',
			'title'   => 'Care for every stage of life.',
			'intro'   => 'Explore our sample healthcare services and discover a more considered approach to everyday wellbeing.',
			'sections' => array(
				array( 'title' => 'General consultations', 'text' => 'A sample service for routine health conversations, preventive care and general wellbeing.' ),
				array( 'title' => 'Specialist consultations', 'text' => 'A sample service demonstrating how specialist support and focused consultations could be presented.' ),
				array( 'title' => 'Diagnostic support', 'text' => 'A sample service for presenting diagnostic information and helping patients understand their next steps.' ),
				array( 'title' => 'Preventive healthcare', 'text' => 'A sample service focused on health awareness, preventive conversations and informed decisions.' ),
			),
		),
		'doctors' => array(
			'eyebrow' => 'MEET OUR TEAM',
			'title'   => 'People behind the care.',
			'intro'   => 'Meet the fictional professionals featured in this portfolio demonstration.',
			'sections' => array(
				array( 'title' => 'Dr. Aarav Mehta', 'text' => 'General Medicine — Fictional demonstration profile.' ),
				array( 'title' => 'Dr. Maya Sen', 'text' => 'Family Health — Fictional demonstration profile.' ),
				array( 'title' => 'Dr. Riya Kapoor', 'text' => 'Wellness — Fictional demonstration profile.' ),
			),
		),
		'contact' => array(
			'eyebrow' => 'WE ARE HERE TO HELP',
			'title'   => 'Start a conversation.',
			'intro'   => 'Have a question about our demonstration clinic? Here is where visitors can find contact information.',
			'sections' => array(
				array( 'title' => 'Email', 'text' => 'hello@example.com — Replace this demonstration address with the clinic email.' ),
				array( 'title' => 'Phone', 'text' => '+91 00000 00000 — Replace this demonstration number with a verified contact number.' ),
				array( 'title' => 'Location', 'text' => 'Clinic address to be added. This is a fictional portfolio demonstration.' ),
			),
		),
		'appointments' => array(
			'eyebrow' => 'YOUR NEXT STEP',
			'title'   => 'Request an appointment.',
			'intro'   => 'A simple appointment enquiry page designed to demonstrate a patient-friendly booking experience.',
			'sections' => array(
				array( 'title' => 'Step 01 — Get in touch', 'text' => 'Contact the clinic using its verified phone number or email address.' ),
				array( 'title' => 'Step 02 — Share your requirements', 'text' => 'Explain the type of consultation you are enquiring about.' ),
				array( 'title' => 'Step 03 — Confirm your visit', 'text' => 'The clinic team can confirm availability and provide further instructions.' ),
			),
		),
	);

	$key = sanitize_key( $atts['page'] );

	if ( ! isset( $pages[ $key ] ) ) {
		return '<p>Page not found.</p>';
	}

	$page = $pages[ $key ];

	ob_start();
	?>
	<div class="everwell-site everwell-inner-site">
		<header class="everwell-header">
			<a class="everwell-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="everwell-brand-mark" aria-hidden="true">+</span>
				<span>everwell<span class="everwell-brand-light">clinic</span></span>
			</a>

			<nav class="everwell-nav" aria-label="Main navigation">
				<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About</a>
				<a href="<?php echo esc_url( home_url( '/our-services/' ) ); ?>">Services</a>
				<a href="<?php echo esc_url( home_url( '/our-doctors/' ) ); ?>">Our doctors</a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact</a>
			</nav>

			<a class="everwell-button everwell-button-small" href="<?php echo esc_url( home_url( '/appointments/' ) ); ?>">
				Request a visit ↗
			</a>
		</header>

		<main class="everwell-inner-content">
			<section class="everwell-inner-hero">
				<p class="everwell-eyebrow"><?php echo esc_html( $page['eyebrow'] ); ?></p>
				<h1><?php echo esc_html( $page['title'] ); ?></h1>
				<p class="everwell-inner-intro"><?php echo esc_html( $page['intro'] ); ?></p>
			</section>

			<?php if ( 'appointments' === $key ) : ?>
				<section class="everwell-appointment-panel">
					<div class="everwell-appointment-heading">
						<p class="everwell-eyebrow">APPOINTMENT ENQUIRY</p>
						<h2>Let's find a time<br><em>that works.</em></h2>
						<p>Complete the form below. Our demonstration form will save your request in the WordPress dashboard.</p>
					</div>

					<div class="everwell-appointment-form-wrap">
						<?php if ( isset( $_GET['appointment_status'] ) && 'success' === sanitize_key( wp_unslash( $_GET['appointment_status'] ) ) ) : ?>
							<div class="everwell-form-success" role="status">Your appointment enquiry has been received successfully.</div>
						<?php elseif ( isset( $_GET['appointment_status'] ) && 'error' === sanitize_key( wp_unslash( $_GET['appointment_status'] ) ) ) : ?>
							<div class="everwell-form-error" role="alert">Please check your details and try submitting again.</div>
						<?php endif; ?>

						<form class="everwell-appointment-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
							<input type="hidden" name="action" value="everwell_submit_appointment">
							<?php wp_nonce_field( 'everwell_appointment_request', 'everwell_nonce' ); ?>

							<div class="everwell-form-row">
								<div class="everwell-form-field">
									<label for="ew-name">Full name *</label>
									<input id="ew-name" name="patient_name" type="text" maxlength="100" autocomplete="name" required>
								</div>
								<div class="everwell-form-field">
									<label for="ew-email">Email address *</label>
									<input id="ew-email" name="patient_email" type="email" maxlength="150" autocomplete="email" required>
								</div>
							</div>

							<div class="everwell-form-row">
								<div class="everwell-form-field">
									<label for="ew-phone">Phone number *</label>
									<input id="ew-phone" name="patient_phone" type="tel" maxlength="25" autocomplete="tel" required>
								</div>
								<div class="everwell-form-field">
									<label for="ew-date">Preferred date *</label>
									<input id="ew-date" name="preferred_date" type="date" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" required>
								</div>
							</div>

							<div class="everwell-form-field">
								<label for="ew-service">Consultation type *</label>
								<select id="ew-service" name="consultation_type" required>
									<option value="">Choose a service</option>
									<option value="General consultation">General consultation</option>
									<option value="Specialist consultation">Specialist consultation</option>
									<option value="Diagnostic support">Diagnostic support</option>
									<option value="Preventive healthcare">Preventive healthcare</option>
								</select>
							</div>

							<div class="everwell-form-field">
								<label for="ew-message">Additional message (optional)</label>
								<textarea id="ew-message" name="patient_message" rows="4" maxlength="500" placeholder="Any scheduling preferences? Please do not include medical or sensitive personal information."></textarea>
							</div>

							<div class="everwell-honeypot" aria-hidden="true">
								<label for="ew-website">Leave this field empty</label>
								<input id="ew-website" name="website" type="text" tabindex="-1" autocomplete="off">
							</div>

							<label class="everwell-consent">
								<input type="checkbox" name="privacy_consent" value="yes" required>
								<span>I understand this is a demonstration enquiry form and my submitted details will be stored in this WordPress installation.</span>
							</label>

							<button class="everwell-button everwell-submit-button" type="submit">Send appointment request <span aria-hidden="true">↗</span></button>
							<p class="everwell-form-disclaimer">This is a fictional portfolio demonstration. Submission does not confirm a real medical appointment.</p>
						</form>
					</div>
				</section>
			<?php endif; ?>

			<section class="everwell-inner-grid">
				<?php foreach ( $page['sections'] as $index => $section ) : ?>
					<article class="everwell-inner-card">
						<span class="everwell-card-number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?> / EVERWELL</span>
						<h2><?php echo esc_html( $section['title'] ); ?></h2>
						<p><?php echo esc_html( $section['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</section>

			<section class="everwell-inner-cta">
				<p class="everwell-eyebrow">HERE FOR YOUR NEXT STEP</p>
				<h2>Thoughtful care.<br><em>Healthier lives.</em></h2>
				<a class="everwell-button" href="<?php echo esc_url( home_url( '/appointments/' ) ); ?>">Request a visit ↗</a>
			</section>
		</main>

		<footer class="everwell-footer">
			<a class="everwell-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="everwell-brand-mark" aria-hidden="true">+</span>
				<span>everwell<span class="everwell-brand-light">clinic</span></span>
			</a>
			<p>Thoughtful care. Healthier lives.</p>
			<span class="everwell-demo-label">FICTIONAL PORTFOLIO DEMONSTRATION</span>
		</footer>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'everwell_page', 'everwell_clinic_page_shortcode' );

/**
 * Create missing website pages without overwriting existing page content.
 */
function everwell_clinic_setup_pages() {
	$pages = array(
		'home'         => array( 'title' => 'Home', 'content' => '[everwell_homepage]' ),
		'about-us'     => array( 'title' => 'About Us', 'content' => '[everwell_page page="about"]' ),
		'our-services' => array( 'title' => 'Our Services', 'content' => '[everwell_page page="services"]' ),
		'our-doctors'  => array( 'title' => 'Our Doctors', 'content' => '[everwell_page page="doctors"]' ),
		'contact'      => array( 'title' => 'Contact', 'content' => '[everwell_page page="contact"]' ),
		'appointments' => array( 'title' => 'Appointments', 'content' => '[everwell_page page="appointments"]' ),
	);

	$home_id = 0;

	foreach ( $pages as $slug => $page_data ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );

		if ( $existing ) {
			$page_id = (int) $existing->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $page_data['title'],
					'post_name'    => $slug,
					'post_content' => $page_data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				),
				true
			);
		}

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			continue;
		}

		if ( 'home' === $slug ) {
			$home_id = (int) $page_id;
		}
	}

	/*
	 * Do not replace a front page already selected by the site owner.
	 * Only set the Everwell home page when no static front page is configured.
	 */
	if ( $home_id && ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	flush_rewrite_rules();
	update_option( 'everwell_clinic_setup_version', '2.1.0' );
}

/**
 * Run the page setup once when the setup schema version changes.
 */
function everwell_clinic_maybe_setup_pages() {
	if ( '2.1.0' !== get_option( 'everwell_clinic_setup_version' ) ) {
		everwell_clinic_setup_pages();
	}
}

register_activation_hook( __FILE__, 'everwell_clinic_setup_pages' );
add_action( 'admin_init', 'everwell_clinic_maybe_setup_pages' );

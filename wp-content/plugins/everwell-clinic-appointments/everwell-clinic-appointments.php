<?php
/**
 * Plugin Name: Everwell Clinic Appointments
 * Description: Handles Everwell appointment enquiries, email notifications and private dashboard management.
 * Version: 1.2.0
 * Requires PHP: 7.4
 * Text Domain: everwell-clinic-appointments
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register private appointment enquiries.
 */
function ewap_register_enquiry_post_type() {
	register_post_type(
		'everwell_enquiry',
		array(
			'labels' => array(
				'name'          => 'Appointment Enquiries',
				'singular_name' => 'Appointment Enquiry',
				'menu_name'     => 'Appointments',
				'add_new'       => 'Add Enquiry',
				'edit_item'     => 'View Enquiry',
				'search_items'  => 'Search Enquiries',
				'not_found'     => 'No enquiries found',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-calendar-alt',
			'supports'            => array( 'title' ),
			'capability_type' => array(
            'everwell_enquiry',
            'everwell_enquiries',
),
'map_meta_cap' => true,
'capabilities' => array(
    'edit_post'              => 'manage_options',
    'read_post'              => 'manage_options',
    'delete_post'            => 'manage_options',
    'edit_posts'             => 'manage_options',
    'edit_others_posts'      => 'manage_options',
    'publish_posts'          => 'manage_options',
    'read_private_posts'     => 'manage_options',
    'delete_posts'           => 'manage_options',
    'delete_private_posts'   => 'manage_options',
    'delete_published_posts' => 'manage_options',
    'delete_others_posts'   => 'manage_options',
    'edit_private_posts'     => 'manage_options',
    'edit_published_posts'   => 'manage_options',
    'create_posts'           => 'manage_options',
),
		)
	);
}
add_action( 'init', 'ewap_register_enquiry_post_type' );


/**
 * Redirect to the appointment page with a status flag.
 */
function ewap_redirect_with_status( $status ) {
	$url = add_query_arg(
		'appointment_status',
		$status,
		home_url( '/appointments/' )
	);

	wp_safe_redirect( $url );
	exit;
}


/**
 * Send the clinic an internal notification.
 */
function ewap_send_admin_notification( $details ) {
	$admin_email = get_option( 'admin_email' );

	if ( ! is_email( $admin_email ) ) {
		return false;
	}

	$subject  = 'New Everwell appointment enquiry';
	$body     = "A new appointment enquiry has been submitted.\n\n";
	$body    .= "Name: {$details['name']}\n";
	$body    .= "Email: {$details['email']}\n";
	$body    .= "Phone: {$details['phone']}\n";
	$body    .= "Preferred date: {$details['date']}\n";
	$body    .= "Consultation: {$details['service']}\n";
	$body    .= "Message: {$details['message']}\n\n";
	$body    .= "Review this enquiry in WordPress → Appointments.";

	return wp_mail( $admin_email, $subject, $body );
}


/**
 * Send a simple acknowledgement to the visitor.
 */
function ewap_send_visitor_acknowledgement( $details ) {
	if ( ! is_email( $details['email'] ) ) {
		return false;
	}

	$subject  = 'We received your Everwell enquiry';
	$body     = "Hello {$details['name']},\n\n";
	$body    .= "Thank you for contacting Everwell Clinic.\n\n";
	$body    .= "We have received your appointment enquiry with these details:\n";
	$body    .= "Preferred date: {$details['date']}\n";
	$body    .= "Consultation type: {$details['service']}\n\n";
	$body    .= "Our team will review your request. This email is an acknowledgement only; ";
	$body    .= "it does not confirm an appointment or guarantee availability.\n\n";
	$body    .= "Please contact the clinic directly if you need further assistance.\n\n";
	$body    .= "Everwell Clinic Team\n";
	$body    .= "Fictional portfolio demonstration.";

	return wp_mail( $details['email'], $subject, $body );
}


/**
 * Process the appointment form from the Everwell website plugin.
 */
function ewap_handle_appointment_submission() {

	if ( 'POST' !== strtoupper( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		ewap_redirect_with_status( 'error' );
	}

	if (
		! isset( $_POST['everwell_nonce'] ) ||
		! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['everwell_nonce'] ) ),
			'everwell_appointment_request'
		)
	) {
		ewap_redirect_with_status( 'error' );
	}

	// Honeypot spam check.
	if ( ! empty( $_POST['website'] ) ) {
		ewap_redirect_with_status( 'error' );
	}

	// Require the visitor's acknowledgement of the demo privacy notice.
	if (
		! isset( $_POST['privacy_consent'] ) ||
		'yes' !== sanitize_text_field( wp_unslash( $_POST['privacy_consent'] ) )
	) {
		ewap_redirect_with_status( 'error' );
	}

	$name = isset( $_POST['patient_name'] )
		? sanitize_text_field( wp_unslash( $_POST['patient_name'] ) )
		: '';

	$email = isset( $_POST['patient_email'] )
		? sanitize_email( wp_unslash( $_POST['patient_email'] ) )
		: '';

	$phone = isset( $_POST['patient_phone'] )
		? sanitize_text_field( wp_unslash( $_POST['patient_phone'] ) )
		: '';

	$date = isset( $_POST['preferred_date'] )
		? sanitize_text_field( wp_unslash( $_POST['preferred_date'] ) )
		: '';

	$service = isset( $_POST['consultation_type'] )
		? sanitize_text_field( wp_unslash( $_POST['consultation_type'] ) )
		: '';

	$message = isset( $_POST['patient_message'] )
		? sanitize_textarea_field( wp_unslash( $_POST['patient_message'] ) )
		: '';

	$allowed_services = array(
		'General consultation',
		'Specialist consultation',
		'Diagnostic support',
		'Preventive healthcare',
	);

	$date_object = DateTime::createFromFormat( '!Y-m-d', $date );

	$valid_date = $date_object instanceof DateTime
		&& $date_object->format( 'Y-m-d' ) === $date
		&& $date >= current_time( 'Y-m-d' );

	if (
		'' === $name ||
		strlen( $name ) > 100 ||
		! is_email( $email ) ||
		strlen( $email ) > 150 ||
		'' === $phone ||
		strlen( $phone ) > 25 ||
		! $valid_date ||
		! in_array( $service, $allowed_services, true ) ||
		strlen( $message ) > 500
	) {
		ewap_redirect_with_status( 'error' );
	}

	$enquiry_id = wp_insert_post(
		array(
			'post_type'   => 'everwell_enquiry',
			'post_status' => 'private',
			'post_title'  => sprintf(
				'Enquiry — %s — %s',
				$name,
				$date
			),
		),
		true
	);

	if ( is_wp_error( $enquiry_id ) ) {
		ewap_redirect_with_status( 'error' );
	}

	$details = array(
		'name'    => $name,
		'email'   => $email,
		'phone'   => $phone,
		'date'    => $date,
		'service' => $service,
		'message' => $message,
	);

	// Store the enquiry privately in WordPress.
	update_post_meta( $enquiry_id, '_ew_patient_name', $name );
	update_post_meta( $enquiry_id, '_ew_patient_email', $email );
	update_post_meta( $enquiry_id, '_ew_patient_phone', $phone );
	update_post_meta( $enquiry_id, '_ew_preferred_date', $date );
	update_post_meta( $enquiry_id, '_ew_consultation_type', $service );
	update_post_meta( $enquiry_id, '_ew_patient_message', $message );
	update_post_meta( $enquiry_id, '_ew_enquiry_status', 'Pending' );

	// Send both notifications. The enquiry remains saved even if mail fails.
	ewap_send_admin_notification( $details );
	ewap_send_visitor_acknowledgement( $details );

	ewap_redirect_with_status( 'success' );
}
add_action(
	'admin_post_nopriv_everwell_submit_appointment',
	'ewap_handle_appointment_submission'
);
add_action(
	'admin_post_everwell_submit_appointment',
	'ewap_handle_appointment_submission'
);


/**
 * Add the enquiry details and status selector to the admin editor.
 */
function ewap_add_enquiry_meta_box() {
	add_meta_box(
		'ewap-enquiry-details',
		'Appointment Enquiry Details',
		'ewap_render_enquiry_meta_box',
		'everwell_enquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ewap_add_enquiry_meta_box' );


function ewap_render_enquiry_meta_box( $post ) {

	wp_nonce_field( 'ewap_save_enquiry', 'ewap_enquiry_admin_nonce' );

	$fields = array(
		'Name'              => '_ew_patient_name',
		'Email'             => '_ew_patient_email',
		'Phone'             => '_ew_patient_phone',
		'Preferred date'    => '_ew_preferred_date',
		'Consultation type' => '_ew_consultation_type',
		'Message'           => '_ew_patient_message',
	);

	echo '<table class="widefat striped"><tbody>';

	foreach ( $fields as $label => $meta_key ) {
		$value = get_post_meta( $post->ID, $meta_key, true );

		echo '<tr>';
		echo '<th style="width:180px;">' . esc_html( $label ) . '</th>';
		echo '<td>' . nl2br( esc_html( $value ) ) . '</td>';
		echo '</tr>';
	}

	echo '</tbody></table>';

	$status = get_post_meta( $post->ID, '_ew_enquiry_status', true );

	if ( ! $status ) {
		$status = 'Pending';
	}
	?>

	<p>
		<label for="ewap-enquiry-status">
			<strong>Enquiry status</strong>
		</label><br>

		<select name="ewap_enquiry_status" id="ewap-enquiry-status">
			<?php foreach ( array( 'Pending', 'Confirmed', 'Completed' ) as $option ) : ?>
				<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $status, $option ); ?>>
					<?php echo esc_html( $option ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>

	<p class="description">
		Changing the status sends an update email to the visitor, if their email address is available.
	</p>

	<?php
}


/**
 * Save status changes and notify the visitor when the status changes.
 */
function ewap_save_enquiry_status( $post_id ) {

	if ( ! isset( $_POST['ewap_enquiry_admin_nonce'] ) ) {
		return;
	}

	if (
		! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['ewap_enquiry_admin_nonce'] ) ),
			'ewap_save_enquiry'
		)
	) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['ewap_enquiry_status'] ) ) {
		return;
	}

	$new_status = sanitize_text_field(
		wp_unslash( $_POST['ewap_enquiry_status'] )
	);

	$allowed_statuses = array(
		'Pending',
		'Confirmed',
		'Completed',
	);

	if ( ! in_array( $new_status, $allowed_statuses, true ) ) {
		return;
	}

	$old_status = get_post_meta(
		$post_id,
		'_ew_enquiry_status',
		true
	);

	if ( $old_status === $new_status ) {
		return;
	}

	update_post_meta(
		$post_id,
		'_ew_enquiry_status',
		$new_status
	);

	// Do not send an email for the first status assignment.
	if ( empty( $old_status ) ) {
		return;
	}

	$visitor_email = get_post_meta(
		$post_id,
		'_ew_patient_email',
		true
	);

	$visitor_name = get_post_meta(
		$post_id,
		'_ew_patient_name',
		true
	);

	$preferred_date = get_post_meta(
		$post_id,
		'_ew_preferred_date',
		true
	);

	if ( ! is_email( $visitor_email ) ) {
		return;
	}

	$subject = 'Update to your Everwell appointment enquiry';

	$body  = "Hello {$visitor_name},\n\n";
	$body .= "The status of your Everwell appointment enquiry has been updated.\n\n";
	$body .= "Preferred date: {$preferred_date}\n";
	$body .= "New status: {$new_status}\n\n";

	if ( 'Confirmed' === $new_status ) {
		$body .= "The enquiry has been marked as confirmed by the demonstration clinic team. ";
		$body .= "Please contact the clinic directly for any final visit details.\n\n";
	} elseif ( 'Completed' === $new_status ) {
		$body .= "The enquiry has been marked as completed by the demonstration clinic team.\n\n";
	}

	$body .= "This is an automated demonstration email.\n\n";
	$body .= "Everwell Clinic Team";

	wp_mail( $visitor_email, $subject, $body );
}
add_action(
	'save_post_everwell_enquiry',
	'ewap_save_enquiry_status'
);


/**
 * Add useful information to the admin enquiry list.
 */
function ewap_enquiry_admin_columns( $columns ) {

	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;

		if ( 'title' === $key ) {
			$new_columns['ew_name']   = 'Visitor';
			$new_columns['ew_email']  = 'Email';
			$new_columns['ew_phone']  = 'Phone';
			$new_columns['ew_date']   = 'Preferred Date';
			$new_columns['ew_status'] = 'Status';
		}
	}

	return $new_columns;
}
add_filter(
	'manage_everwell_enquiry_posts_columns',
	'ewap_enquiry_admin_columns'
);


/**
 * Display custom enquiry list column values.
 */
function ewap_enquiry_admin_column_content( $column, $post_id ) {

	$column_map = array(
		'ew_name'   => '_ew_patient_name',
		'ew_email'  => '_ew_patient_email',
		'ew_phone'  => '_ew_patient_phone',
		'ew_date'   => '_ew_preferred_date',
		'ew_status' => '_ew_enquiry_status',
	);

	if ( isset( $column_map[ $column ] ) ) {
		$value = get_post_meta(
			$post_id,
			$column_map[ $column ],
			true
		);

		echo esc_html( $value ? $value : '—' );
	}
}
add_action(
	'manage_everwell_enquiry_posts_custom_column',
	'ewap_enquiry_admin_column_content',
	10,
	2
);

/**
 * EVERWELL — APPOINTMENT DASHBOARD
 */

/**
 * Add dashboard submenu.
 */
function ewap_register_dashboard_page() {
	add_submenu_page(
		'edit.php?post_type=everwell_enquiry',
		'Appointment Dashboard',
		'Dashboard',
		'manage_options',
		'ewap-dashboard',
		'ewap_render_dashboard'
	);
}
add_action( 'admin_menu', 'ewap_register_dashboard_page' );


/**
 * Count enquiries by status.
 */
function ewap_get_enquiry_count( $status = '' ) {

	$args = array(
		'post_type'      => 'everwell_enquiry',
		'post_status'    => 'private',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	);

	if ( '' !== $status ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_ew_enquiry_status',
				'value' => $status,
			),
		);
	}

	$query = new WP_Query( $args );

	return (int) $query->found_posts;
}


/**
 * Render the dashboard.
 */
function ewap_render_dashboard() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.' ) );
	}

	$total     = ewap_get_enquiry_count();
	$pending   = ewap_get_enquiry_count( 'Pending' );
	$confirmed = ewap_get_enquiry_count( 'Confirmed' );
	$completed = ewap_get_enquiry_count( 'Completed' );

	$appointments_url = admin_url(
		'edit.php?post_type=everwell_enquiry'
	);
	?>

	<div class="wrap ewap-dashboard">

		<h1>Everwell Appointment Dashboard</h1>

		<p>
			Welcome to your appointment management dashboard.
			Review enquiries and track their progress here.
		</p>

		<style>
			.ewap-dashboard-grid {
				display: grid;
				grid-template-columns: repeat(4, minmax(160px, 1fr));
				gap: 18px;
				margin: 25px 0;
			}

			.ewap-stat-card {
				background: #fff;
				border: 1px solid #dcdcde;
				border-radius: 10px;
				padding: 22px;
				box-shadow: 0 2px 5px rgba(0,0,0,.03);
			}

			.ewap-stat-card h2 {
				font-size: 14px;
				font-weight: 500;
				color: #646970;
				margin: 0 0 12px;
			}

			.ewap-stat-number {
				font-size: 34px;
				font-weight: 700;
				line-height: 1.2;
				color: #26372e;
			}

			.ewap-dashboard-panel {
				background: #fff;
				border: 1px solid #dcdcde;
				border-radius: 10px;
				padding: 24px;
				margin-top: 22px;
			}

			.ewap-dashboard-panel h2 {
				margin-top: 0;
			}

			.ewap-dashboard-actions {
				display: flex;
				gap: 10px;
				flex-wrap: wrap;
			}

			@media (max-width: 900px) {
				.ewap-dashboard-grid {
					grid-template-columns: repeat(2, minmax(140px, 1fr));
				}
			}

			@media (max-width: 480px) {
				.ewap-dashboard-grid {
					grid-template-columns: 1fr;
				}
			}
		</style>

		<div class="ewap-dashboard-grid">

			<div class="ewap-stat-card">
				<h2>Total enquiries</h2>
				<div class="ewap-stat-number">
					<?php echo esc_html( number_format_i18n( $total ) ); ?>
				</div>
			</div>

			<div class="ewap-stat-card">
				<h2>Pending</h2>
				<div class="ewap-stat-number">
					<?php echo esc_html( number_format_i18n( $pending ) ); ?>
				</div>
			</div>

			<div class="ewap-stat-card">
				<h2>Confirmed</h2>
				<div class="ewap-stat-number">
					<?php echo esc_html( number_format_i18n( $confirmed ) ); ?>
				</div>
			</div>

			<div class="ewap-stat-card">
				<h2>Completed</h2>
				<div class="ewap-stat-number">
					<?php echo esc_html( number_format_i18n( $completed ) ); ?>
				</div>
			</div>

		</div>

		<div class="ewap-dashboard-panel">

			<h2>Manage appointments</h2>

			<p>
				Review visitor details, preferred dates and consultation
				requests. Update enquiry statuses from the enquiry editor.
			</p>

			<div class="ewap-dashboard-actions">

				<a class="button button-primary"
					href="<?php echo esc_url( $appointments_url ); ?>">
					View all enquiries
			    </a>
			</div>

		</div>

		<div class="ewap-dashboard-panel">

			<h2>Latest enquiries</h2>

			<?php
			$latest = new WP_Query(
				array(
					'post_type'      => 'everwell_enquiry',
					'post_status'    => 'private',
					'posts_per_page' => 5,
					'orderby'        => 'date',
					'order'          => 'DESC',
				)
			);
			?>

			<?php if ( $latest->have_posts() ) : ?>

				<table class="widefat striped">

					<thead>
						<tr>
							<th>Visitor</th>
							<th>Email</th>
							<th>Preferred date</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>

					<tbody>

						<?php while ( $latest->have_posts() ) : $latest->the_post(); ?>

							<?php
							$id = get_the_ID();

							$name = get_post_meta(
								$id,
								'_ew_patient_name',
								true
							);

							$email = get_post_meta(
								$id,
								'_ew_patient_email',
								true
							);

							$date = get_post_meta(
								$id,
								'_ew_preferred_date',
								true
							);

							$status = get_post_meta(
								$id,
								'_ew_enquiry_status',
								true
							);

							$edit_url = get_edit_post_link( $id );
							?>

							<tr>
								<td><?php echo esc_html( $name ); ?></td>
								<td><?php echo esc_html( $email ); ?></td>
								<td><?php echo esc_html( $date ); ?></td>
								<td><?php echo esc_html( $status ? $status : 'Pending' ); ?></td>
								<td>
									<a href="<?php echo esc_url( $edit_url ); ?>">
										View enquiry
									</a>
								</td>
							</tr>

						<?php endwhile; ?>

					</tbody>

				</table>

			<?php else : ?>

				<p>No appointment enquiries have been received yet.</p>

			<?php endif; ?>

			<?php wp_reset_postdata(); ?>

		</div>

		<p style="margin-top:20px;color:#646970;">
			Everwell Clinic — Fictional portfolio demonstration.
		</p>

	</div>

	<?php
}

/**
 * Add status and preferred-date filters to the enquiry list.
 */
function ewap_add_enquiry_list_filters() {

	global $typenow;

	if ( 'everwell_enquiry' !== $typenow ) {
		return;
	}

	$current_status = isset( $_GET['ewap_status_filter'] )
		? sanitize_text_field( wp_unslash( $_GET['ewap_status_filter'] ) )
		: '';

	?>

	<select name="ewap_status_filter">
		<option value="">All enquiry statuses</option>

		<?php foreach ( array( 'Pending', 'Confirmed', 'Completed' ) as $status ) : ?>

			<option value="<?php echo esc_attr( $status ); ?>"
				<?php selected( $current_status, $status ); ?>>
				<?php echo esc_html( $status ); ?>
			</option>

		<?php endforeach; ?>
	</select>

	<?php
}
add_action( 'restrict_manage_posts', 'ewap_add_enquiry_list_filters' );


/**
 * Apply the selected status filter.
 */
function ewap_filter_enquiry_admin_list( $query ) {

	if (
		! is_admin() ||
		! $query->is_main_query() ||
		'everwell_enquiry' !== $query->get( 'post_type' )
	) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_GET['ewap_status_filter'] ) ) {

		$status = sanitize_text_field(
			wp_unslash( $_GET['ewap_status_filter'] )
		);

		if ( in_array( $status, array( 'Pending', 'Confirmed', 'Completed' ), true ) ) {

			$query->set(
				'meta_query',
				array(
					array(
						'key'   => '_ew_enquiry_status',
						'value' => $status,
					),
				)
			);
		}
	}
}
add_action( 'pre_get_posts', 'ewap_filter_enquiry_admin_list' );

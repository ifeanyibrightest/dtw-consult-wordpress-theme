<?php
function dtw_astra_child_enqueue_styles() {
    wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'dtw_astra_child_enqueue_styles' );

/**
 * Helper: Send notification email to DTW official inbox
 */
function dtw_notify_official_email( $subject, $lines, $reply_to = '' ) {
    $to = get_option('admin_email');
    if ( ! is_email( $to ) ) {
        return;
    }

    $body    = implode( "\n", $lines ) . "\n\nSent automatically from DTW Consult WordPress.";
    $headers = array( 'Content-Type: text/plain; charset=UTF-8' );
    if ( is_email( $reply_to ) ) {
        $headers[] = 'Reply-To: ' . $reply_to;
    }

    wp_mail( $to, $subject, $body, $headers );
}

/**
 * Capture all .crm-form submissions, sync to FluentCRM, and email DTW official inbox
 */
add_action( 'wp_ajax_dtw_capture_inquiry', 'dtw_sync_inquiry_to_fluentcrm' );
add_action( 'wp_ajax_nopriv_dtw_capture_inquiry', 'dtw_sync_inquiry_to_fluentcrm' );

function dtw_sync_inquiry_to_fluentcrm() {
    $raw  = isset( $_POST['payload'] ) ? wp_unslash( $_POST['payload'] ) : '';
    $data = json_decode( $raw, true );

    if ( ! is_array( $data ) || empty( $data['email'] ) ) {
        wp_send_json_error( array( 'message' => 'Valid email is required.' ), 400 );
    }

    $email     = sanitize_email( $data['email'] );
    $full_name = sanitize_text_field( $data['fullName'] ?? '' );
    $phone     = sanitize_text_field( $data['phone'] ?? '' );
    $source    = sanitize_text_field( $data['source'] ?? 'website' );
    $page      = sanitize_text_field( $data['page'] ?? '/' );
    $persona   = sanitize_text_field( $data['persona'] ?? ( $data['role'] ?? '' ) );
    $goal      = sanitize_text_field( $data['goal'] ?? '' );
    $country   = sanitize_text_field( $data['country'] ?? '' );
    $intake    = sanitize_text_field( $data['intake'] ?? '' );
    $exam      = sanitize_text_field( $data['exam'] ?? '' );
    $track     = sanitize_text_field( $data['track'] ?? '' );
    $schedule  = sanitize_text_field( $data['schedule'] ?? '' );
    $budget    = sanitize_text_field( $data['budget'] ?? '' );
    $focus     = sanitize_text_field( $data['focus'] ?? '' );
    $school    = sanitize_text_field( $data['school'] ?? '' );
    $need      = sanitize_textarea_field( $data['need'] ?? '' );

    $parts      = preg_split( '/\s+/', trim( $full_name ), 2 );
    $first_name = $parts[0] ?? '';
    $last_name  = $parts[1] ?? '';

    if ( ! function_exists( 'FluentCrmApi' ) ) {
        wp_send_json_error( array( 'message' => 'FluentCRM is not active.' ), 500 );
    }

    $list_title = 'General Inquiries';
    if ( strpos( $source, 'study-' ) === 0 || in_array( $source, array( 'admissions-support', 'scholarships' ), true ) || $goal === 'Study Abroad' ) {
        $list_title = 'Study Abroad';
    } elseif ( strpos( $source, 'cbt' ) !== false || in_array( $source, array( 'international-exams', 'assessment-center' ), true ) || $goal === 'Academic Performance' ) {
        $list_title = 'Exam prep & CBT';
    } elseif ( in_array( $source, array( 'technology', 'tech-bootcamps', 'digital-transformation', 'ai-automation', 'cybersecurity', 'coding', 'digital-marketing', 'sme-solutions' ), true ) || in_array( $goal, array( 'Tech Skills', 'Build Career', 'Scale Business' ), true ) ) {
        $list_title = 'Tech & Workforce';
    } elseif ( strpos( $source, 'school' ) !== false || in_array( $source, array( 'for-educators', 'teacher-development', 'stem-labs', 'curriculum-innovation', 'persona-schools' ), true ) || $goal === 'Transform School' ) {
        $list_title = 'Schools & Educators';
    }

    $tag_titles  = array();
    $persona_map = array(
        'student'              => 'Student',
        'persona-student'      => 'Student',
        'parent'               => 'Parent',
        'persona-parent'       => 'Parent',
        'teacher'              => 'Teacher',
        'school'               => 'School',
        'school leader'        => 'School',
        'persona-schools'      => 'School',
        'professional'         => 'Professional',
        'persona-professional' => 'Professional',
        'business'             => 'Business Owner',
        'persona-business'     => 'Business Owner',
    );

    $p_key = strtolower( trim( $persona ) );
    if ( isset( $persona_map[ $p_key ] ) ) {
        $tag_titles[] = $persona_map[ $p_key ];
    } elseif ( isset( $persona_map[ strtolower( $source ) ] ) ) {
        $tag_titles[] = $persona_map[ strtolower( $source ) ];
    }

    if ( stripos( $country, 'UK' ) !== false || $source === 'study-uk' ) {
        $tag_titles[] = 'UK';
    }
    if ( stripos( $country, 'Canada' ) !== false || $source === 'study-canada' ) {
        $tag_titles[] = 'Canada';
    }
    if ( stripos( $exam, 'JAMB' ) !== false || stripos( $focus, 'JAMB' ) !== false ) {
        $tag_titles[] = 'JAMB';
    }

    $list_ids = array();
    $list_obj = \FluentCrm\App\Models\Lists::where( 'title', $list_title )->first();
    if ( $list_obj ) {
        $list_ids[] = $list_obj->id;
    }

    $tag_ids = array();
    $matched_tags = array_unique( $tag_titles );
    foreach ( $matched_tags as $t_title ) {
        $tag_obj = \FluentCrm\App\Models\Tag::where( 'title', $t_title )->first();
        if ( $tag_obj ) {
            $tag_ids[] = $tag_obj->id;
        }
    }

    $contact = FluentCrmApi( 'contacts' )->createOrUpdate( array(
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'email'      => $email,
        'phone'      => $phone,
        'status'     => 'subscribed',
        'lists'      => $list_ids,
        'tags'       => $tag_ids,
    ) );

    $details = array_filter( array(
        'Name'         => $full_name,
        'Email'        => $email,
        'Phone/WA'     => $phone,
        'FluentCRM List'=> $list_title,
        'Tags'         => ! empty( $matched_tags ) ? implode( ', ', $matched_tags ) : '',
        'Form Source'  => $source,
        'Page URL'     => $page,
        'Role'         => $persona,
        'Goal'         => $goal,
        'Country'      => $country,
        'Intake'       => $intake,
        'Exam'         => $exam,
        'Track'        => $track,
        'Schedule'     => $schedule,
        'Budget'       => $budget,
        'Focus'        => $focus,
        'School/Org'   => $school,
        'Need'         => $need,
    ) );

    $note_lines = array();
    foreach ( $details as $label => $val ) {
        $note_lines[] = $label . ': ' . $val;
    }

    if ( $contact && ! empty( $note_lines ) && class_exists( '\FluentCrm\App\Models\SubscriberNote' ) ) {
        \FluentCrm\App\Models\SubscriberNote::create( array(
            'subscriber_id' => $contact->id,
            'title'         => 'Website Inquiry (' . $source . ')',
            'description'   => implode( "\n", $note_lines ),
            'type'          => 'note',
        ) );
    }

    $subject_label = $full_name ? $full_name : $email;
    dtw_notify_official_email(
        '[DTW Inquiry] ' . $list_title . ' - ' . $subject_label,
        $note_lines,
        $email
    );

    wp_send_json_success( array( 'message' => 'Synced to FluentCRM.' ) );
}

/**
 * Handle Sign In and Create Account from the Welcome Back modal + sync new users & email DTW
 */
add_action( 'wp_ajax_nopriv_dtw_auth_user', 'dtw_handle_auth_user' );
add_action( 'wp_ajax_dtw_auth_user', 'dtw_handle_auth_user' );

function dtw_handle_auth_user() {
    $mode      = sanitize_text_field( $_POST['mode'] ?? 'signin' );
    $email     = sanitize_email( $_POST['email'] ?? '' );
    $password  = $_POST['password'] ?? '';
    $full_name = sanitize_text_field( $_POST['fullName'] ?? '' );
    $role_raw  = sanitize_text_field( $_POST['role'] ?? '' );

    if ( ! is_email( $email ) || empty( $password ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email and password.' ), 400 );
    }

    $role_map = array(
        'student'        => 'Student',
        'parent'         => 'Parent',
        'teacher'        => 'Teacher',
        'school'         => 'School',
        'school leader'  => 'School',
        'professional'   => 'Professional',
        'business'       => 'Business Owner',
        'business owner' => 'Business Owner',
    );
    $role_tag = $role_map[ strtolower( trim( $role_raw ) ) ] ?? $role_raw;

    if ( $mode === 'register' ) {
        if ( email_exists( $email ) || username_exists( $email ) ) {
            wp_send_json_error( array( 'message' => 'An account with this email already exists. Switch to Sign In.' ), 409 );
        }

        $parts      = preg_split( '/\s+/', trim( $full_name ), 2 );
        $first_name = $parts[0] ?? '';
        $last_name  = $parts[1] ?? '';

        $user_id = wp_insert_user( array(
            'user_login'   => $email,
            'user_email'   => $email,
            'user_pass'    => $password,
            'first_name'   => $first_name,
            'last_name'    => $last_name,
            'display_name' => $full_name ?: $email,
            'role'         => 'subscriber',
        ) );

        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( array( 'message' => $user_id->get_error_message() ), 400 );
        }

        if ( ! empty( $role_tag ) ) {
            update_user_meta( $user_id, 'dtw_persona_role', $role_tag );
        }

        if ( function_exists( 'FluentCrmApi' ) ) {
            $tag_ids = array();
            if ( ! empty( $role_tag ) ) {
                $tag_obj = \FluentCrm\App\Models\Tag::where( 'title', $role_tag )->first();
                if ( $tag_obj ) {
                    $tag_ids[] = $tag_obj->id;
                }
            }

            FluentCrmApi( 'contacts' )->createOrUpdate( array(
                'first_name' => $first_name,
                'last_name'  => $last_name,
                'email'      => $email,
                'status'     => 'subscribed',
                'tags'       => $tag_ids,
            ) );
        }

        dtw_notify_official_email(
            '[DTW New Account] ' . ( $full_name ?: $email ),
            array_filter( array(
                'Event'        => 'New Account Created',
                'Name'         => $full_name,
                'Email'        => $email,
                'Persona Role' => $role_tag,
            ) ),
            $email
        );

        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id, true );
        wp_send_json_success( array( 'message' => 'Account created and signed in.' ) );
    }

    $creds = array(
        'user_login'    => $email,
        'user_password' => $password,
        'remember'      => true,
    );

    $user = wp_signon( $creds, is_ssl() );
    if ( is_wp_error( $user ) ) {
        wp_send_json_error( array( 'message' => 'Invalid email or password.' ), 401 );
    }

    if ( ! empty( $role_tag ) ) {
        update_user_meta( $user->ID, 'dtw_persona_role', $role_tag );
    }

    wp_send_json_success( array( 'message' => 'Signed in successfully.' ) );
}
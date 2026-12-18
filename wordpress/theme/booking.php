<?php
defined('ABSPATH') || exit;

add_action('init', function () {
    register_post_type('fern_call_request', [
        'label' => 'Call requests',
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'supports' => ['title'],
        'menu_icon' => 'dashicons-calendar-alt',
    ]);
});

add_action('admin_menu', function () {
    add_options_page('Answer Fern booking', 'Answer Fern booking', 'manage_options', 'answerfern-booking', function () {
        if (!current_user_can('manage_options')) return;
        echo '<div class="wrap"><h1>Answer Fern booking</h1><p>Paste your approved calendar booking or embed URL. Until it is connected, visitors can request a preferred call time and the request appears under Call requests.</p><form method="post" action="options.php">';
        settings_fields('answerfern_booking');
        echo '<table class="form-table">';
        foreach (['uk'=>'UK','eu'=>'EU'] as $region=>$label) {
            $key='answerfern_booking_url_'.$region;
            echo '<tr><th scope="row"><label for="'.esc_attr($key).'">'.esc_html($label).' calendar URL</label></th><td><input class="regular-text" type="url" id="'.esc_attr($key).'" name="'.esc_attr($key).'" value="'.esc_attr(get_option($key, '')).'" placeholder="https://..."></td></tr>';
        }
        echo '</table>';
        submit_button('Save booking calendar');
        echo '</form></div>';
    });
});
add_action('admin_init', function () {
    foreach (['uk','eu'] as $region) register_setting('answerfern_booking', 'answerfern_booking_url_'.$region, [
            'type' => 'string',
            'sanitize_callback' => function ($value) {
                $url = esc_url_raw(trim((string) $value));
                return wp_parse_url($url, PHP_URL_SCHEME) === 'https' ? $url : '';
            },
            'default' => '',
        ]);
});

add_shortcode('fern_booking', function ($attributes) {
    $attributes = shortcode_atts(['region' => 'uk'], $attributes);
    $region = $attributes['region'] === 'eu' ? 'eu' : 'uk';
    $url = get_option('answerfern_booking_url_'.$region, '');
    if ($url) {
        return '<div class="fern-booking"><div class="fern-booking-heading"><span>Choose a call time</span><h2>Find a time that works.</h2><p>Select an available time in our calendar. The provider will send your booking confirmation.</p></div><iframe title="Answer Fern booking calendar" src="'.esc_url($url).'" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" sandbox="allow-scripts allow-same-origin allow-forms allow-popups" height="690"></iframe><p><a href="'.esc_url($url).'" target="_blank" rel="noopener noreferrer">Open the calendar in a new tab ↗</a></p></div>';
    }
    $today = new DateTimeImmutable('tomorrow', new DateTimeZone($region === 'eu' ? 'Europe/Brussels' : 'Europe/London'));
    $status = sanitize_key($_GET['request'] ?? '');
    $message = $status === 'received' ? '<p class="fern-booking-success" role="status">Your call request is recorded. Our team will confirm the time by email.</p>' : '';
    if ($status === 'invalid') $message = '<p class="fern-booking-error" role="alert">Please check the required fields and choose a future weekday.</p>';
    if ($status === 'limited') $message = '<p class="fern-booking-error" role="alert">Too many requests were sent recently. Please try again later or email info@ictlondon.co.uk.</p>';
    $times = ['09:00','10:00','11:00','12:00','14:00','15:00','16:00'];
    $options = '<option value="">Select a time</option>';
    foreach ($times as $time) $options .= '<option value="'.esc_attr($time).'">'.esc_html($time).'</option>';
    return '<div class="fern-booking"><div class="fern-booking-heading"><span>Request a call</span><h2>Choose your preferred time.</h2><p>Pick a weekday and time. We will confirm availability by email. No booking is final until you receive confirmation.</p></div>'.$message.'<form class="fern-booking-form" action="'.esc_url(admin_url('admin-post.php')).'" method="post">'.wp_nonce_field('fern_request_call', 'fern_booking_nonce', true, false).'<input type="hidden" name="action" value="fern_request_call"><input type="hidden" name="region" value="'.esc_attr($region).'"><div class="fern-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" autocomplete="off" tabindex="-1"></label></div><label>Your name <input name="name" autocomplete="name" required maxlength="100"></label><label>Work email <input type="email" name="email" autocomplete="email" required maxlength="190"></label><label>Organisation <input name="organisation" autocomplete="organization" maxlength="150"></label><label>Preferred date <input type="date" name="date" min="'.esc_attr($today->format('Y-m-d')).'" required></label><label>Preferred time ('.($region === 'eu' ? 'Brussels' : 'London').' time) <select name="time" required>'.$options.'</select></label><label>What calls should we discuss? <textarea name="notes" rows="4" maxlength="1500"></textarea></label><button type="submit">Request this call</button><p class="fern-booking-small">Your details are used to arrange this call. See our privacy notice for more information.</p></form></div>';
});

add_action('add_meta_boxes_fern_call_request', function () {
    add_meta_box('fern-call-details', 'Request details', function ($post) {
        foreach (['name'=>'Name','email'=>'Email','organisation'=>'Organisation','date'=>'Preferred date','time'=>'Preferred time','region'=>'Region','notes'=>'Notes'] as $key=>$label) {
            echo '<p><strong>'.esc_html($label).':</strong> '.nl2br(esc_html((string) get_post_meta($post->ID, '_fern_'.$key, true))).'</p>';
        }
    }, 'fern_call_request', 'normal', 'high');
});

foreach (['admin_post_fern_request_call', 'admin_post_nopriv_fern_request_call'] as $hook) {
    add_action($hook, function () {
        $region = sanitize_key($_POST['region'] ?? '') === 'eu' ? 'eu' : 'uk';
        $return = home_url('/'.$region.'/book-call/');
        if (!isset($_POST['fern_booking_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fern_booking_nonce'])), 'fern_request_call')) {
            wp_safe_redirect(add_query_arg('request', 'invalid', $return)); exit;
        }
        if (!empty($_POST['website'])) { wp_safe_redirect(add_query_arg('request', 'received', $return)); exit; }
        $ip = sanitize_text_field($_SERVER['REMOTE_ADDR'] ?? '');
        $limit_key = 'fern_calls_'.hash('sha256', $ip);
        $attempts = (int) get_transient($limit_key);
        if ($attempts >= 5) { wp_safe_redirect(add_query_arg('request', 'limited', $return)); exit; }
        set_transient($limit_key, $attempts + 1, HOUR_IN_SECONDS);
        $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
        $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
        $organisation = sanitize_text_field(wp_unslash($_POST['organisation'] ?? ''));
        $date = sanitize_text_field(wp_unslash($_POST['date'] ?? ''));
        $time = sanitize_text_field(wp_unslash($_POST['time'] ?? ''));
        $notes = sanitize_textarea_field(wp_unslash($_POST['notes'] ?? ''));
        $zone = new DateTimeZone($region === 'eu' ? 'Europe/Brussels' : 'Europe/London');
        $when = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date.' '.$time, $zone);
        $allowed_times = ['09:00','10:00','11:00','12:00','14:00','15:00','16:00'];
        if (!$name || !is_email($email) || !$when || $when->format('Y-m-d H:i') !== $date.' '.$time || $when <= new DateTimeImmutable('now', $zone) || (int)$when->format('N') > 5 || !in_array($time, $allowed_times, true)) {
            wp_safe_redirect(add_query_arg('request', 'invalid', $return)); exit;
        }
        $id = wp_insert_post(['post_type' => 'fern_call_request', 'post_status' => 'private', 'post_title' => 'Call request: '.$name.' - '.$date.' '.$time]);
        if (is_wp_error($id) || !$id) { wp_safe_redirect(add_query_arg('request', 'invalid', $return)); exit; }
        foreach (['name'=>$name,'email'=>$email,'organisation'=>$organisation,'date'=>$date,'time'=>$time,'region'=>$region,'notes'=>$notes] as $key=>$value) update_post_meta($id, '_fern_'.$key, $value);
        wp_mail('info@ictlondon.co.uk', 'Answer Fern call request: '.$name, "Name: $name\nEmail: $email\nOrganisation: $organisation\nRegion: $region\nPreferred date and time: $date $time\nNotes: $notes\n\nReview request in WordPress: ".admin_url('post.php?post='.$id.'&action=edit'));
        wp_safe_redirect(add_query_arg('request', 'received', $return)); exit;
    });
}

add_shortcode('fern_team_login', function () {
    if (is_user_logged_in()) return '<div class="fern-team-login"><p>You are signed in to the Answer Fern content workspace.</p><a href="'.esc_url(admin_url()).'">Open the editor</a></div>';
    return '<div class="fern-team-login"><h2>Content team access</h2><p>Use your Answer Fern WordPress editor account. Customer workspace access is arranged separately.</p>'.wp_login_form(['echo'=>false,'redirect'=>admin_url()]).'</div>';
});

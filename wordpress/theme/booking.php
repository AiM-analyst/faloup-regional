<?php
defined('ABSPATH') || exit;

function fern_turnstile_keys() {
    $site = getenv('ANSWERFERN_TURNSTILE_SITE_KEY') ?: get_option('answerfern_turnstile_site_key', '');
    $secret = getenv('ANSWERFERN_TURNSTILE_SECRET_KEY') ?: get_option('answerfern_turnstile_secret_key', '');
    if (!$site && !$secret && getenv('ANSWERFERN_LOCAL_TURNSTILE_TEST') === '1' && in_array(wp_parse_url(home_url(), PHP_URL_HOST), ['127.0.0.1', 'localhost'], true)) {
        return ['site'=>'1x00000000000000000000AA', 'secret'=>'1x0000000000000000000000000000000AA'];
    }
    return ['site'=>(string) $site, 'secret'=>(string) $secret];
}

add_action('wp_enqueue_scripts', function () {
    if (!is_page() || !in_array(get_page_uri(get_queried_object_id()), ['uk/book-call', 'eu/book-call'], true)) return;
    $keys = fern_turnstile_keys();
    if ($keys['site'] && $keys['secret']) wp_enqueue_script('answerfern-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, ['in_footer'=>true, 'strategy'=>'defer']);
});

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
        $keys = fern_turnstile_keys();
        echo '<tr><th scope="row"><label for="answerfern_turnstile_site_key">Cloudflare Turnstile site key</label></th><td><input class="regular-text" id="answerfern_turnstile_site_key" name="answerfern_turnstile_site_key" value="'.esc_attr($keys['site']).'" autocomplete="off"></td></tr>';
        echo '<tr><th scope="row"><label for="answerfern_turnstile_secret_key">Cloudflare Turnstile secret key</label></th><td><input class="regular-text" type="password" id="answerfern_turnstile_secret_key" name="answerfern_turnstile_secret_key" value="" placeholder="'.($keys['secret'] ? 'Configured, leave blank to keep' : 'Enter secret key').'" autocomplete="new-password"><p class="description">The secret stays on the server. Use production keys before launch; test keys are for local checks only.</p></td></tr>';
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
    register_setting('answerfern_booking', 'answerfern_turnstile_site_key', ['type'=>'string', 'sanitize_callback'=>function ($value) { return preg_replace('/[^A-Za-z0-9_-]/', '', (string) $value); }, 'default'=>'']);
    register_setting('answerfern_booking', 'answerfern_turnstile_secret_key', ['type'=>'string', 'sanitize_callback'=>function ($value) { return $value === '' ? get_option('answerfern_turnstile_secret_key', '') : preg_replace('/[^A-Za-z0-9_-]/', '', (string) $value); }, 'default'=>'']);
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
    if ($status === 'verification') $message = '<p class="fern-booking-error" role="alert">We could not verify this request. Please refresh the page and try again.</p>';
    $times = ['09:00','10:00','11:00','12:00','14:00','15:00','16:00'];
    $options = '<option value="">Select a time</option>';
    foreach ($times as $time) $options .= '<option value="'.esc_attr($time).'">'.esc_html($time).'</option>';
    $keys = fern_turnstile_keys();
    $turnstile = $keys['site'] && $keys['secret'] ? '<div class="fern-booking-turnstile"><div class="cf-turnstile" data-sitekey="'.esc_attr($keys['site']).'" data-theme="light"></div></div>' : '';
    return '<div class="fern-booking"><div class="fern-booking-heading"><span>Request a call</span><h2>Choose your preferred time.</h2><p>Pick a weekday and time. We will confirm availability by email. No booking is final until you receive confirmation.</p></div>'.$message.'<form class="fern-booking-form" action="'.esc_url(admin_url('admin-post.php')).'" method="post">'.wp_nonce_field('fern_request_call', 'fern_booking_nonce', true, false).'<input type="hidden" name="action" value="fern_request_call"><input type="hidden" name="region" value="'.esc_attr($region).'"><div class="fern-honeypot" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" autocomplete="off" tabindex="-1"></label></div><label>Your name <input name="name" autocomplete="name" required maxlength="100"></label><label>Work email <input type="email" name="email" autocomplete="email" required maxlength="190"></label><label>Organisation <input name="organisation" autocomplete="organization" maxlength="150"></label><label>Preferred date <input type="date" name="date" min="'.esc_attr($today->format('Y-m-d')).'" required></label><label>Preferred time ('.($region === 'eu' ? 'Brussels' : 'London').' time) <select name="time" required>'.$options.'</select></label><label>What calls should we discuss? <textarea name="notes" rows="4" maxlength="1500"></textarea></label>'.$turnstile.'<button type="submit">Request this call</button><p class="fern-booking-small">Your details are used to arrange this call. See our privacy notice for more information.</p></form></div>';
});

add_action('add_meta_boxes_fern_call_request', function () {
    add_meta_box('fern-call-details', 'Request details', function ($post) {
        foreach (['name'=>'Name','email'=>'Email','organisation'=>'Organisation','date'=>'Preferred date','time'=>'Preferred time','region'=>'Region','notes'=>'Notes'] as $key=>$label) {
            echo '<p><strong>'.esc_html($label).':</strong> '.nl2br(esc_html((string) get_post_meta($post->ID, '_fern_'.$key, true))).'</p>';
        }
        echo '<p><strong>Email notification:</strong> '.(get_post_meta($post->ID, '_fern_mail_sent', true) === 'yes' ? 'Accepted by WordPress mail' : 'Not accepted by WordPress mail; contact the requester from this record.').'</p>';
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
        $keys = fern_turnstile_keys();
        if ($keys['site'] && $keys['secret']) {
            $token = sanitize_text_field(wp_unslash($_POST['cf-turnstile-response'] ?? ''));
            if (!$token || strlen($token) > 2048) { wp_safe_redirect(add_query_arg('request', 'verification', $return)); exit; }
            $verification = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'timeout'=>8,
                'body'=>['secret'=>$keys['secret'], 'response'=>$token],
            ]);
            $result = is_wp_error($verification) ? null : json_decode(wp_remote_retrieve_body($verification), true);
            if (is_wp_error($verification) || wp_remote_retrieve_response_code($verification) !== 200 || empty($result['success'])) {
                wp_safe_redirect(add_query_arg('request', 'verification', $return)); exit;
            }
        }
        $name = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
        $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
        $organisation = sanitize_text_field(wp_unslash($_POST['organisation'] ?? ''));
        $date = sanitize_text_field(wp_unslash($_POST['date'] ?? ''));
        $time = sanitize_text_field(wp_unslash($_POST['time'] ?? ''));
        $notes = sanitize_textarea_field(wp_unslash($_POST['notes'] ?? ''));
        $allowed_zones = ['Europe/Brussels','Europe/Amsterdam','Europe/Berlin','Europe/Paris','Europe/Madrid','Europe/Rome','Europe/Dublin','Europe/Lisbon','Europe/Athens','Europe/Helsinki','Europe/Warsaw','Europe/Stockholm'];
        $timezone = sanitize_text_field(wp_unslash($_POST['timezone'] ?? ''));
        if ($region === 'uk') $timezone = 'Europe/London';
        elseif (!in_array($timezone, $allowed_zones, true)) $timezone = 'Europe/Brussels';
        $zone = new DateTimeZone($timezone);
        $when = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date.' '.$time, $zone);
        $allowed_times = ['09:00','10:00','11:00','12:00','14:00','15:00','16:00'];
        if (!$name || !is_email($email) || !$when || $when->format('Y-m-d H:i') !== $date.' '.$time || $when <= new DateTimeImmutable('now', $zone) || (int)$when->format('N') > 5 || !in_array($time, $allowed_times, true)) {
            wp_safe_redirect(add_query_arg('request', 'invalid', $return)); exit;
        }
        $id = wp_insert_post(['post_type' => 'fern_call_request', 'post_status' => 'private', 'post_title' => 'Call request: '.$name.' - '.$date.' '.$time]);
        if (is_wp_error($id) || !$id) { wp_safe_redirect(add_query_arg('request', 'invalid', $return)); exit; }
        $extra = [];
        foreach (['phone','industry','country','volume'] as $field) $extra[$field] = sanitize_text_field(wp_unslash($_POST[$field] ?? ''));
        foreach (array_merge(['name'=>$name,'email'=>$email,'organisation'=>$organisation,'date'=>$date,'time'=>$time,'timezone'=>$timezone,'region'=>$region,'notes'=>$notes], $extra) as $key=>$value) update_post_meta($id, '_fern_'.$key, $value);
        $mailed = wp_mail('info@ictlondon.co.uk', 'Answer Fern call request: '.$name, "Name: $name\nEmail: $email\nOrganisation: $organisation\nRegion: $region\nPreferred date and time: $date $time\nNotes: $notes\n\nReview request in WordPress: ".admin_url('post.php?post='.$id.'&action=edit'));
        update_post_meta($id, '_fern_mail_sent', $mailed ? 'yes' : 'no');
        wp_safe_redirect(add_query_arg('request', 'received', $return)); exit;
    });
}

add_shortcode('fern_team_login', function () {
    if (is_user_logged_in()) return '<div class="fern-team-login"><p>You are signed in to the Answer Fern content workspace.</p><a href="'.esc_url(admin_url()).'">Open the editor</a></div>';
    return '<div class="fern-team-login"><h2>Content team access</h2><p>Use your Answer Fern WordPress editor account. Customer workspace access is arranged separately.</p>'.wp_login_form(['echo'=>false,'redirect'=>admin_url()]).'</div>';
});

add_shortcode('fern_demo_booking',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=$a['region']==='eu'?'eu':'uk';
 if(get_option('answerfern_booking_url_'.$r,''))return do_shortcode('[fern_booking region="'.$r.'"]');
 $industry=sanitize_key($_GET['industry']??'');$sectors=fern_ref_sectors($r);
 $status=sanitize_key($_GET['request']??'');
 $h='<div class="fr-panel fr-demo"><div class="fr-demo-status" role="status">';
 if($status==='received')$h.='<h3>Your demo request has been received.</h3><p>Thank you for telling us about your business. Our team will review your request and contact you using the details you provided.</p><p>Your preferred time is not confirmed yet. We will contact you to agree the appointment.</p>';
 elseif($status)$h.='<p>We could not complete your request. Please check the details and try again.</p>';
 $h.='</div><form class="fern-booking-form" action="'.esc_url(admin_url('admin-post.php')).'" method="post">'.wp_nonce_field('fern_request_call','fern_booking_nonce',true,false).'<input type="hidden" name="action" value="fern_request_call"><input type="hidden" name="region" value="'.esc_attr($r).'"><div class="fern-honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>';
 $h.='<fieldset data-step="0"><legend>Tell us about your business.</legend><label>Full name<input name="name" required autocomplete="name" maxlength="100"></label><label>Work email<input type="email" name="email" required autocomplete="email" maxlength="190"></label><label>Company name<input name="organisation" required maxlength="150" autocomplete="organization"></label><label>Business telephone number, optional<input type="tel" name="phone" autocomplete="tel" maxlength="40"></label><label>Industry<select name="industry" required><option value="">Choose an industry</option>';
 foreach($sectors as $slug=>$s)$h.='<option value="'.esc_attr($slug).'" '.selected($industry,$slug,false).'>'.esc_html($s[0]).'</option>';
 $h.='<option value="other">Other</option></select></label><label>Country<input name="country" required autocomplete="country-name" maxlength="100"></label><label>Approximate monthly call volume<input name="volume" type="number" min="0" max="100000000"></label><label>Which calls would you like Fern to handle?<textarea name="notes" maxlength="1500" placeholder="For example, appointment enquiries, after-hours calls or customer follow-ups."></textarea></label><button type="button" data-next>Choose a suitable time</button></fieldset>';
 $h.='<fieldset data-step="1"><legend>Choose a suitable time.</legend><p>Your preferred time requires confirmation.</p>';
 if($r==='eu'){
  $h.='<label>Local time zone<select name="timezone">';
  foreach(['Europe/Brussels','Europe/Amsterdam','Europe/Berlin','Europe/Paris','Europe/Madrid','Europe/Rome','Europe/Dublin','Europe/Lisbon','Europe/Athens','Europe/Helsinki','Europe/Warsaw','Europe/Stockholm'] as $z)$h.='<option>'.esc_html($z).'</option>';
  $h.='</select></label>';
 }else $h.='<input type="hidden" name="timezone" value="Europe/London"><p>Times shown in Europe/London.</p>';
 $h.='<label>Preferred date<input type="date" name="date" required></label><label>Preferred time<select name="time" required><option value="">Select a time</option>';
 foreach(['09:00','10:00','11:00','12:00','14:00','15:00','16:00'] as $t)$h.='<option>'.$t.'</option>';
 $h.='</select></label><button type="button" data-back>Back</button> <button type="button" data-next>Review your details</button></fieldset><fieldset data-step="2"><legend>Review your details.</legend><div data-review></div>';
 $keys=fern_turnstile_keys();if($keys['site']&&$keys['secret'])$h.='<div class="fern-booking-turnstile"><div class="cf-turnstile" data-sitekey="'.esc_attr($keys['site']).'"></div></div>';
 return $h.'<button type="button" data-back>Back</button> <button type="submit">Request my demo</button><p>See our <a href="'.esc_url(home_url('/'.$r.'/privacy/')).'">privacy notice</a> for information about your details.</p></fieldset></form></div>';
});

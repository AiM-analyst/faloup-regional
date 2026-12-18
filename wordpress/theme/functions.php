<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
});
add_action('template_redirect', function () {
    if (is_admin() || ($_SERVER['REQUEST_URI'] ?? '') !== '/') return;
    $country = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? '';
    $eu = explode(' ', 'AT BE BG HR CY CZ DK EE FI FR DE GR HU IE IT LV LT LU MT NL PL PT RO SK SI ES SE');
    wp_safe_redirect(home_url(in_array($country, $eu, true) ? '/eu/' : '/uk/'));
    exit;
});
add_filter('use_block_editor_for_post', '__return_false');
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('answerfern', get_stylesheet_uri(), [], '1.0');
});
add_action('wp_head', function () {
    if (is_page()) {
        $description = get_post_meta(get_queried_object_id(), '_answerfern_description', true);
        if ($description) echo '<meta name="description" content="'.esc_attr($description).'">';
    }
});

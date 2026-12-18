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
    wp_enqueue_style('answerfern', get_stylesheet_uri(), [], '2.4');
    wp_register_script('fern-menu', false, [], '2.0', true);
    wp_enqueue_script('fern-menu');
    wp_add_inline_script('fern-menu', "document.addEventListener('click',function(event){var button=event.target.closest('.fern-menu-button');if(!button)return;var header=button.closest('.fern-header');var open=header.classList.toggle('fern-menu-open');button.setAttribute('aria-expanded',open?'true':'false');button.setAttribute('aria-label',open?'Close navigation':'Open navigation');});");
});
add_filter('elementor/image_size/get_attachment_image_html', function ($html) {
    if (str_contains($html, 'answer-fern-hero.webp')) {
        $html = str_replace('loading="lazy"', 'loading="eager" fetchpriority="high"', $html);
    }
    return $html;
});
add_action('wp_head', function () {
    if (is_page()) {
        $description = get_post_meta(get_queried_object_id(), '_answerfern_description', true);
        if ($description) echo '<meta name="description" content="'.esc_attr($description).'">';
    }
});

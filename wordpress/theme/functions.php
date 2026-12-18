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
add_filter('language_attributes', function ($attributes) {
    if (is_admin()) return $attributes;
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $language = str_starts_with($path, 'uk/') || $path === 'uk' ? 'en-GB' : 'en';
    return preg_replace('/lang="[^"]+"/', 'lang="'.$language.'"', $attributes);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('answerfern', get_stylesheet_uri(), [], '2.5');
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
        $path = get_page_uri(get_queried_object_id());
        if (preg_match('~^(uk|eu)(?:/(.*))?$~', $path, $match)) {
            $other = $match[1] === 'uk' ? 'eu' : 'uk';
            $suffix = $match[2] ?? '';
            $other_page = get_page_by_path($other.($suffix ? '/'.$suffix : ''));
            if ($other_page && $other_page->post_status === 'publish') {
                echo '<link rel="alternate" hreflang="en-GB" href="'.esc_url(home_url('/uk/'.($suffix ? $suffix.'/' : ''))).'">';
                echo '<link rel="alternate" hreflang="en" href="'.esc_url(home_url('/eu/'.($suffix ? $suffix.'/' : ''))).'">';
            }
        }
    }
});
add_filter('pre_get_document_title', function ($title) {
    if (!is_page()) return $title;
    $seo_title = get_post_meta(get_queried_object_id(), '_answerfern_seo_title', true);
    return $seo_title ?: $title;
});
add_action('add_meta_boxes_page', function () {
    add_meta_box('answerfern-seo', 'Answer Fern search appearance', function ($post) {
        wp_nonce_field('answerfern_save_seo', 'answerfern_seo_nonce');
        $title = get_post_meta($post->ID, '_answerfern_seo_title', true);
        $description = get_post_meta($post->ID, '_answerfern_description', true);
        echo '<p><label for="answerfern_seo_title">SEO title</label><br><input class="widefat" id="answerfern_seo_title" name="answerfern_seo_title" value="'.esc_attr($title).'" maxlength="70"></p>';
        echo '<p><label for="answerfern_description">Meta description</label><br><textarea class="widefat" id="answerfern_description" name="answerfern_description" rows="3" maxlength="160">'.esc_textarea($description).'</textarea></p>';
    }, 'page', 'normal', 'default');
});
add_action('save_post_page', function ($post_id) {
    if (!isset($_POST['answerfern_seo_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['answerfern_seo_nonce'])), 'answerfern_save_seo')) return;
    if (!current_user_can('edit_page', $post_id) || wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) return;
    update_post_meta($post_id, '_answerfern_seo_title', sanitize_text_field(wp_unslash($_POST['answerfern_seo_title'] ?? '')));
    update_post_meta($post_id, '_answerfern_description', sanitize_textarea_field(wp_unslash($_POST['answerfern_description'] ?? '')));
});
add_filter('the_content', function ($content) {
    if (is_admin() || !is_page() || !in_the_loop() || !is_main_query()) return $content;
    $path = get_page_uri(get_queried_object_id());
    if (!in_array($path, ['uk/guides', 'eu/guides'], true)) return $content;
    $guides = get_pages(['parent'=>get_queried_object_id(), 'sort_column'=>'post_date', 'sort_order'=>'DESC', 'post_status'=>'publish']);
    if (!$guides) return $content;
    $html = '<section class="fern-guide-index"><div class="fern-guide-inner"><div class="fern-guide-heading"><h2>Explore the guides.</h2><p>Practical answers for the calls your team handles every day.</p></div><div class="fern-guide-grid">';
    foreach ($guides as $guide) {
        $description = get_post_meta($guide->ID, '_answerfern_description', true);
        $html .= '<a class="fern-guide-card" href="'.esc_url(get_permalink($guide)).'"><span>Guide</span><h3>'.esc_html(get_the_title($guide)).'</h3><p>'.esc_html($description ?: wp_trim_words(wp_strip_all_tags($guide->post_content), 25)).'</p><strong>Read guide ↗</strong></a>';
    }
    return $content.$html.'</div></div></section>';
}, 99);

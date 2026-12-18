<?php
// Upgrade class settings from the initial local import.
$posts = get_posts(['post_type'=>['page','elementor_library'], 'post_status'=>'publish', 'numberposts'=>-1]);
foreach ($posts as $post) {
    $raw = get_post_meta($post->ID, '_elementor_data', true);
    if (!$raw || (!str_contains($raw, '_css_classes') && !str_contains($raw, 'book-demo'))) continue;
    $data = json_decode($raw, true);
    foreach ($data as &$element) {
        if (isset($element['settings']['_css_classes'])) {
            $element['settings']['css_classes'] = $element['settings']['_css_classes'];
            unset($element['settings']['_css_classes']);
        }
    }
    unset($element);
    array_walk_recursive($data, function (&$value) {
        if ($value === 'https://faloup.com/book-demo') $value = 'mailto:info@ictlondon.co.uk?subject=Answer%20Fern%20demo';
    });
    update_post_meta($post->ID, '_elementor_data', wp_slash(wp_json_encode($data)));
}

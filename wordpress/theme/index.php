<?php
defined('ABSPATH') || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<?php
$region = str_starts_with(trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'), 'eu') ? 'eu' : 'uk';
function fern_template($slug) {
    $post = get_page_by_path($slug, OBJECT, 'elementor_library');
    if ($post && class_exists('Elementor\\Plugin')) echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($post->ID, true);
}
echo '<div class="fern-site-header">';
fern_template('fern-header-' . $region);
echo '</div>';
while (have_posts()) { the_post(); the_content(); }
fern_template('fern-footer-' . $region);
wp_footer(); ?></body></html>

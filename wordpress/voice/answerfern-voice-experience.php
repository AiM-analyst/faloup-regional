<?php
/**
 * Plugin Name: Answer Fern Voice Experience
 * Description: Regional recorded conversations and secure ElevenLabs voice trials.
 * Version: 1.0.0
 * Requires PHP: 8.1
 */
defined('ABSPATH') || exit;
define('AFV_DIR',plugin_dir_path(__FILE__));
define('AFV_URL',plugin_dir_url(__FILE__));
require_once AFV_DIR.'includes/api.php';
require_once AFV_DIR.'includes/shortcodes.php';
require_once AFV_DIR.'includes/player.php';
require_once AFV_DIR.'includes/admin.php';
add_action('wp_enqueue_scripts',function(){
 if(is_admin())return;
 wp_enqueue_style('answerfern-voice',AFV_URL.'assets/css/voice.css',[],'1.1.0');
 wp_enqueue_script('answerfern-player',AFV_URL.'assets/js/player.js',[],'1.1.0',true);
 wp_enqueue_script('answerfern-voice',AFV_URL.'assets/js/voice.bundle.js',[],'1.0.0',true);
});

<?php
// Run with WP-CLI after confirming publication rights. Local draft imports are allowed on local environments.
if(wp_get_environment_type()!=='local' && getenv('ANSWERFERN_AUDIO_RIGHTS_CONFIRMED')!=='1')WP_CLI::error('Confirm audio rights before importing to a public site.');
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/image.php';
$dir=WP_PLUGIN_DIR.'/answerfern-voice-experience/assets/audio/';
$ids=(array)get_option('answerfern_voice_media',[]);
foreach(glob($dir.'*.mp3') as $file){
 $name=basename($file);
 if(!empty($ids[$name]) && get_post($ids[$name]))continue;
 $tmp=wp_tempnam($name);copy($file,$tmp);
 $id=media_handle_sideload(['name'=>$name,'tmp_name'=>$tmp],0,'Answer Fern voice: '.$name);
 if(is_wp_error($id)){@unlink($tmp);WP_CLI::warning($id->get_error_message());continue;}
 $ids[$name]=$id;WP_CLI::log('Imported '.$name);
}
update_option('answerfern_voice_media',$ids);
WP_CLI::success('Voice media inventory updated.');

<?php
defined('ABSPATH') || exit;
add_action('admin_menu',function(){
 add_options_page('Answer Fern Voice','Answer Fern Voice','manage_options','answerfern-voice',function(){
  if(!current_user_can('manage_options'))return;
  $tabs=['overview'=>'Overview','connection'=>'ElevenLabs connection','voices'=>'Voices','recordings'=>'Recorded conversations','agents'=>'Live agents','regions'=>'Regional settings','limits'=>'Demo limits','diagnostics'=>'Diagnostics'];
  $tab=sanitize_key($_GET['tab']??'overview');if(!isset($tabs[$tab]))$tab='overview';
  $config=null;
  $secret=getenv('ANSWERFERN_VOICE_PROXY_SECRET');
  if($secret){
   $res=wp_remote_get(afv_backend().'/admin/config',['timeout'=>10,'headers'=>['X-AnswerFern-Proxy'=>$secret]]);
   if(!is_wp_error($res)&&wp_remote_retrieve_response_code($res)===200)$config=json_decode(wp_remote_retrieve_body($res),true);
  }
  $notice='';
  if(isset($_POST['afv_save_config']) && $config && check_admin_referer('afv_save_config')){
   $input=wp_unslash($_POST);
   foreach(['uk','eu'] as $r){
    if(isset($input['agent'][$r]))$config['agents'][$r]=sanitize_text_field($input['agent'][$r]);
    if(isset($input['voice'][$r]))$config['voices'][$r]=sanitize_text_field($input['voice'][$r]);
    if(isset($input['label'][$r]))$config['labels'][$r]=sanitize_text_field($input['label'][$r]);
   }
   if($tab==='limits'){
    $config['enabled']=isset($input['enabled']);$config['hourly']=(int)($input['hourly']??3);$config['daily']=(int)($input['daily']??30);
   }
   if($tab==='regions')$config['workflows']=array_values(array_intersect(afv_config('regions')['workflows'],array_map('sanitize_key',(array)($input['workflows']??[]))));
   $res=wp_remote_post(afv_backend().'/admin/config',['timeout'=>15,'headers'=>['Content-Type'=>'application/json','X-AnswerFern-Proxy'=>$secret],'body'=>wp_json_encode($config)]);
   $notice=!is_wp_error($res)&&wp_remote_retrieve_response_code($res)===200?'Settings saved.':'Settings could not be saved. Check the values and connection.';
  }
  echo '<div class="wrap"><h1>Answer Fern Voice</h1><nav class="nav-tab-wrapper">';
  foreach($tabs as $k=>$label)echo '<a class="nav-tab '.($k===$tab?'nav-tab-active':'').'" href="'.esc_url(admin_url('options-general.php?page=answerfern-voice&tab='.$k)).'">'.esc_html($label).'</a>';
  echo '</nav><h2>'.esc_html($tabs[$tab]).'</h2>';
  if($notice)echo '<div class="notice notice-info"><p>'.esc_html($notice).'</p></div>';
  if($tab==='recordings' && isset($_POST['afv_rights']) && check_admin_referer('afv_rights')){
   update_option('answerfern_audio_rights_confirmed',isset($_POST['confirmed'])?'1':'0');
  }
  if(in_array($tab,['connection','diagnostics'],true)){
   echo '<p>Backend: '.esc_html(afv_backend()).'</p><p>Proxy secret: '.(getenv('ANSWERFERN_VOICE_PROXY_SECRET')?'Configured':'Not configured').'</p>';
   if($tab==='diagnostics' && $secret){
    $usage=wp_remote_get(afv_backend().'/admin/usage',['timeout'=>10,'headers'=>['X-AnswerFern-Proxy'=>$secret]]);
    $stats=!is_wp_error($usage)&&wp_remote_retrieve_response_code($usage)===200?json_decode(wp_remote_retrieve_body($usage),true):null;
    if(isset($stats['days'])){
     echo '<h3>Voice session reservations</h3><p>UTC daily reservations, including unsuccessful connections. These are not billed minutes.</p><ul>';
     foreach($stats['days'] as $day)echo '<li>'.esc_html($day['date']).' · '.esc_html($day['reservations']).'</li>';
     echo '</ul>';
    }
    echo '<p><a href="https://elevenlabs.io/app/usage" target="_blank" rel="noopener noreferrer">Check actual usage and billing in ElevenLabs</a></p>';
   }
   if($tab==='diagnostics' && isset($_POST['afv_check']) && check_admin_referer('afv_diagnostics')){
    $res=wp_remote_get(afv_backend().'/options',['timeout'=>10,'headers'=>['X-AnswerFern-Proxy'=>getenv('ANSWERFERN_VOICE_PROXY_SECRET')?:'']]);
    echo '<p>'.(is_wp_error($res)?'Connection failed.':'Backend HTTP status: '.esc_html(wp_remote_retrieve_response_code($res))).'</p>';
   }
   echo '<form method="post">';wp_nonce_field('afv_diagnostics');submit_button('Check connection','secondary','afv_check');echo '</form>';
  }elseif(in_array($tab,['voices','agents','regions','limits'],true)){
   if(!$config){echo '<p>Backend configuration is unavailable.</p>';}
   else{
    echo '<form method="post">';wp_nonce_field('afv_save_config');
    if($tab==='voices')foreach(['uk','eu'] as $r){
     echo '<h3>'.esc_html(strtoupper($r)).'</h3><p><label>Voice ID <input name="voice['.$r.']" value="'.esc_attr($config['voices'][$r]).'"></label></p><p><label>Display name <input name="label['.$r.']" value="'.esc_attr($config['labels'][$r]).'"></label></p>';
    }
    if($tab==='agents')foreach(['uk','eu'] as $r)echo '<p><label>'.esc_html(strtoupper($r)).' agent ID <input name="agent['.$r.']" value="'.esc_attr($config['agents'][$r]).'"></label></p>';
    if($tab==='regions')foreach(afv_config('regions')['workflows'] as $w)echo '<p><label><input type="checkbox" name="workflows[]" value="'.esc_attr($w).'" '.checked(in_array($w,$config['workflows'],true),true,false).'> '.esc_html($w).'</label></p>';
    if($tab==='limits')echo '<p><label><input type="checkbox" name="enabled" '.checked(!empty($config['enabled']),true,false).'> Enable live voice conversations</label></p>';
    if($tab==='limits')foreach(['hourly'=>'Sessions per IP per hour','daily'=>'Global sessions per day'] as $k=>$label)echo '<p><label>'.esc_html($label).' <input type="number" min="1" max="'.($k==='hourly'?10:100).'" name="'.$k.'" value="'.esc_attr($config[$k]).'"></label></p>';
    if($tab==='limits')echo '<p>Maximum conversation duration is 180 seconds on the ElevenLabs agents. Changing that limit requires updating both agents and the Worker configuration.</p>';
    submit_button('Save voice settings','primary','afv_save_config');echo '</form>';
   }
  }elseif($tab==='recordings'){
   $manifest=afv_manifest();$selected=sanitize_key($_GET['recording']??'');
   if(isset($_POST['afv_save_transcript']) && isset($manifest[$selected]) && check_admin_referer('afv_transcript_'.$selected)){
    $turns=$manifest[$selected]['turns'];$valid=true;
    foreach($turns as $i=>&$t){
     $v=wp_unslash($_POST['turn'][$i]??[]);$start=$v['start']??null;$end=$v['end']??null;
     if(!is_numeric($start)||!is_numeric($end)||$start<0||$end<=$start||$end>$manifest[$selected]['duration']+0.5){$valid=false;break;}
     $t['start']=(float)$start;$t['end']=(float)$end;$t['text']=sanitize_textarea_field($v['text']??'');
    }unset($t);
    if($valid){$over=(array)get_option('answerfern_voice_transcripts',[]);$over[$selected]=$turns;update_option('answerfern_voice_transcripts',$over);echo '<p>Transcript saved.</p>';}
    else echo '<p>Check the timestamps against the recording duration.</p>';
   }
   echo '<form method="post">';wp_nonce_field('afv_rights');echo '<label><input type="checkbox" name="confirmed" value="1" '.checked(get_option('answerfern_audio_rights_confirmed'),'1',false).'> Commercial rights confirmed for these recordings</label>';submit_button('Save rights confirmation','secondary','afv_rights');echo '</form>';
   foreach($manifest as $k=>$v)echo '<p><a href="'.esc_url(admin_url('options-general.php?page=answerfern-voice&tab=recordings&recording='.$k)).'">'.esc_html($v['title'].' · '.$k.' · '.$v['duration'].' seconds').'</a></p>';
   if(isset($manifest[$selected])){
    echo '<form method="post">';wp_nonce_field('afv_transcript_'.$selected);
    foreach($manifest[$selected]['turns'] as $i=>$t)echo '<fieldset><legend>'.esc_html($t['speaker']).'</legend><label>Start <input type="number" step="0.01" name="turn['.$i.'][start]" value="'.esc_attr($t['start']).'"></label> <label>End <input type="number" step="0.01" name="turn['.$i.'][end]" value="'.esc_attr($t['end']).'"></label><textarea name="turn['.$i.'][text]">'.esc_textarea($t['text']).'</textarea></fieldset>';
    submit_button('Save transcript','primary','afv_save_transcript');echo '</form>';
   }
  }else echo '<p>Place the Answer Fern voice shortcodes in Elementor. Configure the backend and rights before publishing recordings.</p>';
  echo '</div>';
 });
});

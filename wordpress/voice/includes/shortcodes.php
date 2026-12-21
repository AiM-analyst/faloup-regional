<?php
defined('ABSPATH') || exit;
function afv_region($r){return $r==='eu'?'eu':'uk';}
function afv_api_url(){return untrailingslashit(rest_url('answerfern/v1/voice'));}
function afv_manifest(){
 $manifest=afv_config('audio-manifest');$over=(array)get_option('answerfern_voice_transcripts',[]);
 foreach($over as $key=>$turns)if(isset($manifest[$key])&&is_array($turns))$manifest[$key]['turns']=$turns;
 return $manifest;
}
function afv_audio_allowed(){
 return getenv('ANSWERFERN_AUDIO_RIGHTS_CONFIRMED')==='1' || get_option('answerfern_audio_rights_confirmed')==='1' || wp_get_environment_type()==='local';
}
add_shortcode('answerfern_audio',function($a){
 $a=shortcode_atts(['scenario'=>'appointment','region'=>'uk'],$a);$r=afv_region($a['region']);
 $manifest=afv_manifest();$key=$a['scenario'];
 if($key==='appointment')$key.='-'.$r;
 elseif($r==='eu'&&isset($manifest[$key.'-eu']))$key.='-eu';
 $s=$manifest[$key]??null;
 if(!$s)return '<p>Recording unavailable.</p>';
 $file=AFV_DIR.'assets/audio/'.$s['file'];$id=((array)get_option('answerfern_voice_media',[]))[$s['file']]??0;
 $url=$id?wp_get_attachment_url($id):AFV_URL.'assets/audio/'.$s['file'];
 if(!afv_audio_allowed()||(!$id&&!is_file($file)))return '<p class="afv-note">The recording is awaiting publication approval.</p>';
 $html='<div class="afv-player"><h3>'.esc_html($s['title']).'</h3><p>Illustrative conversation.</p><audio controls preload="metadata" src="'.esc_url($url).'"></audio><div class="afv-moments">';
 $moments=$a['scenario']==='appointment'?['The appointment request','A change of preference','The confirmed appointment']:['Opening request','Conversation continues','Agreed next step'];
 $indices=$a['scenario']==='appointment'?[0,2,5]:[0,(int)(count($s['turns'])/2),count($s['turns'])-1];
 foreach($moments as $i=>$label)$html.='<button type="button" data-time="'.esc_attr($s['turns'][$indices[$i]]['start']).'">'.esc_html($label).'</button>';
 $html.='</div><button type="button" data-restart-audio>Restart</button><span class="afv-duration"></span><div class="afv-transcript">';
 foreach($s['turns'] as $t)$html.='<p data-start="'.esc_attr($t['start']).'" data-end="'.esc_attr($t['end']).'"><strong>'.esc_html($t['speaker']).'</strong> '.esc_html($t['text']).'</p>';
 return $html.'</div><p><strong>Outcome:</strong> '.esc_html($s['outcome']).'</p></div>';
});
function afv_trial($r,$workflow='appointment',$builder=false){
 $r=afv_region($r);$workflow=in_array($workflow,afv_config('regions')['workflows'],true)?$workflow:'appointment';
 $h='<div class="afv-trial" data-af-voice data-region="'.esc_attr($r).'" data-workflow="'.esc_attr($workflow).'" data-api="'.esc_url(afv_api_url()).'">';
 $h.='<label>Workflow <select data-workflow-select>';
 foreach(['appointment'=>'Appointment booking','support'=>'Customer support','sales'=>'Sales enquiry','outbound'=>'Outbound follow-up','handover'=>'Human handover','multilingual'=>'Multilingual property','custom'=>'Your business'] as $k=>$v)$h.='<option value="'.$k.'" '.selected($workflow,$k,false).'>'.esc_html($v).'</option>';
 $h.='</select></label><div class="afv-options"><label>Voice <select data-voice-select><option value="uk" '.selected($r,'uk',false).'>Alice, British English</option><option value="eu" '.selected($r,'eu',false).'>Sarah, international English</option></select></label><label>Language <select data-language>';
 foreach(['en'=>'English','fr'=>'French','de'=>'German','nl'=>'Dutch'] as $k=>$v)$h.='<option value="'.$k.'">'.esc_html($v).'</option>';
 $h.='</select></label></div><div data-builder '.($builder?'':'hidden').'><h3>Try Fern with your business.</h3><p>Tell us about your business and the calls you receive. Set your greeting, business information and handover rules, then speak to your sample agent.</p>';
 $fields=['business_name'=>['Business name','Westbrook Home Services',100],'industry'=>['Industry','Home services',100],'business_description'=>['Business description','A fictional home services business.',500],'conversation_purpose'=>['Conversation purpose','Handle service enquiries and arrange engineer callbacks.',300],'opening_hours'=>['Opening hours','Monday to Friday, 09:00–17:00.',160],'opening_greeting'=>['Opening greeting','Hello, thank you for calling Westbrook Home Services. This is Fern. How can I help you?',200],'frequently_asked_questions'=>['Frequently asked questions','When is the service team available?',500],'approved_information'=>['Approved answers','Our service team is available from Monday to Friday, nine until five.',800],'handover_rules'=>['Human handover rules','Offer a callback when a customer needs specialist assistance.',500]];
 foreach($fields as $k=>[$label,$value,$max])$h.='<label>'.esc_html($label).'<textarea data-business="'.esc_attr($k).'" maxlength="'.$max.'">'.esc_textarea($value).'</textarea></label>';
 foreach(['uk','eu'] as $vr){
  $name='fern-preview-'.$vr.'.mp3';$id=((array)get_option('answerfern_voice_media',[]))[$name]??0;
  $url=$id?wp_get_attachment_url($id):AFV_URL.'assets/audio/'.$name;
  if(afv_audio_allowed() && ($id || is_file(AFV_DIR.'assets/audio/'.$name)))$h.='<audio hidden preload="none" data-voice-preview="'.$vr.'" src="'.esc_url($url).'"></audio>';
 }
 $h.='<button type="button" data-preview-voice>Preview voice</button> <button type="button" data-reset>Reset instructions</button></div>';
 $h.='<p>This is an AI voice demonstration. Please use fictional customer information and avoid sharing sensitive personal details.</p><p>Your microphone audio is sent to ElevenLabs to generate responses and a transcript. The current agent settings do not save call audio and retain conversation data for seven days. Review the <a href="'.esc_url(home_url('/'.$r.'/privacy/')).'">privacy notice</a> before starting.</p>';
 $h.='<div class="afv-status" role="status" aria-live="polite">Ready to start.</div><div class="afv-actions"><button type="button" data-start>Start conversation</button><button type="button" data-mute hidden>Mute microphone</button><button type="button" data-end hidden>End conversation</button></div><div class="afv-activity" aria-hidden="true"></div><div class="afv-transcript" aria-live="polite"></div><div data-review hidden></div></div>';
 return $h;
}
add_shortcode('answerfern_voice_trial',function($a){$a=shortcode_atts(['region'=>'uk','scenario'=>'appointment'],$a);return afv_trial($a['region'],$a['scenario']);});
add_shortcode('answerfern_agent_builder',function($a){$a=shortcode_atts(['region'=>'uk'],$a);return afv_trial($a['region'],'custom',true);});
add_shortcode('answerfern_voice_selector',function($a){$a=shortcode_atts(['region'=>'uk'],$a);return afv_trial($a['region']);});
add_shortcode('answerfern_conversation_review',function(){return '<p>Call reviews appear after a live conversation ends.</p>';});
add_shortcode('answerfern_recordings',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=afv_region($a['region']);
 $html='<div id="listen-fern" class="afv-recordings" data-region="'.$r.'"><label>Explore another conversation <select data-recording-select>';
 foreach(['appointment'=>'Appointment booking','support'=>'Customer support','handover'=>'Engineer callback','sales'=>'Sales enquiry','outbound'=>'Outbound follow-up','multilingual'=>'Multilingual conversation','declined'=>'Callback declined','multilingual-german'=>'German conversation','multilingual-dutch'=>'Dutch conversation'] as $k=>$v)$html.='<option value="'.$k.'">'.esc_html($v).'</option>';
 $html.='</select></label>';
 foreach(['appointment','support','handover','sales','outbound','multilingual','declined','multilingual-german','multilingual-dutch'] as $k){
  $html.='<section data-recording="'.$k.'" '.($k==='appointment'?'':'hidden').'>'.do_shortcode('[answerfern_audio scenario="'.$k.'" region="'.$r.'"]').'</section>';
 }
 return $html.'<a data-try-link href="'.esc_url(home_url('/'.$r.'/try-fern/?workflow=appointment')).'">Try this conversation</a></div>';
});
add_shortcode('answerfern_try',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=afv_region($a['region']);
 $workflow=sanitize_key($_GET['workflow']??'appointment');if(!in_array($workflow,afv_config('regions')['workflows'],true))$workflow='appointment';
 return '<nav class="afv-try-nav" aria-label="Ways to try Fern"><a href="#speak-fern"><strong>Speak to Fern</strong><span>Have a live conversation with an AI voice agent.</span></a><a href="#listen-fern"><strong>Listen to a conversation</strong><span>Hear a recorded customer conversation and follow its transcript.</span></a><a href="#build-fern"><strong>Try your own business</strong><span>Configure a sample agent using your business information.</span></a><a href="#practice-fern"><strong>Try guided practice</strong><span>Choose different customer responses and explore the possible outcomes.</span></a></nav><section id="speak-fern"><h2>Talk to Fern</h2>'.afv_trial($r,$workflow==='custom'?'appointment':$workflow).'</section><section id="listen-fern"><h2>Recorded conversations</h2>'.do_shortcode('[answerfern_recordings region="'.$r.'"]').'</section><section id="build-fern"><h2>Make it relevant to your business</h2>'.afv_trial($r,'custom',true).'</section><section id="practice-fern"><h2>Guided practice</h2>'.do_shortcode('[fern_try region="'.$r.'"]').'</section>';
});
add_shortcode('answerfern_lab_link',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=afv_region($a['region']);
 return '<div class="afv-lab-link" data-lab-region="'.$r.'"><a href="'.esc_url(home_url('/'.$r.'/try-fern/?workflow=custom#build-fern')).'">Test these instructions by voice</a><p>Speak to Fern using the greeting and business information you have entered.</p></div>';
});

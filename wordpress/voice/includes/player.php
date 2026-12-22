<?php
defined('ABSPATH') || exit;
function afp_record($key,$region) {
 $m=afv_manifest();
 $regional=$key==='appointment'?$key.'-'.$region:($region==='eu'&&isset($m[$key.'-eu'])?$key.'-eu':$key);
 if(!isset($m[$regional]) || !afv_audio_allowed())return null;
 $s=$m[$regional];$id=((array)get_option('answerfern_voice_media',[]))[$s['file']]??0;
 if(!$id&&!is_file(AFV_DIR.'assets/audio/'.$s['file']))return null;
 $s['url']=$id?wp_get_attachment_url($id):AFV_URL.'assets/audio/'.$s['file'];
 $s['chapters']=$key==='appointment'?['Appointment request','Change of preference','Agreed appointment']:['Opening request','Conversation continues','Outcome'];
 $s['indices']=$key==='appointment'?[0,2,5]:[0,(int)floor(count($s['turns'])/2),count($s['turns'])-1];
 return $s;
}
function afp_player($keys,$region,$select=false) {
 $records=[];
 foreach($keys as $key)if($record=afp_record($key,$region))$records[$key]=$record;
 if(!$records)return '<p>Recording unavailable.</p>';
 $id=wp_unique_id('afp-');
 $h='<div class="afp-player" id="'.esc_attr($id).'" data-records="'.esc_attr(wp_json_encode($records,JSON_UNESCAPED_SLASHES)).'">';
 if($select){
  $h.='<label class="afp-select">Conversation <select data-afp-select>';
  foreach($records as $key=>$record)$h.='<option value="'.esc_attr($key).'">'.esc_html($record['title']).'</option>';
  $h.='</select></label>';
 }
 return $h.'<div class="afp-heading"><span>Recorded conversation</span><h3 data-afp-title></h3><p data-afp-context></p></div>
 <audio preload="metadata"></audio>
 <div class="afp-controls"><button type="button" data-afp-play aria-label="Play recording">Play</button><button type="button" data-afp-restart aria-label="Restart recording">↺</button>
 <input type="range" data-afp-seek min="0" max="100" value="0" step="0.1" aria-label="Playback position">
 <span data-afp-time>0:00 / 0:00</span><label class="afp-volume">Volume <input type="range" data-afp-volume min="0" max="1" step=".05" value="1"></label></div>
 <div class="afp-chapters" data-afp-chapters aria-label="Conversation chapters"></div>
 <div class="afp-excerpt" data-afp-excerpt aria-live="off"></div><p class="afp-outcome" data-afp-outcome></p>
 <details><summary>Full transcript</summary><div data-afp-transcript></div></details></div>';
}

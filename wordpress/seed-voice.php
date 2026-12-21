<?php
// Add voice widgets to existing Elementor layouts without rebuilding the homepage.
if (!shortcode_exists('answerfern_voice_trial')) {
 WP_CLI::warning('Activate Answer Fern Voice Experience, then rerun the seed to add voice components.');
 return;
}
function afv_migrate_tree(&$nodes,$region){
 foreach($nodes as &$node){
  if(($node['widgetType']??'')==='button' && ($node['settings']['text']??'')==='Hear Fern in action')$node['settings']['link']['url']='#listen-fern';
  if(isset($node['elements']))afv_migrate_tree($node['elements'],$region);
  if(($node['widgetType']??'')==='shortcode' && str_contains($node['settings']['shortcode']??'','[fern_approved_audio'))$node['settings']['shortcode']='';
 }
 unset($node);
 $updated=[];
 foreach($nodes as $node){
  $updated[]=$node;
  if(($node['widgetType']??'')==='shortcode' && str_contains($node['settings']['shortcode']??'','[fern_ref type="setup"'))
   $updated[]=af_widget('shortcode',['shortcode'=>'[answerfern_lab_link region="'.$region.'"]']);
 }
 $nodes=$updated;
}
function afv_hero_link(&$node,$base) {
 if(($node['settings']['css_classes']??'')==='fern-hero-actions') {
  $node['elements'][]=af_button('Try a live conversation',$base.'try-fern/#speak-fern','fern-secondary');
  return true;
 }
 foreach($node['elements']??[] as $i=>$child) {
  if(afv_hero_link($child,$base)){ $node['elements'][$i]=$child; return true; }
 }
 return false;
}
foreach(['uk','eu'] as $r){
 $base=home_url('/'.$r.'/');$home=get_page_by_path($r);
 if($home && !get_post_meta($home->ID,'_afv_migrated',true)){
  $elements=json_decode(get_post_meta($home->ID,'_elementor_data',true),true);
  if(is_array($elements)){
   afv_migrate_tree($elements,$r);
   $eu=$r==='eu';
   $section=af_story_section('Listen to a customer call',$eu?'Maya needs a different appointment time.':"Thursday morning doesn't suit Maya.",
    $eu?'Listen to how Fern responds when Maya asks for another appointment time. Follow the conversation from the initial request to the confirmed outcome.':'Listen to what happens when Maya asks for a different appointment time. Follow the conversation from her first request to the agreed appointment.',
    af_widget('shortcode',['shortcode'=>'[answerfern_recordings region="'.$r.'"]','css_classes'=>'fr-widget']),
    ['Try a live conversation'=>$base.'try-fern/#speak-fern']);
   array_splice($elements,1,0,[$section]);
   afv_hero_link($elements[0],$base);
   af_save($home->ID,$elements);update_post_meta($home->ID,'_afv_migrated',1);
  }
 }
 af_page($r.'/try-fern','Try Fern',fr_detail_page('Talk to Fern. See how it responds.',
  $r==='eu'?'Try a customer conversation, ask a different question or change your request during the call. Experience how Fern responds.':'Try a customer conversation, ask a different question or change your mind halfway through the call. Experience how Fern responds.',
  [af_widget('shortcode',['shortcode'=>'[answerfern_try region="'.$r.'"]'])]),'Explore recorded, guided and live Answer Fern voice conversations.',40);
}

foreach(['uk','eu'] as $r) {
 $p=get_page_by_path($r);if(!$p)continue;
 $els=json_decode(get_post_meta($p->ID,'_elementor_data',true),true);
 if(!is_array($els)||empty($els[0]['elements']))continue;
 $extra=null;
 foreach($els[0]['elements'] as $i=>$n)if(($n['widgetType']??'')==='button' && ($n['settings']['text']??'')==='Try a live conversation'){$extra=$n;unset($els[0]['elements'][$i]);}
 if($extra){$els[0]['elements']=array_values($els[0]['elements']);afv_hero_link($els[0],home_url('/'.$r.'/'));af_save($p->ID,$els);}
}

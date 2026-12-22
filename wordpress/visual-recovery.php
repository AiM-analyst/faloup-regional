<?php
require_once __DIR__.'/visual-layout.php';
$pages=get_posts(['post_type'=>['page','elementor_library'],'post_status'=>'any','numberposts'=>-1]);
$count=0;
foreach($pages as $page){
 $raw=get_post_meta($page->ID,'_elementor_data',true);if(!$raw)continue;
 $nodes=json_decode($raw,true);if(!is_array($nodes))continue;
 $region=str_ends_with($page->post_name,'eu')?'eu':'uk';
 if(str_starts_with($page->post_name,'fern-header-')){
  $walk=function(&$items) use (&$walk){
   foreach($items as &$n){
    if(str_contains($n['settings']['css_classes']??'','fern-nav')){
     $items2=[];
     foreach($n['elements'] as $child)if(($child['settings']['text']??'')!=='Home')$items2[]=$child;
     if(!str_contains(wp_json_encode($items2),'fern_region_switch'))$items2[]=['id'=>substr(md5(uniqid('',true)),0,8),'elType'=>'widget','widgetType'=>'shortcode','settings'=>['_css_classes'=>'fr-region-widget','shortcode'=>'[fern_region_switch]'],'elements'=>[]];
     $n['elements']=$items2;
    }elseif(!empty($n['elements']))$walk($n['elements']);
   }
  };$walk($nodes);
 }
 $clean=function(&$items,$section='') use (&$clean,$page,$region){
  $out=[];
  foreach($items as $n){
   $c=$n['settings']['css_classes']??$n['settings']['_css_classes']??'';
   $raw=wp_json_encode($n['settings']??[],JSON_UNESCAPED_SLASHES);
   $context=$section;
   if(str_contains($c,'fr-pattern-'))$context=$c;
   if(str_contains($raw,'fr-problem')){
    $n=['id'=>$n['id'],'elType'=>'widget','widgetType'=>'shortcode','settings'=>['_css_classes'=>'fr-widget','shortcode'=>'[fern_problem]'],'elements'=>[]];
   }elseif(str_contains($c,'fr-experience-grid')){
    $n=['id'=>$n['id'],'elType'=>'widget','widgetType'=>'shortcode','settings'=>['_css_classes'=>'fr-widget','shortcode'=>'[fern_experiences region="'.$region.'"]'],'elements'=>[]];
   }elseif(str_contains($context,'fr-pattern-wide') && (str_contains($raw,'answerfern_audio')||str_contains($raw,'fern_sales_image')||str_contains($raw,'A buyer requests a quote for 250 mounting brackets.')||str_contains($raw,'Listen to how Fern collects')))continue;
   elseif(str_contains($context,'fr-pattern-workflow') && str_contains($raw,'answerfern_audio'))continue;
   elseif(str_contains($raw,'answerfern_lab_link'))continue;
   if(!empty($n['elements']))$clean($n['elements'],$context);
   $out[]=$n;
  }
  $items=$out;
 };
 $nodes=af_visual_layout($nodes);$clean($nodes);
 $after=wp_json_encode($nodes);if($after===$raw)continue;
 update_post_meta($page->ID,'_elementor_data',wp_slash($after));
 foreach(['_elementor_element_cache','_elementor_page_assets','_elementor_css'] as $key)delete_post_meta($page->ID,$key);
 $count++;
}
WP_CLI::success("Updated $count layouts.");

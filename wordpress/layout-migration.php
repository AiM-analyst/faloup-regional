<?php
// Run with WP-CLI after a database backup. Preserves Elementor edits and widget IDs.
require_once __DIR__.'/layout-refinement.php';
$pages=get_posts(['post_type'=>['page','elementor_library'],'post_status'=>'any','numberposts'=>-1]);
$rewrite=function(&$nodes) use (&$rewrite) {
 foreach($nodes as &$n) {
  $settings=&$n['settings'];
  $class=$settings['_css_classes']??$settings['css_classes']??'';
  if(str_contains($class,'fr-region-widget')) { $n['_remove']=true; continue; }
  foreach(['editor','title','text','html'] as $key) if(isset($settings[$key]) && is_string($settings[$key])) {
   $settings[$key]=af_layout_text(str_replace(
    ['in this fictional record','Fictional demonstration','Fictional customer','fictional record','Fictional example','Example customer conversation','Example call record','Oliver needs a quotation for 250 mounting brackets.'],
    ['in this call record','Conversation walkthrough','Customer','call record','Call record','Customer conversation','Call record','A buyer requests a quote for 250 mounting brackets.'],
    $settings[$key]));
  }
  if(!empty($n['elements'])) $rewrite($n['elements']);
 }
 unset($n);
 $nodes=array_values(array_filter($nodes,fn($n)=>empty($n['_remove'])));
};
$count=0;
foreach($pages as $page) {
 $raw=get_post_meta($page->ID,'_elementor_data',true);
 if(!$raw) continue;
 $nodes=json_decode($raw,true);if(!is_array($nodes))continue;
 $before=wp_json_encode($nodes);$rewrite($nodes);$nodes=af_layout_group($nodes);
 if(str_starts_with($page->post_name,'fern-header-')) {
  $region=str_ends_with($page->post_name,'eu')?'eu':'uk';
  $addhome=function(&$items) use (&$addhome,$region) {
   foreach($items as &$item) {
    if(str_contains($item['settings']['css_classes']??'','fern-nav')) {
     $first=$item['elements'][0]??null;
     if($first && ($first['settings']['text']??'')!=='Home') {
      $home=$first;$home['id']=substr(md5(uniqid('',true)),0,8);
      $home['settings']['text']='Home';$home['settings']['link']['url']=home_url('/'.$region.'/');
      array_unshift($item['elements'],$home);
     }
    } elseif(!empty($item['elements'])) $addhome($item['elements']);
   }
  };
  $addhome($nodes);
 }
 $addimage=function(&$items) use (&$addimage) {
  foreach($items as &$item) {
   if(empty($item['elements']))continue;
   if(str_contains($item['settings']['css_classes']??'','fr-layout-visual')) {
    $raw=wp_json_encode($item['elements']);
    if(str_contains($raw,'scenario=\"sales\"') && !str_contains($raw,'fern_sales_image')) {
     array_unshift($item['elements'],['id'=>substr(md5(uniqid('',true)),0,8),'elType'=>'widget','widgetType'=>'shortcode','settings'=>['_css_classes'=>'fr-widget','shortcode'=>'[fern_sales_image]'],'elements'=>[]]);
    }
   } else $addimage($item['elements']);
  }
 };
 $addimage($nodes);
 $after=wp_json_encode($nodes);if($before===$after)continue;
 update_post_meta($page->ID,'_elementor_data',wp_slash($after));
 foreach(['_elementor_element_cache','_elementor_page_assets','_elementor_css'] as $key)delete_post_meta($page->ID,$key);
 $count++;
}
WP_CLI::success("Updated $count layouts.");

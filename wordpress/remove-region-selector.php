<?php
// Remove only the region selector from existing shared header templates.
$count=0;
$remove=function($nodes) use (&$remove) {
 $result=[];
 foreach($nodes as $node){
  if(str_contains(wp_json_encode($node['settings']??[]),'fern_region_switch'))continue;
  if(!empty($node['elements']))$node['elements']=$remove($node['elements']);
  $result[]=$node;
 }
 return $result;
};
foreach(get_posts(['post_type'=>'elementor_library','post_status'=>'any','numberposts'=>-1]) as $post){
 if(!str_starts_with($post->post_name,'fern-header-'))continue;
 $raw=get_post_meta($post->ID,'_elementor_data',true);$nodes=json_decode($raw,true);
 if(!is_array($nodes)||!str_contains($raw,'fern_region_switch'))continue;
 update_post_meta($post->ID,'_elementor_data',wp_slash(wp_json_encode($remove($nodes))));
 foreach(['_elementor_element_cache','_elementor_page_assets','_elementor_css'] as $key)delete_post_meta($post->ID,$key);
 $count++;
}
WP_CLI::success("Removed selector from $count headers.");

<?php
require_once __DIR__.'/visual-layout.php';
$count=0;
foreach(get_posts(['post_type'=>['page','elementor_library'],'post_status'=>'any','numberposts'=>-1]) as $page){
 $raw=get_post_meta($page->ID,'_elementor_data',true);if(!$raw||!str_contains($raw,'fern_ref_trust'))continue;
 $nodes=json_decode($raw,true);if(!is_array($nodes))continue;
 $after=wp_json_encode(af_visual_layout($nodes));if($after===$raw)continue;
 update_post_meta($page->ID,'_elementor_data',wp_slash($after));
 foreach(['_elementor_element_cache','_elementor_page_assets','_elementor_css'] as $k)delete_post_meta($page->ID,$k);
 $count++;
}
WP_CLI::success("Updated $count trust layouts.");

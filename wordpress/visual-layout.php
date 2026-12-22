<?php
// Apply shared presentation patterns to existing Elementor content.
function af_visual_layout($nodes) {
 foreach($nodes as &$node) {
  if(!empty($node['elements']))$node['elements']=af_visual_layout($node['elements']);
  $c=$node['settings']['css_classes']??'';
  if(!str_contains($c,'fj-section'))continue;
  $raw=wp_json_encode($node['elements']??[],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
  $pattern='split';
  if(str_contains($raw,'The phone rings. But your team is already busy.'))$pattern='problem';
  elseif(str_contains($raw,'Now imagine Fern answering your calls.')||str_contains($raw,"Let's make every conversation count."))$pattern='conversion';
  elseif(str_contains($raw,'fern_ref_industries')||str_contains($raw,'fern_ref_guides')||str_contains($raw,'fern_ref_trust')||str_contains($raw,'96 of 120 calls')||str_contains($raw,'Keep the conversation moving after the first call.')||str_contains($raw,'See what happened while your team was working.')||str_contains($raw,'Understand what AI voice agents mean for your business.'))$pattern='wide';
  elseif(str_contains($raw,'Know when a person needs to take over.')||str_contains($raw,'Make customer conversations useful beyond the call.'))$pattern='workflow';
  if(str_contains($raw,'fern_ref_trust') && str_contains($c,'fr-pattern-split'))$node['settings']['css_classes']=str_replace('fr-pattern-split','fr-pattern-wide',$c);
  elseif(!str_contains($c,'fr-pattern-'))$node['settings']['css_classes'].=' fr-pattern-'.$pattern;
 }
 unset($node);return $nodes;
}

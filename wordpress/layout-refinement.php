<?php
function af_layout_text($text) {
 $text=str_replace([
  'A customer needs to reschedule an appointment. Another has a question about your services. Someone else is waiting for a quotation. Each conversation matters, even when your team is occupied.',
  'A customer needs to rearrange an appointment. Another wants to know your opening hours. Someone else is waiting for a quotation. Each conversation matters, even when your team cannot stop what they are doing.',
  'A customer might ask another question, request a different time or decide they would rather speak to someone. Fern can respond to these changes while keeping track of the conversation.',
  'Understand how many calls were answered, which enquiries were resolved, how many appointments were arranged and where customers still need a response.',
  'Your customers may speak different languages. Explore how Fern can continue a conversation in a supported language while retaining the information already provided.',
  'A customer may start a conversation in English and feel more comfortable continuing in another language. Explore how Fern can respond in supported languages without losing the context.',
  'Every business receives different calls. Explore the conversations that matter in your industry and see how Fern could help your team handle them.',
  'Listen to an example, explore a conversation or try Fern for your own business.',
  'Oliver needs a quotation for 250 mounting brackets.',
  'Example call record.', 'Illustrative conversation.', 'Illustrative business activity.',
  'Fictional customer enquiries','James’s example call record','Example outcome:','Example preference:'
 ],[
  'One customer needs to move an appointment. Another is waiting for a quote.',
  'One customer needs to move an appointment. Another wants your opening hours.',
  'Choose a different time or ask for a person to see how Fern responds.',
  'See call outcomes and where your team needs to follow up.',
  'Explore how a property enquiry continues in another language.',
  'Explore how a property enquiry continues in another language.',
  'Explore the calls your industry handles most often.',
  'Listen to Fern or try a conversation.',
  'A buyer requests a quote for 250 mounting brackets.',
  'Call record.', '', '',
  'Customer enquiries','James’s call record','Outcome:','Preference:'
 ],$text);
 return str_replace([
  'Examples are illustrative. Live business connections require configuration and approval.',
  'Fictional demonstration','Fictional sample data','Fictional industry example',
  'Explore the call example','Answer Fern’s guided call examples',
  'The examples simulate handovers. A telephone transfer requires a supported connection.',
  'Explore the fictional Alder Dental call.','confirmed in this example.',
  'worked example','worked euro example','industry-specific examples',
  'Hear an example customer call','pricing and worked billing examples',
  'example workflows','Example connections','Example connection patterns.',
  'with a fictional call','a fictional practice','a fictional support issue',
  'using fictional information','an example conversation','a sample agent','fictional information','worked example','worked euro example','For example,'
 ],[
  'Business connections require configuration and approval.',
  'Conversation walkthrough','Practice data','Industry walkthrough',
  'Explore the call','Answer Fern’s guided conversations',
  'Handovers are simulated. A telephone transfer requires a supported connection.',
  'Explore the Alder Dental call.','confirmed in the walkthrough.',
  'billing calculation','calculation in euros','industry conversations',
  'Hear a customer call','pricing and billing calculations',
  'workflows','Connections','Connection patterns.',
  'with a test call','a practice','a test support issue',
  'using non-sensitive information','a conversation','a practice agent','non-sensitive information','worked calculation','calculation in euros','For instance,'
 ],$text);
}
function af_layout_remove_text($text) {
 $plain=trim(strip_tags($text));
 return in_array($plain,[
  'What if these conversations could continue without interrupting your team?',
  'The customer gets a clear next step, while the business receives a record of what was agreed.',
  'But how does Fern know what your business can offer?',
  'Answering the question is only part of the job. The next step matters too.',
  'Some conversations need more than an answer. They need a person.',
  'Whatever happens during the call, your team needs to know what happened next.',
  'One conversation is useful. A week of conversations can reveal much more.',
  'Your customers may also need to have these conversations in different languages.',
  'These conversations become more useful when they fit the systems your business already uses.',
  'Start with a conversation about your business.'
 ],true);
}
// Shared layout transformation. Preserve existing Elementor widgets and their IDs.
function af_layout_group($nodes) {
 foreach($nodes as &$node) {
  foreach(['editor','title','text','html'] as $key) if(isset($node['settings'][$key]) && is_string($node['settings'][$key])) $node['settings'][$key]=af_layout_text($node['settings'][$key]);
  if(!empty($node['elements'])) $node['elements']=af_layout_group($node['elements']);
  $class=$node['settings']['css_classes']??'';
  if(!preg_match('/(?:^|\s)fj-section(?:\s|$)/',$class) || empty($node['elements'])) continue;
  if(str_contains($class,'fr-layout-section') || str_contains($class,'fr-text-section')) continue;
  $children=$node['elements']; $copy=[];$visual=[];
  foreach($children as $child) {
   $c=$child['settings']['_css_classes']??$child['settings']['css_classes']??'';
   if(str_contains($c,'fr-widget') || str_contains($c,'fj-lab-widget')) $visual[]=$child;
   else $copy[]=$child;
  }
  if(!$visual) { $node['settings']['css_classes']=$class.' fr-text-section'; continue; }
  $wrap=function($items,$name) {
   return ['id'=>substr(md5(uniqid('',true)),0,8),'elType'=>'container','isInner'=>false,
    'settings'=>['content_width'=>'full','css_classes'=>$name],'elements'=>$items];
  };
  $node['elements']=[$wrap($copy,'fr-layout-copy'),$wrap($visual,'fr-layout-visual')];
  $node['settings']['css_classes']=$class.' fr-layout-section';
 }
 unset($node);
 return array_values(array_filter($nodes,fn($n)=>!af_layout_remove_text($n['settings']['editor']??'')));
}

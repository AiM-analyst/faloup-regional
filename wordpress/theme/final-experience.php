<?php
defined('ABSPATH') || exit;
function af_final_panel($type,$r) {
 $eu=$r==='eu';$b=home_url('/'.$r.'/');
 if($type==='setup') {
  $g='Hello, thank you for calling Westbrook Customer Services. This is Fern. How can I help you?';
  $hours=$eu?'Our collection desk is open on Saturdays from 09:00 to 13:00. Customers should bring their order reference and identification.':'Our collection desk is open on Saturdays from 9 am to 1 pm. Customers should bring their order reference and identification.';
  return '<div class="fr-panel fr-lab" data-region="'.$r.'"><div class="fj-options" role="group" aria-label="Business instructions"><button type="button" data-tab="0" aria-pressed="true">Greeting</button><button type="button" data-tab="1" aria-pressed="false">Business knowledge</button><button type="button" data-tab="2" aria-pressed="false">Test a conversation</button></div>
  <section data-pane="0"><p>Decide how Fern introduces your business.</p><label>Your opening greeting<textarea data-greeting maxlength="180">'.esc_textarea($g).'</textarea></label></section>
  <section data-pane="1" hidden><p>Provide the information Fern can use when answering customer questions.</p><label>Approved business information<textarea data-hours maxlength="500">'.esc_textarea($hours).'</textarea></label></section>
  <section data-pane="2" hidden><p>See how Fern uses your business information in a customer conversation.</p><label>Customer question<select data-question><option value="0">Are you open on Saturday?</option><option value="1">Can I rearrange my appointment?</option><option value="2">Can I speak to someone?</option></select></label><div class="fr-state-result" data-preview aria-live="polite"></div></section></div>';
 }
 if($type==='outbound') {
  $rows=[['James Wilson','Heating service','Enquiry qualified','Check Thursday availability','Asked to arrange a heating service.'],['Emily Clarke','Installation quotation','Callback requested','After 16:00','Requested a quotation and a call after work.'],['Daniel Morgan','Maintenance enquiry','No further action','Close enquiry','Decided not to proceed with maintenance.'],['Sarah Miller','Annual service','Callback requested','Tomorrow morning','Asked for a morning callback about the annual service.'],['Alex Martin','Property maintenance','Follow-up required','Review contact preferences','The call was unanswered.']];
  $h='<div class="fr-panel fr-enquiries" data-rows="'.esc_attr(wp_json_encode($rows)).'"><h3>Customer enquiries</h3><div class="fj-options" role="group" aria-label="Filter enquiries">';
  foreach(['All enquiries','Enquiry qualified','Question resolved','Callback requested','Follow-up required','No further action'] as $i=>$label)$h.='<button type="button" data-filter="'.$i.'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($label).'</button>';
  return $h.'</div><p class="fr-count" aria-live="polite">5 enquiries</p><div class="fr-row-list"></div><div class="fr-row-detail" aria-live="polite"></div></div>';
 }
 if($type==='handover') {
  $states=[
   ['Someone is available',['Direct the conversation to the appropriate team member when a supported transfer is available.','Outcome: transfer requested.'],'Transfer requested','Service engineers'],
   ['The team is busy',["Offer a callback and collect the customer's preferred time.",$eu?'Preference: after 16:00.':'Preference: after 4 pm.'],'Callback requested','Service engineers'],
   ['The customer declines',["Respect the customer's decision and close the conversation without arranging an unwanted callback.",'No callback arranged.'],'Conversation closed','No follow-up']
  ];
  return fern_ref_choices('handover',$states,'<div class="fr-dialog"><p><b>James</b> Could I speak to one of your engineers?</p></div>').fern_ref_note('Simulated handover. A real transfer requires a supported telephone connection.');
 }
 if($type==='record') {
  $fields=['Customer request'=>'Speak to an engineer about a boiler fault.','Information collected'=>'Customer name, service location and preferred callback time.','Conversation outcome'=>'Engineer unavailable. Callback requested.','Human involvement'=>'Service team required.','Next action'=>$eu?'Review the enquiry and arrange a callback after 16:00.':'Review the enquiry and arrange a callback after 4 pm.'];
  $h='<div class="fr-panel"><h3>James’s call record</h3><dl class="fr-record">';
  foreach($fields as $k=>$v)$h.='<div><dt>'.esc_html($k).'</dt><dd>'.esc_html($v).'</dd></div>';
  return $h.'</dl>'.fern_ref_note('Callback requested. Completion is pending.').'</div>';
 }
 if($type==='integrations') {
  $states=[['Appointments and scheduling',['Customer conversation','Structured information','Business workflow: scheduling request for review.'],'Scheduling option'],['Sales and customer records',['Customer conversation','Structured information','Business workflow: sales enquiry for review.'],'Customer records option'],['Support and follow-up',['Customer conversation','Structured information','Business workflow: support follow-up for review.'],'Support option']];
  return fern_ref_choices('integrations',$states,'').fern_ref_note('Connection options require implementation and approval.');
 }
 return '';
}
add_shortcode('fern_language_stories',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=$a['region']==='eu'?'eu':'uk';$b=home_url('/'.$r.'/');
 $langs=['French'=>['multilingual','fr','Bien sûr. Quel logement souhaitez-vous visiter ?'],'German'=>['multilingual-german','de','Natürlich. Welche Immobilie möchten Sie besichtigen?'],'Dutch'=>['multilingual-dutch','nl','Natuurlijk. Welke woning wilt u bezichtigen?']];
 $h='<div class="fr-language-stories"><div class="fj-options" role="group" aria-label="Choose a language"><span>Choose a language</span>';
 foreach($langs as $name=>[$key,$code,$translation])$h.='<button type="button" data-language-choice="'.$code.'" aria-pressed="'.($code==='fr'?'true':'false').'">'.$name.'</button>';
 $h.='</div>';
 foreach($langs as $name=>[$key,$code,$translation]){
  $h.='<section data-language-panel="'.$code.'" '.($code==='fr'?'':'hidden').'><p><b>Sofia</b> Could we continue in '.$name.'?</p><p><b>English translation</b> Of course. Which property would you like to view?</p>'.do_shortcode('[answerfern_audio scenario="'.$key.'" region="'.$r.'"]').'<p>Property viewing requested for Friday afternoon.</p>';
  $h.='<a href="'.esc_url($b.'try-fern/?workflow=multilingual&language='.$code.'#speak-fern').'">Try a multilingual conversation</a></section>';
 }
 return $h.'</div>';
});

add_shortcode('fern_sales_image',function(){
 return '<figure class="fr-workflow-image"><img loading="lazy" src="'.esc_url(get_stylesheet_directory_uri().'/industry-images/manufacturing-wholesale.webp').'" alt="A manufacturing team member examines a metal component"><figcaption>Manufacturing enquiry</figcaption></figure>';
});

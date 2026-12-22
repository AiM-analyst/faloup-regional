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
  <section data-pane="2" hidden><p>See how Fern uses your business information in a customer conversation.</p><label>Customer question<select data-question><option value="0">Are you open on Saturday?</option><option value="1">Can I rearrange my appointment?</option><option value="2">Can I speak to someone?</option></select></label><div class="fr-state-result" data-preview aria-live="polite"></div>'.do_shortcode('[answerfern_lab_link region="'.$r.'"]').'</section></div>';
 }
 if($type==='outbound') {
  $rows=[['James Wilson','Heating service','Enquiry qualified','Check Thursday availability','Asked to arrange a heating service.'],['Emily Clarke','Installation quotation','Callback requested','After 16:00','Requested a quotation and a call after work.'],['Daniel Morgan','Maintenance enquiry','No further action','Close enquiry','Decided not to proceed with maintenance.'],['Sarah Miller','Annual service','Callback requested','Tomorrow morning','Asked for a morning callback about the annual service.'],['Alex Martin','Property maintenance','Follow-up required','Review contact preferences','The call was unanswered.']];
  $h='<div class="fr-panel fr-enquiries" data-region="'.$r.'" data-rows="'.esc_attr(wp_json_encode($rows)).'"><div class="fr-enquiry-head"><div><h3>Customer enquiries</h3><p>Select a record to review the next action.</p></div>'.do_shortcode('[fern_sales_image]').'</div><div class="fj-options" role="group" aria-label="Filter enquiries">';
  foreach(['All enquiries','Enquiry qualified','Question resolved','Callback requested','Follow-up required','No further action'] as $i=>$label)$h.='<button type="button" data-filter="'.$i.'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($label).'</button>';
  $h.='</div><p class="fr-count" aria-live="polite">5 enquiries</p><div class="fr-enquiry-table"><div class="fr-enquiry-labels"><span>Customer</span><span>Enquiry</span><span>Outcome</span><span>Next action</span></div><div class="fr-row-list"></div></div><div class="fr-row-detail" aria-live="polite"></div>';
  if(function_exists('afp_player'))$h.='<details class="fr-sales-recording"><summary>Listen to the manufacturing sales enquiry</summary>'.afp_player(['sales'],$r).'</details>';
  return $h.'</div>';
 }
 if($type==='handover') {
  $states=[
   ['Someone is available',['I can check whether an engineer is available to help.','Transfer requested when a supported connection is available.'],'Transfer requested','Service engineers'],
   ['The team is busy',["I can arrange for the service team to call you back.",$eu?'Preferred time: after 16:00.':'Preferred time: after 4 pm.'],'Callback requested','Service engineers'],
   ['The customer declines',["Of course. Thank you for calling.","No callback arranged."],'Conversation closed','No follow-up']
  ];
  $h=fern_ref_choices('handover',$states,'<div class="fr-dialog"><p><b>James</b> Could I speak to one of your engineers?</p></div>');
  if(function_exists('afp_player'))$h.='<div class="fr-handover-audio" hidden>'.afp_player(['handover','declined'],$r).'</div>';
  return $h.'<p class="fr-disclosure">Transfers require a supported telephone connection.</p>';
 }
 if($type==='record') {
  $fields=['Customer'=>'James Wilson','Enquiry'=>'Boiler fault. Requested an engineer.','Assigned team'=>'Service engineers','Preferred callback time'=>$eu?'After 16:00':'After 4 pm','Conversation summary'=>'The engineer was unavailable. James requested a callback.','Next action'=>$eu?'Review the enquiry and arrange a callback after 16:00.':'Review the enquiry and arrange a callback after 4 pm.'];
  $h='<div class="fr-panel fr-call-record"><div class="fr-record-head"><h3>James’s call record</h3><span>Callback requested</span></div><dl class="fr-record">';
  foreach($fields as $k=>$v)$h.='<div><dt>'.esc_html($k).'</dt><dd>'.($k==='Next action'?fern_ref_icon('route').' ':'').esc_html($v).'</dd></div>';
  return $h.'</dl></div>';
 }
 if($type==='integrations') {
  $dest=['Scheduling'=>['Appointment request','Scheduling workflow','Review the requested appointment.'],'Sales records'=>['Quotation enquiry','Sales records workflow','Review the quotation request.'],'Support'=>['Support request','Support workflow','Review the customer issue.']];
  $h='<div class="fr-panel fr-integrations" data-destinations="'.esc_attr(wp_json_encode($dest)).'"><div class="fj-options" role="group" aria-label="Choose workflow">';
  foreach(array_keys($dest) as $i=>$label)$h.='<button type="button" data-destination="'.esc_attr($label).'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($label).'</button>';
  return $h.'</div><div class="fr-flow-steps" aria-live="polite"><div>'.fern_ref_icon('phone').'<strong>Customer conversation</strong></div><div>'.fern_ref_icon('note').'<strong>Structured information</strong><span data-dest-record></span></div><div>'.fern_ref_icon('route').'<strong data-dest-title></strong><span data-dest-action></span></div></div><p class="fr-disclosure">Connections require configuration and approval.</p></div>';
 }
 return '';
}
add_shortcode('fern_language_stories',function($a){
 $r=($a['region']??'uk')==='eu'?'eu':'uk';
 $langs=['fr'=>['French','multilingual','Bien sûr. Quel logement souhaitez-vous visiter ?'],'de'=>['German','multilingual-german','Natürlich. Welche Immobilie möchten Sie besichtigen?'],'nl'=>['Dutch','multilingual-dutch','Natuurlijk. Welke woning wilt u bezichtigen?']];
 $h='<div class="fr-language-stories" data-languages="'.esc_attr(wp_json_encode($langs)).'"><div class="fr-dialog"><p><b>Sofia</b> I would like to arrange a property viewing.</p><p><b>Fern</b> Of course. Which property are you interested in?</p></div><div class="fj-options" role="group" aria-label="Choose a language">';
 foreach($langs as $code=>[$name])$h.='<button type="button" data-lang="'.$code.'" aria-pressed="'.($code==='fr'?'true':'false').'">'.esc_html($name).'</button>';
 $h.='</div><div class="fr-dialog" aria-live="polite"><p data-lang-request></p><p data-lang-response></p><p data-lang-translation></p><p><b>Sofia</b> The two-bedroom apartment. Friday afternoon works for me.</p></div>';
 if(function_exists('afp_player'))$h.=afp_player(['multilingual','multilingual-german','multilingual-dutch'],$r);
 return $h.'<p><b>Conversation context</b> · Property viewing · Two-bedroom apartment · Friday afternoon</p><a class="fr-inline" href="'.esc_url(home_url('/'.$r.'/try-fern/?workflow=multilingual&language=fr#speak-fern')).'">Try a multilingual conversation</a></div>';
});
add_shortcode('fern_sales_image',function(){
 return '<figure class="fr-workflow-image"><img loading="lazy" src="'.esc_url(get_stylesheet_directory_uri().'/assets/wholesale-brackets-CtgYspsb.webp').'" alt="Metal mounting brackets"><figcaption>Manufacturing enquiry</figcaption></figure>';
});

add_shortcode('fern_problem',function(){
 $cards=[['calendar-clock','An appointment needs changing.','A customer needs another time while reception is busy.'],['phone','A customer needs an answer.','A customer wants to know when they can collect an order.'],['note','A new enquiry needs following up.','A prospective customer is waiting for a quotation.']];
 $h='<div class="fr-problem-cards">';
 foreach($cards as [$icon,$title,$copy])$h.='<article>'.fern_ref_icon($icon).'<h3>'.esc_html($title).'</h3><p>'.esc_html($copy).'</p></article>';
 return $h.'</div>';
});
add_shortcode('fern_experiences',function($a){
 $r=($a['region']??'uk')==='eu'?'eu':'uk';$b=home_url('/'.$r.'/try-fern/');
 $cards=[['phone','Listen to Fern','Hear how a customer conversation unfolds.','Explore recordings',$b.'#listen-fern'],['team','Speak to Fern','Ask questions and experience a live response.','Start a conversation',$b.'#speak-fern'],['route','Your own business','Test Fern using your business information.','Configure my agent',$b.'?workflow=custom#build-fern']];
 $h='<div class="fr-experience-cards">';
 foreach($cards as [$icon,$title,$copy,$cta,$url])$h.='<article>'.fern_ref_icon($icon).'<h3>'.esc_html($title).'</h3><p>'.esc_html($copy).'</p><a href="'.esc_url($url).'">'.esc_html($cta).'</a></article>';
 return $h.'</div>';
});

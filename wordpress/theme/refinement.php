<?php
defined('ABSPATH') || exit;
function fern_region_copy($r) {
    $eu=$r==='eu';
    return [
      'hero_eyebrow'=>$eu?'AI voice agents for European businesses':'AI voice agents for UK businesses',
      'hero_copy'=>$eu?'Handle customer enquiries, schedule appointments and follow up with customers across your business. When a conversation needs a person, Fern helps your team continue with the information already collected.':'Answer enquiries, arrange appointments and follow up with customers while your team gets on with its work. When a conversation needs a person, Fern helps your team pick up where it left off.',
      'hero_line'=>$eu?'Adapt your call handling to your business hours, customer languages and operational requirements.':'Built around your business hours, customer questions and the way your team works.',
      'appointment_title'=>$eu?'Maya needs a different appointment time.':"Thursday morning doesn't suit Maya.",
      'appointment_copy'=>$eu?'Maya wants to reschedule her dental appointment. The first available time does not fit her schedule. See how Fern responds when she asks for an alternative.':"Maya needs to rearrange her dental appointment. The first time Fern offers doesn't work for her. See how the conversation changes when she asks for something different.",
      'setup_copy'=>$eu?'Define your opening hours, approved information and the situations that require a member of your team. Set the instructions before Fern handles its first customer call.':'Fern should know when you open, what your team can promise and which questions need a person. Set the instructions before the first customer rings.',
      'outbound_title'=>$eu?'Five customers are waiting for a follow-up.':'Five people asked you to ring them back.',
      'outbound_copy'=>$eu?'Some are ready to schedule an appointment. Others need a quotation or prefer to speak later. Fern helps your team identify the next action for each enquiry.':'Some are ready to book. Others need a quotation or a call later in the day. Fern helps your team understand where each enquiry stands and what needs to happen next.',
      'handover_copy'=>$eu?'Some requests require specialist knowledge, a decision from your team or a human conversation. Fern helps transfer the request with the information already collected.':'A customer may need specialist advice, an exception to your usual process or simply prefer to speak to someone. Fern helps your team take over with the relevant details.',
      'record_title'=>$eu?'Before your engineer calls James back.':'Before your engineer rings James back.',
      'record_copy'=>$eu?'James has already explained his request. Your engineer can review the call record, understand the situation and prepare for the next conversation.':'James has already explained what he needs. Your engineer opens the call record and knows where to begin, without asking him to repeat the entire conversation.',
      'language_title'=>$eu?'One business. Customers speaking different languages.':'Could we continue in another language?',
      'language_copy'=>$eu?'Customer enquiries can arrive in different languages. Explore how a conversation could continue when a caller asks to switch to another supported language.':'Customers do not always prefer to speak English. Explore how a conversation could continue when a caller asks to use another supported language.',
      'integration_copy'=>$eu?'Connect supported business systems so appointment details, customer information and follow-up requests can move into the tools your team already uses.':'Your team should not have to copy the same information from a call into a diary, customer record or support ticket. Connect Fern to supported business tools so the information reaches the right place.',
      'industry_title'=>$eu?'Different businesses. Different conversations.':'What are your callers asking for?',
      'industry_copy'=>$eu?"Explore how customer calls can fit into your industry's existing workflows, from appointment scheduling and property enquiries to customer support and commercial follow-up.":'Every business receives different calls. Start with the enquiries your team handles every day, from patient appointments and property viewings to service requests and sales quotations.',
      'final_copy'=>$eu?'Bring a typical customer call to your demo. We will explore how Fern could handle the conversation, collect the relevant information and involve your team when needed.':"Bring a typical customer enquiry to your demo. We'll work through what Fern should say, what information it needs and when someone from your team should take over."
    ];
}
function fern_ref_note($text='Interactive walkthrough.') { return ''; }
function fern_ref_icon($name) {
    $p=[
      'phone'=>'<path d="M5 4h3l2 5-2 2a14 14 0 0 0 5 5l2-2 5 2v3a2 2 0 0 1-2 2A17 17 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
      'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18m-13 5 3 3 5-5"/>',
      'note'=>'<rect x="5" y="5" width="14" height="16" rx="2"/><path d="M9 5V3h6v2M8 11h8m-8 4h8"/>',
      'calendar-clock'=>'<rect x="3" y="4" width="17" height="16" rx="2"/><path d="M7 2v4m9-4v4M3 9h17"/><circle cx="16" cy="16" r="5" fill="white"/><path d="M16 13v3l2 1"/>',
      'check'=>'<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
      'team'=>'<circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2m1-16a4 4 0 0 1 0 8m1 3a5 5 0 0 1 4 5"/>',
      'route'=>'<path d="M3 6h8a5 5 0 0 1 5 5v6m-4-4 4 4 4-4"/>'
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($p[$name]??$p['check']).'</svg>';
}
function fern_ref_hero($r) {
    $place=$r==='eu'?'Amsterdam':'Bristol'; $time=$r==='eu'?'Thursday, 16:30':'Thursday, 4:30 pm';
    return '<div class="fr-call-flow"><div class="fr-flow-head">'.fern_ref_icon('phone').'<div><small>Incoming call</small><strong>Alder Dental, '.$place.'</strong></div></div><div class="fr-flow-line"></div><div class="fr-flow-head">'.fern_ref_icon('route').'<div><small>Appointment enquiry</small><strong>Fern is answering</strong></div></div><div class="fr-flow-line"></div><div class="fr-flow-head">'.fern_ref_icon('calendar').'<div><small>Appointment confirmed</small><strong>'.$time.'</strong></div></div>'.fern_ref_note('Illustrative conversation.').'</div>';
}
function fern_ref_panel($type,$r) {
    $eu=$r==='eu'; $base=home_url('/'.$r.'/');
    if ($type==='hero') return fern_ref_hero($r);
    if ($type==='appointment') {
      $initial=$eu?["Hello, I would like to reschedule my appointment.","Of course. Thursday at 10:30 is available. Would that work for you?"]:["Hi, I'd like to rearrange my appointment, please.","Of course. I have Thursday at half past ten available. Would that suit you?"];
      $states=[
        ['That time works for me.',["Yes, Thursday morning works for me.",$eu?'Your appointment is confirmed for Thursday at 10:30.':'Lovely. Your appointment is confirmed for Thursday at half past ten.'],'Appointment confirmed','Thursday, 10:30','Confirmed'],
        ['Is there a later appointment?',[$eu?'I am working at that time. Is there a later appointment?':"I'm working then. Is there anything a little later?",$eu?'Let me check the calendar. Thursday at 16:30 is also available. Would that work for you?':'Let me check the diary. I also have Thursday at half past four available. Would that work for you?'],'Alternative appointment offered','Thursday, 16:30','Awaiting acceptance'],
        [$eu?'I would prefer to speak to reception.':"I'd rather speak to reception.",[$eu?'Could I speak to a member of the reception team?':'Actually, could I speak to someone at reception?',$eu?'Of course. I will check whether someone is available.':'Of course. Let me check whether someone is available.'],'Human assistance requested','Not booked','Human assistance requested']
      ];
      return fern_ref_choices('appointment',$states,'<div class="fr-dialog"><p><b>Maya</b> '.esc_html($initial[0]).'</p><p><b>Fern</b> '.esc_html($initial[1]).'</p></div>').'<a class="fr-inline" href="'.esc_url($base.'try-fern/').'">Try another conversation</a>'.fern_ref_note('Illustrative conversation.');
    }
    if ($type==='setup') return fern_ref_lab($r);
    if ($type==='outbound') {
      $rows=[['James Wilson','Heating service','Ready to book','Check Thursday availability','Asked to arrange a heating service.'],['Emily Clarke','Installation quotation','Callback requested','After 16:00','Requested a quotation and a call after work.'],['Daniel Morgan','Maintenance enquiry','Not proceeding','Close enquiry','Decided not to proceed with maintenance.'],['Sarah Miller','Annual service','Callback requested','Tomorrow morning','Asked for a morning callback about the annual service.'],['Alex Martin','Property maintenance','Unanswered','Review retry rules','The call was unanswered. Review contact preferences before retrying.']];
      $html='<div class="fr-panel fr-enquiries" data-rows="'.esc_attr(wp_json_encode($rows)).'"><h3>'.($eu?'Westbrook Home Services, Rotterdam':'Westbrook Heating, Bristol').'</h3><div class="fj-options" role="group" aria-label="Filter enquiries">';
      foreach (['All enquiries','Ready to book — 1','Callbacks — 2','Not proceeding — 1','Unanswered — 1'] as $i=>$label) $html.='<button type="button" data-filter="'.$i.'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($label).'</button>';
      return $html.'</div><p class="fr-count" aria-live="polite">5 enquiries</p><div class="fr-row-list"></div><div class="fr-row-detail" aria-live="polite"></div>'.fern_ref_note('Call record.').'</div>';
    }
    if ($type==='handover') {
      $states=[
       ['Teammate available',['Customer: James Wilson · Request: Heating service enquiry · Team: Service engineers','I\'ll put you through to someone who can help.'],'Connect the customer.','Transfer requested','Service engineers'],
       ['Teammate busy',[$eu?'Our engineer is currently helping another customer. When would be a convenient time for a callback?':'Our engineer is with another customer. When would be a convenient time for them to ring you back?','Preferred time: After 16:00 · Assigned team: Service engineers'],'Arrange a better time.','Callback requested','After 16:00'],
       ['Callback declined',['Of course. Thank you for calling.','Callback: Declined · Follow-up: Not requested'],"Respect the customer's decision.",'Conversation closed','No follow-up']
      ];
      return fern_ref_choices('handover',$states,'<div class="fr-dialog"><p><b>Customer</b> Could I speak to the engineer about the problem?</p><p><b>Fern</b> Of course. Let me check whether someone is available.</p></div><div class="fr-mini-flow">'.fern_ref_icon('phone').'<span>Incoming call</span> → '.fern_ref_icon('team').'<span>Availability</span></div>');
    }
    if ($type==='record') {
      $business=$eu?'Westbrook Home Services, Rotterdam, 3011':'Westbrook Heating, Bristol, BS1';
      $states=[
       ['Callback request',['James reported a heating-system fault and requested a conversation with an engineer. No engineer was available during the call. James agreed to a callback after 16:00.','Customer: James Wilson · Business: '.$business.' · Requirement: Discuss a heating-system fault · Preferred callback: After 16:00 · Assigned team: Service engineers · Customer preference: Callback accepted · Next action: Contact James after 16:00.'],'Heating service enquiry','Callback requested','AF-104'],
       ['Confirmed appointment',['Maya accepted Thursday at 10:30 and the diary confirmed the appointment.','Customer: Maya · Appointment: Thursday, 10:30 · Next action: Review the appointment record.'],'Dental appointment','Appointment confirmed','AF-105'],
       ['Qualified enquiry',['A buyer requested a quotation for 250 components.','Next action: Sales reviews specifications and delivery requirements.'],'Quotation enquiry','Enquiry captured','AF-106']
      ];
      return fern_ref_choices('record',$states,'').fern_ref_note('Call record.');
    }
    if ($type==='analytics') return fern_ref_analytics();
    if ($type==='languages') {
      $states=[
       ['French',['Fern: Bien sûr. Quel logement souhaitez-vous visiter ?','Customer: L\'appartement de deux chambres.','Fern: Très bien. Quel jour vous conviendrait pour la visite ?','Of course. Which property would you like to view? The two-bedroom apartment. What day suits you?'],'French continuation'],
       ['German',['Fern: Natürlich. Welche Immobilie möchten Sie besichtigen?','Customer: Die Wohnung mit zwei Schlafzimmern.','Fern: Welcher Tag würde Ihnen für die Besichtigung passen?','Of course. Which property would you like to view? The two-bedroom apartment. What day suits you?'],'German continuation'],
       ['Dutch',['Fern: Natuurlijk. Welke woning wilt u bezichtigen?','Customer: Het appartement met twee slaapkamers.','Fern: Welke dag komt u het beste uit voor de bezichtiging?','Of course. Which property would you like to view? The two-bedroom apartment. What day suits you?'],'Dutch continuation']
      ];
      return '<div class="fr-panel fr-language" data-states="'.esc_attr(wp_json_encode($states)).'"><div class="fr-dialog"><p><b>Customer</b> Hello, I\'d like to arrange a property viewing.</p><p><b>Fern</b> Of course. Which property are you interested in?</p><p><b>Customer</b> Could we continue in French?</p></div>'.fern_ref_state_buttons($states).'<div class="fr-state-result" aria-live="polite"></div><p><b>Conversation context</b> · Request: Property viewing · Property: Two-bedroom apartment · Next step: Arrange a viewing</p>'.fern_ref_note('Illustrative conversation. Language availability depends on configuration.').'</div>';
    }
    if ($type==='integrations') {
      $states=[['Calendar',['Customer: Maya','Appointment: Thursday, 10:30','Status: Confirmed'],'An appointment reaches your calendar.'],['CRM',['Customer: James Wilson','Request: Heating service','Status: Callback requested'],'A new enquiry reaches your customer records.'],['Helpdesk',['Issue: Delivery enquiry','Priority: Routine','Next action: Review and respond'],'A support request reaches the right team.']];
      return fern_ref_choices('integrations',$states,'<div class="fr-mini-flow">'.fern_ref_icon('phone').'<span>Incoming call</span> → <span>Structured call record</span> → <span>Business system</span></div>').fern_ref_note();
    }
    return '';
}
function fern_ref_state_buttons($states) {
    $html='<div class="fj-options" role="group" aria-label="Choose an outcome">';
    foreach ($states as $i=>$s) $html.='<button type="button" data-state="'.$i.'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($s[0]).'</button>';
    return $html.'</div>';
}
function fern_ref_choices($type,$states,$intro) {
    return '<div class="fr-panel fr-choice" data-type="'.esc_attr($type).'" data-states="'.esc_attr(wp_json_encode($states)).'">'.$intro.fern_ref_state_buttons($states).'<div class="fr-state-result" aria-live="polite"></div></div>';
}
function fern_ref_lab($r) {
    $eu=$r==='eu'; $g=$eu?'Hello, thank you for calling Alder Dental. This is Fern. How can I help you?':'Good morning, Alder Dental. Fern speaking. How can I help?';
    return '<div class="fr-panel fr-lab" data-region="'.esc_attr($r).'"><div class="fj-options" role="group" aria-label="Agent controls"><button type="button" data-tab="0" aria-pressed="true">Greeting</button><button type="button" data-tab="1" aria-pressed="false">Business knowledge</button><button type="button" data-tab="2" aria-pressed="false">Test a conversation</button></div><section data-pane="0"><h3>How should Fern answer your calls?</h3><label>Your opening greeting<textarea data-greeting maxlength="180">'.esc_textarea($g).'</textarea></label><p>Choose the words your customers hear when the call begins.</p></section><section data-pane="1" hidden><h3>Give Fern the information it needs.</h3><label>Monday to Friday<input data-hours value="9:00–17:00"></label><p>Saturday: Closed</p><p>Sunday: Closed</p><p>Appointment changes: Reception workflow</p><p>Clinical advice: Refer to a qualified clinician</p><p>'.($eu?"Public holidays: Follow the practice's local opening schedule.":'Bank holidays: Closed unless otherwise specified.').'</p><p>Use approved business information to guide routine answers and define when a request needs human attention.</p></section><section data-pane="2" hidden><h3>What would Fern say?</h3><label>Customer question<select data-question><option value="0">Are you open on Saturday?</option><option value="1">Can I rearrange my appointment?</option><option value="2">Can I speak to a clinician?</option></select></label><div class="fr-state-result" data-preview aria-live="polite"></div></section>'.fern_ref_note().'</div>';
}
function fern_ref_analytics() {
 $days=[['Monday',14,4,5,2,3],['Tuesday',20,6,7,3,4],['Wednesday',17,4,6,3,4],['Thursday',22,6,8,4,4],['Friday',16,5,5,3,3],['Saturday',19,5,9,2,3],['Sunday',12,3,5,1,3]];
 $h='<div class="fr-panel fr-analytics" data-days="'.esc_attr(wp_json_encode($days)).'"><h3 data-day-title>96 of 120 calls were answered.</h3><p data-day-copy>33 calls ended in an appointment, 45 questions were resolved and 18 customers requested a callback.</p><div class="fr-metrics" aria-live="polite">';
 foreach(['Total calls'=>120,'Answered calls'=>96,'Appointments'=>33,'Resolved enquiries'=>45,'Callbacks requested'=>18,'Unanswered calls'=>24] as $k=>$v)$h.='<div><strong>'.esc_html($v).'</strong><span>'.esc_html($k).'</span></div>';
 $h.='</div><div class="fr-chart-heading"><h4>Calls by day</h4><button type="button" data-select-day="-1" aria-pressed="true">Full week</button></div><div class="fr-chart"><div class="fr-axis" aria-hidden="true"><span>24</span><span>16</span><span>8</span><span>0</span></div><div class="fr-stacked">';
 foreach($days as $i=>$d){
  $h.='<button type="button" data-select-day="'.$i.'" aria-label="'.esc_attr($d[0].', '.$d[1].' calls').'" aria-pressed="false"><span class="fr-stack">';
  foreach([2,3,4,5] as $j)$h.='<i class="fr-seg-'.$j.'" style="height:'.($d[$j]*7).'px"></i>';
  $h.='</span><small>'.esc_html(substr($d[0],0,3)).'</small></button>';
 }
 $h.='</div></div><div class="fr-chart-legend">';
 foreach([2=>'Appointments',3=>'Questions resolved',4=>'Callbacks',5=>'Unanswered'] as $i=>$label)$h.='<span><i class="fr-seg-'.$i.'"></i>'.esc_html($label).'</span>';
 return $h.'</div><p class="fr-disclosure">Illustrative data for one week. Select a day to update the figures.</p></div>';
}
add_shortcode('fern_ref',function($a){$a=shortcode_atts(['type'=>'appointment','region'=>'uk'],$a); $type=sanitize_key($a['type']);$r=$a['region']==='eu'?'eu':'uk'; return function_exists('af_final_panel') && in_array($type,['setup','outbound','handover','record','integrations'],true) ? af_final_panel($type,$r) : fern_ref_panel($type,$r);});

function fern_ref_rates($region) {
    $defaults=['pay'=>'','starter'=>'','subscription'=>'','credit'=>'','interval'=>'30','telephony'=>'','transfer'=>'','number'=>''];
    return array_merge($defaults,(array)get_option('fern_commercial_'.$region,[]));
}
add_action('admin_init',function(){
    foreach (['uk','eu'] as $r) register_setting('fern_commercial','fern_commercial_'.$r,['type'=>'array','sanitize_callback'=>function($v){
      $out=[]; foreach(['pay','starter','subscription','credit','interval','telephony','transfer','number'] as $k) {
        $n=$v[$k]??''; $out[$k]=is_numeric($n)&&$n>=0?(string)$n:'';
      }
      if (!in_array($out['interval'],['30','60'],true)) $out['interval']='30';
      return $out;
    }]);
});
add_action('admin_menu',function(){
    add_options_page('Answer Fern pricing','Answer Fern pricing','manage_options','fern-pricing',function(){
      if(!current_user_can('manage_options'))return;
      echo '<div class="wrap"><h1>Answer Fern commercial rates</h1><p>Enter approved rates only. Usage and telephony rates are per minute. Credit applies to AI voice usage only.</p><form method="post" action="options.php">';
      settings_fields('fern_commercial');
      foreach(['uk'=>'United Kingdom (GBP)','eu'=>'Europe (EUR)'] as $r=>$label){
        echo '<h2>'.esc_html($label).'</h2>';
        $rates=fern_ref_rates($r);
        foreach(['pay'=>'Pay as you go per minute','starter'=>'Starter per minute','subscription'=>'Monthly subscription','credit'=>'Included AI usage credit','interval'=>'Billing interval in seconds (30 or 60)','telephony'=>'Telephony per minute','transfer'=>'Transfer per minute','number'=>'Monthly fee per number'] as $k=>$name){
          echo '<p><label>'.esc_html($name).' <input type="number" min="0" step="any" name="fern_commercial_'.$r.'['.$k.']" value="'.esc_attr($rates[$k]).'"></label></p>';
        }
      }
      submit_button();echo '</form></div>';
    });
});
function fern_ref_pricing($region,$full=false) {
    $r=fern_ref_rates($region); $symbol=$region==='eu'?'€':'£';
    $base=home_url('/'.$region.'/');
    if(in_array('',array_intersect_key($r,array_flip(['pay','starter','subscription','credit'])) ,true)) {
      return '<div class="fr-panel fr-pricing" data-usage><h3>Estimate monthly call usage</h3><p>Explore your expected workload. Commercial rates and billing terms are awaiting confirmation.</p><div class="fj-inputs"><label>Monthly connected calls<input type="number" data-usage-calls min="0" max="1000000" value="1000"></label><label>Average call duration (seconds)<input type="number" data-usage-seconds min="1" max="86400" value="90"></label><label>Illustrative billing interval<select data-usage-interval><option value="30">30 seconds</option><option value="60">60 seconds</option></select></label></div><div class="fr-usage-result" aria-live="polite"></div><p>Assumes every call has the entered duration, rounded up individually. Subscription, phone numbers, transfers and applicable taxes are excluded. The interval is illustrative.</p><a class="fr-inline" href="'.esc_url($base.'book-call/?topic=pricing').'">Request a pricing estimate</a></div>';
    }
    $money=function($v)use($symbol){return $v===''?'Rate awaiting confirmation':$symbol.$v;};
    $h='<div class="fr-panel fr-pricing" data-rates="'.esc_attr(wp_json_encode($r)).'" data-currency="'.$symbol.'"><div class="fr-plan-grid">';
    foreach(['pay'=>['Pay as you go','For businesses with changing call volumes.'],'starter'=>['Starter','For businesses with regular monthly call volumes.']] as $k=>[$title,$copy]){
      $h.='<article><h3>'.$title.'</h3><p>'.$copy.'</p><strong>'.esc_html($money($r[$k])).'</strong><p>AI voice usage per minute</p>';
      if($k==='starter')$h.='<p>Monthly subscription: '.esc_html($money($r['subscription'])).'</p><p>Included AI usage credit: '.esc_html($money($r['credit'])).'</p>';
      $h.='</article>';
    }
    $h.='</div><h3>Why call duration matters.</h3><p>A twenty-second call and a three-minute conversation create different workloads. Billing intervals determine how connected call duration is rounded before usage charges are calculated.</p><h3>A twenty-second call.</h3><p>Conversation duration: 20 seconds. Billed duration with 30-second rounding: 30 seconds. Billed duration with 60-second rounding: 60 seconds.</p><p>Shorter billing intervals can reduce rounded billable time. The actual cost depends on your agreed rates and billing terms.</p>';
    if(!$full)return $h.'<a class="fr-inline" href="'.esc_url($base.'pricing/').'">Calculate your monthly call costs</a><br><a class="fr-inline" href="'.esc_url($base.'pricing/').'">Compare pricing plans</a></div>';
    $h.='<h3>What would a typical month cost?</h3><p>Enter your expected call volume and duration to estimate the cost of your workload.</p><div class="fj-inputs">';
    foreach(['calls'=>['Connected calls',1000,0,1000000],'short'=>['Calls lasting 30 seconds or less (%)',30,0,100],'seconds'=>['Remaining calls, assumed seconds',90,31,86400],'transfer'=>['Calls transferred (%)',10,0,100],'transferseconds'=>['Transfer duration in seconds',60,0,86400],'numbers'=>['Telephone numbers',1,0,100]] as $k=>[$label,$v,$min,$max])
      $h.='<label>'.esc_html($label).'<input type="number" data-cost="'.$k.'" value="'.$v.'" min="'.$min.'" max="'.$max.'"></label>';
    $h.='</div><div class="fr-cost-result" aria-live="polite"></div><p>This estimate is based on the workload and rates shown above. Your actual charges depend on connected call duration, selected services and applicable commercial terms.</p><p>Estimates exclude tax. Applicable VAT or other taxes depend on the customer location and commercial terms.</p><a class="fr-inline" href="'.esc_url($base.'book-call/').'">Discuss your call costs</a></div>';
    return $h;
}
add_shortcode('fern_prices',function($a){$a=shortcode_atts(['region'=>'uk','full'=>'no'],$a);return fern_ref_pricing($a['region']==='eu'?'eu':'uk',$a['full']==='yes');});
function fern_ref_sectors($r) {
 $eu=$r==='eu';
 return [
 'healthcare'=>['Healthcare','A patient needs to rearrange an appointment.','Help your reception team manage routine patient enquiries, appointment requests and callbacks while keeping clinical decisions with qualified healthcare professionals.','Which calls take up most of your reception team\'s time?','Ask for the preferred appointment time.','Refer clinical decisions to a qualified healthcare professional.'],
 'beauty-wellness-fitness'=>['Beauty, wellness and fitness','A customer wants to change their treatment time.','Handle booking enquiries, explain approved service information and help customers find an appropriate appointment.','Which appointment enquiries could your team handle more efficiently?','Collect the treatment and preferred time.','Refer treatment suitability questions to the team.'],
 'automotive'=>['Automotive',$eu?'A driver needs to arrange a vehicle service.':'A driver needs to arrange an MOT.','Collect vehicle details, understand the service requirement and arrange the next available appointment.','Which booking enquiries could your team handle more efficiently?','Capture the vehicle and preferred day.','The service desk reviews exceptions.'],
 'education'=>['Education','A prospective learner asks about the next intake.','Answer approved course questions, capture enrolment enquiries and arrange conversations with your admissions team.','What do prospective learners ask before enrolling?','Share approved intake dates.','Admissions handles eligibility questions.'],
 'events-venues'=>['Events and venues','A couple wants to arrange a venue viewing.','Collect event dates, guest numbers and viewing preferences before passing the enquiry to your events team.','What does your events team need before arranging a viewing?','Capture date and guest numbers.','The events team confirms availability.'],
 'financial-services'=>['Financial services','A customer wants to discuss their insurance renewal.','Capture routine service enquiries and arrange conversations with qualified members of your team. Keep financial advice, eligibility decisions and recommendations with authorised professionals.','Which routine enquiries could your team handle differently?','Capture the renewal enquiry.','An authorised professional handles advice.'],
 'home-services'=>['Home services',$eu?'A customer needs a service engineer.':'The boiler has stopped working.',"Understand the service request, collect location details and arrange an appropriate follow-up with your team.",'What does your engineer need before calling a customer back?','Collect the location and service requirements.','Route urgent or unfamiliar issues to the duty team.'],
 'logistics'=>['Logistics','A customer will not be home during the delivery window.','Capture delivery enquiries, explain approved delivery information and direct exceptions to the appropriate operations team.','Which delivery enquiries interrupt your operations team?','Capture the shipment reference and preferred window.','Dispatch reviews delivery exceptions.'],
 'manufacturing-wholesale'=>['Manufacturing and wholesale','A buyer needs a quotation for 250 components.','Capture quantities, specifications, delivery requirements and commercial questions before your sales team prepares a quotation.','What does your sales team need before preparing a quotation?','Collect quantity, specification and delivery date.','Sales reviews unusual specifications.'],
 'professional-services'=>['Professional services','A prospective client needs an initial consultation.','Understand the nature of the enquiry, collect relevant contact information and arrange a conversation with the appropriate professional.','Which enquiries should reach the right professional sooner?','Collect the enquiry type and preferred time.','The professional reviews specialist questions.'],
 'real-estate'=>['Property and estate agencies',$eu?'A customer wants to view a two-bedroom apartment.':'A customer wants to view a two-bedroom flat.','Capture property preferences, arrange viewing requests and direct maintenance enquiries to the appropriate team.','What does your team need before arranging a viewing?','Capture the property reference and preferred time.','The agent confirms access and availability.'],
 'recruitment'=>['Recruitment','A candidate needs to rearrange an interview.','Manage interview requests, capture candidate enquiries and help recruitment teams coordinate the next conversation.','Which candidate conversations take up most of your team\'s time?','Capture the role and alternative availability.','The recruiter confirms the new time.'],
 'retail-ecommerce'=>['Retail and ecommerce','A customer wants to arrange a return.','Answer approved order and returns questions, collect the relevant details and direct exceptions to customer support.','What do customers usually ask after placing an order?','Capture the order reference.','Support reviews returns exceptions.'],
 'solar-energy'=>['Solar energy','A homeowner wants to arrange a solar-panel survey.','Capture property details, understand the customer\'s requirements and arrange a conversation with your installation team.','What information do you need before arranging a survey?','Capture property details and preferred dates.','A surveyor reviews technical questions.'],
 'technology'=>['Technology','A customer needs help with an unresolved support ticket.','Collect issue details, provide approved support information and route unresolved requests to the appropriate technical team.','Which support enquiries could be resolved or routed sooner?','Capture the ticket reference and issue.','Technical support reviews unresolved issues.'],
 'travel-hospitality'=>['Travel and hospitality','A guest expects to arrive after reception closes.','Answer routine arrival questions, explain approved check-in arrangements and pass exceptional requests to your reception team.','What happens when a guest calls outside reception hours?','Capture the expected arrival time.','The duty manager handles exceptions.']
 ];
}
add_shortcode('fern_ref_industries',function($a){
 $a=shortcode_atts(['region'=>'uk','directory'=>'no'],$a);$r=$a['region']==='eu'?'eu':'uk';
 $home=['healthcare'=>'healthcare','home-services'=>'home services','real-estate'=>'property','professional-services'=>'professional services','manufacturing-wholesale'=>'manufacturing and wholesale','retail-ecommerce'=>'retail and ecommerce'];
 $blurbs=['healthcare'=>'Help patients arrange appointments, ask routine questions and reach the appropriate team.','home-services'=>'Capture service enquiries and arrange follow-up while your engineers are working.','real-estate'=>'Collect property enquiries, viewing requests and tenant maintenance information.','professional-services'=>'Understand new enquiries and direct customers to the appropriate specialist.','manufacturing-wholesale'=>'Collect quotation requests, product specifications and order enquiries.','retail-ecommerce'=>'Answer routine questions about products, collections and customer orders.'];
 $html='<div class="fr-sectors">';
 if($a['directory']==='yes')$html.='<div class="fr-industry-filters"><label>Search industries <input type="search" data-industry-search placeholder="Search industries"></label><label>Workflow <select data-industry-filter><option>All workflows</option><option>Appointments</option><option>Customer support</option><option>Sales enquiries</option><option>Outbound follow-up</option><option>Human handover</option></select></label></div>';
 foreach(fern_ref_sectors($r) as $slug=>[$name,$title,$copy]){
   if($a['directory']!=='yes'&&!isset($home[$slug]))continue;
   $tags=['Customer support','Human handover'];if(preg_match('/appointment|view|treatment|service|interview|intake|survey|consultation/i',$title))$tags[]='Appointments';
   if(preg_match('/buyer|client|couple|survey|property/i',$title))$tags[]='Sales enquiries';
   if(preg_match('/callback|quotation|renewal|delivery/i',$title))$tags[]='Outbound follow-up';
   $images=['healthcare'=>'healthcare','home-services'=>'home-services','real-estate'=>'real-estate','professional-services'=>'professional-services','manufacturing-wholesale'=>'manufacturing-wholesale','retail-ecommerce'=>'manufacturing-wholesale','automotive'=>'automotive','beauty-wellness-fitness'=>'healthcare','education'=>'professional-services','events-venues'=>'real-estate','financial-services'=>'professional-services','logistics'=>'manufacturing-wholesale','recruitment'=>'professional-services','solar-energy'=>'home-services','technology'=>'professional-services','travel-hospitality'=>'real-estate'];
   $image=$images[$slug]??'professional-services';
   $photo=is_file(get_stylesheet_directory().'/industry-images/'.$image.'.webp')?'<img class="fr-industry-photo" loading="lazy" src="'.esc_url(get_stylesheet_directory_uri().'/industry-images/'.$image.'.webp').'" alt="">':'';
   $html.='<article data-industry-card data-tags="'.esc_attr(implode('|',$tags)).'">'.$photo.'<small>'.esc_html($name).'</small><h3>'.esc_html($a['directory']==='yes'?$title:$name).'</h3><p>'.esc_html($a['directory']==='yes'?$copy:($blurbs[$slug]??$copy)).'</p><a href="'.esc_url(home_url('/'.$r.'/industry/'.$slug.'/')).'">Explore conversations'.'</a></article>';
 }
 return $html.'</div>';
});
add_shortcode('fern_try',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=$a['region']==='eu'?'eu':'uk';
 $h='<div class="fr-panel fr-try"><h3>What would you like to try?</h3><label>Workflow <select data-workflow>';
 foreach(['Arrange an appointment.','Ask about opening hours.','Request a quotation.','Speak to a person.','Change an existing booking.'] as $i=>$v)$h.='<option value="'.$i.'">'.$v.'</option>';
 return $h.'</select></label><div class="fr-try-example" aria-live="polite"></div><button type="button" data-restart>Try another workflow</button>'.fern_ref_note().'</div>';
});
add_shortcode('fern_footer',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=$a['region']==='eu'?'eu':'uk';$b=home_url('/'.$r.'/');
 $columns=['Product'=>['Features'=>'features/','Try Fern'=>'try-fern/','Pricing'=>'pricing/','Integrations'=>'integrations/'],
 'Industries'=>['Healthcare'=>'industry/healthcare/','Home services'=>'industry/home-services/','Property'=>'industry/real-estate/','All industries'=>'industry/'],
 'Resources'=>['Guides'=>'guides/','Trust and data handling'=>'trust/'],
 'Company'=>['About Answer Fern'=>'company/','Contact'=>'mailto:info@ictlondon.co.uk','Book a demo'=>'book-call/']];
 $h='<footer class="fr-footer"><div class="fr-footer-grid"><div><a class="fern-wordmark" href="'.esc_url($b).'" aria-label="Answer Fern home"><span class="fern-mark" aria-hidden="true"></span><span>Answer Fern</span></a><p>AI voice agents for business calls.</p><p>A product of ICT London.</p></div>';
 foreach($columns as $title=>$links){$h.='<div><h3>'.esc_html($title).'</h3>';foreach($links as $label=>$path)$h.='<a href="'.esc_url(str_starts_with($path,'mailto:')?$path:$b.$path).'">'.esc_html($label).'</a>';$h.='</div>';}
 $h.='</div><div class="fr-legal"><span>© '.esc_html(wp_date('Y')).' Answer Fern, a product of ICT London.</span>';
 foreach(['Privacy'=>'privacy/','Terms'=>'terms/','Cookies'=>'cookies/','Data protection'=>'trust/'] as $label=>$path)$h.='<a href="'.esc_url($b.$path).'">'.esc_html($label).'</a>';
 return $h.'</div></footer>';
});
add_shortcode('fern_region_switch',function(){
 $path=trim(parse_url($_SERVER['REQUEST_URI']??'/ ',PHP_URL_PATH),'/');
 $suffix=preg_replace('~^(uk|eu)(/|$)~','',$path);
 $h='<label class="fr-region">Region <select aria-label="Region" data-region-switch>';
 foreach(['uk'=>'United Kingdom — English','eu'=>'Europe — English'] as $r=>$label){
   $target=get_page_by_path($r.($suffix?'/'.$suffix:''));
   $url=$target&&$target->post_status==='publish'?get_permalink($target):home_url('/'.$r.'/');
   $h.='<option value="'.esc_url($url).'" '.selected(str_starts_with($path,$r),true,false).'>'.esc_html($label).'</option>';
 }
 return $h.'</select></label>';
});
add_shortcode('fern_ref_guides',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=$a['region']==='eu'?'eu':'uk';$b=home_url('/'.$r.'/guides/');
 $titles=['prepare-for-an-ai-voice-agent'=>'Preparing for an AI voice agent','after-hours-calls'=>'Handling calls outside opening hours','human-handover'=>'Planning human handovers','cost-of-1000-calls'=>'Estimating call costs','run-a-business-pilot'=>'Running a business pilot','multilingual-conversations'=>'Planning multilingual conversations'];
 $copy=['List approved answers and decisions that need a person.','Plan local opening hours and urgent-call routes.','Agree who handles exceptions and callbacks.','Understand duration, billing intervals and additional charges.','Test a small workflow and review the records.','Check supported languages and test changes of preference.'];
 $h='<div class="fr-sectors">';$i=0;
 foreach($titles as $slug=>$title){$h.='<article><h3>'.esc_html($title).'</h3><p>'.esc_html($copy[$i++]).'</p><a href="'.esc_url($b.$slug.'/').'">Read the guide</a></article>';}
 return $h.'</div>';
});
add_shortcode('fern_ref_trust',function(){
 $h='<div class="fr-trust-grid">';
 foreach(['Approved business information'=>'Define the information Fern can use when answering routine customer questions.','Human involvement'=>'Identify the requests that require a person, specialist advice or an additional decision.','Contact preferences'=>"Configure follow-up workflows around your customers' preferences and applicable calling requirements.",'Data handling'=>'Review the applicable recording, access, retention and processing arrangements for your deployment.'] as $t=>$p)$h.='<article>'.fern_ref_icon((['Approved business information'=>'note','Human involvement'=>'team','Contact preferences'=>'phone','Data handling'=>'check'][$t]??'check')).'<h3>'.esc_html($t).'</h3><p>'.esc_html($p).'</p></article>';
 return $h.'</div>';
});
add_shortcode('fern_approved_audio',function($a){
 $a=shortcode_atts(['region'=>'uk'],$a);$r=$a['region']==='eu'?'eu':'uk';
 $url=get_option('fern_approved_audio_'.$r,'');$cues=get_option('fern_audio_cues_'.$r,[]);
 $h='<div class="fr-panel fr-recording"><h3>Hear the conversation.</h3><p>Listen to the way Fern introduces itself, responds to a customer\'s request and handles a change of preference.</p>';
 if(!$url || !is_array($cues) || count($cues)!==3)return $h.'<p>Approved recordings are not available yet.</p></div>';
 $h.='<audio controls preload="metadata" src="'.esc_url($url).'"></audio><div class="fj-options">';
 foreach(['The appointment request.','A change of preference.','The agreed next step.'] as $i=>$label)$h.='<button type="button" data-cue="'.esc_attr($cues[$i]['start']).'">'.esc_html($label).'</button>';
 $h.='</div><div class="fr-transcript">';
 foreach($cues as $cue)$h.='<p data-start="'.esc_attr($cue['start']).'" data-end="'.esc_attr($cue['end']).'">'.esc_html($cue['text']).'</p>';
 return $h.'</div></div>';
});
add_action('admin_menu',function(){
 add_options_page('Answer Fern recordings','Answer Fern recordings','manage_options','fern-recordings',function(){
  if(!current_user_can('manage_options'))return;
  echo '<div class="wrap"><h1>Approved recordings</h1><p>Provide an approved audio URL and three verified transcript time ranges in seconds.</p><form method="post" action="options.php">';settings_fields('fern_recordings');
  foreach(['uk','eu'] as $r){
   echo '<h2>'.esc_html(strtoupper($r)).'</h2><label>Audio URL <input type="url" name="fern_approved_audio_'.$r.'" value="'.esc_attr(get_option('fern_approved_audio_'.$r,'')).'"></label>';
   $c=get_option('fern_audio_cues_'.$r,[]);
   for($i=0;$i<3;$i++){
    echo '<p>Moment '.($i+1).' ';
    foreach(['start','end','text'] as $k)echo '<label>'.esc_html($k).' <input name="fern_audio_cues_'.$r.'['.$i.']['.$k.']" value="'.esc_attr($c[$i][$k]??'').'"></label> ';
    echo '</p>';
   }
  }
  submit_button();echo '</form></div>';
 });
});
add_action('admin_init',function(){
 foreach(['uk','eu'] as $r){
  register_setting('fern_recordings','fern_approved_audio_'.$r,['sanitize_callback'=>'esc_url_raw']);
  register_setting('fern_recordings','fern_audio_cues_'.$r,['sanitize_callback'=>function($v){
   $out=[];for($i=0;$i<3;$i++){ $c=$v[$i]??[]; if(!isset($c['start'],$c['end'])||!is_numeric($c['start'])||!is_numeric($c['end'])||(float)$c['end']<=(float)$c['start']||empty($c['text']))return []; $out[]=['start'=>max(0,(float)$c['start']),'end'=>(float)$c['end'],'text'=>sanitize_text_field($c['text'])];}return $out;
  }]);
 }
});
add_shortcode('fern_sector_example',function($a){
 $a=shortcode_atts(['slug'=>'','region'=>'uk'],$a);$d=fern_ref_sectors($a['region'])[$a['slug']]??null;if(!$d)return '';
 $h='<div class="fr-panel fr-sector-example" data-states="'.esc_attr(wp_json_encode([[$d[4],$d[5]]])).'"><div class="fr-dialog"><p><b>Customer</b> '.esc_html($d[1]).'</p></div><div class="fj-options"><button type="button" data-sector-state="0" aria-pressed="true">Routine request</button><button type="button" data-sector-state="1" aria-pressed="false">Needs a person</button></div><div class="fr-state-result" aria-live="polite"><h4>Routine request</h4><p>'.esc_html($d[4]).'</p><p>Outcome: Request recorded for team review.</p></div>'.fern_ref_note('Illustrative conversation.').'</div>';
 return $h;
});
add_shortcode('fern_sector_record',function($a){
 $a=shortcode_atts(['slug'=>'','region'=>'uk'],$a);$d=fern_ref_sectors($a['region'])[$a['slug']]??null;if(!$d)return '';
 return '<div class="fr-panel"><h3>Call record</h3><p>Request: '.esc_html($d[1]).'</p><p>Information: '.esc_html($d[4]).'</p><p>Next action: '.esc_html($d[5]).'</p>'.fern_ref_note('Call record.').'</div>';
});
function fern_feature_scenarios(){
 return [
 'business-calling'=>['A customer calls after the office closes.','Set business hours, the approved after-hours response and the routing fallback.','Fern can capture the reason for the call and explain the agreed next step.','Confirm number forwarding and charges with your telephone provider.','A call record with the request and routing outcome.'],
 'conversations'=>['Maya cannot attend the first appointment offered.','Define the greeting, permitted questions and alternative booking rules.','The caller can ask for a different time or request reception.','A time remains requested until the diary confirms it.','The chosen time or a request for human help.'],
 'business-knowledge'=>['A patient asks whether the practice opens on Saturday.','Provide approved opening hours and boundaries for clinical questions.','Fern can use the supplied hours to answer the routine question.','Clinical advice needs a qualified professional.','The question and any referral to the practice team.'],
 'human-involvement'=>['James asks to speak with a service engineer.','Specify the responsible team and callback rules.','Check availability and offer the appropriate next step.','If the team is busy, ask for a preferred callback time. Respect a declined callback.','The request, assigned team and contact preference.'],
 'after-the-call'=>['An engineer needs to review a heating enquiry.','Agree which fields and outcomes the team needs to see.','Capture the request and the next action during the conversation.','Review incomplete information before acting on the record.','A structured summary with the callback window.'],
 'connections'=>['A team wants an agreed appointment in its diary.','Confirm the supported provider, permissions and field mapping.','A configured connection can pass the appointment details to the diary.','If the connection is unavailable, send the request to the team for review.','The mapped appointment information and outcome.'],
 'control-and-administration'=>['A business needs to decide who can review call records.','Review workspace access, recording settings and calling rules with the team.','Apply the agreed controls where supported by the deployment.','Confirm retention and permissions before processing customer data.','A reviewed set of operating responsibilities and access requirements.']
 ];
}

<?php
defined('ABSPATH') || exit;
function fern_journey_data($region) {
    $zone=$region==='eu'?'Brussels':'London';
    $place=$region==='eu'?'Brussels':'Bristol';
    return [
      'appointment'=>['Maya needs to move an appointment',"Alder Dental is a fictional practice in $place. Its reception team sets the booking rules.",[
        ['First choice works','Maya: Could I move my appointment to Thursday?', 'Fern: Thursday at 10:30 am is available. Would that work?','Maya accepts. Thursday at 10:30 am is confirmed in this example.'],
        ['Time does not suit','Maya: Thursday morning does not work for me.','Fern: Would Friday at 2 pm suit you?','Maya selects Friday at 2 pm, subject to diary confirmation.'],
        ['Ask for a person','Maya: I would prefer to speak to reception.','Fern: Of course. I can check whether reception is available.','Continue to the human handover rules below.']]],
      'setup'=>['The practice controls the conversation','Explore the instructions behind Maya’s call.',[
        ['Script','Opening script','“Alder Dental, Fern speaking. How can I help?”','The practice approves the greeting and questions Fern can ask.'],
        ['Knowledge','Approved information','Reception opens Monday to Friday, 9 am to 5 pm. Saturday appointments require a receptionist.','Uncertain questions go to a person.'],
        ['Test','Test a boundary','Caller: Can you give me clinical advice?','Expected response: Offer to connect the caller to a qualified member of the practice.']]],
      'outbound'=>['A new enquiry needs a follow-up','Fictional enquiries with permission to return the call.',[
        ['Interested','Enquiry 01 · Sam','Sam: Please ring me about a new patient appointment.','Reception reviews the request and confirms availability.'],
        ['Later please','Enquiry 02 · Alex','Alex: I am at work. Could you ring after 4 pm?','Record the requested callback window.'],
        ['No longer interested','Enquiry 03 · Jo','Jo: Please do not call me again.','Record the preference and stop further contact.']]],
      'handover'=>['When Maya asks for reception','Explore what happens when a teammate is available or busy.',[
        ['Available','Reception is available','Fern offers to connect Maya to reception.','Reception accepts the call and receives the context.'],
        ['Busy','Reception is busy','Fern offers a callback and asks for a preferred time.','A callback request is queued for the team.'],
        ['Declines callback','Maya declines a callback','Fern shares the opening hours and closes the call.','The record notes that no callback was requested.']]],
      'record'=>['What the team receives afterwards','Illustrative records for the team to review.',[
        ['Booking','Call AF-104','Caller: Maya · Request: Move appointment','Thursday, 10:30 am local time · Next step: Check diary confirmation.'],
        ['Callback','Call AF-105','Caller: Maya · Request: Speak to reception','Reception busy · Next step: Return the call in the requested window.'],
        ['Enquiry','Call AF-106','Caller: Sam · Request: New patient consultation','Enquiry captured · Next step: Reception reviews the request.']]],
      'languages'=>['A caller changes language','Illustrative wording. Language availability depends on agent configuration.',[
        ['English','English','Caller: Could I speak to reception?','Fern: I can check whether reception is available.'],
        ['French','Français','Caller: Puis-je parler à la réception ?','Fern: Je peux vérifier si la réception est disponible.'],
        ['German','Deutsch','Caller: Kann ich mit der Rezeption sprechen?','Fern: Ich kann prüfen, ob die Rezeption erreichbar ist.'],
        ['Dutch','Nederlands','Caller: Kan ik de receptie spreken?','Fern: Ik kan kijken of de receptie beschikbaar is.']]],
      'integrations'=>['Where does the next step go?','Example connection patterns. Confirm supported providers and permissions before connecting a system.',[
        ['Calendar','Appointment diary','The agent checks approved availability through a configured calendar connection.','If unavailable, reception receives a request to confirm the time.'],
        ['CRM','Enquiry record','A new enquiry can be mapped to a configured customer record.','The team reviews contact details and the follow-up preference.'],
        ['Helpdesk','Support ticket','A support request can be mapped to a configured ticket workflow.','The team receives the issue and proposed next action.']]]
    ];
}
function fern_journey_panel($key,$region) {
    $d=fern_journey_data($region)[$key]??null;
    if (!$d) return '';
    $out='<div class="fj-panel" data-choices="'.esc_attr(wp_json_encode($d[2])).'"><div class="fj-label">Fictional demonstration</div><h3>'.esc_html($d[0]).'</h3><p>'.esc_html($d[1]).'</p><div class="fj-options" role="group" aria-label="Choose an example">';
    foreach ($d[2] as $i=>$c) $out.='<button type="button" data-choice="'.$i.'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($c[0]).'</button>';
    $c=$d[2][0];
    return $out.'</div><div class="fj-result" aria-live="polite"><h4>'.esc_html($c[1]).'</h4><p>'.esc_html($c[2]).'</p><p class="fj-outcome">'.esc_html($c[3]).'</p></div></div>';
}
function fern_journey_analytics() {
    $days=[['Monday',18,12,4,2],['Tuesday',24,15,6,3],['Wednesday',16,10,4,2],['Thursday',22,13,5,4],['Friday',20,11,6,3]];
    $out='<div class="fj-panel fj-analytics" data-days="'.esc_attr(wp_json_encode($days)).'"><div class="fj-label">Fictional sample data · one working week</div><h3 class="fj-day-title">Monday: 18 calls</h3><p class="fj-day-desc" aria-live="polite">12 bookings, 4 callbacks and 2 other outcomes.</p><div class="fj-chart" role="group" aria-label="Select a day">';
    foreach ($days as $i=>$d) $out.='<button type="button" data-day="'.$i.'" aria-pressed="'.($i===0?'true':'false').'" style="--bar:'.($d[1]*3).'px"><span>'.$d[1].'</span><i></i><small>'.esc_html(substr($d[0],0,3)).'</small></button>';
    return $out.'</div><div class="fj-metrics" aria-live="polite"><div><strong data-metric="2">12</strong><span>Bookings</span></div><div><strong data-metric="3">4</strong><span>Callbacks</span></div><div><strong data-metric="4">2</strong><span>Other</span></div></div></div>';
}
function fern_journey_pricing($region) {
    $eu=$region==='eu'; $symbol=$eu?'€':'£';
    $page=get_page_by_path($region.'/pricing');
    $pay=$page?get_post_meta($page->ID,'_answerfern_pay_rate',true):'';
    $starter=$page?get_post_meta($page->ID,'_answerfern_starter_rate',true):'';
    $pay=$pay!==''?$pay:($eu?'0.025':'0.021');
    $starter=$starter!==''?$starter:($eu?'0.017':'0.015');
    $fee=$eu?'49.99':'41.74';
    $out='<div class="fj-panel fj-price" data-pay="'.esc_attr($pay).'" data-starter="'.esc_attr($starter).'" data-fee="'.$fee.'" data-currency="'.$symbol.'"><div class="fj-label">Illustrative rates · confirm before purchase</div><h3>Work through a month of calls</h3><p>Example rates per 30 seconds are '.$symbol.$pay.' for Pay as you go and '.$symbol.$starter.' for Starter. Each connected call rounds up to a 30 second unit.</p><div class="fj-inputs">';
    foreach (['calls'=>['Connected calls','100',1,10000],'seconds'=>['Seconds per call','75',1,3600], 'numbers'=>['Telephone numbers','',0,100], 'numberfee'=>['Monthly fee per number','',0,10000], 'transfers'=>['Transfer minutes','',0,100000], 'transferfee'=>['Cost per transfer minute','',0,10000], 'tax'=>['Applicable tax %','',0,100]] as $key=>[$label,$value,$min,$max]) {
        $out.='<label>'.esc_html($label).'<input data-price-input="'.$key.'" type="number" min="'.$min.'" max="'.$max.'" step="any" value="'.$value.'" placeholder="Not supplied"></label>';
    }
    $out.='</div><div class="fj-price-results" aria-live="polite">';
    foreach (['pay'=>'Pay as you go usage','usage'=>'Starter usage','fee'=>'Starter subscription','extra'=>'Numbers and transfers','paytotal'=>'Pay as you go total','total'=>'Starter total'] as $key=>$label) $out.='<p>'.esc_html($label).'<strong data-price-result="'.$key.'"></strong></p>';
    return $out.'</div><p class="fj-price-detail"></p><small>Equal length calls are assumed. Starter usage is offset by the example monthly credit. Missing number, transfer and tax inputs are excluded. Enter confirmed charges to include them in the totals.</small></div>';
}
add_shortcode('fern_journey',function($atts) {
    $atts=shortcode_atts(['section'=>'appointment','region'=>'uk'],$atts);
    $region=$atts['region']==='eu'?'eu':'uk';
    if ($atts['section']==='analytics') return fern_journey_analytics();
    if ($atts['section']==='pricing') return fern_journey_pricing($region);
    return fern_journey_panel(sanitize_key($atts['section']),$region);
});

function fern_industry_examples() {
    return [
      'healthcare'=>['Healthcare and dental','A patient needs to move a 20 minute visit.','Ask for a preferred day and check the approved diary.','Refer clinical questions to the practice team.'],
      'solar-energy'=>['Solar and renewable energy','A homeowner wants a quote for rooftop solar.','Capture the property location and preferred survey time.','A surveyor reviews technical questions.'],
      'home-services'=>['Home services and trades','A customer reports a leaking kitchen tap.','Capture the address, access details and preferred visit window.','Send urgent issues to the duty team using its rules.'],
      'financial-services'=>['Financial services and insurance','A business owner asks for an insurance appointment.','Capture the enquiry and preferred contact time.','A qualified adviser handles recommendations.'],
      'real-estate'=>['Property and estate agents','A buyer wants a 30 minute viewing.','Check the property reference and preferred viewing time.','The agent confirms access and availability.'],
      'automotive'=>['Automotive services','A driver wants to move a service booking.','Capture the vehicle reference and preferred day.','The service desk confirms the workshop slot.'],
      'education'=>['Education and training','A learner asks about the next course intake.','Share approved course dates and capture a callback request.','Admissions handles eligibility questions.'],
      'retail-ecommerce'=>['Retail and e-commerce','A shopper asks to return an order.','Ask for the order reference and explain the approved returns route.','A colleague reviews exceptions.'],
      'travel-hospitality'=>['Travel and hospitality','A guest expects to arrive after reception closes.','Check the approved late arrival instructions.','The duty manager handles exceptions.'],
      'beauty-wellness-fitness'=>['Beauty, wellness and fitness','A client wants a different class time.','Offer a suitable available session and wait for confirmation.','Reception handles booking exceptions.'],
      'professional-services'=>['Professional services','A new client requests a 30 minute consultation.','Capture the type of enquiry and preferred appointment time.','The relevant adviser reviews the request.'],
      'recruitment'=>['Recruitment and staffing','A candidate needs to rearrange an interview.','Capture the role reference and alternative availability.','The recruiter confirms the new time.'],
      'logistics'=>['Logistics and delivery','A customer asks about a delivery window.','Capture the shipment reference and check approved information.','The dispatch team handles a missed delivery.'],
      'manufacturing-wholesale'=>['Manufacturing and wholesale','A buyer needs a quote for 250 brackets.','Capture quantity, specification and required delivery date.','Sales reviews the quote request.'],
      'technology'=>['Technology and subscriptions','A customer cannot complete account setup.','Ask which setup step failed and record the issue.','Support reviews the ticket.'],
      'events-venues'=>['Events and venues','An organiser asks about a 60 person event.','Capture the date, guest count and access requirements.','The venue team confirms availability.']
    ];
}
add_shortcode('fern_industry',function($atts) {
    $atts=shortcode_atts(['slug'=>'','region'=>'uk'],$atts);
    $d=fern_industry_examples()[sanitize_key($atts['slug'])]??null;
    if (!$d) return '';
    $choices=[
      ['Routine request',$d[1],$d[2],'The team receives a summary for review.'],
      ['Needs a person','The caller asks for an exception.',$d[3],'If nobody is available, ask for a suitable callback time.']
    ];
    $out='<div class="fj-panel" data-choices="'.esc_attr(wp_json_encode($choices)).'"><div class="fj-label">Fictional industry example</div><h3>'.esc_html($d[0]).'</h3><div class="fj-options" role="group" aria-label="Choose an outcome">';
    foreach ($choices as $i=>$c) $out.='<button type="button" data-choice="'.$i.'" aria-pressed="'.($i===0?'true':'false').'">'.esc_html($c[0]).'</button>';
    return $out.'</div><div class="fj-result" aria-live="polite"><h4>'.esc_html($choices[0][1]).'</h4><p>'.esc_html($choices[0][2]).'</p><p class="fj-outcome">'.esc_html($choices[0][3]).'</p></div></div>';
});
add_shortcode('fern_directory',function($atts) {
    $atts=shortcode_atts(['region'=>'uk'],$atts); $region=$atts['region']==='eu'?'eu':'uk';
    $html='<div class="fj-directory">';
    foreach (fern_industry_examples() as $slug=>$d) {
        $html.='<a href="'.esc_url(home_url('/'.$region.'/industry/'.$slug.'/')).'"><strong>'.esc_html($d[0]).'</strong><span>'.esc_html($d[1]).'</span><small>Explore this industry →</small></a>';
    }
    return $html.'</div>';
});
add_shortcode('fern_script_lab',function() {
    return '<div class="fj-panel fj-lab"><div class="fj-label">Local example editor</div><h3>Try your own greeting</h3><p>Change the sample instructions to preview a test response in this browser.</p><div class="fj-inputs"><label>Greeting <input data-lab="greeting" maxlength="180" value="Alder Dental, Fern speaking. How can I help?"></label><label>Approved hours <input data-lab="hours" maxlength="120" value="Monday to Friday, 9 am to 5 pm"></label></div><label>Test question <select data-lab="question"><option value="hours">When are you open?</option><option value="person">Can I speak to a person?</option><option value="other">Can you answer an unfamiliar question?</option></select></label><div class="fj-result" aria-live="polite"><h4>Test response</h4><p data-lab-result></p></div><small>This preview stays in your browser and does not call a live agent.</small></div>';
});

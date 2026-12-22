<?php
function fr_widget($type,$r) {return af_widget('shortcode',['shortcode'=>'[fern_ref type="'.$type.'" region="'.$r.'"]','css_classes'=>'fr-widget']);}
function fr_sec($label,$title,$copy,$widget=null,$links=[]) {
    return af_story_section($label,$title,$copy,$widget,$links);
}
function fr_home($r) {
    $c=fern_region_copy($r); $base=home_url('/'.$r.'/');
    $hero=af_container([
      af_container([af_text($c['hero_eyebrow'],'fern-eyebrow'),af_heading("Your customers call.\nYour business keeps moving.",'h1'),af_text($c['hero_copy'],'fern-lead'),af_container([af_button('Hear Fern in action',$base.'try-fern/','fern-primary'),af_button('Explore pricing',$base.'pricing/','fern-secondary')],'fern-hero-actions',false),af_text($c['hero_line'],'fr-hero-line')],'fern-hero-copy',false),
      fr_widget('hero',$r)
    ],'fern-hero fr-hero');
    $sections=[$hero];
    $specs=[
      ['During the call',$c['appointment_title'],$c['appointment_copy'],'appointment',['Try another conversation'=>$base.'try-fern/']],
      ['Before the first call','Your business. Your answers. Your rules.',$c['setup_copy'],'setup',['Explore agent controls'=>$base.'features/']],
      ['Following up',$c['outbound_title'],$c['outbound_copy'],'outbound',['Explore enquiry follow-up'=>$base.'features/']],
      ['When a person is needed','Some conversations need a person.',$c['handover_copy'],'handover',['See how handovers work'=>$base.'handover/']],
      ['After the call',$c['record_title'],$c['record_copy'],'record',['Explore call records'=>$base.'features/']],
      ['Understanding your calls','96 of 120 calls were answered.','33 calls ended in an appointment, 45 questions were resolved and 18 customers requested a callback. Select a day to see what happened.','analytics',['Explore call reporting'=>$base.'features/']],
      ["Speaking your customers' language",$c['language_title'],$c['language_copy'],'languages',['Discuss your language requirements'=>$base.'book-call/']],
      ['Connecting your workflow','The call ends. The work carries on.',$c['integration_copy'],'integrations',['Explore integrations'=>$base.'integrations/']]
    ];
    foreach($specs as [$k,$t,$p,$type,$links]) { $sections[]=fr_sec($k,$t,$p,fr_widget($type,$r),$links); if($type==='appointment') $sections[count($sections)-1]['elements'][]=fr_shortcode('[fern_approved_audio region="'.$r.'"]'); }
    $sections[]=fr_sec('Built around your business',$c['industry_title'],$c['industry_copy'],af_widget('shortcode',['shortcode'=>'[fern_ref_industries region="'.$r.'"]','css_classes'=>'fr-widget']),['Explore all industries'=>$base.'industry/']);
    $sections[]=fr_sec('Understanding the cost','Know what your calls will cost.','Some calls take twenty seconds. Others take several minutes. Understand how call duration, monthly usage and additional services contribute to your costs.',af_widget('shortcode',['shortcode'=>'[fern_prices region="'.$r.'"]','css_classes'=>'fr-widget']));
    $sections[]=fr_sec('Control and responsibility','Your calls. Your business rules.','Decide how calls are handled, what information is collected and when your team needs to take over. Understand the controls and data-handling arrangements before connecting your business number.',af_widget('shortcode',['shortcode'=>'[fern_ref_trust]','css_classes'=>'fr-widget']),['Explore trust and data handling'=>$base.'trust/']);
    $sections[]=fr_sec('Practical guidance','Before you forward your first call.','Explore the practical decisions behind setting up a voice agent, from business telephone routing and human handovers to understanding call costs.',af_widget('shortcode',['shortcode'=>'[fern_ref_guides region="'.$r.'"]','css_classes'=>'fr-widget']),['Explore all guides'=>$base.'guides/']);
    $sections[]=fr_sec('Start with a real conversation','Which call would you hand to Fern?',$c['final_copy'],null,['Book a demo'=>$base.'book-call/','Try Fern'=>$base.'try-fern/']);
    $sections[count($sections)-1]['elements'][]=af_text('Start with one workflow. Understand how it works before expanding to more calls.');
    return $sections;
}
function fr_detail_page($title,$copy,$sections=[]) {return array_merge([af_container([af_heading($title,'h1'),af_text($copy)],'fern-page-intro')],$sections);}
function fr_shortcode($code,$class='fr-widget') {return af_widget('shortcode',['shortcode'=>$code,'css_classes'=>$class]);}
foreach(['uk','eu'] as $r) {
    $base=home_url('/'.$r.'/'); $eu=$r==='eu';
    af_page($r,'Answer Fern',fr_home($r),$eu?'Explore AI voice agents for European businesses. Manage customer enquiries, appointments, multilingual workflows and human handovers with Answer Fern.':'Explore AI voice agents for UK businesses. Handle customer enquiries, appointments, follow-up calls and human handovers with Answer Fern.',30);
    $home=get_page_by_path($r);
    update_post_meta($home->ID,'_answerfern_seo_title',$eu?'AI Voice Agents for European Businesses | Answer Fern':'AI Voice Agents for UK Businesses | Answer Fern');
    $features=[
      ['Business calling','Handle calls around the way your business works.','Explore inbound calls, outbound follow-ups, telephone routing and opening-hour arrangements.','Inbound call handling, outbound follow-up, existing business numbers, business-hours routing and call scheduling.','outbound'],
      ['Conversations','Give each conversation a clear purpose.','Define greetings, questions and response rules that guide customer conversations towards the appropriate next step.','Custom greetings, conversation instructions, branching conversations, supported languages and conversation testing.','appointment'],
      ['Business knowledge','Give Fern the right information.','Use approved business information to answer routine questions and identify requests that need additional help.','Business information, approved answers, knowledge sources and information boundaries.','setup'],
      ['Human involvement','Know when someone needs to take over.','Define the situations that require your team, including transfers, callbacks and specialist requests.','Live handover, team availability, callback requests and escalation rules.','handover'],
      ['After the call','Turn conversations into useful records.','Review what customers asked for, what happened during the call and what your team needs to do next.','Call summaries, conversation records, outcome tracking, call reporting and quality review.','record'],
      ['Connections','Keep information moving between your tools.','Explore supported connections that help customer information reach your existing business systems.','Calendar connections, CRM connections, helpdesk connections, webhooks and APIs.','integrations'],
      ['Control and administration','Manage the way your business uses Fern.','Explore the available workspace, access, configuration and data-handling controls.','Workspace settings, team access, recording controls, calling rules and data management.','setup']
    ];
    $fs=[];
    foreach($features as [$name,$title,$copy,$entries,$type]){
      $slug=sanitize_title($name);
      $fs[]=fr_sec($name,$title,$copy,null,['Explore '.$name=>$base.'features/'.$slug.'/']);
      [$situation,$config,$during,$exception,$record]=fern_feature_scenarios()[$slug];
      af_page($r.'/features/'.$slug,$name,fr_detail_page($title,$copy,[
        fr_sec('Business situation',$situation,$entries,fr_widget($type,$r)),
        fr_sec('Configuration','Set up the workflow.',$config),
        fr_sec('During the call','What happens next?',$during),
        fr_sec('Exceptions','When a person needs to help.',$exception),
        fr_sec('After the call','What your team receives.',$record,null,['Book a demo'=>$base.'book-call/'])
      ]),$copy,33);
    }
    af_page($r.'/features','Features',fr_detail_page('Everything that happens around a business call.','From the first greeting to the final call record, explore the tools that help your business manage conversations, follow-up work and human involvement.',$fs),'Explore business calling, conversation controls, human handovers, call records, reporting and supported integrations.',30);
    update_post_meta(get_page_by_path($r.'/features')->ID,'_answerfern_seo_title','AI Voice Agent Features | Answer Fern');
    af_page($r.'/pricing','Pricing',fr_detail_page('Know what your calls will cost.','Understand the cost of your monthly call workload, compare available plans and see how call duration and additional services affect your bill.',[
      fr_sec('Plans and calculator','What would a typical month cost?','Enter your expected call volume and duration to estimate the cost of your workload.',fr_shortcode('[fern_prices region="'.$r.'" full="yes"]')),
      fr_sec('Pricing questions','Do I need a monthly subscription?','Available plans may include usage-based and subscription options. Compare the current plan details above to find the arrangement that suits your workload.'),
      fr_sec('Billing','How is call duration calculated?','Connected call duration is measured using the billing interval specified in your plan. The calculator above illustrates how rounding affects estimated usage.'),
      fr_sec('Additional services','Are telephone numbers and transfers included?','Telephone numbers, telephony and transfers may have separate charges. Review the plan breakdown to understand which charges apply.'),
      fr_sec('Telephone routing','Can I keep my existing business number?','Existing-number arrangements depend on your telephone provider and supported routing options. We can review your current setup during a demo.'),
      fr_sec('Calculator','How can I estimate my monthly bill?','Start with your expected number of connected calls, typical call duration and transfer requirements. Use the calculator above to explore your estimated workload.',null,['Discuss your call costs'=>$base.'book-call/'])
    ]),'Compare available voice agent plans, understand call billing and estimate the cost of your monthly business call workload.',34);
    update_post_meta(get_page_by_path($r.'/pricing')->ID,'_answerfern_seo_title',$eu?'AI Voice Agent Pricing Europe | Answer Fern':'AI Voice Agent Pricing UK | Answer Fern');
    af_page($r.'/try-fern','Try Fern',fr_detail_page('Have a conversation with Fern.','Explore how a customer conversation could work for your business. Listen to a recorded example, try different responses or test a live conversation where available.',[
      fr_sec('Guided practice','See what happens when the conversation changes.','Choose how the customer responds. Explore how the next question, answer or outcome changes with their request.',fr_shortcode('[fern_try region="'.$r.'"]')),
      fr_sec('Voice demonstration','Hear the conversation.','Listen to the way Fern introduces itself, responds to a customer’s request and handles a change of preference.',fr_shortcode('[fern_approved_audio region="'.$r.'"]')),
      fr_sec('Live voice trial','Try speaking to Fern.','The live voice trial is currently unavailable. You can still explore the guided conversations or listen to a recorded example.'),
      fr_sec('Your business','Test a conversation from your business','Bring your own workflow to a conversation with our team.',null,['Book a demo'=>$base.'book-call/'])
    ]),'Explore example customer conversations, listen to voice demonstrations and see how appointments, enquiries and human handovers could work.',30);
    update_post_meta(get_page_by_path($r.'/try-fern')->ID,'_answerfern_seo_title','Try Answer Fern | AI Voice Agent Demonstrations');
    af_page($r.'/book-call','Book a demo',fr_detail_page("Let's work through one of your business calls.",$eu?'Bring a typical customer call. We will explore how Fern could handle the request, collect relevant information and involve your team when needed.':"Bring a typical customer enquiry. We'll discuss how Fern could handle it, what information your team needs and when the conversation should pass to a person.",[
      fr_sec('Your meeting',"What we'll cover",'Your existing business telephone arrangements. The questions your customers usually ask. The information Fern should collect. When a member of your team needs to take over. Your expected call volume and costs.',fr_shortcode('[fern_demo_booking region="'.$r.'"]'))
    ]),'Request a conversation about your business calls with Answer Fern.',31);
    af_page($r.'/company','About Answer Fern',fr_detail_page('Good conversations keep businesses moving.','Answer Fern helps businesses manage customer calls, routine enquiries and the moments when someone needs to speak to a person.',[
      fr_sec('Our approach','Start with the way your business already works.','Every business has its own customers, opening hours, questions and responsibilities. Our approach begins with understanding those everyday conversations and identifying where a voice agent could support your team.'),
      fr_sec('Our approach','Technology that supports your team.','Routine conversations and repetitive follow-up work can take time away from the people who need to make important decisions. Answer Fern is designed to support those workflows while keeping human involvement available when it matters.'),
      fr_sec('Company identity','About Answer Fern','Answer Fern is a product of ICT London. Contact info@ictlondon.co.uk for company and service enquiries.'),
      fr_sec('Contact','Tell us about the calls your business receives.','We would like to understand the conversations your team handles and explore where Answer Fern could help.',null,['Speak to our team'=>$base.'book-call/'])
    ]),'About Answer Fern, a product of ICT London.',30);
    $trust=[
      ['Call information','What information does a call contain?','Depending on the configured workflow, a conversation may include customer contact information, appointment details, service requests and other information needed to respond to the enquiry.'],
      ['Recordings and transcripts','Understand your recording arrangements.','Recording and transcription requirements depend on the selected configuration, the nature of the conversation and applicable legal obligations. Review the available controls and customer-notice requirements before enabling these features.'],
      ['Access and retention','Know who can access your information.','Review the access permissions, retention arrangements and deletion procedures applicable to your workspace before processing customer information.'],
      ['Regional requirements',$eu?'Data protection and calling requirements in Europe':'Data protection and calling requirements in the United Kingdom',$eu?'Businesses operating in Europe should consider the GDPR and applicable national privacy and electronic communications requirements when configuring customer calls, recordings and outbound follow-up workflows.':'Businesses operating in the United Kingdom should consider the applicable UK data-protection, privacy and electronic communications requirements when configuring customer calls, recordings and outbound follow-up workflows.'],
      ['Documentation','Review the relevant documentation.','Contact our team to request applicable data-processing, subprocessor, recording and retention information before connecting a live workflow.']
    ];
    $ts=[];foreach($trust as [$k,$t,$p])$ts[]=fr_sec($k,$t,$p);
    $ts[]=fr_sec('Contact','Have a question about your deployment?','Speak to our team about your intended call workflows, data-handling requirements and operational controls before connecting your business systems.',null,['Discuss your requirements'=>$base.'book-call/','Security contact'=>'mailto:info@ictlondon.co.uk','Privacy'=>$base.'privacy/','Terms'=>$base.'terms/']);
    af_page($r.'/trust','Trust and data handling',fr_detail_page('Understand how your calls and data are handled.','Before connecting a business telephone number, understand the available controls, the information collected during calls and the responsibilities involved in operating a voice agent.',$ts),'Review call information, recording, access and regional data protection considerations.',30);
}
foreach(['uk','eu'] as $r){
 $base=home_url('/'.$r.'/');$eu=$r==='eu';
 af_page($r.'/industry','Industries',fr_detail_page($eu?'Find the conversations that matter to your business.':'Find the calls your business handles every day.','Explore industry-specific examples of customer enquiries, appointment requests, follow-up calls and human handovers.',[
   fr_sec('Industry directory','Explore industries','Search or filter by workflow.',fr_shortcode('[fern_ref_industries region="'.$r.'" directory="yes"]'))
 ]),'Explore customer calls across 16 industries.',30);
 foreach(fern_ref_sectors($r) as $slug=>[$name,$title,$copy,$closing,$routine,$exception]){
   $sections=[
    fr_sec('Example workflow','What happens when the customer calls?',$routine,fr_shortcode('[fern_sector_example slug="'.$slug.'" region="'.$r.'"]')),
    fr_sec('Getting started','Which calls could you start with?',$copy),
    fr_sec('Human involvement','When does your team need to step in?',$exception),
    fr_sec('After the call','What information does your team receive?','Review the customer request, relevant details, outcome and next action in the example record.',fr_shortcode('[fern_sector_record slug="'.$slug.'" region="'.$r.'"]')),
    fr_sec('Reporting','How would you measure the results?','Choose the outcomes your team wants to track, such as requests received, resolved enquiries and callbacks.'),
    fr_sec('Planning','Questions your team may have.','Which information is approved, and who should handle exceptions? Agree these boundaries before connecting a live workflow.'),
    fr_sec($name,$closing,'Bring a typical customer enquiry to your demo. We will explore the questions Fern should ask, the information it needs and when your team should take over.',null,['Book an industry demo'=>add_query_arg('industry',$slug,$base.'book-call/')])
   ];
   af_page($r.'/industry/'.$slug,$name,fr_detail_page($title,$copy,$sections),$copy,31);
   update_post_meta(get_page_by_path($r.'/industry/'.$slug)->ID,'_answerfern_seo_title',$name.' AI Voice Agents | Answer Fern');
 }
 $guides=[
  'after-hours-calls'=>[$eu?'How should your business handle calls outside opening hours?':'Your reception closes at 5 pm. What happens to the next call?','Plan opening hours, after-hours responses and the requests that need human attention.','Set your local opening hours and decide what information callers should hear outside them.','Identify urgent requests and agree a duty contact. Test the route with a fictional call.'],
  'human-handover'=>['What happens when a caller asks for a person?','Prepare transfer rules, team availability and callback arrangements.','Identify the teams that can accept a transfer and the information they need.','Test available, busy and declined callback paths. Record the caller’s preference.'],
  'cost-of-1000-calls'=>['How much would 1,000 business calls cost?','Understand call duration, billing intervals and the additional charges that affect monthly costs.','Estimate how many calls last 30 seconds or less and the duration of the remaining calls.','Apply your agreed billing interval to each call, then add subscription, telephony, transfers and number charges as applicable.']
 ];
 $gs=[];
 foreach($guides as $slug=>[$title,$copy,$a,$b]){
   $gs[]=fr_sec('Guide',$title,$copy,null,['Read the guide'=>$base.'guides/'.$slug.'/']);
   af_page($r.'/guides/'.$slug,$title,fr_detail_page($title,$copy,[
     fr_sec('Preparation','Start with your requirements.',$a),
     fr_sec('Next steps','Test the workflow.',$b,null,['Explore pricing'=>$base.'pricing/','Try Fern'=>$base.'try-fern/'])
   ]),$copy,30);
 }
 af_page($r.'/guides','Guides',fr_detail_page('Practical guides for business calls.','Explore the practical decisions behind setting up a voice agent.',$gs),'Practical guidance on call routing, handovers and billing.',30);
}
// Update shared navigation and footer templates without touching page editor content outside this release.
foreach(['uk','eu'] as $r){
 $base=home_url('/'.$r.'/');
 $nav=[af_logo($base)];
 $links=[];
 foreach(['Features'=>'features/','Industries'=>'industry/','Pricing'=>'pricing/','Guides'=>'guides/','Try Fern'=>'try-fern/','Company'=>'company/'] as $label=>$path)$links[]=af_button($label,$base.$path,'fern-nav-link');
 $links[]=af_button('Sign in',fern_app_url(),'fern-nav-link');
 $links[]=fr_shortcode('[fern_region_switch]','fr-region-widget');

 $nav[]=af_container($links,'fern-nav',false);


 $nav[]=af_button('Book a demo',$base.'book-call/','fern-header-cta');
 $nav[]=af_html('<button class="fern-menu-button" type="button" aria-expanded="false" aria-label="Open navigation">Menu <span aria-hidden="true">☰</span></button>','fern-menu-widget');
 foreach(['header'=>$nav,'footer'=>[fr_shortcode('[fern_footer region="'.$r.'"]')]] as $kind=>$widgets){
   $post=get_page_by_path('fern-'.$kind.'-'.$r,OBJECT,'elementor_library');
   if($post && (int)get_post_meta($post->ID,'_answerfern_seed_version',true)<32){
     af_save($post->ID,[af_container($widgets,'fern-'.$kind)]);update_post_meta($post->ID,'_answerfern_seed_version',32);
   }
 }
}

foreach(['uk','eu'] as $r) {
    $meta=[
      ''=>[$r==='eu'?'AI Voice Agents for European Businesses | Answer Fern':'AI Voice Agents for UK Businesses | Answer Fern',
        $r==='eu'?'Explore AI voice agents for European businesses. Manage customer enquiries, appointments, multilingual workflows and human handovers with Answer Fern.':'Explore AI voice agents for UK businesses. Handle customer enquiries, appointments, follow-up calls and human handovers with Answer Fern.'],
      'features'=>['AI Voice Agent Features | Answer Fern','Explore business calling, conversation controls, human handovers, call records, reporting and supported integrations.'],
      'pricing'=>[$r==='eu'?'AI Voice Agent Pricing Europe | Answer Fern':'AI Voice Agent Pricing UK | Answer Fern','Compare available voice agent plans, understand call billing and estimate the cost of your monthly business call workload.'],
      'try-fern'=>['Try Answer Fern | AI Voice Agent Demonstrations','Explore example customer conversations, listen to voice demonstrations and see how appointments, enquiries and human handovers could work.']
    ];
    foreach($meta as $slug=>[$title,$desc]){
      $page=get_page_by_path($r.($slug?'/'.$slug:''));
      if($page){update_post_meta($page->ID,'_answerfern_seo_title',$title);update_post_meta($page->ID,'_answerfern_description',$desc);}
    }
}

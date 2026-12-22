<?php
// Final customer journey. Version 50 updates only the pages covered by the brief.
function af_final_home($r) {
 $eu=$r==='eu';$b=home_url('/'.$r.'/');
 $hero=af_container([
  af_container([
   af_text($eu?'AI voice agents for European businesses':'AI voice agents for UK businesses','fern-eyebrow'),
   af_heading('Your customers call. Your business keeps moving.','h1'),
   af_text($eu?'Answer customer enquiries, schedule appointments and follow up on opportunities while your team stays focused. Fern handles routine conversations and involves your people when they are needed.':'Answer customer enquiries, arrange appointments and follow up on opportunities without interrupting the work your team is doing. Fern handles routine conversations and brings your people in when they are needed.','fern-lead'),
   af_container([af_button('Hear Fern in action','#listen-fern','fern-primary'),af_button('Explore pricing',$b.'pricing/','fern-secondary')],'fern-hero-actions',false),
   af_text('Listen to an example, explore a conversation or try Fern for your own business.','fr-hero-line'),
   af_container([af_button('Try a live conversation',$b.'try-fern/?workflow=appointment#speak-fern','fern-secondary')],'fern-hero-actions',false)
  ],'fern-hero-copy',false),fr_widget('hero',$r)
 ],'fern-hero fr-hero');
 $sections=[$hero];
 $problem=fr_sec('An everyday business problem','The phone rings. But your team is already busy.',
  $eu?'A customer needs to reschedule an appointment. Another has a question about your services. Someone else is waiting for a quotation. Each conversation matters, even when your team is occupied.':'A customer needs to rearrange an appointment. Another wants to know your opening hours. Someone else is waiting for a quotation. Each conversation matters, even when your team cannot stop what they are doing.');
 $problem['elements'][]=af_html('<div class="fr-problem"><p>An appointment needs changing.</p><p>A customer needs an answer.</p><p>A new enquiry needs following up.</p></div>');
 $problem['elements'][]=af_text('What if these conversations could continue without interrupting your team?','fj-summary');$sections[]=$problem;
 $s=fr_sec('Start with a conversation',$eu?'Maya needs a different appointment time.':"Thursday morning doesn't suit Maya.",
 $eu?'Maya calls Alder Dental to reschedule her appointment. The first available time does not fit her schedule. Listen to how Fern responds when she asks for an alternative.':"Maya calls Alder Dental to rearrange her appointment. The first available time doesn't work for her. Listen to how Fern responds when she asks for another option.",
 fr_shortcode('[answerfern_recordings region="'.$r.'"]'),['Try this conversation'=>$b.'try-fern/?workflow=appointment#speak-fern','Explore other conversations'=>$b.'try-fern/#listen-fern']);
 $s['elements'][]=af_text('The customer gets a clear next step, while the business receives a record of what was agreed.','fj-summary');$sections[]=$s;
 $s=fr_sec('Real conversations rarely follow a script','People change their minds. Fern follows the conversation.',
 'A customer might ask another question, request a different time or decide they would rather speak to someone. Fern can respond to these changes while keeping track of the conversation.',fr_widget('appointment',$r),['See how Fern responds'=>$b.'try-fern/?workflow=appointment#speak-fern']);
 $s['elements'][]=af_text('But how does Fern know what your business can offer?','fj-summary');$sections[]=$s;
 $s=fr_sec('Built around your business','Your business. Your answers. Your rules.',
 $eu?'Give Fern the information your team already uses: your customer greeting, opening hours, available services and rules for involving a team member.':"Give Fern the information your team already uses: how you greet customers, when you're open, what services you offer and when someone needs to step in.",fr_widget('setup',$r));
 $s['elements'][]=fr_shortcode('[answerfern_lab_link region="'.$r.'"]');
 $s['elements'][]=af_text('Answering the question is only part of the job. The next step matters too.','fj-summary');$sections[]=$s;
 $s=fr_sec('From enquiry to opportunity','Keep the conversation moving after the first call.',
 $eu?'A customer requests a quotation. Another wants to discuss a new order. Fern can collect the information your team needs and identify the next action, helping enquiries progress without unnecessary repetition.':'A customer requests a quotation. Another wants to discuss a new order. Fern can collect the details your team needs and identify the next action, so enquiries do not have to start from the beginning again.',fr_widget('outbound',$r));
 $s['elements'][]=fr_shortcode('[fern_sales_image]');
 $s['elements'][]=af_heading('A buyer requests a quote for 250 mounting brackets.','h3');
 $s['elements'][]=af_text('Listen to how Fern collects the quantity, specification, delivery requirements and preferred follow-up time.');
 $s['elements'][]=fr_shortcode('[answerfern_audio scenario="sales" region="'.$r.'"]');
 $s['elements'][]=af_container([af_button('Try a sales enquiry',$b.'try-fern/?workflow=sales#speak-fern')],'fj-links',false);
 $s['elements'][]=af_text('Some conversations need more than an answer. They need a person.','fj-summary');$sections[]=$s;
 $s=fr_sec('People remain part of the conversation','Know when a person needs to take over.',
 $eu?'Not every customer question should be handled by an AI agent. When a conversation requires specialist knowledge, an exception or personal assistance, Fern can follow your handover rules.':'Not every customer question should be handled by an AI agent. When a conversation needs specialist knowledge, an exception or a personal response, Fern can follow your handover rules.',fr_widget('handover',$r),['Explore a human handover'=>$b.'try-fern/?workflow=handover#speak-fern']);
 $s['elements'][]=af_text('The examples simulate handovers. A telephone transfer requires a supported connection.');
 $s['elements'][]=fr_shortcode('[answerfern_audio scenario="handover" region="'.$r.'"]');
 $s['elements'][]=fr_shortcode('[answerfern_audio scenario="declined" region="'.$r.'"]');
 $s['elements'][]=af_text('Whatever happens during the call, your team needs to know what happened next.','fj-summary');$sections[]=$s;
 $s=fr_sec('After the conversation','Give your team the details, not another task.','A useful conversation should leave your business with something it can act on. Review the customer request, the information collected, the outcome and the next step.',fr_widget('record',$r),['Explore conversation records'=>$b.'features/after-the-call/']);
 $s['elements'][]=af_text('One conversation is useful. A week of conversations can reveal much more.','fj-summary');$sections[]=$s;
 $s=fr_sec('Understand what your calls are telling you','See what happened while your team was working.','Understand how many calls were answered, which enquiries were resolved, how many appointments were arranged and where customers still need a response.',fr_widget('analytics',$r));
 $s['elements'][]=af_text('Your customers may also need to have these conversations in different languages.','fj-summary');$sections[]=$s;
 $s=fr_sec('Meet customers in their language','Different languages. The same conversation.',
 $eu?'Your customers may speak different languages. Explore how Fern can continue a conversation in a supported language while retaining the information already provided.':'A customer may start a conversation in English and feel more comfortable continuing in another language. Explore how Fern can respond in supported languages without losing the context.',
 fr_shortcode('[fern_language_stories region="'.$r.'"]'),['Try a multilingual conversation'=>$b.'try-fern/?workflow=multilingual&language=fr#speak-fern']);
 $s['elements'][]=af_text('These conversations become more useful when they fit the systems your business already uses.','fj-summary');$sections[]=$s;
 $sections[]=fr_sec('Connect the conversation to your workflow','Make customer conversations useful beyond the call.','An appointment request belongs in the scheduling process. A quotation enquiry belongs with the sales team. A support request needs the right follow-up. Connect conversation information to the workflows your business relies on.',fr_widget('integrations',$r),['Discuss your business workflow'=>$b.'book-call/']);
 $sections[]=fr_sec('Different businesses. Different conversations.','See where Fern fits into your business.','Every business receives different calls. Explore the conversations that matter in your industry and see how Fern could help your team handle them.',fr_shortcode('[fern_ref_industries region="'.$r.'"]'),['Explore all industries'=>$b.'industry/']);
 $s=fr_sec('Experience it for yourself','Now imagine Fern answering your calls.',$eu?'You have explored how Fern handles customer conversations. Now speak to Fern yourself or configure a sample agent using your own business information.':"You've heard how Fern handles an example conversation. Now try speaking to Fern yourself, or configure a sample agent using the information your own business provides.");
 $s['elements'][]=af_container([
  fr_sec('Listen to Fern','Listen to a conversation','Explore recorded customer conversations and follow the transcript.',null,['Listen to a conversation'=>$b.'try-fern/#listen-fern']),
  fr_sec('Speak to Fern','Start a voice conversation','Ask a question, change your request and experience a live conversation.',null,['Start a voice conversation'=>$b.'try-fern/#speak-fern']),
  fr_sec('Try your own business','Configure my agent','Set your greeting, business information and conversation rules, then test your sample agent.',null,['Configure my agent'=>$b.'try-fern/?workflow=custom#build-fern'])
 ],'fr-experience-grid');$sections[]=$s;
 $sections[]=fr_sec('Plan around your call volume','Understand what your conversations could cost.','Estimate your expected call volume, explore available pricing options and understand the services your business may need.',fr_shortcode('[fern_prices region="'.$r.'"]'),['Explore pricing'=>$b.'pricing/']);
 $sections[]=fr_sec('Designed around business control','Your business decides how conversations are handled.','Set the information Fern can use, decide when your team should become involved and review the outcomes of customer conversations.',fr_shortcode('[fern_ref_trust]'),['Explore privacy and data handling'=>$b.'trust/']);
 $sections[]=fr_sec('Make an informed decision','Understand what AI voice agents mean for your business.','Explore practical guidance on handling business calls, preparing conversation instructions, involving your team and planning a voice-agent implementation.',fr_shortcode('[fern_ref_guides region="'.$r.'"]'),['Explore the guides'=>$b.'guides/']);
 $sections[]=fr_sec('Your next step',"Let's make every conversation count.",$eu?'Tell us about your business, your customer conversations and the areas where your team needs support. We can explore how Answer Fern could fit into your existing workflows.':'Tell us about your business, the calls you receive and where your team needs support. Together, we can explore how Answer Fern could fit into the way you work.',null,['Book a demo'=>$b.'book-call/','Try Fern'=>$b.'try-fern/']);
 $sections[count($sections)-1]['elements'][]=af_text('Start with a conversation about your business.');
 return $sections;
}
$headlines=[
 'automotive'=>'Keep customer enquiries moving while your workshop is busy.',
 'beauty-wellness-fitness'=>'Help customers arrange their next visit while you focus on the one in front of you.',
 'education'=>'Give prospective learners a clear next step.',
 'events-venues'=>'Turn event enquiries into useful conversations.',
 'financial-services'=>'Understand the enquiry before involving the appropriate specialist.',
 'healthcare'=>'Help patients reach the right next step.',
 'home-services'=>'Keep service enquiries moving while your team is out on a job.',
 'logistics'=>'Give customers a clearer way to ask about deliveries.',
 'manufacturing-wholesale'=>'Collect the details that make a quotation enquiry useful.',
 'professional-services'=>'Understand what a prospective client needs before the first meeting.',
 'real-estate'=>'Help property enquiries reach the right person.',
 'recruitment'=>'Keep candidate conversations moving.',
 'retail-ecommerce'=>'Give customers answers without interrupting your team.',
 'solar-energy'=>'Capture installation enquiries and prepare the next conversation.',
 'technology'=>'Understand the support request before escalating it.',
 'travel-hospitality'=>'Help guests find answers while your team looks after their stay.'
];
foreach(['uk','eu'] as $r){
 $eu=$r==='eu';$b=home_url('/'.$r.'/');
 af_page($r,'Answer Fern',af_final_home($r),$eu?'AI voice agents for European businesses. Explore customer conversations, appointments and human handovers.':'AI voice agents for UK businesses. Explore customer conversations, appointments and human handovers.',50);
 $home=get_page_by_path($r);
 update_post_meta($home->ID,'_answerfern_seo_title',$eu?'AI Voice Agents for European Businesses | Answer Fern':'AI Voice Agents for UK Businesses | Answer Fern');
 af_page($r.'/try-fern','Try Fern',[
  af_container([af_text('Experience Answer Fern','fern-eyebrow'),af_heading('Talk to Fern. See how it responds.','h1'),af_text($eu?'Try a customer conversation, ask a different question or change your request during the call. Experience how Fern responds.':"Try a customer conversation, ask a different question or change your mind halfway through the call. Experience how Fern responds.")],'fern-page-intro'),
  fr_shortcode('[answerfern_try region="'.$r.'"]')
 ],'Experience Answer Fern through recorded conversations, live voice and guided practice.',50);
 $feature_titles=[
  'business-calling'=>'Keep customer conversations moving.',
  'conversations'=>'Respond when the conversation changes.',
  'business-knowledge'=>'Give Fern the answers your business approves.',
  'human-involvement'=>'Bring the right person into the conversation.',
  'after-the-call'=>'Turn conversations into useful next steps.',
  'connections'=>'Connect conversations to the way your business works.',
  'control-and-administration'=>'Stay in control of how conversations are handled.'
 ];
 foreach($feature_titles as $slug=>$title){
  [$situation,$config,$during,$exception,$record]=fern_feature_scenarios()[$slug];
  $type=['business-calling'=>'outbound','conversations'=>'appointment','business-knowledge'=>'setup','human-involvement'=>'handover','after-the-call'=>'record','connections'=>'integrations','control-and-administration'=>'setup'][$slug];
  $page=get_page_by_path($r.'/features/'.$slug);if(!$page)continue;
  af_page($r.'/features/'.$slug,$page->post_title,fr_detail_page($title,$situation,[
   fr_sec('Customer conversation','What happens when the request changes?',$during,fr_widget($type,$r)),
   fr_sec('Business control','Set the boundaries.',$config),
   fr_sec('Human involvement','When a person needs to help.',$exception),
   fr_sec('After the call','What the team can review.',$record),
   fr_sec('Explore the product','Try a conversation','Examples are illustrative. Live business connections require configuration and approval.',null,['Try a conversation'=>$b.'try-fern/?workflow='.$type.'#speak-fern','Discuss your business'=>$b.'book-call/'])
  ]),$situation,50);
 }
 foreach(fern_ref_sectors($r) as $slug=>[$name,$situation,$copy,$question,$routine,$exception]){
  $p=get_page_by_path($r.'/industry/'.$slug);if(!$p||!isset($headlines[$slug]))continue;
  $sections=[
   fr_sec('Customer conversation','What does the customer need?',$situation,fr_shortcode('[fern_sector_example slug="'.$slug.'" region="'.$r.'"]')),
   fr_sec('Fern’s response','Start with the routine request.',$routine),
   fr_sec('A change of request','What if the first option does not work?','Ask for an alternative or a person. Fern can follow the agreed rules and identify the next step.'),
   fr_sec('Human involvement','When should a person step in?',$exception),
   fr_sec('After the call','What information remains?','Review the request, information collected and next action in this call record.',fr_shortcode('[fern_sector_record slug="'.$slug.'" region="'.$r.'"]')),
   fr_sec('Business activity','What could your team measure?','Track the number of requests, resolved enquiries and callbacks that need follow-up.'),
   fr_sec('Try the workflow','Explore a relevant conversation.',$copy,null,['Try a conversation'=>$b.'try-fern/?workflow='.($slug==='manufacturing-wholesale'?'sales':($slug==='home-services'?'handover':'support')).'#speak-fern','Discuss your business'=>$b.'book-call/?industry='.$slug,'Explore all industries'=>$b.'industry/'])
  ];
  af_page($r.'/industry/'.$slug,$name,fr_detail_page($headlines[$slug],$situation,$sections),$copy,50);
 }
 af_page($r.'/company','About Answer Fern',fr_detail_page('Helping businesses make more of every conversation.','Answer Fern helps businesses explore and implement AI voice agents for customer enquiries, appointments, sales follow-up and routine support. Our approach starts with the conversations your customers have and the way your team works.',[
  fr_sec('Our approach','Start with the business, not the technology.','We begin by understanding the calls a business receives, the information customers need and the situations that require a person. From there, we configure conversation workflows around those requirements.'),
  fr_sec('Our approach','Technology that supports your people.','AI voice agents can help with routine conversations, while your team remains responsible for the decisions and specialist support that need human involvement.'),
  fr_sec('Contact','Talk to us about your business','Answer Fern is a product of ICT London. Contact info@ictlondon.co.uk for product enquiries.',null,['Talk to us about your business'=>$b.'book-call/'])
 ]),'Learn about Answer Fern, a product of ICT London, and its approach to business voice agents.',50);
 af_page($r.'/pricing','Pricing',fr_detail_page('Understand what your conversations could cost.','Estimate your expected call volume, explore available pricing options and understand the services your business may need.',[
  fr_sec('Regional pricing','Plan around your call volume.','Review the available commercial information for your region.',fr_shortcode('[fern_prices region="'.$r.'" full="yes"]'))
 ]),'Discuss regional voice agent pricing and expected call volume.',50);
 af_page($r.'/trust','Trust and data handling',fr_detail_page('Your business decides how conversations are handled.','Set the information Fern can use, decide when your team should become involved and review the outcomes of customer conversations.',[
  fr_sec('Business control','Your instructions','Define the greeting, approved information and conversation boundaries.'),
  fr_sec('Business control','Human involvement','Decide when a conversation needs someone from your team.'),
  fr_sec('Business control','Conversation visibility','Review the information captured and the next action identified.'),
  fr_sec('Privacy','Privacy and data handling','Browser voice uses ElevenLabs to process speech and produce transcripts. Review the regional privacy notice for the current demonstration configuration and approval status.',null,['Read the privacy notice'=>$b.'privacy/'])
 ]),'Explore Answer Fern controls and data handling.',50);
 af_page($r.'/privacy','Privacy notice',fr_detail_page('Answer Fern privacy notice','Review draft pending legal approval. Answer Fern is a product of ICT London. Contact info@ictlondon.co.uk with privacy questions.',[
  fr_sec('Browser voice','Privacy and data handling','Your speech is sent to ElevenLabs to enable the conversation and transcription. For new demonstration calls, audio saving is disabled and conversation information is configured for seven-day retention. Earlier calls may have different settings. The hosting and voice services also process technical information needed to operate the site.'),
  fr_sec('Review status','Further details require approval.','The responsible legal entity must confirm the lawful bases, processor terms, international transfer safeguards, retention exceptions and rights information before production launch.',null,['Contact ICT London'=>'mailto:info@ictlondon.co.uk','Trust information'=>$b.'trust/'])
 ]),'Draft regional Answer Fern privacy information and voice processing disclosure.',50);
 $guides=[
 'prepare-for-an-ai-voice-agent'=>['Preparing for an AI voice agent','List common calls, approved answers and the decisions that need a person. Test one routine request and one exception before expanding.'],
 'multilingual-conversations'=>['Planning multilingual conversations','Identify the languages customers request, check supported voices and test a change of language using non-sensitive information.'],
 'run-a-business-pilot'=>['Running a business pilot','Choose a small workflow, agree success measures and review the sample call records with your team before extending it.']
 ];
 foreach($guides as $slug=>[$title,$copy])af_page($r.'/guides/'.$slug,$title,fr_detail_page($title,$copy,[
  fr_sec('Preparation','Start with your requirements.',$copy),
  fr_sec('Testing','Review the next step.','Test a normal request, a changed preference and a request for a person. Review what was captured before deciding what to change.',null,['Try Fern'=>$b.'try-fern/','Discuss your business'=>$b.'book-call/'])
 ]),$copy,50);
}

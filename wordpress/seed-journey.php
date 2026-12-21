<?php
// Included by seed.php after the Elementor helper functions.
function af_journey_widget($section,$region) {
    return af_widget('shortcode',['shortcode'=>'[fern_journey section="'.$section.'" region="'.$region.'"]','css_classes'=>'fj-widget']);
}
function af_story_section($kicker,$title,$copy,$widget=null,$links=[]) {
    $children=[af_text($kicker,'fj-kicker'),af_heading($title),af_text($copy,'fj-summary')];
    if ($widget) $children[]=$widget;
    if ($links) {
        $buttons=[];
        foreach ($links as $label=>$url) $buttons[]=af_button($label,$url);
        $children[]=af_container($buttons,'fj-links',false);
    }
    return af_container($children,'fj-section');
}
function af_story_home($region) {
    $base=home_url('/'.$region.'/');
    $hero=af_container([
        af_heading($region==='eu'?'An AI receptionist for European business calls.':'An AI receptionist for UK business calls.','h1'),
        af_widget('image',['image'=>['url'=>get_stylesheet_directory_uri().'/assets/answer-fern-hero.webp','id'=>0,'alt'=>'A business owner taking a call'],'image_size'=>'full','css_classes'=>'fern-visual']),
        af_container([af_text('Answer Fern · AI reception','fern-eyebrow'),af_text('When a customer needs a new appointment or a teammate, Fern can help capture the request and route the next step.','fern-lead'),af_container([af_button('Explore the call example',$base.'try-fern/','fern-primary'),af_button('Book a call',$base.'book-call/','fern-secondary')],'fern-hero-actions',false)],'fern-hero-copy',false)
    ],'fern-hero');
    $sections=[$hero];
    $specs=[
      ['01 · Appointment','Maya needs to move her appointment','Try a different reply and see how the conversation changes.','appointment','appointment',['Explore features'=>$base.'features/']],
      ['02 · Agent controls','Reception sets the rules','Before the call, the practice supplies its greeting, approved information and escalation rules.','setup','controls',['Explore agent features'=>$base.'features/']],
      ['03 · Enquiries','Sam asks for a follow-up','A team can review the outcome of an authorised follow-up and respect the caller’s preferences.','outbound','enquiries',[]],
      ['04 · Human handover','Maya asks for a person','Staff availability changes the next step. See what happens in each case.','handover','handover',['Explore handover'=>$base.'handover/']],
      ['05 · After the call','A clear record for the team','Review the request, outcome and next action together.','record','records',[]],
      ['06 · Call analytics','What happened this week?','Select a day to see how the sample calls were resolved.','analytics','analytics',[]],
      ['07 · Languages','A conversation in the caller’s language','Explore sample wording and discuss the languages your team needs.','languages','languages',[]],
      ['08 · Connections','Send the next step to the right system','Explore possible connection patterns and confirm your existing tools with the team.','integrations','connections',['Explore integrations'=>$base.'integrations/']],
      ['09 · Industries','Different businesses, different calls','A dental practice needs appointment changes. A property team may need an address and a repair description.',null,'industries',['Browse 16 industries'=>$base.'industry/']],
      ['10 · Pricing','Understand the cost of a call','Adjust the example to see usage and subscription assumptions.','pricing','pricing',['View pricing'=>$base.'pricing/']],
      ['11 · Trust','Know what to check before launch','Review data handling, access, retention and the boundaries your team needs to approve.',null,'trust',['Read trust information'=>$base.'trust/']],
      ['12 · Guides','Plan your reception workflow','Read practical guides on routing, call costs and handing work to a person.',null,'guides',['Browse the guides'=>$base.'guides/']],
      ['13 · Company','Answer Fern and ICT London','Answer Fern is presented as a product of ICT London. Read about the service and its relationship to Faloup.',null,'company',['About Answer Fern'=>$base.'company/']]
    ];
    foreach ($specs as [$k,$title,$copy,$widget,$id,$links]) {
        $section=af_story_section($k,$title,$copy,$widget?af_journey_widget($widget,$region):null,$links);
        if ($widget==='setup') $section['elements'][]=af_widget('shortcode',['shortcode'=>'[fern_script_lab]','css_classes'=>'fj-lab-widget']);
        if ($widget==='integrations') $section['elements'][]=af_container([af_button('Plan phone routing',$base.'phone-routing/')],'fj-links',false);
        $section['settings']['css_classes'].=' fj-'.$id;
        $sections[]=$section;
    }
    $sections[]=af_story_section('14 · Your next step','Bring your own call scenario','Tell us how your team handles calls today. We can discuss the rules and what you would like to test.',null,['Book a call'=>$base.'book-call/']);
    return $sections;
}
function af_seed_story_pages($region) {
    $base=home_url('/'.$region.'/');
    $pages=[
      'integrations'=>['Business integrations','Explore how a diary, CRM or helpdesk could receive call outcomes. Connection availability depends on your setup.','integrations'],
      'company'=>['About Answer Fern','Answer Fern is presented as a product of ICT London. For questions about the service, contact info@ictlondon.co.uk.',null],
      'phone-routing'=>['Plan phone routing','List the numbers your business currently uses and ask your provider about forwarding, porting and charges. Availability depends on the number and provider.',null],
      'trust'=>['Trust and data handling','Before connecting a live workflow, confirm data processing terms, retention, access controls and recording settings with your organisation.',null]
    ];
    foreach ($pages as $slug=>[$title,$copy,$widget]) {
        $sections=[af_container([af_heading($title,'h1'),af_text($copy)],'fern-page-intro')];
        if ($widget) $sections[]=af_story_section('Example connections','Explore the next step','Select a connection type to see a sample workflow.',af_journey_widget($widget,$region));
        if ($slug==='company') {
            $sections[]=af_story_section('Product background','About Faloup','Faloup informed the editorial approach used for this site. Any commercial or technical relationship with Answer Fern needs confirmation from ICT London.');
            $sections[]=af_story_section('Contact','Talk to ICT London','For product enquiries, contact info@ictlondon.co.uk. Confirm the contracting entity and service terms with the team before purchase.',null,['Contact ICT London'=>'mailto:info@ictlondon.co.uk']);
        }
        if ($slug==='phone-routing') {
            $copy=$region==='uk'?'Ofcom identifies 01 and 02 as geographic numbers and 03 as UK wide numbers. Confirm the route and charges with your provider.':'Numbering and routing arrangements vary by country. Confirm availability, caller charges and transfer rules with your local provider.';
            $sections[]=af_story_section('Number planning','Check your existing route',$copy,null,$region==='uk'?['Ofcom guidance'=>'https://www.ofcom.org.uk/phones-and-broadband/phone-numbers/phone-numbers-and-call-costs']:[]);
            $sections[]=af_story_section('Before switching','Test the fallback','Place a test call during opening hours and another when the team is busy. Confirm the caller can reach the agreed fallback.');
        }
        if ($slug==='trust') {
            $sections[]=af_story_section('Website controls','Call request safeguards','The WordPress request form checks a security token, validates required fields and uses a hidden spam field and a rate limit. Cloudflare Turnstile verification is enabled when production keys are configured.');
            $sections[]=af_story_section('Before connecting','Review your data handling','Confirm who can access recordings and transcripts, where data is processed, how long it is retained and which providers are involved. Security certifications and live service controls require independent confirmation.');
            $sections[]=af_story_section('Further reading','Data protection resources','Review the guidance relevant to your organisation and seek advice where needed.',null,['UK ICO guidance'=>'https://ico.org.uk/','EU data protection guidance'=>'https://commission.europa.eu/law/law-topic/data-protection_en']);
        }
        $sections[]=af_story_section('Discuss your requirements','Plan a call with our team','Share your requirements and questions before connecting a live workflow.',null,['Book a call'=>$base.'book-call/']);
        af_page($region.'/'.$slug,$title,$sections,$copy,$slug==='company'?19:18);
    }
}
function af_seed_industry_story($page,$region) {
    $base=home_url('/'.$region.'/');
    $slug=basename(trim($page['path'],'/'));
    if ($slug==='industry') {
        $sections=[af_container([af_heading('Find your industry','h1'),af_text('Explore how a reception call could work for your business.')],'fern-page-intro'),
          af_story_section('Industry directory','Explore 16 business settings','Each example shows a routine request and a handover to a person.',af_widget('shortcode',['shortcode'=>'[fern_directory region="'.$region.'"]']))];
        af_page($page['path'],'Answer Fern industry directory',$sections,'Explore reception examples across 16 industries.',18);
        return true;
    }
    $d=fern_industry_examples()[$slug]??null;
    if (!$d) return false;
    $context=$region==='eu'?'For EU teams, confirm the caller’s country, language and local time before arranging a follow-up.':'For UK teams, confirm the postcode and UK local time when arranging a visit or callback.';
    $sections=[af_container([af_heading($d[0].' calls','h1'),af_text($d[1])],'fern-page-intro'),
      af_story_section('Fictional example',$d[1],'Choose a routine request or a situation that needs a person.',af_widget('shortcode',['shortcode'=>'[fern_industry slug="'.$slug.'" region="'.$region.'"]'])),
      af_story_section('Regional planning','Confirm the local details',$context),
      af_story_section('Prepare your team','Test your own call','Bring your approved answers, opening hours and the person responsible for exceptions.',null,['Discuss this workflow'=>$base.'book-call/','All industries'=>$base.'industry/'])];
    af_page($page['path'],$d[0].' calls',$sections,'Explore a fictional reception workflow for '.$d[0].'.',19);
    return true;
}

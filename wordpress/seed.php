<?php
// Run with wp eval-file /seed.php after installing Elementor.
if (!class_exists('\\Elementor\\Plugin')) { WP_CLI::error('Activate Elementor first.'); }
function af_id() { return substr(md5(uniqid('', true)), 0, 8); }
function af_widget($type, $settings) {
    if (isset($settings['css_classes'])) {
        $settings['_css_classes'] = $settings['css_classes'];
        unset($settings['css_classes']);
    }
    return ['id'=>af_id(), 'elType'=>'widget', 'widgetType'=>$type, 'settings'=>$settings, 'elements'=>[]];
}
function af_container($children, $class='', $boxed=true) {
    return ['id'=>af_id(), 'elType'=>'container', 'isInner'=>false, 'settings'=>['content_width'=>$boxed ? 'boxed' : 'full', 'css_classes'=>$class], 'elements'=>$children];
}
function af_copy($text) {
    return preg_replace('/\s*—\s*/u', ', ', $text);
}
function af_heading($title, $size='h2', $class='') { return af_widget('heading',['title'=>af_copy($title),'header_size'=>$size,'css_classes'=>$class]); }
function af_text($text, $class='') { return af_widget('text-editor',['editor'=>esc_html(af_copy($text)),'css_classes'=>$class]); }
function af_button($text, $url, $class='') { return af_widget('button',['text'=>af_copy($text),'link'=>['url'=>str_replace('/book-demo/','/book-call/',$url)],'size'=>'sm','css_classes'=>$class]); }
function af_html($html, $class='') { return af_widget('html',['html'=>$html,'css_classes'=>$class]); }
function af_logo($base) {
    return af_html('<a class="fern-wordmark" href="'.esc_url($base).'" aria-label="Answer Fern home"><span class="fern-mark" aria-hidden="true"></span><span>Answer Fern</span></a>','fern-brand');
}
function af_audio_card($region) {
    $file = $region === 'eu' ? 'booking-eu.mp3' : 'booking-uk.mp3';
    return af_html('<div class="fern-call-listen"><div class="fern-call-top"><span class="fern-call-status">Recorded call</span></div><h3>Hear Fern handle a booking</h3><p>Oliver asks to move an appointment. Listen to how Fern confirms the new time and hands the detail to the team.</p><audio controls preload="metadata" src="'.esc_url(get_stylesheet_directory_uri().'/assets/'.$file).'">Your browser does not support audio playback.</audio><div class="fern-audio-controls"><button type="button" class="fern-audio-toggle" aria-label="Play recorded call">▶</button><div class="fern-audio-track"><div class="fern-audio-wave" aria-hidden="true"></div><input type="range" min="0" max="100" value="0" aria-label="Seek recorded call"></div><span class="fern-audio-time">0:00 / 0:00</span></div><div class="fern-call-outcome"><span>Handled outcome</span><strong>Appointment moved to Thursday</strong><small>Confirmed and shared with the team</small></div></div>','fern-audio-widget');
}
function af_icon($name) {
    $paths = [
        'phone'=>'<path d="M5 4h3l1.5 4-2 1.7a15 15 0 0 0 6.8 6.8l1.7-2L20 16v3a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
        'question'=>'<path d="M12 17h.01M9.5 9a2.5 2.5 0 1 1 4.1 1.9c-1 .8-1.6 1.2-1.6 2.6v.5"/><circle cx="12" cy="12" r="9"/>',
        'route'=>'<path d="M4 5h8a4 4 0 0 1 4 4v1M4 19h8a4 4 0 0 0 4-4v-1M16 10l3 3-3 3"/>',
        'note'=>'<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>',
        'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18M8 15l2 2 5-5"/>',
        'medical'=>'<path d="M10 3h4v7h7v4h-7v7h-4v-7H3v-4h7Z"/>',
        'briefcase'=>'<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/>',
        'home'=>'<path d="m3 11 9-8 9 8v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1ZM9 21v-7h6v7"/>',
        'hotel'=>'<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h2M14 7h2M8 11h2M14 11h2M10 21v-6h4v6"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$name].'</svg>';
}
function af_scenarios($region) {
    $postcode = $region === 'eu' ? 'location' : 'postcode';
    return '<div class="fern-scenario-grid" aria-label="Example call paths">'
      .'<article class="fern-scenario"><div class="fern-scenario-top">'.af_icon('phone').'<span>Support call</span></div><blockquote>“Are you open on Saturday?”</blockquote><ol><li>'.af_icon('question').'<div><strong>Fern checks</strong><span>Your approved opening hours</span></div></li><li>'.af_icon('route').'<div><strong>Fern answers</strong><span>The caller hears the right hours</span></div></li><li>'.af_icon('note').'<div><strong>Your team sees</strong><span>A clear record of the call</span></div></li></ol></article>'
      .'<article class="fern-scenario"><div class="fern-scenario-top">'.af_icon('phone').'<span>New enquiry</span></div><blockquote>“Could you send me a quote?”</blockquote><ol><li>'.af_icon('question').'<div><strong>Fern asks</strong><span>What is needed, where and when</span></div></li><li>'.af_icon('route').'<div><strong>Fern routes</strong><span>Using the rules you set</span></div></li><li>'.af_icon('note').'<div><strong>Sales receives</strong><span>A callback note with the '.$postcode.'</span></div></li></ol></article></div>';
}
function af_handover_note($region) {
    $place = $region === 'eu' ? 'Dublin 2' : 'SW1A';
    return '<div class="fern-example-note"><div class="fern-example-note-head">'.af_icon('note').'<span>Example call note</span><small>For your team</small></div><dl><div><dt>Caller needs</dt><dd>Appointment moved to Thursday</dd></div><div><dt>Confirmed</dt><dd>Thursday, 4:30 pm · '.$place.'</dd></div><div><dt>Next step</dt><dd>Update the diary and send confirmation</dd></div></dl><span class="fern-example-note-foot">A useful handover, without a second conversation.</span></div>';
}
function af_block($b) {
    if ($b['type']==='image') return af_widget('image',['image'=>['url'=>get_stylesheet_directory_uri().'/assets/'.basename($b['src']),'id'=>0,'alt'=>$b['alt'] ?? ''], 'image_size'=>'full', 'css_classes'=>'fern-visual']);
    if ($b['type']==='button') return af_button($b['text'],str_starts_with($b['url'],'/') ? home_url($b['url']) : $b['url']);
    if (str_starts_with($b['type'],'h')) return af_heading($b['text'],$b['type']);
    return af_text($b['text']);
}
require __DIR__.'/seed-journey.php';
require_once __DIR__.'/layout-refinement.php';
require_once __DIR__.'/visual-layout.php';
function af_save($id, $elements) {
    $elements=af_visual_layout(af_layout_group($elements));
    foreach (['_elementor_element_cache','_elementor_page_assets','_elementor_css'] as $key) delete_post_meta($id,$key);
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', 'wp-page');
    update_post_meta($id, '_elementor_version', ELEMENTOR_VERSION);
    update_post_meta($id, '_elementor_data', wp_slash(wp_json_encode($elements)));
    update_post_meta($id, '_wp_page_template', 'default');
}
function af_page($path, $title, $elements, $description='', $version=15) {
    $existing = get_page_by_path(trim($path,'/'));
    if ($existing) {
        $raw = get_post_meta($existing->ID, '_elementor_data', true);
        if (!$raw || $raw === '[]' || (int)get_post_meta($existing->ID, '_answerfern_seed_version', true) < $version) {
            wp_update_post(['ID'=>$existing->ID,'post_title'=>$title]);
            af_save($existing->ID, $elements);
            update_post_meta($existing->ID, '_answerfern_description', $description);
            update_post_meta($existing->ID, '_answerfern_seed_version', $version);
        }
        return $existing->ID;
    }
    $parent = 0;
    $parts = explode('/', trim($path,'/'));
    if (count($parts)>1) {
        array_pop($parts);
        $p = get_page_by_path(implode('/',$parts));
        if (!$p) $parent = af_page(implode('/',$parts), ucfirst(end($parts)), []);
        else $parent = $p->ID;
    }
    $id = wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>basename(trim($path,'/')),'post_parent'=>$parent]);
    af_save($id, $elements);
    update_post_meta($id, '_answerfern_description', $description);
    update_post_meta($id, '_answerfern_seed_version', $version);
    return $id;
}
foreach (['uk','eu'] as $region) {
    $base = home_url('/'.$region.'/');
    $links = ['Home'=>$base,'Features'=>$base.'features/','Industries'=>$base.'industry/','Pricing'=>$base.'pricing/','Guides'=>$base.'guides/','Sign in'=>fern_app_url(),'Book a call'=>$base.'book-call/'];
    $navlinks=[];
    foreach (array_slice($links,0,6,true) as $label=>$url) $navlinks[] = af_button($label,$url,'fern-nav-link');
    $nav = [af_logo($base), af_container($navlinks,'fern-nav',false), af_button('Book a call',$links['Book a call'],'fern-header-cta'), af_html('<button class="fern-menu-button" type="button" aria-expanded="false" aria-label="Open navigation">Menu <span aria-hidden="true">☰</span></button>','fern-menu-widget')];
    $footer=[af_container([af_logo($base),af_text('Friendly, Efficient Reception, Non-stop'),af_text('A product of ICT London.')],'fern-footer-brand',false)];
    $footer_links=[af_button('Features',$base.'features/'),af_button('Industries',$base.'industry/'),af_button('Pricing',$base.'pricing/'),af_button('Guides',$base.'guides/'),af_button('Contact','mailto:info@ictlondon.co.uk')];
    $footer[]=af_container($footer_links,'fern-footer-links',false);
    $footer[]=af_container([af_heading('Calls should feel easy again.','h2'),af_button('Book a call',$base.'book-call/')],'fern-footer-invitation',false);
    $footer[]=af_text('© 2026 Answer Fern, a product of ICT London.','fern-copyright');
    foreach (['Privacy'=>'privacy','Terms'=>'terms','Cookies'=>'cookies'] as $label=>$slug) $footer[]=af_button($label,$base.$slug.'/','fern-policy');
    foreach (['header'=>$nav,'footer'=>$footer] as $kind=>$widgets) {
        $version = $kind === 'header' ? 16 : 15;
        $existing = get_page_by_path('fern-'.$kind.'-'.$region, OBJECT, 'elementor_library');
        if ($existing) {
            if ((int)get_post_meta($existing->ID,'_answerfern_seed_version',true) < $version) {
                af_save($existing->ID,[af_container($widgets,'fern-'.$kind)]);
                update_post_meta($existing->ID,'_answerfern_seed_version',$version);
            }
            continue;
        }
        $id=wp_insert_post(['post_type'=>'elementor_library','post_status'=>'publish','post_title'=>'Answer Fern '.ucfirst($kind).' '.$region,'post_name'=>'fern-'.$kind.'-'.$region]);
        af_save($id,[af_container($widgets,'fern-'.$kind)]);
        update_post_meta($id,'_elementor_template_type','section');
        update_post_meta($id,'_answerfern_seed_version',$version);
    }
    af_page($region.'/conversation','Conversation',[af_container([af_widget('heading',['title'=>'One natural chat. Zero missed details.','header_size'=>'h1']),af_widget('text-editor',['editor'=>'Fern confirms caller details and sends a clear summary to your team.'])],'fern-section')]);
    af_page($region.'/handover','Handover',[af_container([af_widget('heading',['title'=>'Clean handover. Clear reporting.','header_size'=>'h1']),af_widget('text-editor',['editor'=>'Pass caller context and next steps to your team.'])],'fern-section')]);
    $old_signin = get_page_by_path($region.'/sign-in');
    if ($old_signin && $old_signin->post_status === 'publish') wp_update_post(['ID'=>$old_signin->ID,'post_status'=>'draft']);
    af_seed_story_pages($region);
}
$content_file = is_file(__DIR__.'/content.json') ? __DIR__.'/content.json' : '/content.json';
$pages=json_decode(file_get_contents($content_file),true);
usort($pages, function($a,$b) { return substr_count($a['path'],'/') <=> substr_count($b['path'],'/'); });
foreach ($pages as $page) {
    $region=str_starts_with($page['path'],'/eu/')?'eu':'uk';
    $base=home_url('/'.$region.'/');
    if (str_starts_with($page['path'],'/'.$region.'/industry/')) {
        if (af_seed_industry_story($page,$region)) continue;
    }
    if (in_array($page['path'],['/'.$region.'/privacy/','/'.$region.'/terms/','/'.$region.'/cookies/'],true)) {
        $label=ucfirst(trim(str_replace('/'.$region.'/','',$page['path']),'/'));
        af_page($page['path'],'Answer Fern '.$label.' notice',[
          af_container([af_heading('Answer Fern '.$label.' notice','h1'),af_text('This notice is being prepared for the '.strtoupper($region).' service.')],'fern-page-intro'),
          af_story_section('Review status','Contact us about this notice','Answer Fern is a product of ICT London. The responsible entity must approve the final wording before launch. For questions, contact ICT London.',null,['Email ICT London'=>'mailto:info@ictlondon.co.uk','Trust information'=>$base.'trust/'])
        ],'Answer Fern '.strtoupper($region).' notice review status.',19);
        continue;
    }
    if (in_array(basename(trim($page['path'],'/')),['delivery','refunds','telecom-compliance'],true)) {
        $legacy=get_page_by_path(trim($page['path'],'/'));
        if ($legacy) wp_update_post(['ID'=>$legacy->ID,'post_status'=>'draft']);
        continue;
    }
    if ($page['path']==='/'.$region.'/try-fern/') {
        af_page($page['path'],'Explore a call with Fern',[
          af_container([af_heading('Try an appointment conversation','h1'),af_text('Choose a caller reply to explore how the example changes.')],'fern-page-intro'),
          af_story_section('Fictional example','Choose the next reply','This written simulation uses sample information.',af_journey_widget('appointment',$region)),
          af_story_section('Your own scenario','Discuss a call with our team','Bring your greeting, opening hours and handover rules.',null,['Book a call'=>$base.'book-call/'])
        ],'Explore a fictional appointment conversation.',18);
        continue;
    }
    if (in_array($page['path'], ['/uk/','/eu/'], true)) {
        af_page($page['path'],'Answer Fern AI receptionist',af_story_home($region),'Explore how Answer Fern handles reception calls, handovers and follow-ups.',20);
        continue;
    }
    if ($page['path']==='/'.$region.'/pricing/') {
        $sections=[af_container([af_heading('Answer Fern pricing','h1'),af_text('Explore the costs of a reception workflow for your team.')],'fern-page-intro'),
            af_story_section('Cost example','Estimate a month of calls','Change the call volume and duration to explore illustrative costs.',af_journey_widget('pricing',$region),['Discuss your requirements'=>$base.'book-call/'])];
        af_page($page['path'],'Answer Fern pricing',$sections,'Explore illustrative subscription and usage costs.',16);
        continue;
    }
    if ($page['path']==='/'.$region.'/features/') {
        $sections=[af_container([af_heading('Answer Fern features','h1'),af_text('Follow a call from the greeting through to the team’s next action.')],'fern-page-intro')];
        foreach (['appointment'=>'Appointment changes','setup'=>'Agent controls','outbound'=>'Enquiry follow-up','handover'=>'Human handover','record'=>'After-call records','analytics'=>'Call analytics','languages'=>'Languages','integrations'=>'Connections'] as $key=>$title) {
            $sections[]=af_story_section('Product example',$title,'Explore the example and choose a different outcome.',af_journey_widget($key,$region));
            if ($key==='setup') $sections[count($sections)-1]['elements'][]=af_widget('shortcode',['shortcode'=>'[fern_script_lab]','css_classes'=>'fj-lab-widget']);
        }
        $sections[]=af_story_section('Your next step','Discuss your call workflow','Bring a scenario from your business.',null,['Book a call'=>$base.'book-call/']);
        af_page($page['path'],'Answer Fern features',$sections,'Explore Answer Fern call handling and agent controls.',19);
        continue;
    }
    if (str_contains($page['path'], '/book-demo/')) {
        $old_page = get_page_by_path(trim($page['path'], '/'));
        if ($old_page && $old_page->post_status === 'publish') wp_update_post(['ID'=>$old_page->ID, 'post_status'=>'draft']);
        $region = str_starts_with($page['path'], '/eu/') ? 'eu' : 'uk';
        af_page($region.'/book-call', 'Book a call', [
            af_container([af_heading('Book a call with Answer Fern.','h1'),af_text('Choose a time to discuss the calls your team handles. We will show how Fern can answer, clarify and hand over the next step.')],'fern-page-intro'),
            af_container([af_widget('shortcode',['shortcode'=>'[fern_booking region="'.$region.'"]'])],'fern-page-section fern-booking-section')
        ], 'Book a call with Answer Fern to discuss AI reception for your '.strtoupper($region).' team.');
        continue;
    }
    $containers=[];
    $is_home = in_array($page['path'], ['/uk/','/eu/'], true);
    $sections = $page['sections'] ?? [['class'=>'fern-section','blocks'=>$page['blocks']]];
    if (in_array($page['path'],['/uk/guides/','/eu/guides/'],true)) $sections=[['class'=>'fern-page-intro','blocks'=>array_slice($page['blocks'],0,2)]];
    if (!$is_home && count($sections)===1) {
        $groups=[]; $current=[];
        foreach ($sections[0]['blocks'] as $b) {
            if ($b['type']==='h2' && $current) { $groups[]=$current; $current=[]; }
            $current[]=$b;
        }
        if ($current) $groups[]=$current;
        $sections=[];
        foreach ($groups as $n=>$group) $sections[]=['class'=>$n===0?'fern-page-intro':'fern-page-section','blocks'=>$group];
    }
    foreach ($sections as $index=>$section) {
      $blocks=$section['blocks'];
      if (str_contains($page['path'],'/try-fern/')) foreach ($blocks as &$block) {
          if (str_starts_with($block['text'] ?? '', 'Try a follow-up that changes the next step.')) $block['text']='Listen to the example call, then share your own call scenario on a call with our team.';
          if (str_starts_with($block['text'] ?? '', 'Play the whole call or choose a moment')) $block['text']='Play the example call to hear how the appointment moves to Thursday afternoon.';
      }
      unset($block);
      if ($is_home && $index===0) {
          $hero_title=preg_replace('/^(Every call answered, )(.+)$/u','$1<span>$2</span>',$blocks[0]['text']);
          $title=af_heading($hero_title,'h1'); $visual=af_block($blocks[1]);
          $actions=af_container([af_button('Try Fern',home_url('/'.trim($page['path'],'/').'/try-fern/'),'fern-primary'),af_button('See pricing',home_url('/'.trim($page['path'],'/').'/pricing/'),'fern-secondary')],'fern-hero-actions',false);
          $copy=[af_text($blocks[2]['text'],'fern-eyebrow'),af_text($blocks[3]['text'],'fern-lead'),$actions];
          $containers[]=af_container([$title,$visual,af_container($copy,'fern-hero-copy',false),af_html('<div class="fern-hero-note"><span>“Hello, Fern speaking. How can I help?”</span><small>Call captured · next step confirmed</small></div>')],'fern-hero');
          continue;
      }
      $widgets=array_map('af_block',$blocks);
      $region=str_starts_with($page['path'],'/eu/') ? 'eu' : 'uk';
      if ($is_home && $index===1 || str_contains($page['path'],'/features/') && $index===1) {
          $widgets=[af_block($blocks[0]),af_block($blocks[1]),af_audio_card($region)];
      }
      if ($is_home && $index===2) {
          $widgets=[af_heading('See how a call moves forward.','h2'),af_text('Fern asks what matters, follows your rules and leaves a clear next step.'),af_html(af_scenarios($region),'fern-scenario-widget'),af_button('Explore features',home_url('/'.$region.'/features/'))];
      }
      if ($is_home && $index===3) {
          $widgets=[af_heading('A handover your team can use.','h2'),af_text('The caller’s request, confirmed details and next step arrive together.'),af_block($blocks[2]),af_html(af_handover_note($region),'fern-example-widget'),af_button('Explore handover',home_url('/'.$region.'/handover/'))];
      }
      if (str_contains($page['path'],'/features/') && $index===2) {
          $widgets=[af_heading('See how a call moves forward.','h2'),af_text('Two everyday calls, each with a clear answer and a next step.'),af_html(af_scenarios($region),'fern-scenario-widget')];
      }
      if (str_contains($page['path'],'/features/') && $index===3) {
          $widgets=[af_heading('A handover your team can use.','h2'),af_text('The details arrive together so the next person can act.'),af_html(af_handover_note($region),'fern-example-widget')];
      }
      if (str_contains($page['path'],'/try-fern/') && str_starts_with($blocks[0]['text'] ?? '', 'A follow-up visit')) {
          $file=$region==='eu' ? 'booking-eu.mp3' : 'booking-uk.mp3';
          $widgets[]=af_html('<div class="fern-sample-player"><span>Recorded '.strtoupper($region).' example</span><h3>Listen to the booking call</h3><audio controls preload="none" src="'.esc_url(get_stylesheet_directory_uri().'/assets/'.$file).'">Your browser does not support audio playback.</audio><p>For a call using your own greeting and rules, book a call with our team.</p></div>','fern-sample-widget');
      }
      $class=$section['class'];
      if ($is_home) $class.=' fern-home-section fern-home-'.($index+1);
      if (str_contains($page['path'],'/features/') && $index===2) $class.=' fern-feature-scenarios';
      if (str_contains($page['path'],'/features/') && $index===3) $class.=' fern-feature-handover';
      if ($is_home && $index===4) {
          $sector_slugs=$region==='eu' ? ['travel-hospitality','professional-services','home-services'] : ['healthcare','professional-services','home-services'];
          $sector_icons=$region==='eu' ? ['hotel','briefcase','home'] : ['medical','briefcase','home'];
          $sector_widgets=[af_block($blocks[0]),af_block($blocks[1])];
          for ($i=0;$i<3;$i++) {
              $children=[af_html('<span class="fern-sector-icon">'.af_icon($sector_icons[$i]).'</span>'),af_block($blocks[2+$i*2]),af_block($blocks[3+$i*2]),af_button('Explore this industry',home_url('/'.$region.'/industry/'.$sector_slugs[$i].'/'))];
              $sector_widgets[]=af_container($children,'fern-sector-teaser',false);
          }
          $sector_widgets[]=af_button('Explore all industries',home_url('/'.$region.'/industry/'));
          $widgets=$sector_widgets;
      }
      if (str_contains($page['path'],'/pricing/') && in_array($blocks[0]['text'] ?? '',['Pay as you go','Starter'],true)) $class.=' fern-pricing-plan';
      if (str_contains($page['path'],'/industry/') && ($blocks[0]['text'] ?? '')==='Find your industry.') {
          $class.=' fern-industry-list';
          $intro=array_slice($blocks,0,2); $items=[];
          $slugs=['healthcare','solar-energy','home-services','financial-services','real-estate','automotive','education','retail-ecommerce','travel-hospitality','beauty-wellness-fitness','professional-services','recruitment','logistics','manufacturing-wholesale','technology','events-venues'];
          for ($i=2;$i<count($blocks);$i+=2) {
              $slug=$slugs[intdiv($i-2,2)] ?? '';
              $url=home_url('/'.$region.'/industry/'.$slug.'/');
              $children=array_map('af_block',array_slice($blocks,$i,2));
              $children[]=af_html('<a class="fern-card-overlay" href="'.esc_url($url).'" aria-label="Explore '.esc_attr($blocks[$i]['text']).'"><span>Explore industry ↗</span></a>');
              $items[]=af_container($children,'fern-industry-item',false);
          }
          $widgets=array_merge(array_map('af_block',$intro),$items);
      }
      $containers[]=af_container($widgets,$class);
    }
    if ($is_home) {
        $region=trim($page['path'],'/');
        $containers[]=af_container([af_heading('Never leave a caller waiting.','h2'),af_text('Let Fern answer, clarify and hand over the next step while your team stays focused.'),af_button('Book a call',home_url('/'.$region.'/book-call/'))],'fern-final-cta');
    }
    $seed_version = $is_home ? ($page['path']==='/eu/' ? 17 : 16) : (str_contains($page['path'],'/features/') ? 16 : 15);
    af_page($page['path'],af_copy($page['title']),$containers,af_copy($page['description']),$seed_version);
}
foreach (['uk','eu'] as $region) {
    $base=home_url('/'.$region.'/');
    af_page($region.'/conversation','Appointment conversation',[
      af_container([af_heading('Appointment conversation','h1'),af_text('Explore the fictional Alder Dental call.')],'fern-page-intro'),
      af_story_section('Fictional example','Choose a reply','See how the caller’s preference changes the next step.',af_journey_widget('appointment',$region),['Discuss your workflow'=>$base.'book-call/'])
    ],'Explore an appointment conversation.',18);
    af_page($region.'/handover','Human handover',[
      af_container([af_heading('When a caller needs a person','h1'),af_text('Choose how reception responds to a handover request.')],'fern-page-intro'),
      af_story_section('Fictional example','Check staff availability','Explore the available and busy routes.',af_journey_widget('handover',$region)),
      af_story_section('After the call','Review the next action','See what the team could receive.',af_journey_widget('record',$region),['Discuss your rules'=>$base.'book-call/'])
    ],'Explore call handover and callback examples.',18);
    $guides=[
      'plan-a-human-handover'=>['Plan a human handover','Choose the person or team responsible for each type of exception.','Test a caller asking for a person when the team is available and again when it is busy.','Agree who owns callback requests and what information they need.'],
      'prepare-a-reception-pilot'=>['Prepare a reception pilot','Choose one common call and write down the approved answers.','Test a change of preference and a request for a person.','Review the sample record with the team before expanding the pilot.']
    ];
    if ($region==='uk') $guides['uk-phone-number-planning']=['Plan UK phone routing','List the numbers your customers already use and ask your provider about forwarding and porting.','Ofcom describes 01 and 02 as geographic numbers and 03 as UK wide numbers. Check your provider’s charges.','Read the Ofcom guidance before changing a published number.'];
    foreach ($guides as $slug=>[$title,$a,$b,$c]) {
        $sections=[af_container([af_heading($title,'h1'),af_text('A practical Answer Fern guide for '.strtoupper($region).' teams.')],'fern-page-intro'),
          af_story_section('Step 1','Prepare the route',$a),
          af_story_section('Step 2','Test the exception',$b),
          af_story_section('Step 3','Review the outcome',$c,null,['Explore the call example'=>$base.'try-fern/'])];
        if ($slug==='uk-phone-number-planning') $sections[]=af_story_section('Reference','Ofcom guidance','Check the current guidance on phone numbers and call costs.',null,['Read Ofcom guidance'=>'https://www.ofcom.org.uk/phones-and-broadband/phone-numbers/phone-numbers-and-call-costs']);
        af_page($region.'/guides/'.$slug,$title,$sections,$a,18);
    }
}
require __DIR__.'/seed-refinement.php';
require __DIR__.'/seed-voice.php';
require __DIR__.'/seed-final.php';
flush_rewrite_rules();
WP_CLI::success('Regional pages and Elementor templates created.');

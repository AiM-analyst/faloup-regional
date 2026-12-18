<?php
// Run with wp eval-file /seed.php after installing Elementor.
if (!class_exists('\\Elementor\\Plugin')) { WP_CLI::error('Activate Elementor first.'); }
function af_id() { return substr(md5(uniqid('', true)), 0, 8); }
function af_widget($type, $settings) {
    return ['id'=>af_id(), 'elType'=>'widget', 'widgetType'=>$type, 'settings'=>$settings, 'elements'=>[]];
}
function af_container($children, $class='') {
    return ['id'=>af_id(), 'elType'=>'container', 'isInner'=>false, 'settings'=>['content_width'=>'boxed', 'css_classes'=>$class], 'elements'=>$children];
}
function af_save($id, $elements) {
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', 'wp-page');
    update_post_meta($id, '_elementor_version', ELEMENTOR_VERSION);
    update_post_meta($id, '_elementor_data', wp_slash(wp_json_encode($elements)));
    update_post_meta($id, '_wp_page_template', 'default');
}
function af_page($path, $title, $elements, $description='') {
    $existing = get_page_by_path(trim($path,'/'));
    if ($existing) {
        $raw = get_post_meta($existing->ID, '_elementor_data', true);
        if (!$raw || $raw === '[]') {
            wp_update_post(['ID'=>$existing->ID,'post_title'=>$title]);
            af_save($existing->ID, $elements);
            update_post_meta($existing->ID, '_answerfern_description', $description);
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
    return $id;
}
foreach (['uk','eu'] as $region) {
    $base = home_url('/'.$region.'/');
    $links = ['Home'=>$base,'Features'=>$base.'features/','Industries'=>$base.'industry/','Pricing'=>$base.'pricing/','Sign in'=>wp_login_url($base),'Book a demo'=>$base.'book-demo/'];
    $nav = [af_widget('heading',['title'=>'Answer Fern','header_size'=>'h2','link'=>['url'=>$base]])];
    foreach ($links as $label=>$url) $nav[] = af_widget('button',['text'=>$label,'link'=>['url'=>$url],'size'=>'sm']);
    foreach (['header'=>$nav,'footer'=>[af_widget('heading',['title'=>'Answer Fern','header_size'=>'h2']),af_widget('text-editor',['editor'=>'© 2026 Answer Fern, a product of ICT London.']),af_widget('button',['text'=>'info@ictlondon.co.uk','link'=>['url'=>'mailto:info@ictlondon.co.uk']])]] as $kind=>$widgets) {
        $existing = get_page_by_path('fern-'.$kind.'-'.$region, OBJECT, 'elementor_library');
        if ($existing) {
            if ($kind === 'header') {
                $data = json_decode(get_post_meta($existing->ID, '_elementor_data', true), true);
                array_walk_recursive($data, function (&$value) use ($base) {
                    if ($value === 'https://app.faloup.com/#/sign-in') $value = wp_login_url($base);
                });
                af_save($existing->ID, $data);
            }
            continue;
        }
        if ($kind==='footer') foreach (['Privacy'=>'privacy','Terms'=>'terms','Cookies'=>'cookies'] as $label=>$slug) $widgets[] = af_widget('button',['text'=>$label,'link'=>['url'=>$base.$slug.'/']]);
        $id=wp_insert_post(['post_type'=>'elementor_library','post_status'=>'publish','post_title'=>'Answer Fern '.ucfirst($kind).' '.$region,'post_name'=>'fern-'.$kind.'-'.$region]);
        af_save($id,[af_container($widgets,'fern-'.$kind)]);
        update_post_meta($id,'_elementor_template_type','section');
    }
    af_page($region.'/conversation','Conversation',[af_container([af_widget('heading',['title'=>'One natural chat. Zero missed details.','header_size'=>'h1']),af_widget('text-editor',['editor'=>'Fern confirms caller details and sends a clear summary to your team.'])],'fern-section')]);
    af_page($region.'/handover','Handover',[af_container([af_widget('heading',['title'=>'Clean handover. Clear reporting.','header_size'=>'h1']),af_widget('text-editor',['editor'=>'Pass caller context and next steps to your team.'])],'fern-section')]);
}
$content_file = is_file(__DIR__.'/content.json') ? __DIR__.'/content.json' : '/content.json';
$pages=json_decode(file_get_contents($content_file),true);
usort($pages, function($a,$b) { return substr_count($a['path'],'/') <=> substr_count($b['path'],'/'); });
foreach ($pages as $page) {
    $containers=[];
    foreach (($page['sections'] ?? [['class'=>'fern-section','blocks'=>$page['blocks']]]) as $section) {
      $widgets=[];
      foreach ($section['blocks'] as $b) {
        if ($b['type']==='image') {
            $src=get_stylesheet_directory_uri().'/assets/'.basename($b['src']);
            $widgets[]=af_widget('image',['image'=>['url'=>$src,'id'=>0],'image_size'=>'full']);
        } elseif ($b['type']==='button') $widgets[]=af_widget('button',['text'=>$b['text'],'link'=>['url'=>str_starts_with($b['url'],'/') ? home_url($b['url']) : $b['url']]]);
        elseif (str_starts_with($b['type'],'h')) $widgets[]=af_widget('heading',['title'=>$b['text'],'header_size'=>$b['type']]);
        else $widgets[]=af_widget('text-editor',['editor'=>esc_html($b['text'])]);
      }
      $containers[]=af_container($widgets,$section['class']);
    }
    af_page($page['path'],$page['title'],$containers,$page['description']);
}
flush_rewrite_rules();
WP_CLI::success('Regional pages and Elementor templates created.');

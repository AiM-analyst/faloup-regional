<?php
defined('ABSPATH') || exit;
function afv_backend() {
 return rtrim(getenv('ANSWERFERN_VOICE_API_URL') ?: 'https://answerfern-voice-api.abdullah-iyandamusa-c8a.workers.dev','/');
}
function afv_config($name) {
 $file=AFV_DIR.'config/'.$name.'.json';
 return is_file($file)?json_decode(file_get_contents($file),true):[];
}
add_action('rest_api_init',function(){
 foreach(['options','scenarios','session','review'] as $route){
  register_rest_route('answerfern/v1','/voice/'.$route,[
   'methods'=>in_array($route,['options','scenarios'],true)?'GET':'POST',
   'permission_callback'=>function($request){
    if($request->get_method()==='GET')return true;
    $origin=$request->get_header('origin');
    $site=wp_parse_url(home_url());$given=wp_parse_url($origin ?: '');
    return $given && isset($given['scheme'],$given['host']) && $given['scheme']===$site['scheme'] && $given['host']===$site['host'] && ($given['port']??null)===($site['port']??null);
   },
   'callback'=>function($request)use($route){
    if($route==='scenarios')return rest_ensure_response(afv_config('regions'));
    $secret=getenv('ANSWERFERN_VOICE_PROXY_SECRET');
    if(!$secret)return new WP_Error('voice_unavailable','Voice backend is not configured.',['status'=>503]);
    $body=$request->get_body();if(strlen($body)>5000)return new WP_Error('too_large','Request too large.',['status'=>413]);
    $result=wp_remote_request(afv_backend().'/'.$route,[
      'method'=>$route==='options'?'GET':'POST','timeout'=>20,'redirection'=>0,
      'headers'=>['Content-Type'=>'application/json','X-AnswerFern-Proxy'=>$secret,'X-AnswerFern-Visitor'=>sanitize_text_field($_SERVER['REMOTE_ADDR']??'')],
      'body'=>$route==='options'?null:$body
    ]);
    if(is_wp_error($result))return new WP_Error('voice_unavailable','Voice service unavailable.',['status'=>503]);
    $data=json_decode(wp_remote_retrieve_body($result),true);
    return new WP_REST_Response(is_array($data)?$data:['error'=>'Voice service unavailable.'],wp_remote_retrieve_response_code($result),['Cache-Control'=>'no-store']);
   }
  ]);
 }
});

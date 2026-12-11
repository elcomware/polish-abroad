<?php
/** Seed only the marked disposable proposal site; content stays in native WordPress. */
require_once '/wordpress/wp-load.php';
if (!defined('PA_DEMO_SANDBOX')||PA_DEMO_SANDBOX!==true) { throw new RuntimeException('Disposable demo marker required.'); }
$admin=get_user_by('login','pa_admin');
if (!$admin||!in_array('administrator',$admin->roles,true)) { throw new RuntimeException('Named demo administrator missing.'); }
wp_set_current_user($admin->ID);
$data=json_decode((string)file_get_contents(get_stylesheet_directory().'/assets/site-content.json'),true);
if (!is_array($data)||count($data['pages']??[])!==24) { throw new RuntimeException('Reviewed bilingual content catalogue is missing.'); }
$ids=[];$source_paths=[];
foreach ($data['pages'] as $row) {
    $language=$row['lang'];$key=$row['key'];$type=$row['type'];
    if (!in_array($language,['en','pl'],true)||!in_array($type,['page','post','pa_event'],true)) { throw new RuntimeException('Invalid demo record type or language.'); }
    $slug=$key==='home'?($language==='en'?'home':'strona-glowna'):$row['slug'];
    $content=$row['content'];
    // Treat the original geometric inline SVG as an explicit native Custom HTML
    // block. Its neighbours remain ordinary editable heading/paragraph blocks.
    $content=preg_replace('/(<span class="card-icon"[^>]*>.*?<\/span>)/s','<!-- wp:html -->$1<!-- /wp:html -->',$content)??$content;
    if ($type!=='page') {
        $content=preg_replace('/<!-- wp:heading\b[^>]*--><h1\b[^>]*>.*?<\/h1><!-- \/wp:heading -->/s','<!-- wp:post-title {"level":1} /-->',$content,1)??$content;
    }
    if ($type==='pa_event') {
        $content=preg_replace('/<!-- wp:paragraph\b[^>]*--><p><strong>(?:Date|Data):<\/strong>.*?<\/p><!-- \/wp:paragraph -->/s','<!-- wp:polish-abroad/event-details /-->',$content,1)??$content;
        $content=preg_replace('/<!-- wp:paragraph\b[^>]*--><p><strong>(?:Venue|Miejsce):<\/strong>.*?<\/p><!-- \/wp:paragraph -->/s','',$content,1)??$content;
    }
    preg_match('/<p class="lead">(.*?)<\/p>/s',$content,$lead);
    $excerpt=wp_strip_all_tags($lead[1]??'');
    $post_id=wp_insert_post(wp_slash([
        'post_type'=>$type,'post_status'=>'publish','post_title'=>$row['title'],
        'post_name'=>$slug,'post_content'=>$content,'post_excerpt'=>$excerpt,
        'post_author'=>$admin->ID,'comment_status'=>'closed','ping_status'=>'closed',
        'meta_input'=>['_pa_demo_key'=>$key,'_pa_demo_language'=>$language,'_pa_demo_source_path'=>$row['path']],
    ]),true);
    if (is_wp_error($post_id)) { throw new RuntimeException($post_id->get_error_message()); }
    $ids[$language][$key]=(int)$post_id;$source_paths[$row['path']]=(int)$post_id;
    $assignment=ecs_localization_assign($post_id,$language,$language==='pl'?($ids['en'][$key]??null):null);
    if (is_wp_error($assignment)) { throw new RuntimeException($assignment->get_error_message()); }
    if ($type==='pa_event') {
        update_post_meta($post_id,'_pa_event_start_utc',0);
        update_post_meta($post_id,'_pa_event_end_utc',0);
        update_post_meta($post_id,'_pa_event_venue',$language==='pl'?'Do potwierdzenia':'To be confirmed');
    }
}
update_option('show_on_front','page');
update_option('page_on_front',$ids['en']['home']);
update_option('page_for_posts',0);
update_option('wp_page_for_privacy_policy',$ids['en']['privacy']);
update_option('pa_demo_route_map',$source_paths,false);
update_option('pa_demo_ids',$ids,false);
foreach ($ids as $language=>$records) {
    foreach ($records as $id) {
        $post=get_post($id);
        $changed=pa_demo_rewrite_markup($post->post_content);
        $result=wp_update_post(wp_slash(['ID'=>$id,'post_content'=>$changed]),true);
        if (is_wp_error($result)) { throw new RuntimeException($result->get_error_message()); }
    }
}
// Remove only WordPress's untouched stock records from this fresh demo.
foreach (get_posts([
    'post_type'=>['post','page'],'post_status'=>'any','numberposts'=>-1,
    'meta_query'=>[['key'=>'_pa_demo_key','compare'=>'NOT EXISTS']],
]) as $post) {
    if (in_array($post->ID,$source_paths,true)) { continue; }
    if (in_array($post->post_title,['Hello world!','Sample Page','Privacy Policy'],true)) { wp_delete_post($post->ID,true); }
}
update_option('default_comment_status','closed');
require_once get_stylesheet_directory().'/inc/seed-shell.php';
pa_demo_seed_shared_parts($ids);
flush_rewrite_rules(false);
wp_set_current_user(0);


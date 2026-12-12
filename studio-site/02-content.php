<?php
/**
 * Polish Abroad on Elcomware Studio: replace Harbour's sample content with Polish Abroad's
 * bilingual content, using Harbour's own block vocabulary. Run once on a fresh Harbour setup,
 * while Studio is still installed (it supplies the ecs_youth_* markup helpers).
 * Everything written here is ordinary editable WordPress content: no theme or plugin code.
 */
defined('ABSPATH') || exit;
wp_set_current_user((int)(get_users(['role'=>'administrator','number'=>1,'fields'=>'ID'])[0]??1));
require_once ABSPATH.'wp-admin/includes/file.php';
require_once ABSPATH.'wp-admin/includes/media.php';
require_once ABSPATH.'wp-admin/includes/image.php';
require_once __DIR__.'/content.php';

$langs=['en','pl'];
$C=pa_content();

/* ---------- 1. Site identity ---------- */
update_option('blogname','Polish Abroad');
update_option('blogdescription','Polish community, Saturday School and support in Derry/Londonderry');

/* ---------- 2. Media (real Polish Abroad images only) ---------- */
function pa_media(string $file,string $title,string $alt,string $credit): int {
    $found=get_posts(['post_type'=>'attachment','post_status'=>'inherit','numberposts'=>1,'meta_key'=>'_pa_asset','meta_value'=>$file]);
    if ($found) { return (int)$found[0]->ID; }
    $tmp=wp_tempnam($file); copy(__DIR__.'/media/'.$file,$tmp);
    $id=media_handle_sideload(['name'=>basename($file),'tmp_name'=>$tmp],0,$title);
    if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
    update_post_meta($id,'_wp_attachment_image_alt',$alt);
    update_post_meta($id,'_pa_asset',$file);
    wp_update_post(['ID'=>$id,'post_excerpt'=>$credit]);
    return (int)$id;
}
$catalogue_media=pa_media_catalogue();
foreach (pa_gallery_albums() as $slug=>$al) {
    for ($i=1;$i<=$al['count'];$i++) {
        $catalogue_media['gallery/'.$slug.'-'.$i]=['file'=>'gallery/'.$slug.'-'.$i.'.jpg','title'=>$al['title'][0].' '.$i,
            'alt'=>$al['alt'][0].' ('.$i.' of '.$al['count'].').','credit'=>$al['credit'].' Confirm photo consent before launch.','folder'=>'Gallery'];
    }
}
$M=[];
foreach ($catalogue_media as $key=>$m) {
    $M[$key]=pa_media($m['file'],$m['title'],$m['alt'],$m['credit']);
    // Site Features Media folders (optional module): file each image in a named library folder.
    if (!empty($m['folder']) && function_exists('ecs_media_assign_folder') && taxonomy_exists('elco_media_folder')) {
        $term=term_exists($m['folder'],'elco_media_folder') ?: wp_insert_term($m['folder'],'elco_media_folder');
        if (!is_wp_error($term)) { ecs_media_assign_folder($M[$key],(int)$term['term_id']); }
    }
}
set_theme_mod('custom_logo',$M['logo']);
update_option('site_logo',$M['logo']);
update_option('site_icon',$M['site-icon']); // favicon + app icons (branding/favicon)

/* ---------- 3. Retire Harbour sample records (moved to Trash, recoverable) ---------- */
$retire=['get-help','resources','guide-support','sample-page'];
foreach ($retire as $slug) { $p=get_page_by_path($slug); if ($p) { wp_trash_post($p->ID); } }
foreach (['a-kitchen-a-team','a-first-step','finding-the-right-support','hello-world'] as $slug) {
    $p=get_page_by_path($slug,OBJECT,'post'); if ($p) { wp_trash_post($p->ID); }
}

/* ---------- 3b. Remove Harbour's sample photos, film and PDF: they are illustrative and not cleared for a client site ---------- */
foreach (get_posts(['post_type'=>'attachment','post_status'=>'any','numberposts'=>-1,'meta_query'=>[['key'=>'_ecs_asset_id','value'=>'youth.','compare'=>'LIKE']]]) as $sample) {
    wp_delete_attachment($sample->ID,true);
}
foreach (get_posts(['post_type'=>'elco_publication','post_status'=>'any','numberposts'=>-1,'meta_key'=>'_ecs_catalogue_id','meta_value'=>'youth.sample-publication']) as $sample) { wp_trash_post($sample->ID); }

/* ---------- 4. Pages: reuse Harbour records for English, create linked Polish records ---------- */
// Harbour records are found by Studio's stored catalogue identity, never by a path that this script renames.
$harbour=['home'=>'home','about'=>'about','work'=>'programmes','school'=>'learning-labs','support'=>'mentoring',
    'community'=>'young-voices','project'=>'reading-circles','news'=>'stories','involved'=>'get-involved',
    'give'=>'donate','contact'=>'contact','policies'=>'safeguarding'];
$catalogue=static function(string $key): int {
    $found=get_posts(['post_type'=>'page','post_status'=>'any','numberposts'=>1,'meta_key'=>'_ecs_catalogue_id','meta_value'=>'youth.'.$key]);
    return $found?(int)$found[0]->ID:0;
};
$ids=['en'=>[],'pl'=>[]];
foreach ($C['pages'] as $key=>$page) {
    foreach ($langs as $lang) {
        $existing=get_posts(['post_type'=>'page','post_status'=>'any','numberposts'=>1,'meta_key'=>'_pa_key','meta_value'=>$lang.'.'.$key]);
        $id=$existing?(int)$existing[0]->ID:0;
        if (!$id && $lang==='en' && isset($harbour[$key])) { $id=$catalogue($harbour[$key]); }
        if (!$id && $lang==='en' && $key==='privacy') { $id=(int)get_option('wp_page_for_privacy_policy'); }
        $parent=!empty($page['parent'])?($ids[$lang][$page['parent']]??0):0;
        $args=['post_type'=>'page','post_status'=>'publish','post_title'=>$page['title'][$lang],'post_name'=>$page['slug'][$lang],
            'post_parent'=>$parent,'menu_order'=>$page['order']??0,'post_excerpt'=>$page['excerpt'][$lang]??'','comment_status'=>'closed'];
        if ($id) { $args['ID']=$id; $id=wp_update_post(wp_slash($args),true); }
        else { $args['post_content']=''; $id=wp_insert_post(wp_slash($args),true); }
        if (is_wp_error($id)) { throw new RuntimeException($key.': '.$id->get_error_message()); }
        update_post_meta($id,'_pa_key',$lang.'.'.$key);
        update_post_meta($id,'_wp_page_template',$page['template']??'preset-page');
        // Search description for this language edition (Site Features Localization SEO field).
        update_post_meta($id,'_ecs_locale_seo_summary',wp_slash($key==='home'?$page['excerpt'][$lang]:trim(($page['excerpt'][$lang]??'').' Polish Abroad, Derry/Londonderry.')));
        if ($key==='home') { update_post_meta($id,'_ecs_locale_seo_title',wp_slash($lang==='pl'?'Polish Abroad – polska społeczność, szkoła sobotnia i wsparcie w Derry/Londonderry':'Polish Abroad – Polish community, Saturday School and support in Derry/Londonderry')); }
        // Site Features matches its native enquiry form to this stored identity (a language suffix is allowed).
        if (!empty($page['form_id'])) { update_post_meta($id,'_ecs_catalogue_id',$page['form_id'].($lang==='pl'?'-pl':'')); }
        if (!empty($page['image'])) { set_post_thumbnail($id,$M[$page['image']]); }
        $ids[$lang][$key]=(int)$id;
        $r=ecs_localization_assign($id,$lang,$lang==='pl'?$ids['en'][$key]:null);
        if (is_wp_error($r)) { throw new RuntimeException($key.' '.$lang.': '.$r->get_error_message()); }
    }
}
update_option('show_on_front','page');
update_option('page_on_front',$ids['en']['home']);
update_option('wp_page_for_privacy_policy',$ids['en']['privacy']);
// Local enquiry intake for the contact and volunteer forms (private WordPress inbox, spam trap, 30-day retention).
update_option('ecs_site_contact_requests_v1',['harbour-contact'=>1],false);

/* ---------- 5a. Website launch settings (Site Features rc.25+): organisation details and sharing image ----------
   Author privacy and sharing cards stay on (defaults). Analytics stays off until Polish Abroad chooses a provider. */
if (defined('ECS_SITE_LAUNCH_OPTION') && function_exists('ecs_site_launch_settings')) {
    update_option(ECS_SITE_LAUNCH_OPTION,array_replace(ecs_site_launch_settings(),[
        'protect_authors'=>1,'sharing'=>1,'share_image'=>(int)($M['hero-1']??0),
        'name'=>'Polish Abroad','charity_number'=>'NIC102361','logo'=>(int)($M['logo']??0),
        'street'=>'Holywell DiverseCity Community Partnership, 10–14 Bishop Street','city'=>'Derry/Londonderry',
        'region'=>'Northern Ireland','postal'=>'BT48 6PW','country'=>'GB','facebook'=>'https://www.facebook.com/polishabroadNI/',
    ]));
}

/* ---------- 5b. Publications: policy documents and reports, one topic per language. Placeholders until the real PDFs are uploaded ---------- */
function pa_topic(string $slug,string $name,string $lang,?int $anchor=null): int {
    $t=get_term_by('slug',$slug,'elco_pub_topic');
    $id=$t?(int)$t->term_id:0;
    if (!$id) { $r=wp_insert_term($name,'elco_pub_topic',['slug'=>$slug]); if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); } $id=(int)$r['term_id']; }
    else { wp_update_term($id,'elco_pub_topic',['name'=>$name]); }
    if (function_exists('ecs_localization_term_assign')) {
        $identity=ecs_localization_term_identity($id,'elco_pub_topic');
        if (!$identity) { $r=ecs_localization_term_assign($id,'elco_pub_topic',$lang,$anchor); if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); } }
    }
    return $id;
}
$topics=[];
$topics['en']['policies']=pa_topic('policies','Policies','en');
$topics['pl']['policies']=pa_topic('zasady-dokumenty','Zasady','pl',$topics['en']['policies']);
$topics['en']['reports']=pa_topic('reports','Reports and guides','en');
$topics['pl']['reports']=pa_topic('raporty','Raporty i przewodniki','pl',$topics['en']['reports']);
$pubs=['en'=>[],'pl'=>[]]; $n=0;
foreach (['policies'=>pa_policy_docs(),'reports'=>pa_report_docs()] as $topic=>$docs) {
  foreach ($docs as $key=>$doc) {
    $when=gmdate('Y-m-d H:i:s',strtotime('2026-12-01 10:00:00')-60*$n++);
    foreach ($langs as $lang) {
        $i=$lang==='pl'?1:0; $mk=$lang.'.'.($topic==='policies'?'policy':'report').'.'.$key;
        $existing=get_posts(['post_type'=>'elco_publication','post_status'=>'any','numberposts'=>1,'meta_key'=>'_pa_key','meta_value'=>$mk]);
        $args=['post_type'=>'elco_publication','post_status'=>'publish','post_title'=>$doc[0][$i],'post_date'=>$when,'post_excerpt'=>$doc[1][$i],
            'post_content'=>'<!-- wp:paragraph --><p>'.esc_html($doc[1][$i]).'</p><!-- /wp:paragraph --><!-- wp:paragraph {"className":"ec-demo-note"} --><p class="ec-demo-note">'.esc_html($lang==='pl'?'Dokument zostanie dodany przez Polish Abroad.':'Document to be added by Polish Abroad.').'</p><!-- /wp:paragraph -->'];
        if ($existing) { $args['ID']=$existing[0]->ID; }
        $id=$existing?wp_update_post(wp_slash($args),true):wp_insert_post(wp_slash($args),true);
        if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
        update_post_meta($id,'_pa_key',$mk);
        wp_set_object_terms($id,[$topics[$lang][$topic]],'elco_pub_topic');
        $pubs[$lang][$topic.$key]=(int)$id;
        $r=ecs_localization_assign($id,$lang,$lang==='pl'?$pubs['en'][$topic.$key]:null);
        if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); }
    }
  }
}

/* ---------- 5. News and events: one category per language so lists never mix languages ---------- */
function pa_term(string $slug,string $name): int {
    $t=get_term_by('slug',$slug,'category');
    if ($t) { wp_update_term($t->term_id,'category',['name'=>$name]); return (int)$t->term_id; }
    $t=wp_insert_term($name,'category',['slug'=>$slug]); if (is_wp_error($t)) { throw new RuntimeException($t->get_error_message()); }
    return (int)$t['term_id'];
}
$stories=get_term_by('slug','harbour-stories','category');
if ($stories) { wp_update_term($stories->term_id,'category',['name'=>'News','slug'=>'news']); }
$terms=['en'=>['news'=>pa_term('news','News'),'events'=>pa_term('events','Upcoming events'),'past'=>pa_term('past-events','Past events')],
        'pl'=>['news'=>pa_term('aktualnosci','Aktualności'),'events'=>pa_term('wydarzenia','Nadchodzące wydarzenia'),'past'=>pa_term('minione-wydarzenia','Minione wydarzenia')]];
$posts=['en'=>[],'pl'=>[]];
foreach ($C['posts'] as $key=>$post) {
    foreach ($langs as $lang) {
        $existing=get_posts(['post_type'=>'post','post_status'=>'any','numberposts'=>1,'meta_key'=>'_pa_key','meta_value'=>$lang.'.'.$key]);
        $args=['post_type'=>'post','post_status'=>'publish','post_title'=>$post['title'][$lang],'post_name'=>$post['slug'][$lang],
            'post_excerpt'=>$post['excerpt'][$lang],'post_date'=>$post['date'],'comment_status'=>'closed',
            'post_content'=>pa_render_post($post,$lang)];
        if ($existing) { $args['ID']=$existing[0]->ID; }
        $id=$existing?wp_update_post(wp_slash($args),true):wp_insert_post(wp_slash($args),true);
        if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
        update_post_meta($id,'_pa_key',$lang.'.'.$key);
        wp_set_post_categories($id,[$terms[$lang][$post['kind']]]);
        update_post_meta($id,'_ecs_locale_seo_summary',wp_slash($post['excerpt'][$lang]));
        if (!empty($post['image'])) { set_post_thumbnail($id,$M[$post['image']]); }
        $posts[$lang][$key]=(int)$id;
        $r=ecs_localization_assign($id,$lang,$lang==='pl'?$posts['en'][$key]:null);
        if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); }
    }
}
$cat=get_term_by('slug','uncategorized','category'); if ($cat) { wp_update_term($cat->term_id,'category',['name'=>'General']); }

/* ---------- 6. Render page bodies now that every URL exists ---------- */
$urls=[];
foreach ($langs as $lang) {
    foreach ($ids[$lang] as $key=>$id) { $urls[$lang][$key]=get_permalink($id); }
    foreach ($posts[$lang] as $key=>$id) { $urls[$lang]['post-'.$key]=get_permalink($id); }
}
$features=['icons'=>true,'presentation'=>'grid'];
foreach ($langs as $lang) {
    $ctx=['lang'=>$lang,'urls'=>$urls[$lang],'media'=>$M,'ids'=>$ids[$lang],'terms'=>$terms[$lang],'features'=>$features];
    foreach ($C['pages'] as $key=>$page) {
        $body=pa_render_page($key,$page,$ctx);
        $r=wp_update_post(wp_slash(['ID'=>$ids[$lang][$key],'post_content'=>$body]),true);
        if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); }
    }
}

/* ---------- 7. Header and footer, one native template part per language ---------- */
function pa_part(string $slug,string $title,string $area,string $content): void {
    $theme=get_stylesheet();
    $found=get_posts(['post_type'=>'wp_template_part','post_status'=>'any','name'=>$slug,'numberposts'=>1,
        'tax_query'=>[['taxonomy'=>'wp_theme','field'=>'name','terms'=>$theme]]]);
    $args=['post_type'=>'wp_template_part','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>$content];
    if ($found) { $args['ID']=$found[0]->ID; $id=wp_update_post(wp_slash($args),true); }
    else { $id=wp_insert_post(wp_slash($args),true); }
    if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
    wp_set_object_terms($id,$theme,'wp_theme');
    wp_set_object_terms($id,$area,'wp_template_part_area');
}
foreach ($langs as $lang) {
    $ctx=['lang'=>$lang,'urls'=>$urls[$lang],'media'=>$M,'ids'=>$ids[$lang],'posts'=>$posts[$lang]];
    $suffix=$lang==='en'?'':'-'.$lang;
    pa_part('header'.$suffix,'Polish Abroad header ('.strtoupper($lang).')','header',pa_header($ctx));
    pa_part('footer'.$suffix,'Polish Abroad footer ('.strtoupper($lang).')','footer',pa_footer($ctx));
}


/* ---------- 7a. Component library: editor patterns (Polish Abroad category) and a private Components page ---------- */
$ctx=['lang'=>'en','urls'=>$urls['en'],'media'=>$M,'ids'=>$ids['en'],'terms'=>$terms['en'],'features'=>$features];
$library=pa_library($ctx)+pa_home_patterns($ctx);
$pcat=term_exists('polish-abroad','wp_pattern_category') ?: wp_insert_term('Polish Abroad','wp_pattern_category',['slug'=>'polish-abroad']);
$showcase='';
foreach ($library as $slug=>[$title,$markup]) {
    $found=get_posts(['post_type'=>'wp_block','post_status'=>'any','name'=>'pa-'.$slug,'numberposts'=>1]);
    $args=['post_type'=>'wp_block','post_status'=>'publish','post_name'=>'pa-'.$slug,'post_title'=>'Polish Abroad · '.$title,'post_content'=>$markup];
    if ($found) { $args['ID']=$found[0]->ID; }
    $pid=$found?wp_update_post(wp_slash($args),true):wp_insert_post(wp_slash($args),true);
    if (is_wp_error($pid)) { throw new RuntimeException($pid->get_error_message()); }
    update_post_meta($pid,'wp_pattern_sync_status','unsynced');
    if (!is_wp_error($pcat)) { wp_set_object_terms($pid,(int)$pcat['term_id'],'wp_pattern_category'); }
    $showcase.=ecs_youth_text($title,'pa-showcase-label').$markup;
}
$cp=get_posts(['post_type'=>'page','post_status'=>'any','name'=>'components','numberposts'=>1]);
$cargs=['post_type'=>'page','post_status'=>'private','post_name'=>'components','post_title'=>'Components (design reference)','post_content'=>pa_wrap('components',$showcase)];
if ($cp) { $cargs['ID']=$cp[0]->ID; }
$r=$cp?wp_update_post(wp_slash($cargs),true):wp_insert_post(wp_slash($cargs),true);
if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); }
update_post_meta((int)$r,'_wp_page_template','preset-page');

/* ---------- 7b. Client-owned template override: drop Harbour's sample kicker and demo note ---------- */
$source=file_get_contents(get_theme_file_path('templates/programme-detail.html'));
$source=preg_replace('~<!-- wp:paragraph \{"className":"ec-kicker"\} --><p class="ec-kicker">Programme / Harbour</p><!-- /wp:paragraph -->\s*~','',$source);
$source=preg_replace('~<!-- wp:group \{"className":"ec-wrap","layout":\{"type":"default"\}\} -->\s*<div class="wp-block-group ec-wrap"><!-- wp:paragraph \{"className":"ec-dynamic-note"\}.*?</div><!-- /wp:group -->\s*~s','',$source);
// Full-width page hero: the featured image fills the band behind the title (same look as the other inner pages).
$source=str_replace('<!-- wp:post-featured-image {"aspectRatio":"1.37"} /-->','',$source);
$source=str_replace(['<!-- wp:group {"tagName":"section","className":"ec-dynamic-hero","layout":{"type":"default"}} -->'."\n".'<section class="wp-block-group ec-dynamic-hero">'],
    ['<!-- wp:group {"tagName":"section","className":"ec-dynamic-hero pa-head","layout":{"type":"default"}} -->'."\n".'<section class="wp-block-group ec-dynamic-hero pa-head"><!-- wp:post-featured-image {"className":"pa-head-media"} /-->'],$source);
$theme=get_stylesheet();
$found=get_posts(['post_type'=>'wp_template','post_status'=>'any','name'=>'programme-detail','numberposts'=>1,'tax_query'=>[['taxonomy'=>'wp_theme','field'=>'name','terms'=>$theme]]]);
$args=['post_type'=>'wp_template','post_status'=>'publish','post_name'=>'programme-detail','post_title'=>'Programme detail','post_content'=>$source];
if ($found) { $args['ID']=$found[0]->ID; }
$tid=$found?wp_update_post(wp_slash($args),true):wp_insert_post(wp_slash($args),true);
if (is_wp_error($tid)) { throw new RuntimeException($tid->get_error_message()); }
wp_set_object_terms($tid,$theme,'wp_theme');


/* ---------- 7c. Site styling additions as editable Additional CSS (no theme code) ---------- */
$user_styles=WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles(wp_get_theme(),true);
$data=json_decode($user_styles['post_content']??'{}',true)?:[];
$data['version']=$data['version']??3; $data['isGlobalStylesUserThemeJSON']=true;
$data['styles']['css']=file_get_contents(__DIR__.'/site.css');
// Polish Abroad's own colours, taken from its logo (red #e01a2b, blue #0055a5, green #1baa48), mapped onto Harbour's colour slugs.
$palette=['ec-paper'=>'#f7f6f2','ec-sheet'=>'#ffffff','ec-warm'=>'#fbe3e5','ec-ink'=>'#0b2a4f','ec-deep'=>'#071f3b','ec-action'=>'#0b2a4f',
    'ec-wash'=>'#e9f0f8','ec-highlight'=>'#ff8f99','ec-muted'=>'#4a5568','ec-line'=>'#dde1e8','ec-white'=>'#ffffff'];
$data['settings']['color']['palette']['theme']=array_map(static fn($slug,$color)=>['slug'=>$slug,'color'=>$color,'name'=>$slug],array_keys($palette),$palette);
$r=wp_update_post(wp_slash(['ID'=>$user_styles['ID'],'post_content'=>wp_json_encode($data)]),true);
if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); }

/* ---------- 8. Translated site name/description for Polish ---------- */
if (function_exists('ecs_localization_set_site_text')) {
    ecs_localization_set_site_text('pl',['blogname'=>'Polish Abroad','blogdescription'=>'Polska społeczność, szkoła sobotnia i wsparcie w Derry/Londonderry']);
}
flush_rewrite_rules();
echo 'Pages: ',count($ids['en'])+count($ids['pl']),'; posts: ',count($posts['en'])+count($posts['pl']),'; media: ',count($M),PHP_EOL;

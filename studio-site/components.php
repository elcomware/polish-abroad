<?php
/**
 * Polish Abroad page foundation: the shared building blocks every page is made from.
 * Each helper returns ordinary core blocks with pa-* classes, so editors can change the text in the
 * block editor and site.css draws the look. The same blocks are saved as editor patterns
 * ("Polish Abroad" category) and shown together on the private Components page. See COMPONENTS.md.
 */
defined('ABSPATH') || exit;

/** Columns: 2, 3 or 4 equal columns that drop to one column on phones. */
function pa_grid(string $body,int $cols=3,string $class=''): string {
    return ecs_youth_group($body,trim('pa-grid pa-grid--'.max(2,min(4,$cols)).' '.$class));
}

/**
 * Card. Keys: title (required), text, kicker, icon (a pa-ico key: school, support, community, project,
 * events, volunteer, heart, language, shield), link ['url'=>…,'label'=>…], image (block markup), class.
 */
function pa_card(array $o): string {
    $classes='pa-card'.(!empty($o['icon'])?' pa-card--icon pa-ico pa-ico--'.$o['icon']:'').(!empty($o['image'])?' pa-card--media':'').(!empty($o['class'])?' '.$o['class']:'');
    $body=(!empty($o['image'])?$o['image']:'')
        .(!empty($o['kicker'])?ecs_youth_text($o['kicker'],'pa-card-kicker'):'')
        .ecs_youth_heading($o['title'],3)
        .(!empty($o['text'])?ecs_youth_text($o['text']):'')
        .(!empty($o['link'])?pa_more($o['link']['url'],$o['link']['label']):'');
    return ecs_youth_group($body,$classes);
}

/** A quiet text link with an arrow, used at the end of cards and sections. */
function pa_more(string $url,string $label): string {
    return get_comment_delimited_block_content('core/paragraph',['className'=>'pa-more'],
        '<p class="pa-more"><a href="'.esc_url($url).'">'.esc_html($label).'</a></p>');
}

/** Markers: short facts in a row (value + label), divided by hairlines. Rows: [[value,label],…]. */
function pa_markers(array $rows): string {
    $body='';
    foreach ($rows as $r) { $body.=ecs_youth_group(ecs_youth_text($r[0],'pa-marker-value').ecs_youth_text($r[1],'pa-marker-label'),'pa-marker'); }
    return ecs_youth_group($body,'pa-markers');
}

/** Steps: an ordered how-to. Rows: [[title,text],…]. */
function pa_steps(array $rows): string {
    $items='';
    foreach ($rows as $r) {
        $html='<strong>'.esc_html($r[0]).'</strong> '.esc_html($r[1]);
        $items.=get_comment_delimited_block_content('core/list-item',[],'<li>'.$html.'</li>');
    }
    return get_comment_delimited_block_content('core/list',['ordered'=>true,'className'=>'pa-steps'],'<ol class="wp-block-list pa-steps">'.$items.'</ol>');
}

/** Checklist: short points with a tick. */
function pa_checklist(array $items): string {
    $li='';
    foreach ($items as $i) { $li.=get_comment_delimited_block_content('core/list-item',[],'<li>'.esc_html($i).'</li>'); }
    return get_comment_delimited_block_content('core/list',['className'=>'pa-checklist'],'<ul class="wp-block-list pa-checklist">'.$li.'</ul>');
}

/** Notice: one line of status. Tone: info, success or alert. */
function pa_notice(string $text,string $tone='info'): string {
    $class='pa-notice pa-notice--'.(in_array($tone,['info','success','alert'],true)?$tone:'info');
    return ecs_youth_text($text,$class);
}

/** Quote with the speaker's name. */
function pa_quote(string $text,string $cite): string {
    return get_comment_delimited_block_content('core/quote',['className'=>'pa-quote'],
        '<blockquote class="wp-block-quote pa-quote">'.ecs_youth_text($text).'<cite>'.esc_html($cite).'</cite></blockquote>');
}

/** Tags: small labels (age group, language, venue). */
function pa_tags(array $tags): string {
    $html='';
    foreach ($tags as $t) { $html.='<span class="pa-tag">'.esc_html($t).'</span> '; }
    return get_comment_delimited_block_content('core/paragraph',['className'=>'pa-tags'],'<p class="pa-tags">'.trim($html).'</p>');
}

/** Media and text: a photograph beside a short block of copy; flip puts the photograph on the right. */
function pa_media_text(string $image,string $body,bool $flip=false): string {
    return ecs_youth_group(ecs_youth_group($image,'pa-mt-media').ecs_youth_group($body,'pa-mt-copy'),'pa-media-text'.($flip?' pa-media-text--flip':''));
}

/**
 * The component library: every building block with sample content. Saved as editor patterns
 * (Polish Abroad category) and shown together on the private Components page for review.
 * Returns slug => [title, block markup].
 */
function pa_library(array $ctx): array {
    $u=$ctx['urls'];
    $head=static fn(string $kicker,string $title)=>ecs_youth_text($kicker,'ec-kicker').ecs_youth_heading($title);
    $section=static fn(string $body,string $class='')=>ecs_youth_group(ecs_youth_group($body,'ec-wrap'),trim('ec-section '.$class),'section');
    return [
        'section-intro'=>['Section: heading and intro',$section($head('Saturday School','Polish lessons every Saturday.')
            .ecs_youth_text('Short introduction in one or two sentences. Keep sections to one idea each.'))],
        'icon-cards'=>['Cards with icons (3 columns)',$section($head('What we do','Three ways we help.').pa_grid(
            pa_card(['icon'=>'school','title'=>'Saturday School','text'=>'Polish language, culture and friendship for children aged 4 to 16.','link'=>['url'=>$u['school'],'label'=>'About the school']])
            .pa_card(['icon'=>'support','title'=>'Information and support','text'=>'Help with forms, services and settling in, in Polish and English.','link'=>['url'=>$u['support'],'label'=>'Get support']])
            .pa_card(['icon'=>'community','title'=>'Community life','text'=>'Celebrations, trips and events for families across the North West.','link'=>['url'=>$u['community'],'label'=>'See activities']]),3))],
        'photo-cards'=>['Cards with photos (3 columns)',$section($head('Projects','Recent work.').pa_grid(
            pa_card(['image'=>pa_img($ctx,'school'),'kicker'=>'Education','title'=>'Saturday School','text'=>'Lessons, assemblies and certificates.','link'=>['url'=>$u['school'],'label'=>'Read more']])
            .pa_card(['image'=>pa_img($ctx,'community'),'kicker'=>'Community','title'=>'Families together','text'=>'Events across the year.','link'=>['url'=>$u['community'],'label'=>'Read more']])
            .pa_card(['image'=>pa_img($ctx,'hero-1'),'kicker'=>'Project','title'=>'Stronger for Tomorrow','text'=>'Building skills and confidence.','link'=>['url'=>$u['project'],'label'=>'Read more']]),3,'pa-grid--media'),'pa-sand')],
        'two-columns'=>['Two columns of text',$section($head('For parents','Before your first Saturday.').pa_grid(
            ecs_youth_group(ecs_youth_heading('What to bring',3).pa_checklist(['A pencil case and a notebook','A snack and a drink','Indoor shoes for younger pupils']))
            .ecs_youth_group(ecs_youth_heading('Good to know',3).ecs_youth_text('Lessons run from 10:00 to 13:00 during term time. Parents are welcome to stay for the first session.')),2))],
        'markers'=>['Key facts (markers)',$section($head('At a glance','Polish Abroad in numbers.').pa_markers([['2008','Supporting the community since'],['Saturdays','Polish school in term time'],['EN · PL','Help in both languages'],['NIC102361','Registered charity']]))],
        'steps'=>['Steps (how to)',$section($head('Enrolment','How to join the school.').pa_steps([['Send an enquiry','Tell us your child’s age and level of Polish.'],['Visit on a Saturday','Meet the teachers and see the classes.'],['Complete the form','We confirm a place and the start date.']]))],
        'media-text'=>['Photograph and text',$section(pa_media_text(pa_img($ctx,'community'),ecs_youth_text('About us','ec-kicker').ecs_youth_heading('A Polish home in the North West.')
            .ecs_youth_text('Polish Abroad is a volunteer-led charity in Derry/Londonderry, supporting Polish and Central and Eastern European families since 2008.').pa_more($u['about'],'Our story')))],
        'notices'=>['Notices (info, success, alert)',$section(ecs_youth_group(pa_notice('Term dates for 2026–27 will be confirmed in August.')
            .pa_notice('Enrolment for 2026–27 is open.','success').pa_notice('No school on Saturday 13 February (half-term).','alert'),'pa-stack'))],
        'quote'=>['Quote',$section(pa_quote('The Saturday School gave our children a second home and a language they are proud of.','Parent, Saturday School'))],
        'tags'=>['Tags',$section(pa_tags(['Ages 4–16','Polish','English','Holywell DiverseCity']))],
        'news-feed'=>['Latest news (automatic list)',$section($head('Latest','News from Polish Abroad.').pa_posts($ctx,'news',3))],
        'events-feed'=>['Upcoming events (automatic list)',$section($head('Coming up','Events.').pa_posts($ctx,'events',3),'pa-sand')],
        'call-to-action'=>['Call to action band',pa_cta($ctx,['Ready to take part?','Chcesz się zaangażować?'],['Volunteers and partners are always welcome.','Wolontariusze i partnerzy są zawsze mile widziani.'],'volunteer',['Volunteer with us','Zostań wolontariuszem'])],
    ];
}

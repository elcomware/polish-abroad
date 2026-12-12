<?php
/**
 * Polish Abroad home page, built from core WordPress blocks so editors can change every part in the block editor:
 * Columns, Group, Image, Media & Text, Gallery, Query Loop (news and diary), Details, Buttons and Separator.
 * The hero (film and photo carousel) and the route strip are unchanged. The look is in site.css, section "Home page (pah-*)".
 * Each home section is also saved as an editor pattern (Patterns → Polish Abroad), see pa_home_patterns().
 */
defined('ABSPATH') || exit;

/* ---------- Core block helpers. The markup matches each block's own saved output, so the editor accepts it. ---------- */
function pah_block(string $name,array $attrs,string $html): string { return get_comment_delimited_block_content($name,$attrs,$html); }
function pah_p(string $text,string $class='',bool $raw=false): string {
    return pah_block('core/paragraph',$class?['className'=>$class]:[],'<p'.($class?' class="'.esc_attr($class).'"':'').'>'.($raw?$text:esc_html($text)).'</p>');
}
function pah_h(string $text,int $level=2,string $class=''): string {
    $attrs=($level===2?[]:['level'=>$level])+($class?['className'=>$class]:[]);
    return pah_block('core/heading',$attrs,'<h'.$level.' class="wp-block-heading'.($class?' '.esc_attr($class):'').'">'.esc_html($text).'</h'.$level.'>');
}
function pah_group(string $body,string $class='',string $tag='div',string $name=''): string {
    $attrs=['layout'=>['type'=>'default']]+($class?['className'=>$class]:[])+($tag!=='div'?['tagName'=>$tag]:[])+($name?['metadata'=>['name'=>$name]]:[]);
    return pah_block('core/group',$attrs,'<'.$tag.' class="wp-block-group'.($class?' '.esc_attr($class):'').'">'.$body.'</'.$tag.'>');
}
/** Columns block. $cols: [[width ('' = auto), inner markup, class], …]. */
function pah_columns(array $cols,string $class=''): string {
    $inner='';
    foreach ($cols as $c) {
        [$w,$body,$cc]=$c+['','',''];
        $attrs=($w!==''?['width'=>$w]:[])+($cc?['className'=>$cc]:[]);
        $inner.=pah_block('core/column',$attrs,'<div class="wp-block-column'.($cc?' '.esc_attr($cc):'').'"'.($w!==''?' style="flex-basis:'.esc_attr($w).'"':'').'>'.$body.'</div>');
    }
    return pah_block('core/columns',$class?['className'=>$class]:[],'<div class="wp-block-columns'.($class?' '.esc_attr($class):'').'">'.$inner.'</div>');
}
/** Buttons block. $rows: [[url, label, 'fill'|'outline'], …]. */
function pah_buttons(array $rows,string $class=''): string {
    $b='';
    foreach ($rows as [$url,$label,$style]) {
        if (!$url) { continue; }
        $sc=$style==='outline'?'is-style-outline':'';
        $b.=pah_block('core/button',$sc?['className'=>$sc]:[],'<div class="wp-block-button'.($sc?' '.$sc:'').'"><a class="wp-block-button__link wp-element-button" href="'.esc_url($url).'">'.esc_html($label).'</a></div>');
    }
    $cls=trim('pah-buttons '.$class);
    return pah_block('core/buttons',['className'=>$cls],'<div class="wp-block-buttons '.esc_attr($cls).'">'.$b.'</div>');
}
/** A quiet text link with an arrow. */
function pah_link(string $url,string $label,string $class='pah-link'): string {
    return $url?pah_p('<a href="'.esc_url($url).'">'.esc_html($label).'</a>',$class,true):'';
}
/** Image block without a caption; CSS crops it to the frame. */
function pah_img(array $ctx,string $key,string $class=''): string {
    $id=(int)($ctx['media'][$key]??0); $url=$id?wp_get_attachment_url($id):''; if (!$url) { return ''; }
    $alt=(string)get_post_meta($id,'_wp_attachment_image_alt',true); $cls=trim('pah-photo '.$class);
    return pah_block('core/image',['id'=>$id,'sizeSlug'=>'full','linkDestination'=>'none','className'=>$cls],
        '<figure class="wp-block-image size-full '.esc_attr($cls).'"><img src="'.esc_url($url).'" alt="'.esc_attr($alt).'" class="wp-image-'.$id.'"/></figure>');
}
function pah_details(string $q,string $a): string {
    return pah_block('core/details',['className'=>'pah-question'],'<details class="wp-block-details pah-question"><summary>'.esc_html($q).'</summary>'.pah_p($a).'</details>');
}
/** Section shell: a full-width band with the site container inside. */
function pah_section(string $body,string $class,string $name): string {
    return pah_group(pah_group($body,'ec-wrap pah-wrap'),'pah-section '.$class,'section',$name);
}
function pah_head(string $kicker,string $title,string $aside=''): string {
    return pah_group(pah_group(pah_p($kicker,'pah-kicker').pah_h($title,2,'pah-title'),'pah-head-main').$aside,'pah-head');
}

/** Query Loop scoped to categories (so to one language). $style: lead (one large story), list (date and title rows), diary (date tile and title). */
function pah_query(array $ctx,array $cats,int $per,int $offset,string $style,int $qid): string {
    $l=$ctx['lang']; $ids=array_values(array_filter(array_map(static fn($k)=>(int)($ctx['terms'][$k]??0),$cats)));
    $query=['perPage'=>$per,'pages'=>0,'offset'=>$offset,'postType'=>'post','order'=>'desc','orderBy'=>'date','inherit'=>false,'sticky'=>'','taxQuery'=>['category'=>$ids]];
    $date=static fn(string $f,string $c)=>pah_block('core/post-date',['format'=>$f,'className'=>$c],'');
    $title=static fn(int $lv,string $c)=>pah_block('core/post-title',['level'=>$lv,'isLink'=>true,'className'=>$c],'');
    $long=$l==='pl'?'d.m.Y':'j F Y';
    if ($style==='lead') {
        $card=pah_block('core/post-featured-image',['isLink'=>true,'aspectRatio'=>'3/2','className'=>'pah-lead-media'],'')
            .pah_group($date($long,'pah-date').$title(3,'pah-lead-title')
                .pah_block('core/post-excerpt',['moreText'=>'','excerptLength'=>26,'className'=>'pah-lead-excerpt'],''),'pah-lead-body');
    } elseif ($style==='diary') {
        $card=pah_group($date('j','pah-day').$date($l==='pl'?'m.Y':'M Y','pah-month'),'pah-tile')
            .pah_group($title(3,'pah-diary-title').pah_block('core/post-terms',['term'=>'category','className'=>'pah-diary-kind'],''),'pah-diary-body');
    } else {
        $card=$date($long,'pah-date').$title(3,'pah-list-title');
    }
    $template=pah_block('core/post-template',['className'=>'pah-items pah-items--'.$style,'layout'=>['type'=>'default']],$card);
    $empty=pah_block('core/query-no-results',[],pah_p(pa_t(['Nothing published yet.','Nic jeszcze nie opublikowano.'],$l),'pah-empty'));
    $cls='pah-query pah-query--'.$style;
    return pah_block('core/query',['queryId'=>$qid,'query'=>$query,'className'=>$cls],'<div class="wp-block-query '.esc_attr($cls).'">'.$template.$empty.'</div>');
}

/* ---------- Home sections below the hero. Each one is also an editor pattern. Returns slug => [title, markup]. ---------- */
function pah_sections(array $ctx): array {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l); $u=$ctx['urls']; $url=static fn(string $k)=>(string)($u[$k]??'');
    $s=[];

    // 1. Welcome: a short label beside an editorial statement, then four plain facts on a hairline.
    $facts=[];
    foreach ([[['2008','2008'],['Serving families in the North West since','Wspieramy rodziny na północnym zachodzie od']],
              [['Saturdays','Soboty'],['Polish school in term time','Polska szkoła w czasie roku szkolnego']],
              [['EN · PL','EN · PL'],['Help in Polish and in English','Pomoc po polsku i po angielsku']],
              [['NIC102361','NIC102361'],['Registered charity, run by volunteers','Organizacja charytatywna prowadzona przez wolontariuszy']]] as $f) {
        $facts[]=['',pah_p($t($f[0]),'pah-fact-value').pah_p($t($f[1]),'pah-fact-label'),'pah-fact'];
    }
    $s['welcome']=[$t(['Home: welcome and facts','Strona główna: powitanie i fakty']),pah_section(
        pah_columns([
            ['32%',pah_p($t(['About Polish Abroad','O Polish Abroad']),'pah-kicker').pah_p($t(['A volunteer-led charity in Derry/Londonderry','Organizacja charytatywna wolontariuszy w Derry/Londonderry']),'pah-aside'),'pah-welcome-label'],
            ['68%',pah_h($t(['Our roots are Polish. Our welcome is for everyone.','Nasze korzenie są polskie. Zapraszamy wszystkich.']),2,'pah-statement')
                .pah_p($t(['Since 2008 we have helped Polish and wider Central and Eastern European families settle, learn and take part in life in Northern Ireland, while keeping their language and culture close.','Od 2008 roku pomagamy polskim rodzinom oraz rodzinom z Europy Środkowej i Wschodniej zadomowić się, uczyć i uczestniczyć w życiu Irlandii Północnej, zachowując bliskość z własnym językiem i kulturą.']),'pah-lede')
                .pah_link($url('about'),$t(['Read our story','Poznaj naszą historię'])),'pah-welcome-copy'],
        ],'pah-welcome')
        .pah_columns($facts,'pah-facts'),
        'pah-welcome-section',$t(['Welcome','Powitanie']))];

    // 2. What we do: an editorial index, one row per area of work (photograph, title and line, link).
    $rows='';
    foreach ([['school','school',['Saturday School','Szkoła sobotnia'],['Polish language, culture and friendship for children and young people, every Saturday in term time.','Język polski, kultura i przyjaźnie dla dzieci i młodzieży, w każdą sobotę roku szkolnego.'],['Education','Edukacja']],
              ['support','arch/new-address-holywell',['Information and support','Informacja i wsparcie'],['Clear information and signposting about services and rights, in Polish and in English.','Jasne informacje i wskazówki dotyczące usług i praw, po polsku i po angielsku.'],['Advice','Porady']],
              ['community','hero-3',['Community life','Życie społeczności'],['Celebrations, trips and volunteering that bring families together across the year.','Święta, wycieczki i wolontariat, które przez cały rok łączą rodziny.'],['Culture','Kultura']],
              ['project','arch/out-and-about-2025',['Stronger for Tomorrow','Stronger for Tomorrow'],['Our project to strengthen skills, leadership and the long-term future of the charity.','Nasz projekt rozwijający umiejętności, przywództwo i przyszłość organizacji.'],['Project','Projekt']]] as [$k,$img,$title,$line,$tag]) {
        $rows.=pah_columns([
            ['26%',pah_img($ctx,$img,'pah-index-photo'),'pah-index-media'],
            ['',pah_p($t($tag),'pah-index-tag').pah_h($t($title),3,'pah-index-title').pah_p($t($line),'pah-index-line'),'pah-index-copy'],
            ['18%',pah_link($url($k),$t(['Learn more','Dowiedz się więcej']),'pah-link pah-index-more'),'pah-index-action'],
        ],'pah-index-row');
    }
    $s['work']=[$t(['Home: what we do (index)','Strona główna: co robimy (spis)']),pah_section(
        pah_head($t(['What we do','Co robimy']),$t(['Learning, support and community, in one place.','Edukacja, wsparcie i społeczność w jednym miejscu.']),
            pah_p($t(['Four areas of work, all run by volunteers from the community they serve.','Cztery obszary działania, prowadzone przez wolontariuszy z naszej społeczności.']),'pah-head-note'))
        .pah_group($rows,'pah-index'),
        'pah-work-section',$t(['What we do','Co robimy']))];

    // 3. Saturday School: full-width Media & Text, photograph filling the left half, copy on navy.
    $id=(int)($ctx['media']['gallery/reading-break-2022-5']??($ctx['media']['school']??0));
    $src=$id?(string)wp_get_attachment_url($id):''; $alt=$id?(string)get_post_meta($id,'_wp_attachment_image_alt',true):'';
    $facts='';
    foreach ([[['When','Kiedy'],['Saturdays in term time','Soboty w czasie roku szkolnego']],
              [['Where','Gdzie'],['Holywell DiverseCity, Bishop Street','Holywell DiverseCity, Bishop Street']],
              [['Who','Dla kogo'],['Children and young people','Dzieci i młodzież']]] as $f) {
        $facts.=pah_group(pah_p($t($f[0]),'pah-meta-label').pah_p($t($f[1]),'pah-meta-value'),'pah-meta-row');
    }
    $copy=pah_p($t(['Saturday School','Szkoła sobotnia']),'pah-kicker')
        .pah_h($t(['Keeping Polish alive, one Saturday at a time.','Pielęgnujemy język polski, sobota po sobocie.']),2,'pah-title')
        .pah_p($t(['Our school helps children and young people grow up confident in two languages and proud of where they come from: lessons in Polish, culture and national celebrations, and friends for life.','Nasza szkoła pomaga dzieciom i młodzieży dorastać pewnie w dwóch językach i z dumą z własnych korzeni: lekcje po polsku, kultura i święta narodowe oraz przyjaźnie na całe życie.']),'pah-lede')
        .pah_group($facts,'pah-meta')
        .pah_buttons([[$url('school'),$t(['About the school','O szkole']),'fill'],[$url('contact'),$t(['Ask about a place','Zapytaj o miejsce']),'outline']]);
    $mt=$src?pah_block('core/media-text',['align'=>'full','mediaId'=>$id,'mediaLink'=>'','mediaType'=>'image','mediaSizeSlug'=>'full','imageFill'=>true,'className'=>'pah-school'],
        '<div class="wp-block-media-text alignfull is-stacked-on-mobile is-image-fill-element pah-school"><figure class="wp-block-media-text__media"><img src="'.esc_url($src).'" alt="'.esc_attr($alt).'" class="wp-image-'.$id.' size-full" style="object-position:50% 50%"/></figure><div class="wp-block-media-text__content">'.$copy.'</div></div>'):'';
    $s['school']=[$t(['Home: Saturday School feature','Strona główna: szkoła sobotnia']),pah_group($mt,'pah-section pah-school-section','section',$t(['Saturday School','Szkoła sobotnia']))];

    // 4. News and the diary: the latest story large, three more as a list, and a diary of events beside them.
    $s['news']=[$t(['Home: news and diary','Strona główna: aktualności i kalendarz']),pah_section(
        pah_head($t(['News and events','Aktualności i wydarzenia']),$t(['Latest from our community.','Najnowsze z naszej społeczności.']),
            pah_link($url('news'),$t(['All news','Wszystkie aktualności']),'pah-link pah-head-link'))
        .pah_columns([
            ['58%',pah_query($ctx,['news'],1,0,'lead',41),'pah-news-lead'],
            ['42%',pah_p($t(['More news','Więcej aktualności']),'pah-col-label').pah_query($ctx,['news'],3,1,'list',42)
                .pah_p($t(['Diary','Kalendarz']),'pah-col-label pah-col-label--gap').pah_query($ctx,['events','past'],3,0,'diary',43)
                .pah_link($url('events'),$t(['All events','Wszystkie wydarzenia'])),'pah-news-side'],
        ],'pah-news'),
        'pah-news-section',$t(['News and events','Aktualności i wydarzenia']))];

    // 5. Life at Polish Abroad: a gallery of five photographs, linking to the full gallery.
    $imgs='';
    foreach (['gallery/independence-day-2022-3','gallery/reading-break-2022-2','gallery/school-year-start-2022-1','gallery/independence-day-2022-7','gallery/community-2'] as $k) {
        $gid=(int)($ctx['media'][$k]??0); $gurl=$gid?(string)wp_get_attachment_url($gid):''; if (!$gurl) { continue; }
        $galt=(string)get_post_meta($gid,'_wp_attachment_image_alt',true);
        $imgs.=pah_block('core/image',['id'=>$gid,'sizeSlug'=>'large','linkDestination'=>'none'],'<figure class="wp-block-image size-large"><img src="'.esc_url($gurl).'" alt="'.esc_attr($galt).'" class="wp-image-'.$gid.'"/></figure>');
    }
    $s['gallery']=[$t(['Home: photo gallery','Strona główna: galeria zdjęć']),pah_section(
        pah_head($t(['Gallery','Galeria']),$t(['Life at Polish Abroad.','Życie Polish Abroad.']),pah_link($url('gallery'),$t(['See all photographs','Zobacz wszystkie zdjęcia']),'pah-link pah-head-link'))
        .pah_block('core/gallery',['linkTo'=>'none','className'=>'pah-mosaic'],'<figure class="wp-block-gallery has-nested-images columns-default is-cropped pah-mosaic">'.$imgs.'</figure>'),
        'pah-gallery-section',$t(['Gallery','Galeria']))];

    // 6. Questions families ask: Details blocks beside a short heading.
    $qs='';
    foreach ([[['How do I join the Saturday School?','Jak zapisać dziecko do szkoły sobotniej?'],['Send us a short enquiry with your child’s age and level of Polish. The school team will reply with the current groups, places and next steps.','Wyślij krótkie zapytanie z wiekiem dziecka i poziomem znajomości polskiego. Zespół szkoły odpowie, podając aktualne grupy, wolne miejsca i kolejne kroki.']],
              [['Can you help adults as well as children?','Czy pomagacie także dorosłym?'],['Yes. We give general information and signposting about local services, rights and community life, in Polish and in English.','Tak. Udzielamy ogólnych informacji i wskazówek dotyczących lokalnych usług, praw i życia społeczności, po polsku i po angielsku.']],
              [['Is this an emergency service?','Czy to pomoc w nagłych wypadkach?'],['No. In an emergency call 999. We are volunteers and cannot always reply on the same day.','Nie. W nagłych wypadkach dzwoń pod 999. Jesteśmy wolontariuszami i nie zawsze możemy odpowiedzieć tego samego dnia.']],
              [['Do I need experience to volunteer?','Czy potrzebuję doświadczenia, żeby zostać wolontariuszem?'],['No. Tell us what you enjoy and we will explain current opportunities, and any training or checks a role needs.','Nie. Powiedz nam, co lubisz robić, a wyjaśnimy aktualne możliwości oraz wymagane szkolenia lub sprawdzenia.']]] as $q) {
        $qs.=pah_details($t($q[0]),$t($q[1]));
    }
    $s['questions']=[$t(['Home: questions (details)','Strona główna: pytania']),pah_section(
        pah_columns([
            ['36%',pah_p($t(['Good to know','Warto wiedzieć']),'pah-kicker').pah_h($t(['Questions families ask.','Pytania, które zadają rodziny.']),2,'pah-title')
                .pah_p($t(['Something else? Write to us in Polish or in English.','Masz inne pytanie? Napisz do nas po polsku lub po angielsku.']),'pah-aside')
                .pah_link($url('contact'),$t(['Send an enquiry','Wyślij zapytanie'])),'pah-questions-head'],
            ['64%',pah_group($qs,'pah-questions'),''],
        ],'pah-questions-cols'),
        'pah-questions-section',$t(['Questions','Pytania']))];

    // 7. Take part: three ways to help, then the funders on a hairline.
    $ways=[];
    foreach ([['volunteer','hand',['Volunteer','Wolontariat'],['Help at the school, at events or behind the scenes.','Pomagaj w szkole, przy wydarzeniach lub za kulisami.'],['Volunteer with us','Zostań wolontariuszem']],
              ['contact','link',['Partner with us','Współpraca'],['Organisations that share our commitment to learning and inclusion.','Organizacje, którym bliskie są edukacja i integracja.'],['Start a conversation','Porozmawiajmy']],
              ['give','heart',['Support our work','Wesprzyj nas'],['Help the school and our community projects grow.','Pomóż rozwijać szkołę i projekty społeczności.'],['Ways to support','Jak wesprzeć']]] as [$k,$ico,$title,$line,$label]) {
        $ways[]=['',pah_h($t($title),3,'pah-way-title').pah_p($t($line),'pah-way-line').pah_link($url($k),$t($label)),'pah-way pah-ico pa-fi pa-fi--'.$ico];
    }
    $s['take-part']=[$t(['Home: take part and supporters','Strona główna: działaj z nami i partnerzy']),pah_section(
        pah_head($t(['Take part','Działaj z nami']),$t(['Your time can make a difference.','Twój czas może wiele zmienić.']))
        .pah_columns($ways,'pah-ways')
        .pah_group(pah_p($t(['Stronger for Tomorrow is supported by','Projekt Stronger for Tomorrow wspierają']),'pah-funders-label')
            .pah_p('Dormant Assets NI','pah-funder').pah_p('The National Lottery Community Fund','pah-funder')
            .pah_link($url('project'),$t(['About the project','O projekcie'])),'pah-funders'),
        'pah-take-part-section',$t(['Take part','Działaj z nami']))];
    return $s;
}

/** Editor patterns for the home sections (English copy), registered with the other Polish Abroad patterns. */
function pa_home_patterns(array $ctx): array {
    $out=[]; foreach (pah_sections($ctx) as $slug=>[$title,$markup]) { $out['home-'.$slug]=[$title,$markup]; } return $out;
}

function pa_page_home(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    // Harbour's full-screen campaign hero: image slides with one editable message (Studio's Inspector can switch it to video).
    $slides='';
    $scenes=[];
    // Scene photographs that show what Polish Abroad does, each with a short scene caption (edit both in the editor).
    foreach ([['gallery/independence-day-2022-5',['Heritage','Dziedzictwo'],['Independence Day on the school stage','Święto Niepodległości na szkolnej scenie']],
              ['school',['Saturday School','Szkoła sobotnia'],['Story time in Polish','Czytanie po polsku']],
              ['gallery/independence-day-2022-3',['Tradition','Tradycja'],['Folk costume for the celebration','Stroje ludowe na uroczystość']],
              ['gallery/reading-break-2022-5',['Learning together','Wspólna nauka'],['Chess at the reading break','Szachy podczas przerwy na czytanie']],
              ['arch/workshop-council',['Workshops','Warsztaty'],['Making things together','Wspólne tworzenie']],
              ['hero-1',['Community','Społeczność'],['Families and volunteers, together','Rodziny i wolontariusze razem']]] as [$k,$tag,$line]) {
        if (empty($ctx['media'][$k])) { continue; }
        $scenes[]=[$k,$tag,$line];
    }
    // Each slide carries a quiet line indicator (— — —) with its own dash lit; screen readers use the slideshow's own counter.
    foreach ($scenes as $i=>[$k,$tag,$line]) {
        $dash=''; foreach ($scenes as $j=>$_) { $dash.='<span'.($j===$i?' class="is-on"':'').'></span>'; }
        $slides.=ecs_youth_group(pa_img($ctx,$k,'ec-hero-media').ecs_youth_group(ecs_youth_text($t($tag),'pa-scene-tag').ecs_youth_text($t($line),'pa-scene-line'),'pa-scene')
            .get_comment_delimited_block_content('core/html',[],'<div class="pa-dashes" aria-hidden="true">'.$dash.'</div>'),'ec-hero-slide');
    }
    $title=get_comment_delimited_block_content('core/heading',['level'=>1,'className'=>'ec-campaign-title'],'<h1 class="wp-block-heading ec-campaign-title">'.$t(['A community <em>to grow with.</em>','Rośnij <em>razem z nami.</em>']).'</h1>');
    // Hero film (optional): when media/hero/hero-loop.mp4 exists the hero runs in video mode; the first photograph is its poster.
    // Admins can switch between photographs and film in the block's Inspector (Hero media), and replace the film in the Video block.
    $film='';
    $vid=static fn(string $k)=>!empty($ctx['media'][$k])?(string)wp_get_attachment_url((int)$ctx['media'][$k]):'';
    $src=$vid('hero-video'); $mobile=$vid('hero-video-mobile'); $poster=$vid('hero-poster')?:$vid('hero-1');
    if ($src!=='' && $poster!=='') {
        // Phones get the portrait cut (4:5), wider screens the landscape cut. Silent, looping, with a Pause button (theme script).
        $film=get_comment_delimited_block_content('core/html',[],'<figure class="wp-block-video ec-hero-film"><video loop muted playsinline preload="metadata" poster="'.esc_url($poster).'" aria-label="'.esc_attr($t(['Saturday School story: photographs of pupils reading, playing chess, making decorations and performing.','Historia szkoły sobotniej: zdjęcia uczniów czytających, grających w szachy, robiących ozdoby i występujących.'])).'">'
            .($mobile!==''?'<source media="(max-width: 700px)" src="'.esc_url($mobile).'" type="video/mp4">':'')
            .'<source src="'.esc_url($src).'" type="video/mp4"></video></figure>');
    }
    $mode=(PA_HERO_MODE==='images' || $film==='')?'images':'video';
    $hero=ecs_youth_group(ecs_youth_group(ecs_youth_group($slides,'ec-hero-track'),'ec-hero-images','div',['metadata'=>['name'=>'Hero photographs']])
        .ecs_youth_group($film,'ec-hero-video','div',['metadata'=>['name'=>'Hero film (optional)']])
        .ecs_youth_group(ecs_youth_group($title
            .ecs_youth_text($t(['Polish school, support and community in Derry/Londonderry since 2008.','Polska szkoła, wsparcie i społeczność w Derry/Londonderry od 2008 roku.']),'ec-lede')
            .pa_actions($ctx,['school'=>$t(['Our Saturday School','Nasza szkoła sobotnia']),'work'=>$t(['Discover our work','Poznaj nasze działania'])]),'ec-wrap ec-hero-copy'),'ec-hero-overlay'),
        'ec-hero ec-hero-fullbleed pa-cine pa-cine--'.PA_HERO_STYLE.' ec-hero-mode-'.$mode,'section',['ecHeroMode'=>$mode,'metadata'=>['name'=>'Polish Abroad hero — images or video']]);
    $paths=ecs_youth_group(ecs_youth_text($t(['Find your starting point','Od czego zacząć']),'ec-kicker').ecs_youth_heading($t(['Start here.','Zacznij tutaj.'])),'ec-path ec-path-title');
    foreach ([['school',['Families and learners','Rodziny i uczniowie'],['Learn Polish at Saturday School','Nauka w szkole sobotniej'],'school'],
              ['support',['Information and support','Informacja i wsparcie'],['Find help and information','Znajdź pomoc i informacje'],'support'],
              ['volunteer',['Volunteers and partners','Wolontariusze i partnerzy'],['Give your time and skills','Podziel się czasem i umiejętnościami'],'involved']] as $r) {
        $paths.=ecs_youth_group(ecs_youth_text($t($r[1]),'ec-kicker').ecs_youth_heading($t($r[2]),3).pa_link($ctx,$r[3],$t(['Explore this route','Zobacz więcej'])),'ec-path pa-ico pa-ico--'.$r[0]);
    }
    $body=$hero.ecs_youth_group(ecs_youth_group($paths,'ec-wrap ec-pathways'),'ec-pathways-section','section');
    foreach (pah_sections($ctx) as [$title,$markup]) { $body.=$markup; }
    return pa_wrap('home',$body);
}

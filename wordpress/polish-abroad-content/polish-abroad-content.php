<?php
/**
 * Plugin Name: Polish Abroad Demonstration Content
 * Description: Native news/event displays and editable event details for the isolated proposal demo. No public submissions or email delivery.
 * Version: 0.1.0
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * Author: Elcomware
 * License: GPL-2.0-or-later
 * Update URI: false
 */
defined('ABSPATH') || exit;

function pa_content_language(array $attributes = []): string {
    if (in_array($attributes['language'] ?? '', ['en','pl'], true)) { return $attributes['language']; }
    $id = get_queried_object_id();
    $language = $id && function_exists('ecs_localization_language') ? ecs_localization_language($id) : null;
    if (!$language && function_exists('ecs_localization_context')) { $language = ecs_localization_context()['language']; }
    return $language === 'pl' ? 'pl' : 'en';
}

function pa_content_register(): void {
    register_post_type('pa_event', [
        'labels' => ['name'=>'Events','singular_name'=>'Event','add_new_item'=>'Add event','edit_item'=>'Edit event','all_items'=>'All events'],
        'public'=>true, 'show_in_rest'=>true, 'rest_base'=>'pa-events',
        'menu_icon'=>'dashicons-calendar-alt', 'menu_position'=>21,
        'has_archive'=>false, 'rewrite'=>['slug'=>'event','with_front'=>false],
        'supports'=>['title','editor','excerpt','thumbnail','revisions','custom-fields'],
        'capability_type'=>'post', 'map_meta_cap'=>true,
    ]);
    $authorization = static fn($allowed, $meta_key, $post_id) => current_user_can('edit_post', (int)$post_id);
    foreach (['_pa_event_start_utc','_pa_event_end_utc'] as $key) {
        register_post_meta('pa_event',$key,[
            'type'=>'integer','single'=>true,'default'=>0,
            'show_in_rest'=>['schema'=>['type'=>'integer','minimum'=>0]],
            'sanitize_callback'=>'absint','auth_callback'=>$authorization,
        ]);
    }
    register_post_meta('pa_event','_pa_event_venue',[
        'type'=>'string','single'=>true,'default'=>'','show_in_rest'=>true,
        'sanitize_callback'=>static fn($value)=>mb_substr(sanitize_text_field((string)$value),0,180),
        'auth_callback'=>$authorization,
    ]);
    foreach (['page','post','pa_event'] as $type) {
        register_post_meta($type,'_pa_demo_language',[
            'type'=>'string','single'=>true,'default'=>'en','show_in_rest'=>true,
            'sanitize_callback'=>static fn($value)=>$value==='pl'?'pl':'en',
            'auth_callback'=>$authorization,
        ]);
    }
    wp_register_script('pa-content-editor',plugins_url('editor.js',__FILE__),['wp-blocks','wp-element','wp-block-editor','wp-components','wp-data','wp-core-data','wp-editor'], '0.1.0',true);
    foreach (['news','events'] as $kind) {
        register_block_type('polish-abroad/'.$kind,[
            'api_version'=>3,
            'attributes'=>['limit'=>['type'=>'number','default'=>3],'language'=>['type'=>'string','default'=>'']],
            'supports'=>['html'=>false],
            'editor_script'=>'pa-content-editor',
            'render_callback'=>static fn($attributes)=>pa_content_cards($kind,$attributes),
        ]);
    }
    register_block_type('polish-abroad/event-details',[
        'api_version'=>3,'supports'=>['html'=>false],'editor_script'=>'pa-content-editor',
        'render_callback'=>'pa_content_event_details',
    ]);
}
add_action('init','pa_content_register',5);
register_activation_hook(__FILE__,static function():void { pa_content_register(); flush_rewrite_rules(false); });
register_deactivation_hook(__FILE__,static function():void { flush_rewrite_rules(false); });

function pa_content_event_metabox(): void {
    add_meta_box('pa-event-details','Event date and venue','pa_content_event_fields','pa_event','normal','high');
}
add_action('add_meta_boxes_pa_event','pa_content_event_metabox');

function pa_content_event_fields(WP_Post $post): void {
    wp_nonce_field('pa_event_details_'.$post->ID,'pa_event_nonce');
    $start=(int)get_post_meta($post->ID,'_pa_event_start_utc',true);
    $end=(int)get_post_meta($post->ID,'_pa_event_end_utc',true);
    ?>
    <p>Use the event's local time in <strong><?php echo esc_html(wp_timezone_string()); ?></strong>. The demonstration dates are illustrative.</p>
    <p><label for="pa-start">Starts</label><br><input id="pa-start" name="pa_event_start" type="datetime-local" value="<?php echo esc_attr($start?wp_date('Y-m-d\TH:i',$start):''); ?>"></p>
    <p><label for="pa-end">Ends (optional)</label><br><input id="pa-end" name="pa_event_end" type="datetime-local" value="<?php echo esc_attr($end?wp_date('Y-m-d\TH:i',$end):''); ?>"></p>
    <p><label for="pa-venue">Venue or online location</label><br><input id="pa-venue" class="widefat" name="pa_event_venue" maxlength="180" value="<?php echo esc_attr(get_post_meta($post->ID,'_pa_event_venue',true)); ?>"></p>
    <?php
}

function pa_content_parse_event_time(string $input): ?int {
    if ($input==='') { return 0; }
    if (!preg_match('/\A\d{4}-\d{2}-\d{2}T\d{2}:\d{2}\z/D',$input)) { return null; }
    $date=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$input,wp_timezone());
    return $date && $date->format('Y-m-d\TH:i')===$input ? $date->getTimestamp() : null;
}

function pa_content_save_event(int $post_id): void {
    if (wp_is_post_revision($post_id)||wp_is_post_autosave($post_id)||!current_user_can('edit_post',$post_id)) { return; }
    $nonce=$_POST['pa_event_nonce']??null;
    if (!is_string($nonce)||!wp_verify_nonce($nonce,'pa_event_details_'.$post_id)) { return; }
    $start=$_POST['pa_event_start']??null;$end=$_POST['pa_event_end']??null;$venue=$_POST['pa_event_venue']??null;
    if (!is_string($start)||!is_string($end)||!is_string($venue)) { return; }
    $start=pa_content_parse_event_time(wp_unslash($start));
    $end=pa_content_parse_event_time(wp_unslash($end));
    if ($start===null||$end===null||($end>0&&($start===0||$end<$start))) {
        set_transient('pa_event_error_'.get_current_user_id(),true,60);
        return;
    }
    update_post_meta($post_id,'_pa_event_start_utc',$start);
    update_post_meta($post_id,'_pa_event_end_utc',$end);
    update_post_meta($post_id,'_pa_event_venue',mb_substr(sanitize_text_field(wp_unslash($venue)),0,180));
}
add_action('save_post_pa_event','pa_content_save_event');
add_action('admin_notices',static function():void {
    if (get_transient('pa_event_error_'.get_current_user_id())) {
        delete_transient('pa_event_error_'.get_current_user_id());
        echo '<div class="notice notice-error"><p>Event date or venue details were not saved. Enter a valid start and an end after the start, then update again. The previous event details are preserved.</p></div>';
    }
    if (defined('PA_DEMO_SANDBOX')&&PA_DEMO_SANDBOX) {
        echo '<div class="notice notice-info"><p><strong>Polish Abroad demonstration.</strong> Edits are stored in this isolated browser session. Contact forms do not send or save information.</p></div>';
    }
});

add_action('wp_dashboard_setup',static function():void {
    if (!defined('PA_DEMO_SANDBOX')||!PA_DEMO_SANDBOX) { return; }
    remove_meta_box('dashboard_primary','dashboard','side');
    wp_add_dashboard_widget('pa_demo_getting_started','Polish Abroad — start here',static function():void {
        echo '<p>Try the ordinary WordPress publishing workflow in this isolated demonstration.</p><ul style="list-style:disc;padding-left:20px">';
        foreach ([
            'edit.php?post_type=page'=>'Pages: update the English and Polish website content',
            'edit.php'=>'Posts: write and publish news',
            'edit.php?post_type=pa_event'=>'Events: edit dates, venues and event information',
            'tools.php?page=ecs-translation-centre'=>'Translation Centre: manage linked language versions',
        ] as $path=>$label) { echo '<li><a href="'.esc_url(admin_url($path)).'">'.esc_html($label).'</a></li>'; }
        echo '</ul><p><a href="'.esc_url(home_url('/en/')).'">View English website</a> · <a href="'.esc_url(home_url('/pl/')).'">Zobacz polską stronę</a></p>';
        echo '<p>Changes are kept in this browser session. The enquiry and volunteering forms are demonstrations and do not send or save information.</p>';
        if (current_user_can('manage_options')) { echo '<p>You are using the administrator account. The editor account can manage content without changing site settings or installing plugins.</p>'; }
    });
});

function pa_content_event_time(int $id, string $language): string {
    $start=(int)get_post_meta($id,'_pa_event_start_utc',true);
    if (!$start) { return $language==='pl'?'Termin do potwierdzenia':'Date to be confirmed'; }
    $locale=$language==='pl'?'pl_PL':'en_GB';
    if (class_exists('IntlDateFormatter')) {
        $formatter=new IntlDateFormatter($locale,IntlDateFormatter::MEDIUM,IntlDateFormatter::SHORT,wp_timezone_string());
        $display=$formatter->format($start);
        if (is_string($display)) { return $display; }
    }
    return wp_date('j M Y, H:i',$start);
}

function pa_content_cards(string $kind,array $attributes): string {
    $language=pa_content_language($attributes);
    $events=$kind==='events';
    $query=[
        'post_type'=>$events?'pa_event':'post','post_status'=>'publish','has_password'=>false,
        'posts_per_page'=>max(1,min(12,(int)($attributes['limit']??3))),
        'ignore_sticky_posts'=>true,'no_found_rows'=>true,
        'tax_query'=>[['taxonomy'=>'ecs_content_language','field'=>'slug','terms'=>[$language]]],
    ];
    if ($events) {
        $query['meta_key']='_pa_event_start_utc';
        $query['orderby']='meta_value_num';$query['order']='ASC';
        $query['meta_query']=['relation'=>'OR',
            ['key'=>'_pa_event_start_utc','value'=>time(),'compare'=>'>=','type'=>'NUMERIC'],
            ['key'=>'_pa_event_start_utc','value'=>0,'compare'=>'=','type'=>'NUMERIC'],
        ];
    }
    $posts=get_posts($query);
    if (!$posts) { return '<p class="empty-state">'.esc_html($language==='pl'?'Nowe informacje pojawią się tutaj.':'New updates will appear here.').'</p>'; }
    $html='<div class="card-grid pa-dynamic-grid">';
    foreach ($posts as $post) {
        $date=$events?pa_content_event_time($post->ID,$language):get_the_date('j M Y',$post);
        $image=get_the_post_thumbnail($post->ID,'medium_large',['loading'=>'lazy']);
        $html.='<article class="content-card card">';
        if ($image) { $html.='<a class="card-media" href="'.esc_url(get_permalink($post)).'" tabindex="-1" aria-hidden="true">'.$image.'</a>'; }
        $html.='<div class="card-body"><p class="eyebrow">'.esc_html($events?($language==='pl'?'Przykładowe wydarzenie':'Illustrative event'):($language==='pl'?'Aktualności':'News')).'</p>';
        $html.='<p class="card-date">'.esc_html($date).'</p><h3><a href="'.esc_url(get_permalink($post)).'">'.esc_html($post->post_title).'</a></h3>';
        $html.='<p>'.esc_html(wp_trim_words(wp_strip_all_tags($post->post_excerpt?:$post->post_content),26)).'</p>';
        if ($events&&($venue=get_post_meta($post->ID,'_pa_event_venue',true))) { $html.='<p class="card-venue">'.esc_html($venue).'</p>'; }
        $html.='<a class="text-link" href="'.esc_url(get_permalink($post)).'">'.esc_html($language==='pl'?'Czytaj więcej':'Read more').'<span class="screen-reader-text">: '.esc_html($post->post_title).'</span></a></div></article>';
    }
    return $html.'</div>';
}

function pa_content_event_details(): string {
    $id=get_the_ID();
    if (!$id||get_post_type($id)!=='pa_event') { return ''; }
    $language=pa_content_language();
    $venue=get_post_meta($id,'_pa_event_venue',true);
    return '<div class="event-detail-meta"><p><strong>'.esc_html($language==='pl'?'Termin':'When').'</strong> '.esc_html(pa_content_event_time($id,$language)).' · '.esc_html(wp_timezone_string()).'</p>'.
        ($venue?'<p><strong>'.esc_html($language==='pl'?'Miejsce':'Where').'</strong> '.esc_html($venue).'</p>':'').
        '<p class="demo-note">'.esc_html($language==='pl'?'Przykład projektu — to wydarzenie nie zostało ogłoszone przez Polish Abroad.':'Design sample — this event has not been announced by Polish Abroad.').'</p></div>';
}


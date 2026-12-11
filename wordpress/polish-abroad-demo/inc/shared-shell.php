<?php
/** Native editable shared parts; only current-page language resolution is dynamic. */
defined('ABSPATH') || exit;

function pa_demo_shell_language(): string {
    return function_exists('pa_content_language') ? pa_content_language() : 'en';
}

function pa_demo_language_control(): string {
    $language = pa_demo_shell_language();
    $target = $language === 'pl' ? 'en' : 'pl';
    $label = $target === 'pl' ? 'Polski' : 'English';
    $id = get_queried_object_id();
    $choices = $id && function_exists('ecs_localization_language_links') ? ecs_localization_language_links($id) : [];
    $choice = $choices[$target] ?? [];
    if (($choice['kind'] ?? '') === 'equivalent' && !empty($choice['url'])) {
        $control = '<a class="language-switch" href="'.esc_url($choice['url']).'" lang="'.esc_attr($target).'" hreflang="'.esc_attr($choice['locale'] ?? $target).'">'.esc_html($label).'</a>';
    } else {
        $control = '<span class="language-switch" aria-disabled="true">'.esc_html($label).' <span class="screen-reader-text">'.esc_html($language === 'pl' ? '— tłumaczenie w przygotowaniu' : '— translation in preparation').'</span></span>';
    }
    return '<div '.get_block_wrapper_attributes(['class'=>'pa-language-control']).'>'.$control.'</div>';
}
add_action('init', static function(): void {
    register_block_type('polish-abroad/language-switch', [
        'api_version'=>3, 'supports'=>['html'=>false], 'editor_script'=>'pa-content-editor',
        'render_callback'=>'pa_demo_language_control',
    ]);
});

/** Let WordPress resolve saved wp_template_part overrides after choosing language. */
add_filter('render_block_data', static function(array $block): array {
    if (($block['blockName'] ?? '') === 'core/template-part' && !is_admin() && !wp_is_serving_rest_request()) {
        $slug = $block['attrs']['slug'] ?? '';
        foreach (['review-band','header','footer'] as $part) {
            if ($slug !== $part.'-en') { continue; }
            $localized = $part.'-'.pa_demo_shell_language();
            if (get_block_template(get_stylesheet().'//'.$localized, 'wp_template_part')) {
                $block['attrs']['slug'] = $localized;
            }
            break;
        }
    }
    if (($block['blockName'] ?? '') === 'elcomware/mega-navigation' && is_array($block['attrs']['menu'] ?? null)) {
        // The retained block already resolves ordinary post IDs. Resolve optional
        // in-page anchors only for rendering; the saved ID remains editable data.
        $resolve = static function(array $entry) use (&$resolve): array {
            $anchor = $entry['paAnchor'] ?? '';
            $raw_id = $entry['postId'] ?? 0;
            $id = is_int($raw_id) || (is_string($raw_id) && ctype_digit($raw_id)) ? (int)$raw_id : 0;
            if ($id && is_string($anchor) && preg_match('/\A[A-Za-z][A-Za-z0-9_:-]*\z/D', $anchor)) {
                $post = get_post($id);
                if ($post && $post->post_status === 'publish' && $post->post_password === '' && is_post_type_viewable($post->post_type) && (empty($entry['postType']) || $entry['postType'] === $post->post_type)) {
                    $entry['url'] = get_permalink($id).'#'.$anchor;
                    unset($entry['postId'], $entry['postType']);
                }
            }
            if (is_array($entry['links'] ?? null)) {
                $entry['links'] = array_map($resolve, $entry['links']);
            }
            return $entry;
        };
        $block['attrs']['menu'] = array_map($resolve, $block['attrs']['menu']);
    }
    return $block;
}, 30);

/** Site Logo keeps the native attachment control and returns to the current language home. */
add_filter('render_block_core/site-logo', static function(string $html): string {
    if ($html === '' || is_admin() || wp_is_serving_rest_request() || !class_exists('WP_HTML_Tag_Processor')) { return $html; }
    $home = (int)get_option('page_on_front');
    $language = pa_demo_shell_language();
    $url = $home && function_exists('ecs_localization_url') ? ecs_localization_url($home, $language) : null;
    if (!$url) { return $html; }
    $tag = new WP_HTML_Tag_Processor($html);
    if ($tag->next_tag('a')) { $tag->set_attribute('href', $url); }
    return $tag->get_updated_html();
});

add_action('wp_enqueue_scripts', static function(): void {
    $base = get_stylesheet_directory_uri().'/assets/';
    $dependencies = ['polish-abroad-wordpress'];
    if (wp_style_is('elco-navigation', 'registered')) {
        wp_enqueue_style('elco-navigation');
        $dependencies[] = 'elco-navigation';
    }
    wp_enqueue_style('polish-abroad-shell', $base.'preset-shell.css', $dependencies, '0.2.0');
    $previous = 'polish-abroad-shell';
    foreach (['content-refinement','home-refinement'] as $name) {
        if (!is_file(get_stylesheet_directory().'/assets/'.$name.'.css')) { continue; }
        wp_enqueue_style('polish-abroad-'.$name, $base.$name.'.css', [$previous], '0.2.0');
        $previous = 'polish-abroad-'.$name;
    }
    wp_enqueue_script('polish-abroad-back-to-top', get_template_directory_uri().'/assets/back-to-top.js', [], '0.5.0', true);
    if (get_post_meta(get_queried_object_id(), '_pa_demo_key', true) === 'school') {
        wp_enqueue_script('polish-abroad-school-desk', get_template_directory_uri().'/assets/alderbridge-desk.js', [], '0.5.0', true);
    }
}, 40);

/** Read-only build manifest for a disposable export fixture, never a public RPC endpoint. */
function pa_demo_export_manifest(): array {
    $ids = get_option('pa_demo_ids', []);
    $pages = [];
    $url_map = [];
    foreach ($ids as $language => $records) {
        foreach ($records as $key => $id) {
            $post = get_post((int)$id);
            if (!$post || $post->post_status !== 'publish') { continue; }
            $source = (string)get_post_meta($id, '_pa_demo_source_path', true);
            $native = get_permalink($id);
            $pages[] = ['key'=>$key, 'lang'=>$language, 'id'=>(int)$id, 'source_path'=>$source, 'native_url'=>$native];
            $url_map[$native] = $source;
        }
    }
    $theme = get_stylesheet_directory_uri();
    $parent = get_template_directory_uri();
    $features = plugins_url('elcomware-site-features/modules/navigation');
    $asset_map = [
        $theme.'/style.css'=>'/assets/wordpress-theme.css',
        $features.'/style.css'=>'/assets/elcomware-navigation.css',
        $features.'/view.js'=>'/assets/elcomware-navigation.js',
        $parent.'/assets/back-to-top.js'=>'/assets/elcomware-back-to-top.js',
        $parent.'/assets/alderbridge-desk.js'=>'/assets/alderbridge-desk.js',
    ];
    foreach (get_option('pa_demo_media', []) as $name=>$id) {
        $url = wp_get_attachment_url((int)$id);
        if ($url) { $asset_map[$url] = '/assets/'.$name; }
    }
    return [
        'schema'=>1, 'pages'=>$pages, 'url_map'=>$url_map, 'asset_map'=>$asset_map,
        'native_root'=>home_url('/'), 'native_asset_base'=>$theme.'/assets/',
        'review_url'=>wp_login_url(), 'static_review_url'=>'/review/',
        'static_asset_base'=>'/assets/', 'media'=>get_option('pa_demo_media', []),
        'assets'=>$asset_map, 'maps'=>['urls'=>$url_map,'assets'=>$asset_map],
        'component_versions'=>['elcomware-base'=>'0.5.0','elcomware-site-features'=>'0.5.0'],
    ];
}

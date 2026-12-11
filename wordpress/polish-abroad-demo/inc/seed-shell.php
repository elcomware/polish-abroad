<?php
/** Fresh, explicitly marked demo initialization; never runs on theme activation. */
defined('ABSPATH') || exit;

function pa_demo_seed_media(): array {
    require_once ABSPATH.'wp-admin/includes/image.php';
    $ids = get_option('pa_demo_media', []);
    foreach (['polish-abroad-logo.png','community-achievement.jpg','school-creative-work.jpg'] as $name) {
        if (!empty($ids[$name]) && get_post_type((int)$ids[$name]) === 'attachment') { continue; }
        $source = get_stylesheet_directory().'/assets/'.$name;
        $bytes = file_get_contents($source);
        if ($bytes === false) { throw new RuntimeException('Missing approved media: '.$name); }
        $upload = wp_upload_bits($name, null, $bytes);
        if ($upload['error']) { throw new RuntimeException($upload['error']); }
        if (!hash_equals(hash('sha256', $bytes), hash_file('sha256', $upload['file']))) { throw new RuntimeException('Original media bytes changed.'); }
        $type = wp_check_filetype($name);
        $id = wp_insert_attachment([
            'post_mime_type'=>$type['type'], 'post_title'=>pathinfo($name, PATHINFO_FILENAME),
            'post_status'=>'inherit', 'post_content'=>'',
            'meta_input'=>['_pa_demo_asset'=>$name],
        ], $upload['file'], 0, true);
        if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
        $dimensions = wp_getimagesize($upload['file']);
        // Retain the original file unchanged. No crops or derivative files are
        // needed for these small approved proposal images.
        wp_update_attachment_metadata($id, [
            'width'=>(int)$dimensions[0], 'height'=>(int)$dimensions[1],
            'file'=>_wp_relative_upload_path($upload['file']), 'sizes'=>[],
            'filesize'=>strlen($bytes),
        ]);
        update_post_meta($id, '_wp_attachment_image_alt', match ($name) {
            'polish-abroad-logo.png'=>'Polish Abroad',
            'community-achievement.jpg'=>'A family celebrating a pupil’s achievement, in a photograph shared by Polish Abroad.',
            default=>'A handmade Christmas card shared by Polish Abroad Saturday School.',
        });
        $ids[$name] = (int)$id;
    }
    update_option('pa_demo_media', $ids, false);
    if (!get_theme_mod('custom_logo')) {
        set_theme_mod('custom_logo', $ids['polish-abroad-logo.png']);
        update_option('site_logo', $ids['polish-abroad-logo.png']);
    }
    return $ids;
}

function pa_demo_seed_menu(array $model, string $language, array $ids): array {
    $bind = static function(array $entry) use (&$bind, $language, $ids): array {
        $key = $entry['page'] ?? '';
        $id = (int)($ids[$language][$key] ?? 0);
        if (!$id || get_post_status($id) !== 'publish') { throw new RuntimeException('Menu destination must be an existing published page: '.$language.'/'.$key); }
        $output = array_diff_key($entry, array_flip(['page','anchor','links']));
        $output['url'] = get_permalink($id);
        $output['postId'] = $id;
        $output['postType'] = 'page';
        if (!empty($entry['anchor'])) { $output['paAnchor'] = $entry['anchor']; }
        if (is_array($entry['links'] ?? null)) { $output['links'] = array_map($bind, $entry['links']); }
        return $output;
    };
    return array_map($bind, $model['languages'][$language]['menu']);
}

function pa_demo_seed_shared_parts(array $ids): void {
    if (!defined('PA_DEMO_SANDBOX') || PA_DEMO_SANDBOX !== true || !current_user_can('edit_theme_options')) {
        throw new RuntimeException('Native shared-part initialization is limited to the authorized demonstration.');
    }
    $model = json_decode((string)file_get_contents(get_stylesheet_directory().'/assets/site-navigation.json'), true);
    if (($model['schema'] ?? null) !== 1) { throw new RuntimeException('Shared navigation model missing.'); }
    pa_demo_seed_media();
    foreach (['en','pl'] as $language) {
        foreach (['review-band','header','footer'] as $kind) {
            $slug = $kind.'-'.$language;
            $existing = get_posts([
                'post_type'=>'wp_template_part', 'post_status'=>'any', 'name'=>$slug, 'numberposts'=>1,
                'tax_query'=>[['taxonomy'=>'wp_theme','field'=>'name','terms'=>get_stylesheet()]],
            ]);
            // Client/admin overrides are authoritative. Never replace a saved part.
            if ($existing) { continue; }
            $file = get_stylesheet_directory().'/parts/'.$slug.'.html';
            $content = pa_demo_rewrite_markup((string)file_get_contents($file));
            $blocks = parse_blocks($content);
            $bind = static function(array $block) use (&$bind, $kind, $language, $model, $ids): array {
                if (($block['blockName'] ?? '') === 'elcomware/mega-navigation') {
                    $block['attrs'] = ['menu'=>pa_demo_seed_menu($model, $language, $ids), 'label'=>$model['languages'][$language]['label'], 'hover'=>false];
                }
                $block['innerBlocks'] = array_map($bind, $block['innerBlocks'] ?? []);
                return $block;
            };
            $content = serialize_blocks(array_map($bind, $blocks));
            $part_id = wp_insert_post(wp_slash([
                'post_type'=>'wp_template_part', 'post_status'=>'publish', 'post_name'=>$slug,
                'post_title'=>ucwords(str_replace('-', ' ', $kind)).' — '.($language === 'pl' ? 'Polski' : 'English'),
                'post_content'=>$content, 'post_author'=>get_current_user_id(),
            ]), true);
            if (is_wp_error($part_id)) { throw new RuntimeException($part_id->get_error_message()); }
            wp_set_object_terms($part_id, get_stylesheet(), 'wp_theme');
            wp_set_object_terms($part_id, in_array($kind, ['header','footer'], true) ? $kind : 'uncategorized', 'wp_template_part_area');
        }
    }
}

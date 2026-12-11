<?php
/** Polish Abroad disposable demonstration only. Replace credential placeholders before use. */
require_once '/wordpress/wp-load.php';

if (!defined('PA_DEMO_SANDBOX') || PA_DEMO_SANDBOX !== true) {
    throw new RuntimeException('This setup is only for a marked disposable Polish Abroad demo.');
}

function pa_demo_expect($result, string $what) {
    if (is_wp_error($result)) {
        throw new RuntimeException($what.': '.$result->get_error_message());
    }
    if ($result === false || $result === null) {
        throw new RuntimeException($what.' was not confirmed.');
    }
    return $result;
}

$admin_login = '__ADMIN_LOGIN__';
$admin_password = '__ADMIN_PASSWORD__';
$editor_login = '__EDITOR_LOGIN__';
$editor_password = '__EDITOR_PASSWORD__';
foreach ([$admin_login, $admin_password, $editor_login, $editor_password] as $value) {
    if (str_starts_with($value, '__')) {
        throw new RuntimeException('Replace the demo-account placeholders before running this setup.');
    }
}

$admin = get_user_by('login', $admin_login);
$admin_id = pa_demo_expect(wp_insert_user([
    'ID' => $admin ? $admin->ID : 0,
    'user_login' => $admin_login,
    'user_pass' => $admin_password,
    'user_email' => 'administrator@example.invalid',
    'display_name' => 'Demonstration Administrator',
    'role' => 'administrator',
]), 'Create demonstration administrator');
$editor = get_user_by('login', $editor_login);
$editor_id = pa_demo_expect(wp_insert_user([
    'ID' => $editor ? $editor->ID : 0,
    'user_login' => $editor_login,
    'user_pass' => $editor_password,
    'user_email' => 'editor@example.invalid',
    'display_name' => 'Demonstration Editor',
    'role' => 'editor',
]), 'Create demonstration editor');

// The standard Playground admin is separate from the named demonstration account.
// Replace its default password in this isolated installation without deleting a user.
$stock_admin = get_user_by('login', 'admin');
if ($stock_admin && (int)$stock_admin->ID !== (int)$admin_id) {
    wp_set_password(wp_generate_password(40, true, true), $stock_admin->ID);
}

wp_set_current_user($admin_id);
update_option('blogname', 'Polish Abroad');
update_option('blogdescription', 'Independent website proposal demonstration');
update_option('blog_public', '0');
update_option('timezone_string', 'Europe/London');
update_option('date_format', 'j F Y');
update_option('time_format', 'H:i');
update_option('start_of_week', 1);
update_option('permalink_structure', '/%postname%/');

pa_demo_expect(ecs_features_set_modules(['localization', 'icons', 'navigation']), 'Enable selected client runtime modules');
if (!isset(ecs_locale_registry()['pl'])) {
    pa_demo_expect(ecs_locale_registry_register('pl', [
        'label' => 'Polski',
        'locale' => 'pl-PL',
        'wp_locale' => 'pl_PL',
        'direction' => 'ltr',
    ]), 'Register Polish');
}

$regional = [
    'timezone' => 'Europe/London',
    'country' => 'GB',
    'currency' => 'GBP',
    'calendar' => 'gregory',
    'first_day' => 1,
    'units' => 'uk',
    'numbering' => 'latn',
];
pa_demo_expect(ecs_localization_set_profile_config([
    'default' => 'en',
    'profiles' => [
        'en' => ['locale'=>'en-GB', 'wp_locale'=>'en_GB', 'direction'=>'ltr', 'regional'=>$regional],
        'pl' => ['locale'=>'pl-PL', 'wp_locale'=>'pl_PL', 'direction'=>'ltr', 'regional'=>$regional],
    ],
    'missing' => 'unavailable',
]), 'Configure English and Polish');

$icons = pa_demo_expect(ecs_icons_settings_snapshot(), 'Read icon configuration');
pa_demo_expect(ecs_icons_settings_save([
    'pack' => 'ngo-civil-society',
    'overrides' => [],
], $icons['signature']), 'Select NGO icon pack');

// Content is intentionally supplied separately by the new Polish Abroad theme/seed.
// Assign each English page with ecs_localization_assign($english_id, 'en'), then
// link its Polish peer with ecs_localization_assign($polish_id, 'pl', $english_id).
// Only insert approved demonstration copy; this does not generate translations.
flush_rewrite_rules(false);
wp_set_current_user(0);
echo wp_json_encode([
    'demo' => true,
    'modules' => ecs_features_modules(),
    'languages' => array_keys(ecs_localization_config()['profiles']),
    'default_language' => ecs_localization_config()['default'],
    'administrator_id' => (int)$admin_id,
    'editor_id' => (int)$editor_id,
    'studio_installed' => is_dir(WP_PLUGIN_DIR.'/elcomware-studio'),
]);


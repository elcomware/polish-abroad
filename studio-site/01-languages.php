<?php
/** Polish Abroad on Elcomware Studio: enable English (default) and Polish through the retained Localization module. */
defined('ABSPATH') || exit;
wp_set_current_user((int)(get_users(['role'=>'administrator','number'=>1,'fields'=>'ID'])[0]??1));
$modules=array_unique(array_merge(ecs_features_modules(),['localization','navigation','icons','media']));
if (!ecs_features_set_modules($modules)) { throw new RuntimeException('Could not enable Site Features modules.'); }
if (!isset(ecs_locale_registry()['pl'])) {
    $row=ecs_locale_registry_register('pl',['label'=>'Polski','locale'=>'pl-PL','wp_locale'=>'pl_PL','direction'=>'ltr']);
    if (is_wp_error($row)) { throw new RuntimeException($row->get_error_message()); }
}
$profiles=ecs_localization_profiles();
$config=['default'=>'en','profiles'=>['en'=>$profiles['en'],'pl'=>$profiles['pl']]];
$r=ecs_localization_set_profile_config($config);
if (is_wp_error($r)) { throw new RuntimeException($r->get_error_message()); }
echo "Languages: ",implode(', ',array_keys($r['profiles'])),"; default ",$r['default'],PHP_EOL;

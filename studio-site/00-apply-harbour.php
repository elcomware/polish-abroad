<?php
/** Polish Abroad on Elcomware Studio, step 0: apply the Harbour preset (all pages, published, set as front page).
 *  Safe to run again: pages that already exist are skipped. Run with: wp eval-file studio-site/00-apply-harbour.php */
defined('ABSPATH') || exit;
$admins=get_users(['role'=>'administrator','number'=>1,'fields'=>'ID']);
if (!$admins) { throw new RuntimeException('No administrator account found.'); }
wp_set_current_user((int)$admins[0]);
if (!function_exists('ecs_apply')) { throw new RuntimeException('Activate the Elcomware Studio plugin first.'); }
$catalog=ecs_preset_catalog('youth');
if (is_wp_error($catalog)) { throw new RuntimeException($catalog->get_error_message()); }
$r=ecs_apply(['preset'=>'youth','pages'=>array_keys($catalog),'modules'=>['publications','navigation'],'publish'=>true,
    'presentation'=>'carousel','hero_mode'=>'images','front_page'=>true,'confirm_theme_switch'=>true,'collision'=>'skip']);
if (is_wp_error($r)) { throw new RuntimeException($r->get_error_code().': '.$r->get_error_message()); }
echo 'Harbour: ',$r['status'],', created ',count($r['created']),PHP_EOL;

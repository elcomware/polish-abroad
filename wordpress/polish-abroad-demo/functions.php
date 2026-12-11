<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme',static function():void {
    // The retained parent supplies the editable WordPress foundation; this client
    // theme has its own presentation and does not enqueue another starter's CSS.
    remove_action('wp_enqueue_scripts','ecs_base_enqueue');
    remove_action('enqueue_block_editor_assets','ecs_base_editor_assets');
    remove_action('after_setup_theme','ecs_base_setup');
    remove_theme_support('editor-styles');
    global $editor_styles;
    $editor_styles=[];
    add_theme_support('editor-styles');
    add_editor_style(['assets/site.css','style.css','assets/editor.css','assets/preset-shell.css','assets/content-refinement.css','assets/home-refinement.css']);
    add_theme_support('custom-logo', ['width'=>204,'height'=>91,'flex-width'=>true,'flex-height'=>true]);
    add_theme_support('post-thumbnails');
},30);

add_action('wp_enqueue_scripts',static function():void {
    wp_enqueue_style('polish-abroad-site',get_stylesheet_directory_uri().'/assets/site.css',[], '0.1.0');
    wp_enqueue_style('polish-abroad-wordpress',get_stylesheet_uri(),['polish-abroad-site'], '0.1.0');
    wp_enqueue_script('polish-abroad-site',get_stylesheet_directory_uri().'/assets/site.js',[], '0.1.0',true);
    wp_enqueue_script('polish-abroad-demo-forms',get_stylesheet_directory_uri().'/assets/demo-forms.js',[], '0.1.0',true);
});
add_filter('body_class',static function(array $classes):array { $classes[]='pa-wordpress';return $classes; });

function pa_demo_rewrite_markup(string $html): string {
    $routes=get_option('pa_demo_route_map',[]);
    $asset_base=get_stylesheet_directory_uri().'/assets/';
    return preg_replace_callback('/\b(href|src|poster)="([^"]*)"/i',static function(array $match) use ($routes,$asset_base):string {
        $url=html_entity_decode($match[2],ENT_QUOTES,'UTF-8');
        if (str_starts_with($url,'/assets/')) { $url=$asset_base.substr($url,8); }
        elseif (in_array($url,['/review/','/demo/'],true)) { $url=wp_login_url(); }
        elseif (str_starts_with($url,'/')&&!str_starts_with($url,'//')) {
            $parts=wp_parse_url($url);
            $path=$parts['path']??$url;
            if (isset($routes[$path])) {
                $candidate=get_post((int)$routes[$path]);
                if ($candidate&&$candidate->post_status==='publish') { $url=get_permalink($candidate); }
                else { $url=home_url('/'); }
            } else { $url=home_url($path); }
            if (!empty($parts['query'])) { $url.='?'.$parts['query']; }
            if (!empty($parts['fragment'])) { $url.='#'.$parts['fragment']; }
        }
        return $match[1].'="'.esc_url($url).'"';
    },$html)??$html;
}

require_once __DIR__.'/inc/shared-shell.php';

function pa_demo_form(array $attrs): string {
    $attrs=shortcode_atts(['type'=>'contact','lang'=>'en'],$attrs,'pa_demo_form');
    $pl=$attrs['lang']==='pl';$volunteer=$attrs['type']==='volunteer';
    $labels=$pl?[
        'heading'=>$volunteer?'Zgłoś chęć współpracy':'Wyślij wiadomość',
        'notice'=>'Formularz demonstracyjny. Nic nie zostanie zapisane ani wysłane.',
        'name'=>'Imię i nazwisko','email'=>'Adres e-mail','message'=>'Twoja wiadomość',
        'help'=>'Nie podawaj danych dzieci, informacji medycznych ani dokumentów. Treść informacji o prywatności zostanie uzgodniona przed uruchomieniem strony.',
        'button'=>'Przetestuj formularz',
    ]:[
        'heading'=>$volunteer?'Tell us how you would like to help':'Send an enquiry',
        'notice'=>'Demonstration form. Nothing you enter is sent or saved.',
        'name'=>'Name','email'=>'Email address','message'=>'Your message',
        'help'=>'Please do not include children’s details, medical information or documents. For the launch site, privacy wording and retention will be approved with Polish Abroad.',
        'button'=>'Test enquiry',
    ];
    ob_start(); ?>
    <section class="form-panel"><h2><?php echo esc_html($labels['heading']); ?></h2><p class="notice"><?php echo esc_html($labels['notice']); ?></p>
    <form class="demo-form pa-test-form" data-lang="<?php echo $pl?'pl':'en'; ?>">
        <label><?php echo esc_html($labels['name']); ?><input type="text" autocomplete="off" required maxlength="120"></label>
        <label><?php echo esc_html($labels['email']); ?><input type="email" autocomplete="off" required maxlength="120"></label>
        <label><?php echo esc_html($labels['message']); ?><textarea rows="5" required maxlength="2000"></textarea></label>
        <p class="form-help"><?php echo esc_html($labels['help']); ?></p>
        <button class="primary-button" type="button" data-demo-submit><?php echo esc_html($labels['button']); ?></button>
        <p class="form-result" role="status" aria-live="polite"></p>
    </form></section>
    <?php return (string)ob_get_clean();
}
add_shortcode('pa_demo_form','pa_demo_form');

add_action('login_enqueue_scripts',static function():void {
    $logo=esc_url(get_stylesheet_directory_uri().'/assets/polish-abroad-logo.png');
    echo '<style>body.login{background:#f1f6f7}.login h1 a{background-image:url("'.$logo.'");background-size:190px auto;width:200px;height:90px}.login #backtoblog a,.login #nav a{color:#18323b}.login .button-primary{background:#a82036;border-color:#a82036}#login{width:340px;padding-top:5vh}</style>';
});
add_filter('login_headerurl',static fn()=>home_url('/'));
add_filter('login_headertext',static fn()=>'Polish Abroad — demonstration');
add_filter('login_message',static function($message):string {
    if (!defined('PA_DEMO_SANDBOX')||!PA_DEMO_SANDBOX) { return (string)$message; }
    // The stock Playground credentials were randomized during setup. Replace
    // its inherited hint with the actual named demonstration account guidance.
    return '<p class="message">Independent demonstration by Elcomware. Sign in as <strong>pa_admin</strong> or <strong>pa_editor</strong> using the password supplied with this preview.</p>';
},PHP_INT_MAX);


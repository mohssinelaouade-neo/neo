<?php
// Minimal WordPress stubs to render theme templates statically for a visual check.
define('ABSPATH','/');
$GLOBALS['__sc']=array(); $GLOBALS['__loop']=0;
$THEME=getenv('THEME'); $SITE=getenv('SITE');
function add_action(...$a){} function add_filter(...$a){} function remove_action(...$a){} function add_theme_support(...$a){} function register_nav_menus(...$a){}
function add_shortcode($t,$f){$GLOBALS['__sc'][$t]=$f;}
function do_shortcode($s){return preg_replace_callback('/\[(\w+)([^\]]*)\]/',function($m){$f=$GLOBALS['__sc'][$m[1]]??null; if(!$f) return $m[0]; $atts=array(); preg_match_all('/(\w+)="([^"]*)"/',$m[2],$mm,PREG_SET_ORDER); foreach($mm as $x)$atts[$x[1]]=$x[2]; return $f($atts);},$s);}
function shortcode_atts($d,$a){return array_merge($d,(array)$a);}
function get_template_directory(){return getenv('THEME');}
function get_template_directory_uri(){return '.';}
function esc_url($u){return htmlspecialchars($u,ENT_QUOTES);} function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function esc_html($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function home_url($p='/'){return 'https://'.getenv('SITE').$p;}
function wp_rand($a,$b){return rand($a,$b);}
function language_attributes(){echo 'lang="en-US"';} function bloginfo($k){echo 'UTF-8';} function body_class(){echo 'class="home"';} function wp_body_open(){}
function wp_head(){echo '<link rel="stylesheet" href="style.css">';} function wp_footer(){ echo '<script>document.addEventListener("click",function(e){var b=e.target.closest(".plan-tabs button");if(b){var w=b.closest(".sp-plans");w.querySelectorAll(".plan-tabs button").forEach(function(x){x.setAttribute("aria-selected","false")});b.setAttribute("aria-selected","true");w.querySelectorAll(".plan-panel").forEach(function(p){p.hidden=p.id!==b.dataset.panel});}});</script>';}
function wp_nav_menu($a){ $menus=json_decode(getenv('MENUS'),true); $l=$menus[$a['theme_location']]??array(); echo '<ul>'; foreach($l as $i=>$x){echo '<li class="'.($i==0&&$a['theme_location']=='primary'?'current-menu-item':'').'"><a href="#">'.htmlspecialchars($x).'</a></li>';} echo '</ul>'; }
function have_posts(){return $GLOBALS['__loop']++ < 1;} function the_post(){}
function get_header(){include getenv('THEME').'/header.php';} function get_footer(){include getenv('THEME').'/footer.php';}
function get_the_ID(){return 1;}
function get_post_meta($id,$k,$s){ return getenv('FAQ'); }
function wpautop($s){return '<p>'.$s.'</p>';} function wp_kses_post($s){return $s;} function wp_strip_all_tags($s){return strip_tags($s);}
function wp_json_encode($d){return json_encode($d);} function gmdate_($f){return date($f);}
function get_option($k,$d=false){return $d;} function update_option(...$a){} function is_admin(){return false;}
function __($s){return $s;}
include getenv('THEME').'/functions.php';
include getenv('THEME').'/'.getenv('TPL');

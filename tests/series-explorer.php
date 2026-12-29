<?php
/** Run: php tests/series-explorer.php [fixture-html-path] */
define('ABSPATH', __DIR__);
class WP_Term {
    public function __construct(public $term_id,public $name,public $slug,public $taxonomy,public $parent=0,public $description='') {}
}
class WP_Post {
    public function __construct(public $ID, public $post_title, public $post_status='publish', public $post_password='') {}
}
function check($condition,$message) { if (!$condition) throw new RuntimeException($message); }
$terms = [
    'book-series'=>[1=>new WP_Term(1,'The Fleet','fleet','book-series',0,'Veterans defend the frontier.'),2=>new WP_Term(2,'Iron Dawn','iron-dawn','book-series',0,'Near-future soldiers confront rogue machines.'),3=>new WP_Term(3,'Dead Horizon','dead-horizon','book-series',0,'Survivors of a ruined civilization.'),4=>new WP_Term(4,'Secret Series','secret','book-series'),5=>new WP_Term(5,'Future Series','future','book-series')],
    'book-genre'=>[10=>new WP_Term(10,'Science Fiction','sf','book-genre'),11=>new WP_Term(11,'Military SF','military-sf','book-genre',10),12=>new WP_Term(12,'Near future','near-future','book-genre',11),13=>new WP_Term(13,'Apocalyptic','apocalyptic','book-genre',10)],
    'book-language'=>[21=>new WP_Term(21,'English','en','book-language'),22=>new WP_Term(22,'French','fr','book-language')],
    'book-author'=>[31=>new WP_Term(31,'A. Author','a-author','book-author'),32=>new WP_Term(32,'B. Author','b-author','book-author')],
    'book-tags'=>[41=>new WP_Term(41,'Space opera','space','book-tags')],
    'mf-fiction-world'=>[51=>new WP_Term(51,'The Frontier','frontier','mf-fiction-world')]
];
$posts = [101=>new WP_Post(101,'Fleet One'),102=>new WP_Post(102,'Fleet Deux'),103=>new WP_Post(103,'Iron Dawn'),104=>new WP_Post(104,'Dead Horizon'),105=>new WP_Post(105,'Private story','private'),106=>new WP_Post(106,'Locked story','publish','secret'),107=>new WP_Post(107,'Upcoming')];
$assign = [
    101=>['book-series'=>[1],'book-genre'=>[11],'book-language'=>[21],'book-author'=>[31],'book-tags'=>[41]],
    102=>['book-series'=>[1],'book-genre'=>[11],'book-language'=>[22],'book-author'=>[31]],
    103=>['book-series'=>[2],'book-genre'=>[12],'book-language'=>[21],'book-author'=>[31,32]],
    104=>['book-series'=>[3],'book-genre'=>[13],'book-language'=>[21],'book-author'=>[32]],
    105=>['book-series'=>[4],'book-language'=>[21]],
    106=>['book-series'=>[4],'book-language'=>[21]],
    107=>['book-series'=>[5],'book-language'=>[21]]
];
$profiles=[1=>[10,11],2=>[10,11,12],3=>[10,13],5=>[]];
function taxonomy_exists($tax){global $terms;return isset($terms[$tax]);}
function post_type_exists($type){return $type==='book';}
function get_terms($args){global $terms;return array_values(array_filter($terms[$args['taxonomy']]??[],fn($t)=>empty($args['slug'])||in_array($t->slug,$args['slug'],true)));}
function get_term($id,$taxonomy){global $terms;return $terms[$taxonomy][$id]??null;}
function get_term_by($field,$value,$taxonomy){foreach(get_terms(['taxonomy'=>$taxonomy]) as $t)if($t->$field===$value)return $t;return false;}
function get_ancestors($id,$tax,$type){$out=[];while(($term=get_term($id,$tax))&&$term->parent){$out[]=$term->parent;$id=$term->parent;}return $out;}
function get_posts($args){global $posts;check($args['has_password']===false && $args['post_status']==='publish','book visibility must be constrained in the query');return array_values($posts);}
function get_the_terms($id,$tax){global $assign;return array_map(fn($i)=>get_term($i,$tax),$assign[$id][$tax]??[]);}
function get_the_title($post){return $post->post_title;}
function get_permalink($id){return '/book/'.$id;}
function get_term_link($term){return '/series/'.$term->slug;}
function get_term_meta($id,$key,$single){return $id===1 ? (['_modfarm_marketing_hook'=>'Beyond the stars','_modfarm_marketing_discovery_label'=>'Frontier & space adventure','_modfarm_marketing_pitch'=>'The frontier pitch.','_modfarm_marketing_about_series'=>'A reader-focused overview.'][$key]??'') : '';}
function wpautop($s){return $s ? '<p>'.$s.'</p>' : '';}
function wp_kses_post($s){return $s;}
function modfarm_bms_get_public_series_coverage($id,$filters){check($filters['featured']===true,'Only featured public praise');return $id===1?[['title'=>'Award recognition','quote'=>'','attribution'=>'Award jury']]:[];}
function get_post_meta($id,$key,$single){if($key==='series_position')return $id===102?'2':'1';if($key==='publication_date')return $id===107?'2030-01-01':'2023-01-01';return '';}
function modfarm_bms_world_id($id){return in_array($id,[1,2],true)?51:0;}
function modfarm_get_series_genre_profile($id){global $profiles;$ids=$profiles[$id]??[];$primary=$ids?get_term(end($ids),'book-genre'):null;return ['accepted_genres'=>array_map(fn($id)=>['slug'=>get_term($id,'book-genre')->slug],$ids),'primary_genre_slug'=>$primary->slug??'','primary_genre'=>$primary->name??''];}
function modfarm_world_bible_public($id){return ['overview'=>$id===1?'Public lore':'','elements'=>[['internal_notes'=>'SECRET']]];}
function modfarm_data_layer_get_term_image($term,$keys){return '';}
function modfarm_book_cover_url($id,$source,$fallback=true){return '';}
function sanitize_title($s){return strtolower(preg_replace('/[^a-zA-Z0-9-]/','-',$s));}
function sanitize_text_field($s){return strip_tags($s);}
function sanitize_hex_color($s){return preg_match('/^#[0-9a-f]{6}$/i',$s)?$s:'';}
function is_wp_error($v){return false;}
function __($s,...$args){return $s;}
function _n($s,$p,$n,...$args){return $n===1?$s:$p;}
function number_format_i18n($n){return (string)$n;}
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function esc_html($s){return esc_attr($s);}
function esc_url($s){return esc_attr($s);}
function esc_html__($s,...$args){return esc_html($s);}
function esc_attr__($s,...$args){return esc_attr($s);}
function wp_strip_all_tags($s,$breaks=false){return strip_tags($s);}
function strip_shortcodes($s){return $s;}
function wp_trim_words($s,$n){return implode(' ',array_slice(explode(' ',$s),0,$n));}
function current_time($format){return '2026-12-27';}
function wp_unique_id($prefix){static $i=0;return $prefix.++$i;}
function get_block_wrapper_attributes($a){return 'class="'.esc_attr($a['class']).'" style="'.esc_attr($a['style']).'"';}
function add_action(...$args){}
require dirname(__DIR__).'/modfarm-theme/modfarm-theme/blocks/series-explorer/render.php';

$catalog=modfarm_se_catalog([]);
check(count($catalog)===4&&!isset($catalog['secret']),'Private and password-protected books excluded');
$groups=modfarm_se_groups($catalog,['groupBy'=>'genre']);
check(count($groups['genre-sf']['items'])===3&&isset($groups['other']),'Root grouping rolls descendants together and retains unclassified');
$branch=modfarm_se_catalog(['genreLevel'=>'branch','genreScope'=>'sf']);
$groups=modfarm_se_groups($branch,['groupBy'=>'genre']);
check(count($groups['genre-military-sf']['items'])===2&&count($groups['genre-apocalyptic']['items'])===1,'Group by branches within SF');
$military=modfarm_se_catalog(['genreScope'=>'military-sf']);
check(count($military)===2,'Genre filtering uses accepted classifications including hierarchy');
$groups=modfarm_se_groups($catalog,['groupBy'=>'world']);
check(count($groups['world-frontier']['items'])===2,'Shared world grouping');
$groups=modfarm_se_groups($catalog,['groupBy'=>'language']);
check(count($groups['language-fr']['items'])===1&&modfarm_se_first_book($groups['language-fr']['items'][0]['books'],'2026-12-27')['id']===102,'Language-group starting book is language-scoped');
check(count(modfarm_se_catalog(['languageScope'=>'fr','authorScope'=>'b-author']))===0,'Filters match on the same published book');
check(modfarm_se_first_book($catalog['future']['books'],'2026-12-27')===null,'Upcoming books are not a starting recommendation');
check(modfarm_se_catalog(['source'=>'selected','seriesSlugs'=>[]])===[],'Empty selection does not become all series');
$manual=modfarm_se_catalog(['source'=>'selected','seriesSlugs'=>['iron-dawn','fleet'],'sortBy'=>'manual']);
check(array_keys($manual)===['iron-dawn','fleet'],'Selected manual ordering');
$groups=modfarm_se_groups($catalog,['groupBy'=>'custom','customGroups'=>[['name'=>'Action','series'=>['fleet','iron-dawn','fleet']],['name'=>'Space','series'=>['fleet']]]]);
check(count($groups['custom-0']['items'])===2&&count($groups['custom-1']['items'])===1&&count($groups['other']['items'])===2,'Custom groups deduplicate within each group; allow overlap; keep remainder');

$series_groups=modfarm_se_groups($catalog,['groupBy'=>'series']);
$label_config=['navPrimaryLabel'=>'discovery','navSecondaryLabel'=>'series'];
check(modfarm_se_nav_labels($series_groups['series-fleet'],[])===['primary'=>'The Fleet','secondary'=>''],'Old title-only navigation unchanged');
check(modfarm_se_nav_labels($series_groups['series-fleet'],$label_config)===['primary'=>'Frontier & space adventure','secondary'=>'The Fleet'],'Discovery-primary and title-secondary');
check(modfarm_se_nav_labels($series_groups['series-iron-dawn'],$label_config)===['primary'=>'Near future','secondary'=>'Iron Dawn'],'Missing discovery label falls back to classification');
check(modfarm_se_nav_labels($series_groups['series-future'],$label_config)===['primary'=>'Future Series','secondary'=>''],'Unclassified and missing label fall back to series name without duplicate');
check(modfarm_se_nav_labels($series_groups['series-fleet'],['navPrimaryLabel'=>'series','navSecondaryLabel'=>'hook'])===['primary'=>'The Fleet','secondary'=>'Beyond the stars'],'Marketing hook secondary');
check(modfarm_se_nav_labels($series_groups['series-fleet'],['navPrimaryLabel'=>'pitch','navSecondaryLabel'=>'none'])===['primary'=>'The frontier pitch.','secondary'=>''],'Short pitch primary, no secondary');
check(modfarm_se_nav_labels($series_groups['series-iron-dawn'],['navPrimaryLabel'=>'subgenre','navSecondaryLabel'=>'series'])===['primary'=>'Near future','secondary'=>'Iron Dawn'],'Subgenre navigation');
check(modfarm_se_nav_labels($series_groups['series-fleet'],['navPrimaryLabel'=>'unknown','navSecondaryLabel'=>'unknown'])===['primary'=>'The Fleet','secondary'=>''],'Unknown sources use safe defaults');
$custom=modfarm_se_groups($catalog,['groupBy'=>'custom','customGroups'=>[['name'=>'Action','subtitle'=>'Larger conflicts','series'=>['fleet','iron-dawn']],['name'=>'Space','series'=>['fleet']]]]);
check(modfarm_se_nav_labels($custom['custom-0'],[])===['primary'=>'Action','secondary'=>'Larger conflicts'],'Legacy custom group subtitle retained');
check(modfarm_se_nav_labels($custom['custom-0'],$label_config)===['primary'=>'Action','secondary'=>'Larger conflicts'],'Multi-series labels use group-owned content, not a member');
check(modfarm_se_nav_labels($custom['other'],$label_config)===['primary'=>'Other series','secondary'=>''],'Other group is not renamed after a member');
$multi=modfarm_se_groups($branch,['groupBy'=>'genre']);
check(modfarm_se_nav_labels($multi['genre-military-sf'],['navPrimaryLabel'=>'genre','navSecondaryLabel'=>'hook'])===['primary'=>'Military SF','secondary'=>''],'Multi-series genre group remains taxonomy-driven');

$html='';
foreach (['showcase','carousel','directory','gallery'] as $layout) {
    $markup=modfarm_render_series_explorer_block(['layout'=>$layout,'groupBy'=>'genre','genreLevel'=>'branch','perView'=>1,'showWorld'=>true]);
    check(str_contains($markup,'mfse--'.$layout)&&str_contains($markup,'The Fleet'),'All four layouts render real catalog data');
    check(!str_contains($markup,'Secret Series')&&!str_contains($markup,'SECRET'),'No private books or world notes');
    check(str_contains($markup,'Public lore'),'Published world overview');
    check(!str_contains($markup,'mfse-group-name'),'No redundant group heading');
    check(str_contains($markup,'<select data-mfse-group-select aria-label="Browse series by group">'),'Dropdown is accessible without a visible label');
    check(!str_contains($markup,'>Browse series by group<'),'No visible dropdown heading');
    $html.=$markup;
}
$full=modfarm_se_card($catalog['fleet'],['descriptionMode'=>'short','descriptionWords'=>1,'showPraise'=>true,'showAbout'=>true],'showcase');
check(str_contains($full,'Veterans defend the frontier.')&&str_contains($full,'Award recognition')&&str_contains($full,'A reader-focused overview.'),'Untruncated legacy full description, praise and About');
$hook=modfarm_se_card($catalog['fleet'],['descriptionMode'=>'hook','showHook'=>true],'showcase');
check(substr_count($hook,'Beyond the stars')===1&&!str_contains($hook,'Veterans defend'),'Hook not repeated');
$pitch=modfarm_se_card($catalog['fleet'],['descriptionMode'=>'pitch','showHook'=>false],'showcase');
check(str_contains($pitch,'The frontier pitch.')&&!str_contains($pitch,'Beyond the stars'),'Exact curated pitch');
$html.=modfarm_render_series_explorer_block(['layout'=>'showcase','groupBy'=>'genre','genreLevel'=>'branch','mobileNav'=>'accordion']);

$adaptive=['layout'=>'showcase','groupBy'=>'series','navPrimaryLabel'=>'discovery','navSecondaryLabel'=>'series','showGroupCount'=>false,'navPrimaryFont'=>'heading','navSecondaryFont'=>'body','navPrimaryWeight'=>'700','navSecondaryWeight'=>'400','navPrimaryScale'=>145,'navSecondaryScale'=>90];
$accordion_markup=modfarm_render_series_explorer_block($adaptive+['mobileNav'=>'accordion']);
$dropdown_markup=modfarm_render_series_explorer_block($adaptive+['mobileNav'=>'select']);
check(substr_count($accordion_markup,'class="mfse-nav-primary">Frontier &amp; space adventure</span>')===2,'Tabs and accordion share properly escaped primary label');
check(substr_count($accordion_markup,'class="mfse-nav-secondary">The Fleet</small>')===2,'Tabs and accordion share secondary label');
check(str_contains($dropdown_markup,'>Frontier &amp; space adventure — The Fleet</option>'),'Native dropdown uses both labels');
check(!str_contains($accordion_markup,'mfse-nav-count')&&!str_contains($dropdown_markup,'>Browse series by group<'),'Group count independently hidden, no redundant heading');
check(str_contains($accordion_markup,'--mfse-nav-primary-font:var(--mf-heading-font,inherit);') && str_contains($accordion_markup,'--mfse-nav-secondary-font:var(--mf-body-font,inherit);') && str_contains($accordion_markup,'--mfse-nav-primary-size:145%;') && str_contains($accordion_markup,'--mfse-nav-primary-weight:700;'),'Independent site typography roles, relative sizes and weights');
$html.=$accordion_markup.$dropdown_markup;
if(isset($argv[1])) file_put_contents($argv[1],$html);
echo "Series Explorer PHP tests passed.\n";


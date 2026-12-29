<?php
/** Run: php tests/series-feature.php [fixture-html-path] */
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
function get_the_title($post=null){global $posts;return $post instanceof WP_Post?$post->post_title:($posts[$post?:get_the_ID()]->post_title??"");}
function get_permalink($id){return '/book/'.$id;}
function get_term_link($term){return '/series/'.$term->slug;}
function get_term_meta($id,$key,$single){return $id===1 ? (['_modfarm_marketing_hook'=>'Beyond the stars','_modfarm_marketing_discovery_label'=>'Frontier & space adventure','_modfarm_marketing_pitch'=>'The frontier pitch.','_modfarm_marketing_about_series'=>'A reader-focused overview.','archive_display_hero'=>1,'archive_show_title'=>1,'archive_books_in_row'=>'50%','archive_hero_image'=>22][$key]??'') : '';}
function wpautop($s){return $s ? '<p>'.$s.'</p>' : '';}
function wp_kses_post($s){return strip_tags($s,'<p><strong><em><a><blockquote>');}
function modfarm_bms_get_public_series_coverage($id,$filters){check($filters['featured']===true,'Only featured public praise');return $id===1?[['title'=>'Award recognition','quote'=>'','attribution'=>'Award jury']]:[];}
function get_post_meta($id,$key,$single){if($key==='cover_ebook')return 'https://example.com/cover-'.$id.'.jpg';if($key==='series_position')return $id===102?'2':'1';if($key==='publication_date')return $id===107?'2030-01-01':'2023-01-01';return '';}
function modfarm_bms_world_id($id){return in_array($id,[1,2],true)?51:0;}
function modfarm_get_series_genre_profile($id){global $profiles;$ids=$profiles[$id]??[];$primary=$ids?get_term(end($ids),'book-genre'):null;return ['accepted_genres'=>array_map(fn($id)=>['slug'=>get_term($id,'book-genre')->slug],$ids),'primary_genre_slug'=>$primary->slug??'','primary_genre'=>$primary->name??''];}
function modfarm_world_bible_public($id,$through=0){check($through===0,'Spoiler ceiling must be zero');return ['overview'=>$id===1?'Public lore':'','elements'=>$id===1?[['id'=>'entry-1','name'=>'The Captain','type'=>'character','summary'=>'Leader of the Fleet','description'=>'Detailed public character history','image_id'=>0],['id'=>'entry-2','name'=>'The Frontier','type'=>'location','summary'=>'A distant region','image_id'=>0]]:[]];}
function modfarm_data_layer_get_term_image($term,$keys){return $term->term_id===1?'https://example.com/'.($keys[0]==='archive_hero_image'?'hero':'series').'.jpg':'';}
function modfarm_book_cover_url($id,$source,$fallback=true){return 'https://example.com/cover-'.$id.'.jpg';}
function sanitize_title($s){return strtolower(preg_replace('/[^a-zA-Z0-9-]/','-',$s));}
function sanitize_text_field($s){return strip_tags($s);}
function sanitize_hex_color($s){return preg_match('/^#[0-9a-f]{6}$/i',$s)?$s:'';}
function is_wp_error($v){return false;}
function __($s,...$args){return $s;}
function _n($s,$p,$n,...$args){return $n===1?$s:$p;}
function number_format_i18n($n){return (string)$n;}
function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function esc_html($s){return esc_attr($s);}
function esc_url($s,$protocols=[]){return preg_match('~^(https?://|/|#)~',(string)$s)?esc_attr($s):'';}
function esc_html__($s,...$args){return esc_html($s);}
function esc_attr__($s,...$args){return esc_attr($s);}
function wp_strip_all_tags($s,$breaks=false){return strip_tags($s);}
function strip_shortcodes($s){return $s;}
function wp_trim_words($s,$n){return implode(' ',array_slice(explode(' ',$s),0,$n));}
function current_time($format){return '2026-12-27';}
function wp_unique_id($prefix){static $i=0;return $prefix.++$i;}
function get_block_wrapper_attributes($a){return 'class="'.esc_attr($a['class']).'" style="'.esc_attr($a['style']).'"';}
function add_action(...$args){}

function absint($v){return abs((int)$v);}
function get_queried_object(){return $GLOBALS['queried']??null;}
function get_queried_object_id(){return $GLOBALS['query_id']??0;}
function get_post_type($id){return isset($GLOBALS['posts'][$id])?'book':'page';}
function get_post_status($id){return $GLOBALS['posts'][$id]->post_status??'';}
function get_post_field($key,$id){return $GLOBALS['posts'][$id]->$key??'';}
function is_singular($type){return !empty($GLOBALS['query_id']);}
function get_template_directory(){return dirname(__DIR__).'/modfarm-theme/modfarm-theme';}
function get_option($key,$default=[]){return $default;}
function wp_parse_args($a,$b){return array_merge($b,$a);}
function wp_parse_url($u){return parse_url($u);}
function get_query_var($key){return 0;}
function is_post_type_archive($type=null){return false;}
function sanitize_html_class($s){return preg_replace('/[^a-zA-Z0-9_-]/','',$s);}
function sanitize_key($s){return strtolower(sanitize_html_class($s));}
function get_the_post_thumbnail_url($id,$size){return '';}
function modfarm_bms_get_series_publication($id){return ['status'=>'ongoing'];}
function modfarm_series_comparables_document($id){return ['id'=>$id];}
function modfarm_public_comparables($document){return $document['id']===1?[['target_name'=>'Space Adventures','relationship'=>'similar','why'=>'Military action','distinction'=>'A different setting']]:[];}
function get_the_ID(){return $GLOBALS['fixture_post_id']??0;}
function wp_reset_postdata(){$GLOBALS['fixture_post_id']=0;}
function wp_get_attachment_image($id,$size,$icon,$attrs){return '<img src="https://example.com/world.jpg" alt="">';}
function modfarm_render_book_card($card){
    $GLOBALS['rendered_cards'][]=$card;
    echo '<article class="mfb-card"><a href="'.esc_url($card['permalink']).'"><img src="'.esc_url($card['image_url']).'" alt="'.esc_attr($card['title']).'"></a>'.($card['show_title']?esc_html($card['title']):'').'</article>';
}
class WP_Query {
    private $ids; private $i=0;
    function __construct($args){
        check($args['post_status']==='publish'&&$args['has_password']===false,'Embedded book list is public-only');
        check($args['orderby']==='post__in'&&!isset($args['meta_key']),'Exact catalog order including books without dates');
        check($args['tax_query'][0]['include_children']===false,'No inherited child Series books');
        $this->ids=$args['post__in'];
    }
    function have_posts(){return $this->i<count($this->ids);}
    function the_post(){$GLOBALS['fixture_post_id']=$this->ids[$this->i++];}
}
require get_template_directory().'/blocks/series-feature/render.php';
$contract=modfarm_sf_contract();
$metadata=json_decode(file_get_contents(get_template_directory().'/blocks/series-feature/block.json'),true);
check($metadata['attributes']['regions']['default']===$contract['presets']['series-intro']['regions'],'Preset default is the registered default');
$base=['source'=>'selected','seriesSlugs'=>['fleet']];
$default=modfarm_render_series_feature_block($base);
check(substr_count($default,'class="mfsf-title"')===1&&str_contains($default,'Beyond the stars')&&str_contains($default,'Veterans defend the frontier.'),'Introduction shows title once, hook and full description');
check(str_contains($default,'Award recognition')&&str_contains($default,'Award jury'),'Featured praise with credit');
check(str_contains($default,'Frontier &amp; space adventure')&&str_contains($default,'2 books')&&str_contains($default,'Ongoing'),'Dynamic reader classification, catalog count and status');
check(str_contains($default,'/book/101')&&str_contains($default,'/series/fleet'),'Landing page reader actions');
check(!str_contains($default,'Browse series by group'),'No unrequested group heading');
$GLOBALS['queried']=$terms['book-series'][1];
$auto=modfarm_render_series_feature_block([]);
check(str_contains($auto,'The Fleet')&&!str_contains($auto,'Explore series'),'Auto Series archive resolves context and suppresses self link');
$GLOBALS['queried']=null;
$book=modfarm_render_series_feature_block([], '', (object)['context'=>['postId'=>101]]);
check(str_contains($book,'The Fleet'),'Automatic Book with exactly one Series');
check(modfarm_render_series_feature_block([])===''&&modfarm_render_series_feature_block(['source'=>'selected','seriesSlugs'=>['secret']])==='','No unrelated or restricted Series fallback');
$multiple=modfarm_render_series_feature_block(['source'=>'selected','seriesSlugs'=>['iron-dawn','fleet']]);
check(strpos($multiple,'data-series="iron-dawn"')<strpos($multiple,'data-series="fleet"'),'Manual Series order preserved');
$all=modfarm_render_series_feature_block(['source'=>'all']);
check(substr_count($all,'data-series=')===4&&!str_contains($all,'Secret Series'),'All only renders public catalog');
$overlay=modfarm_render_series_feature_block($base+['layout'=>'overlay','regions'=>$contract['presets']['world']['regions']]);
check(substr_count($overlay,'hero.jpg')===1&&str_contains($overlay,'mfsf-backdrop')&&str_contains($overlay,'Public lore'),'Overlay artwork once and world overview');
check(str_contains($overlay,'The Captain')&&!str_contains($overlay,'Detailed public character history'),'Default World summary only');
$rich=modfarm_render_series_feature_block($base+['regions'=>['left'=>[['type'=>'title'],['type'=>'title'],['type'=>'description','source'=>'hook'],['type'=>'description','source'=>'hook'],['type'=>'text','html'=>'<strong>Custom message</strong>'],['type'=>'comparables']], 'right'=>[['type'=>'world-elements','kind'=>'selected','series'=>'fleet','ids'=>['entry-2','entry-1','nonpublic'],'detail'=>'full'],['type'=>'actions','start'=>false,'series'=>false,'customLabel'=>'Side stories','customUrl'=>'/side-stories']]],'regionStyles'=>['left'=>['background'=>'var(--mf-primary, #336699)','text'=>'#ffffff','align'=>'left']]]);
check(substr_count($rich,'class="mfsf-title"')===1&&substr_count($rich,'Beyond the stars')===1,'Duplicate title and description suppressed');
check(str_contains($rich,'Custom message')&&str_contains($rich,'Space Adventures')&&str_contains($rich,'Side stories'),'Rich custom text, public comparables and custom action');
check(strpos($rich,'The Frontier</h3>')<strpos($rich,'The Captain</h3>')&&str_contains($rich,'Detailed public character history'),'Ordered handpicked public entries and full detail');
check(!str_contains($rich,'nonpublic')&&strpos($rich,'background-color:var(--mf-primary, #336699)')!==false,'Stale entries omitted and region palette accepted');
$empty=modfarm_render_series_feature_block($base+['regions'=>['right'=>[['type'=>'world-elements','kind'=>'selected','series'=>'iron-dawn','ids'=>['entry-1']]]]]);
check($empty==='','Handpicked World references never leak into another Series');
$books=modfarm_render_series_feature_block($base+['regions'=>['left'=>[['type'=>'title']],'right'=>[['type'=>'unknown']],'bottom'=>[['type'=>'books','columns'=>6]]]]);
check(str_contains($books,'mfsf-single-column')&&!str_contains($books,'mfs-archive-hero'),'Empty columns collapse and embedded books have no extra archive banner');
check(array_column($GLOBALS['rendered_cards'],'id')===[101,102]&&$GLOBALS['rendered_cards'][0]['show_title']===false,'Embedded covers use public reading order and local style rather than archive flags');
check(str_contains($books,'--mfb-cols:6'),'Local book column count');
check(modfarm_sf_region_color('red;position:fixed')==='','Reject CSS injection');
check(modfarm_render_series_feature_block($base+['regions'=>[]])==='','Explicit empty regions stay empty');
if (!empty($argv[1])) {
    $css=file_get_contents(get_template_directory().'/assets/css/book-cards.css').file_get_contents(get_template_directory().'/blocks/series-feature/style.css');
    file_put_contents($argv[1],'<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{margin:20px;font:16px sans-serif}img{max-width:100%}h2{font-size:2.2rem}.wp-element-button{background:#35485a;color:white}</style><style>'.$css.'</style>'.$default.$overlay.$rich.$books.$multiple);
}
echo "Series Feature checks passed.\n";

<?php
/** Rendering contract: public BMS data only, contextual Book, safe presentation. */
define( 'ABSPATH', __DIR__ );
class WP_Term { public $term_id = 20; public $taxonomy = 'book-series'; public $name = 'Test Series'; }
function get_term($id, $taxonomy) { return 20 === $id ? new WP_Term() : null; }
function is_tax($taxonomy) { return $GLOBALS['series_archive'] ?? false; }
function do_action($name, ...$args) { $GLOBALS['presented'][] = $args; }
function get_permalink($id) { return 'https://example.test/book/'; }
function get_the_title($id) { return 'Volume One'; }
function modfarm_bms_get_public_series_coverage($id) { check(20 === $id, 'Wrong Series'); return $GLOBALS['entries']; }
function check( $ok, $message ) { if ( ! $ok ) throw new Exception( $message ); }
function absint( $v ) { return abs( (int) $v ); }
function esc_html( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES ); }
function esc_attr( $v ) { return esc_html( $v ); }
function __( $v, $domain = '' ) { return $v; }
function esc_html__( $v, $domain = '' ) { return esc_html( $v ); }
function esc_attr__( $v, $domain = '' ) { return esc_attr( $v ); }
function esc_url( $url, $protocols = array() ) { return preg_match( '~^https?://~i', $url ) ? esc_attr( $url ) : ''; }
function sanitize_text_field( $v ) { return strip_tags( $v ); }
function wpautop( $v ) { return '<p>' . str_replace( "\n\n", '</p><p>', $v ) . '</p>'; }
function wp_unique_id( $prefix ) { static $id=0; return $prefix . ++$id; }
function get_block_wrapper_attributes( $attrs ) { return 'class="wp-block-modfarm-reviews-coverage alignfull ' . esc_attr( $attrs['class'] ) . '" style="' . esc_attr( $attrs['style'] ) . '"'; }
function get_post_type( $id ) { return 10 === $id ? 'book' : 'page'; }
function get_post_status( $id ) { return $GLOBALS['status']; }
function get_post_field( $field, $id ) { return $GLOBALS['password']; }
function get_post_meta() { throw new Exception( 'Renderer read raw metadata' ); }
function is_singular( $type ) { return $GLOBALS['singular']; }
function get_queried_object_id() { return $GLOBALS['query_id'] ?? 10; }
function get_the_ID() { return 10; }
function get_option( $key ) { return 'F j, Y'; }
function wp_date( $format, $time, $zone = null ) { return ( new DateTimeImmutable( '@' . $time ) )->setTimezone( $zone ?: new DateTimeZone( 'UTC' ) )->format( $format ); }
function modfarm_bms_coverage_types() { return array( 'author-endorsement'=>'Author endorsement', 'reader-review'=>'Reader review', 'editorial-review'=>'Editorial review', 'media-coverage'=>'Article / feature', 'interview'=>'Interview', 'award'=>'Award recognition', 'comparison-blurb'=>'Comparison / blurb', 'other'=>'Other' ); }
function modfarm_bms_get_public_coverage( $id ) { check( 10 === $id, 'Wrong source Book' ); $GLOBALS['reads']++; return $GLOBALS['entries']; }
require __DIR__ . '/../modfarm-theme/modfarm-theme/blocks/reviews-coverage/render.php';
$GLOBALS['reads']=0; $GLOBALS['status']='publish'; $GLOBALS['password']=''; $GLOBALS['singular']=false;
$GLOBALS['entries']=array(
    array( 'id'=>'one', 'title'=>'An extraordinary journey', 'quote'=>"An unforgettable journey into the unknown.\n\nA world that stays with you long after the final page.", 'attribution'=>'I. M. Author', 'attribution_detail'=>'Bestselling science fiction author', 'coverage_type'=>'author-endorsement', 'source_url'=>'https://example.com/review', 'coverage_date'=>'2026-12-14', 'featured'=>true ),
    array( 'id'=>'two', 'title'=>'Could not put it down', 'quote'=>'The characters made this story for me.', 'attribution'=>'A reader', 'coverage_type'=>'reader-review', 'featured'=>false ),
    array( 'id'=>'three', 'title'=>'An interview with the author', 'quote'=>'', 'attribution'=>'Example Magazine', 'coverage_type'=>'interview', 'featured'=>false ),
);
$manual=array( 'placement'=>'manual', 'bookId'=>10 );
check( '' === modfarm_render_reviews_coverage_block( array() ), 'Unrelated page invented a source Book' );
check( '' === modfarm_render_reviews_coverage_block( array( 'placement'=>'manual', 'bookId'=>11 ) ), 'Non-Book source rendered' );
$GLOBALS['status']='draft';check( '' === modfarm_render_reviews_coverage_block( $manual ), 'Draft rendered' );
$GLOBALS['status']='private';check( '' === modfarm_render_reviews_coverage_block( $manual ), 'Private rendered' );
$GLOBALS['status']='publish';$GLOBALS['password']='secret';check( '' === modfarm_render_reviews_coverage_block( $manual ), 'Protected Book rendered' );
check( 0 === $GLOBALS['reads'], 'Unavailable Book reached public API' );$GLOBALS['password']='';
$basic=modfarm_render_reviews_coverage_block( $manual );
check( str_contains( $basic, 'I. M. Author' ) && str_contains( $basic, '<blockquote' ) && str_contains( $basic, 'https://example.com/review' ), 'Quote, credit or source missing' );
$GLOBALS['singular']=true;check( str_contains( modfarm_render_reviews_coverage_block( array() ), 'I. M. Author' ), 'Automatic source failed' );$GLOBALS['singular']=false;
$context=(object) array( 'context'=>array( 'postId'=>10 ) );check( str_contains( modfarm_render_reviews_coverage_block( array(), '', $context ), 'I. M. Author' ), 'Query loop context lost' );
$r=modfarm_coverage_region_defaults();$r['id']='coverage-authors';$r['type']='author-endorsement';$r['title']='Author endorsements';$r['showDate']=true;$r['textAlign']='center';$r['width']='wide';$r['background']='#172a36';$r['text']='#ffffff';$r['accent']='#9edbea';
$reader=$r;$reader['id']='coverage-readers';$reader['title']='Reader reviews';$reader['type']='reader-review';$reader['background']='';$reader['text']='';$reader['accent']='';
$empty=$r;$empty['id']='coverage-empty';$empty['title']='Empty region';$empty['type']='award';
$attrs=$manual+array( 'regions'=>array($r,$reader,$empty), 'display'=>'tabs', 'initialRegion'=>'coverage-readers' );
$tabs=modfarm_render_reviews_coverage_block( $attrs );
check( str_contains( $tabs, 'December 14, 2026' ) && str_contains( $tabs, 'datetime="2026-12-14"' ), 'Date lost or shifted by timezone' );
check( ! str_contains( $tabs, 'Empty region' ) && str_contains( $tabs, 'data-coverage-initial="coverage-readers"' ), 'Empty tab rendered or initial region lost' );
check( str_contains( $tabs, '--mfcov-width:var(--mf-wide-width,1300px)' ) && str_contains( $tabs, '--mfcov-text-align:center' ), 'Region presentation missing' );
preg_match_all( '/ id="([^"]+)"/', $tabs.modfarm_render_reviews_coverage_block($attrs), $ids );check(count($ids[1])===count(array_unique($ids[1])), 'Multiple instances have duplicate IDs');
check( '' === modfarm_render_reviews_coverage_block( $manual+array('regions'=>array()) ), 'Intentionally empty region list rendered defaults' );
$bad=$r;$bad['type']='bogus';check(''===modfarm_render_reviews_coverage_block($manual+array('regions'=>array($bad))), 'Invalid filter broadened coverage');
$off=$r;$off['enabled']=false;check(''===modfarm_render_reviews_coverage_block($manual+array('regions'=>array($off))), 'Disabled region rendered');
$featured=$reader;$featured['featured']=true;check(''===modfarm_render_reviews_coverage_block($manual+array('regions'=>array($featured))), 'Featured filter ignored');
$noTitle=$r;$noTitle['type']='interview';$noTitle['showTitles']=false;check(str_contains(modfarm_render_reviews_coverage_block($manual+array('regions'=>array($noTitle))),'An interview with the author'), 'Title-only coverage disappeared');
$GLOBALS['entries'][0]['quote']='<script>alert(1)</script>'; $GLOBALS['entries'][0]['attribution']='<img src=x onerror=alert(1)>';$GLOBALS['entries'][0]['source_url']='javascript:alert(1)';
$safe=modfarm_render_reviews_coverage_block($manual);check(!str_contains($safe,'<script>')&&!str_contains($safe,'<img')&&!str_contains($safe,'javascript:'), 'Coverage injected markup or unsafe URL');
$GLOBALS['entries'][0]['quote']="An unforgettable journey into the unknown.\n\nA world that stays with you long after the final page.";$GLOBALS['entries'][0]['attribution']='I. M. Author';$GLOBALS['entries'][0]['source_url']='https://example.com/review';
$limit=$r;$limit['type']='all';$limit['limit']=1;$limited=modfarm_render_reviews_coverage_block($manual+array('regions'=>array($limit)));check(!str_contains($limited,'Could not put it down'), 'Region limit ignored');
$noLinks=$r;$noLinks['showSource']=false;check(!str_contains(modfarm_render_reviews_coverage_block($manual+array('regions'=>array($noLinks))),'https://example.com'), 'Source link toggle ignored');
$layouts='';foreach(array('cards','editorial','feature','compact') as $layout){$demo=$r;$demo['type']='all';$demo['layout']=$layout;$demo['title']=ucfirst($layout);$demo['columns']=4;$layouts.=modfarm_render_reviews_coverage_block($manual+array('regions'=>array($demo)));}
$seriesManual = array( 'placement'=>'manual', 'sourceKind'=>'series', 'seriesId'=>20 );
check(str_contains(modfarm_render_reviews_coverage_block($seriesManual), 'I. M. Author'), 'Manual Series source failed');
$GLOBALS['series_archive']=true;
// Test automatic archive resolution with its real term ID.
$GLOBALS['query_id']=20;
check(str_contains(modfarm_render_reviews_coverage_block(array('sourceKind'=>'series')), 'I. M. Author'), 'Automatic Series archive source failed');
$GLOBALS['series_archive']=false;$GLOBALS['query_id']=10;
check(''===modfarm_render_reviews_coverage_block(array('sourceKind'=>'invalid')), 'Unknown source broadened selection');
$GLOBALS['presented']=array();
$selection=$r;$selection['limit']=1;$selection['showSource']=false;$selection['showDate']=false;$selection['showTitles']=false;
modfarm_render_reviews_coverage_block($manual+array('regions'=>array($selection)));
$notification=$GLOBALS['presented'][0];
check('book'===$notification[0] && 10===$notification[1] && 'coverage'===$notification[2] && 1===count($notification[3]), 'Schema selection does not match rendered filter and limit');
check(!isset($notification[3][0]['source_url'],$notification[3][0]['coverage_date'],$notification[3][0]['title']), 'Hidden presentation fields leaked to schema notification');
$GLOBALS['presented']=array();
modfarm_render_reviews_coverage_block($manual+array('regions'=>array()));
check(!$GLOBALS['presented'], 'Empty block contributed schema');
$meta=json_decode(file_get_contents(__DIR__.'/../modfarm-theme/modfarm-theme/blocks/reviews-coverage/block.json'),true);check($meta['style']===$meta['editorStyle'], 'Editor and reader styles diverged');
if(in_array('--fixture',$argv,true)) {
    $css=file_get_contents(__DIR__.'/../modfarm-theme/modfarm-theme/blocks/reviews-coverage/style.css');
    echo '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{margin:0;font:18px/1.65 Arial,sans-serif;background:#f5f2ec;color:#182a35}.screen-reader-text{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}main{max-width:1300px;margin:auto}h1{padding:20px}' . $css . '</style></head><body><main><h1>Reviews & coverage · layout review</h1>' . $tabs . modfarm_render_reviews_coverage_block($attrs) . $layouts . '</main></body></html>';
} else echo "Reviews & coverage rendering: passed\n";


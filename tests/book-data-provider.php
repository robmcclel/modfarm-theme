<?php
/** Native Book presentation must be identical when only its content source changes. */
define('ABSPATH', __DIR__ . '/');
$root = dirname(__DIR__) . '/modfarm-theme/modfarm-theme';
$reads = 0; $checks = 0; $blocked = false;
function check($ok, $message) { global $checks; if (!$ok) throw new RuntimeException($message); $checks++; }
function get_template_directory() { return $GLOBALS['root']; }
function get_stylesheet_directory() { return get_template_directory(); }
function get_template_directory_uri() { return 'https://theme.invalid'; }
function get_the_ID() { if ($GLOBALS['blocked']) throw new RuntimeException('Host current post leaked'); return 42; }
function is_admin() { return false; }
function wp_enqueue_style(...$args) {}
function wp_generate_uuid4() { return 'demo-audio'; }
function wp_add_inline_script(...$args) { throw new RuntimeException('Virtual tracking script enqueue'); }
function add_action(...$args) {}
function apply_filters($name,$value,...$args) { return $value; }
function wp_audio_shortcode($attrs) { return '<audio controls src="' . esc_url($attrs['src']) . '"></audio>'; }
function esc_attr_e($s,...$args) { echo esc_attr($s); }
function __($s,...$args) { return $s; }
function esc_attr($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function esc_html($s) { return esc_attr($s); }
function esc_url($s) { return esc_attr($s); }
function sanitize_key($s) { return preg_replace('/[^a-z0-9_-]/', '', strtolower($s)); }
function sanitize_html_class($s) { return $s; }
function sanitize_hex_color($s) { return $s; }
function wp_kses_post($s) { return $s; }
function wpautop($s) { return '<p>' . $s . '</p>'; }
function wp_strip_all_tags($s) { return strip_tags($s); }
function wp_parse_args($a,$b) { return array_replace($b,$a); }
function wp_json_encode($v) { return json_encode($v); }
function wp_parse_url($v) { return parse_url($v); }
function trailingslashit($s) { return rtrim($s,'/') . '/'; }
function absint($s) { return abs((int)$s); }
function is_wp_error($s) { return false; }
function taxonomy_exists($s) { return true; }
function get_taxonomy($s) { return null; }
function current_user_can(...$args) { return false; }
function date_i18n($f,$t) { return gmdate($f,$t); }
function get_block_wrapper_attributes() { return 'class="wp-block-modfarm-book-details"'; }
function get_post_meta($id,$key,$single=true) { return live('meta',$id,$key,$single); }
function get_the_terms($id,$tax) { return live('terms',$id,$tax); }
function wp_get_post_terms($id,$tax) { return live('terms',$id,$tax); }
function get_term_link($term) { return live('term_url',$term); }
function get_post_type($id=0) { return live('post_type',$id); }
function get_the_title($id=0) { return live('title',$id); }
function mfc_smartlinks_wrap_url($url,$key) { if ($GLOBALS['blocked']) throw new RuntimeException('Virtual SmartLinks write'); return $url; }
function modfarm_book_cover_url(...$args) { return live('cover',...$args); }
function live($op,...$args) { global $reads,$blocked; if ($blocked) throw new RuntimeException('Host read leaked: '.$op); $reads++; return data($op,...$args); }
function data($op,...$args) {
    $meta = ['book_description'=>'A shared description.','short_description'=>'Short description.','publication_date'=>'2026-01-01','series_position'=>'1','kindle_url'=>'https://example.com/book'];
    switch ($op) {
        case 'meta': return $meta[$args[1]] ?? '';
        case 'has_context': return true;
        case 'terms': case 'post_terms': return [(object)['name'=>'Demo Series','slug'=>'demo','term_id'=>1]];
        case 'term_url': return '#';
        case 'post_type': return 'book';
        case 'title': return 'Demo Book';
        case 'language': return 0;
        case 'cover': return 'https://example.com/cover.webp';
        case 'series_url': return '#';
        case 'avatar': return '';
    }
    throw new RuntimeException('Unexpected operation '.$op);
}
require $root . '/inc/book-data.php';
$cases = [
    'book-cover-art'=>['modfarm_render_book_cover_art_block',[]],
    'book-page-description'=>['modfarm_render_book_page_description_block',[]],
    'book-page-short-description'=>['modfarm_render_book_page_short_description_block',['textAlign'=>'right','fontSize'=>25]],
    'book-details'=>['modfarm_render_book_details_block',['show_publication_date'=>true,'show_series_name'=>true]],
    'advanced-book-details'=>['modfarm_render_advanced_book_details_block',['rows'=>['meta:publication_date','tax:book-series'],'hideEmpty'=>true]],
    'book-author-credit'=>['modfarm_render_book_author_credit_block',[]],
    'book-page-series'=>['modfarm_render_book_page_series_block',['alignment'=>'right']],
    'format-icons'=>['modfarm_render_format_icons_block',[]],
    'book-page-buttons'=>['modfarm_render_book_page_buttons_block',['buttons'=>[['meta_key'=>'kindle_url','label'=>'Buy','type'=>'secondary']]]],
    'book-page-sales-links'=>['modfarm_render_book_page_sales_links_block',['autoDetect'=>true,'colorMode'=>'monotone']],
    'book-page-audio'=>['modfarm_render_book_page_audio_block',[]],
];
$block = (object)['context'=>['postId'=>42]];
foreach ($cases as $folder=>[$fn,$attrs]) {
    require $root . '/blocks/' . $folder . '/render.php';
    $normal = $fn($attrs,'',$block);
    $blocked = true;
    $virtual = ModFarm_Book_Data::with_provider('data',fn()=>$fn($attrs,'',$block));
    $blocked = false;
    check($normal === $virtual, $folder . ' must keep native markup and attributes');
    check(!ModFarm_Book_Data::virtual(), 'provider must not survive a render');
}
$blocked = true;
$audio = ModFarm_Book_Data::with_provider(function ($op,...$args) {
    if ($op === 'meta' && $args[1] === 'audio_sample_url') return 'https://example.com/sample.mp3';
    return data($op,...$args);
}, fn()=>modfarm_render_book_page_audio_block([], '', $block));
$blocked = false;
check(str_contains($audio, 'mfb-audio') && str_contains($audio, 'sample.mp3'), 'native audio supports virtual sample without tracking enqueue');
try {
    ModFarm_Book_Data::with_provider('data', function () {
        check(ModFarm_Book_Data::virtual(), 'scope active');
        ModFarm_Book_Data::with_provider(fn()=>'', function () { check(modfarm_book_data('meta',42,'book_description',true)==='', 'empty virtual fields authoritative'); });
        check(modfarm_book_data('meta',42,'book_description',true)==='A shared description.', 'nested scope restores provider');
        throw new RuntimeException('intentional render failure');
    });
} catch (RuntimeException $e) { check($e->getMessage()==='intentional render failure','expected render failure'); }
check(!ModFarm_Book_Data::virtual(), 'exception restores live provider');
check(modfarm_book_data('meta',42,'book_description',true)==='A shared description.', 'live reads work after exception');
require $root . '/inc/font-library.php';
$font_urls = modfarm_font_stylesheet_urls(['Source+Sans+Pro:wght@400;700','Merriweather:wght@400;700']);
check(count($font_urls)===1 && str_contains($font_urls[0],'Source+Sans+Pro%3Awght%40400%3B700'), 'shared font URLs preserve family spaces and encode Google grammar');
echo "PASS: {$checks} Book provider checks; native markup parity and scoped read isolation.\n";

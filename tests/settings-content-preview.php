<?php
/** Read-only content preview planning and replacement with WordPress adapters. */
define('ABSPATH', __DIR__);
$actions = []; $filters = []; $allowed = true; $nonce_ok = true;
function add_action($name, $fn, ...$rest) { $GLOBALS['actions'][$name] = $fn; }
function add_filter($name, $fn, ...$rest) { $GLOBALS['filters'][$name] = $fn; }
function parse_blocks($content) { return json_decode($content, true) ?: []; }
function serialize_blocks($blocks) { return json_encode($blocks); }
function modfarm_get_ppb_zone_summary_for_post(...$args) { return $GLOBALS['summary']; }
function modfarm_ppb_pattern_exists($slug) { return isset($GLOBALS['patterns'][$slug]); }
function modfarm_ppb_get_pattern_content_by_slug($slug) { return $GLOBALS['patterns'][$slug] ?? ''; }
function modfarm_find_zone_block_by_slot($blocks, $zone) {
    foreach ($blocks as $block) {
        if (($block['blockName'] ?? '') === 'modfarm/zone' && ($block['attrs']['slot'] ?? '') === $zone) return $block;
        if ($found = modfarm_find_zone_block_by_slot($block['innerBlocks'] ?? [], $zone)) return $found;
    }
    return null;
}
function modfarm_get_zone_slot_from_block_attrs($attrs) { return $attrs['slot'] ?? ''; }
function modfarm_ppb_extract_slot_payloads_from_blocks($blocks, $zone) {
    $payloads = [];
    foreach ($blocks as $block) if (($block['blockName'] ?? '') === 'modfarm/content-slot') $payloads[$block['attrs']['slot']] = $block['innerBlocks'];
    return $payloads;
}
function modfarm_ppb_hydrate_empty_slots_in_blocks($blocks, $payloads, &$changed) {
    foreach ($blocks as &$block) if (($block['blockName'] ?? '') === 'modfarm/content-slot' && empty($block['innerBlocks'])) {
        $slot = $block['attrs']['slot'];
        if (isset($payloads[$slot])) { $block['innerBlocks'] = $payloads[$slot]; $changed = true; }
    }
    return $blocks;
}
function modfarm_ppb_get_local_chrome_override_slug($id, $zone) { return $GLOBALS['local'][$zone] ?? ''; }
function absint($value) { return abs((int) $value); }
function current_user_can(...$args) { return $GLOBALS['allowed']; }
function wp_verify_nonce($nonce, $action) { return $GLOBALS['nonce_ok'] && ($GLOBALS['expected_action'] ?? $action) === $action; }
function wp_unslash($value) { return $value; }
function sanitize_text_field($value) { return $value; }
function is_singular() { return true; }
function get_queried_object_id() { return $GLOBALS['query_id']; }
function wp_die($message, ...$args) { throw new RuntimeException($message); }
function nocache_headers() { $GLOBALS['no_cache'] = true; }
function show_admin_bar($show) { $GLOBALS['admin_bar'] = $show; }
function get_post($id) { return $GLOBALS['posts'][$id]; }
function get_the_ID() { return $GLOBALS['render_id']; }
function in_the_loop() { return true; }
function is_main_query() { return true; }
require __DIR__.'/../modfarm-theme/modfarm-theme/inc/settings-content-preview.php';
function check($value, $label) { if (!$value) throw new RuntimeException($label); echo "PASS: $label\n"; }
$paragraph = ['blockName'=>'core/paragraph','attrs'=>[],'innerBlocks'=>[],'innerHTML'=>'Authored copy','innerContent'=>['Authored copy']];
$slot = ['blockName'=>'modfarm/content-slot','attrs'=>['slot'=>'main'],'innerBlocks'=>[$paragraph],'innerContent'=>[null]];
$body = ['blockName'=>'modfarm/zone','attrs'=>['slot'=>'body','pattern'=>'old'],'innerBlocks'=>[$slot,$paragraph],'innerContent'=>[null,null]];
$header = ['blockName'=>'modfarm/zone','attrs'=>['slot'=>'header','pattern'=>'old','locked'=>true],'innerBlocks'=>[$paragraph],'innerContent'=>[null]];
$post = (object) ['ID'=>10,'post_type'=>'page','post_content'=>serialize_blocks([$header,$body,$paragraph])];
$posts = [10=>$post]; $original = $post->post_content;
$summary = ['content_state'=>'Zoned','layout_mode'=>'Full PPB'];
$patterns = ['new'=>serialize_blocks([array_merge($slot,['innerBlocks'=>[]])]),'clear'=>'[]'];
$plan = modfarm_settings_content_preview_plan($post, []);
check(!$plan['replacements'] && !$plan['chrome'], 'Initial selection retains the actual saved layout');
check(modfarm_settings_content_preview_replace($original, []) === $original, 'Baseline content remains byte-for-byte intact');
$plan = modfarm_settings_content_preview_plan($post, ['header'=>'new','body'=>'new']);
check(!isset($plan['replacements']['header']), 'Locked headers remain unchanged');
check(str_contains(implode(' ', $plan['messages']), 'outside matching Content Slots'), 'Body replacement explains possible content removal');
$result = parse_blocks(modfarm_settings_content_preview_replace($original, $plan['replacements']));
check($result[0] === $header && $result[2] === $paragraph, 'Other zones and surrounding blocks are preserved');
check($result[1]['innerBlocks'][0]['innerBlocks'][0] === $paragraph, 'Matching Content Slot keeps authored copy');
check(count($result[1]['innerBlocks']) === 1, 'Preview represents removal of non-slot body blocks honestly');
$clear = modfarm_settings_content_preview_plan($post, ['body'=>'clear']);
$result = parse_blocks(modfarm_settings_content_preview_replace($original, $clear['replacements']));
check(!$result[1]['innerBlocks'], 'Empty replacement visibly clears the proposed body only');
check($post->post_content === $original, 'Preview makes no persistent content changes');
$summary = ['content_state'=>'Plain','layout_mode'=>'Hybrid'];
$plan = modfarm_settings_content_preview_plan($post, ['body'=>'clear','footer'=>'new']);
check(!$plan['replacements'] && $plan['chrome'] === ['footer'=>'new'], 'Hybrid body is retained while footer defaults preview changes');
$local = ['footer'=>'custom'];
$plan = modfarm_settings_content_preview_plan($post, ['footer'=>'new']);
check(!$plan['chrome'], 'Local Hybrid overrides retain precedence');
$local = [];
$_GET = ['mf_settings_preview'=>10,'mf_settings_nonce'=>'valid','mf_settings_patterns'=>json_encode(['footer'=>'new'])];
$query_id = 10; $render_id = 10;
$allowed = false;
try { modfarm_settings_content_preview_request(); throw new LogicException('Expected denial'); } catch (RuntimeException $e) { check(!$filters, 'Unauthorized live previews install no overrides'); }
$allowed = true; $nonce_ok = false;
try { modfarm_settings_content_preview_request(); throw new LogicException('Expected denial'); } catch (RuntimeException $e) { check(!$filters, 'Invalid nonces install no overrides'); }
$nonce_ok = true; $query_id = 20;
try { modfarm_settings_content_preview_request(); throw new LogicException('Expected denial'); } catch (RuntimeException $e) { check(!$filters, 'Preview cannot target a different queried item'); }
$query_id = 10;
modfarm_settings_content_preview_request();
check($no_cache && $admin_bar === false, 'Live preview disables caching and hides admin chrome');
$chrome = $filters['modfarm_ppb_hybrid_chrome_slugs'];
check($chrome(['footer'=>'old'],10)['footer'] === 'new', 'Preview overrides the selected item only');
check($chrome(['footer'=>'old'],20)['footer'] === 'old', 'Other items retain their layout');

function modfarm_ppb_local_chrome_override_meta_keys() { return ['header'=>'header','footer'=>'footer']; }
function wp_slash($value) { return $value; }
function is_wp_error($value) { return false; }
function wp_update_post($data, $return_error) {
    $GLOBALS['posts'][$data['ID']]->post_content = $data['post_content'];
    return $data['ID'];
}
function wp_send_json_error($data, $status) { throw new RuntimeException($data['message'], $status); }
function wp_send_json_success() { throw new RuntimeException('OK', 200); }

$summary = ['content_state'=>'Zoned','layout_mode'=>'Full PPB'];
$post->post_status = 'publish';
$post->post_modified_gmt = '2026-12-05 18:00:00';
$posts[11] = clone $post;
$posts[11]->ID = 11;
$proposal = ['body'=>'new'];
$plan = modfarm_settings_content_preview_plan($post, $proposal, true);
$expected_action = modfarm_settings_layout_apply_action($post, $plan);
$_POST = ['sampleId'=>'11','nonce'=>'valid','patterns'=>json_encode($proposal)];
try { modfarm_ajax_settings_layout_apply(); } catch (RuntimeException $e) {
    check($e->getCode() === 409 && $posts[11]->post_content === $original, 'A preview cannot apply to a different item');
}
$_POST['sampleId'] = '10';
$post->post_modified_gmt = '2026-12-05 19:00:00';
try { modfarm_ajax_settings_layout_apply(); } catch (RuntimeException $e) {
    check($e->getCode() === 409 && $post->post_content === $original, 'An intervening edit invalidates the preview');
}
$expected_action = modfarm_settings_layout_apply_action($post, $plan);
try { modfarm_ajax_settings_layout_apply(); } catch (RuntimeException $e) {
    check($e->getCode() === 200, 'The current preview can be applied');
}
check($post->post_content === modfarm_settings_content_preview_replace($original, $plan['replacements']), 'Apply saves the previewed block layout');
check($posts[11]->post_content === $original, 'Apply leaves other items alone');

class WP_Post {
    public $ID = 32;
    public $post_type = 'page';
    public $post_status = 'publish';
    public $post_content = 'Authored blocks';
    public $post_modified_gmt = '2026-12-07 02:00:00';
}
function __($text, $domain) { return $text; }
function wp_get_theme() {
    return new class {
        public function get_page_templates($post, $type) {
            return $type === 'page' ? ['singular-hybrid.php' => 'Hybrid'] : [];
        }
    };
}
function get_page_template_slug($post) { return $GLOBALS['assigned_template']; }
function modfarm_detect_ppb_zones_in_content($content) { return ['is_zoned' => str_starts_with($content, '[Header]')]; }
function modfarm_ppb_build_safe_conversion_markup($content) { return '[Header][Body]' . $content . '[Footer]'; }
function modfarm_ppb_safe_convert_post_to_zoned($id, $template = null) {
    $GLOBALS['assigned_template'] = $template ?? $GLOBALS['assigned_template'];
    $target = get_post($id);
    $target->post_content = modfarm_ppb_build_safe_conversion_markup($target->post_content);
    return true;
}
function update_post_meta($id, $key, $value) {
    if ($key !== '_wp_page_template') return false;
    $GLOBALS['assigned_template'] = $value;
    return true;
}

$target = new WP_Post();
$posts[32] = $target;
$assigned_template = '';
$template = 'singular-hybrid.php';
$plan = modfarm_settings_structural_layout_plan($target, 'template', $template);
check($plan['template'] === $template, 'The registered template can be previewed');
check(!modfarm_settings_structural_layout_plan($target, 'template', 'unknown.php'), 'An unregistered template is rejected');
$target->post_type = 'book';
check(!modfarm_settings_structural_layout_plan($target, 'template', $template), 'Templates are restricted to the current post type');
$target->post_type = 'page';
$expected_action = modfarm_settings_layout_apply_action($target, $plan);
$_POST = ['sampleId'=>'32','nonce'=>'valid','operation'=>'template','value'=>$template];
try { modfarm_ajax_settings_layout_apply(); } catch (RuntimeException $e) {
    check($e->getCode() === 200 && $assigned_template === $template && $target->post_content === 'Authored blocks', 'Applying a template changes the assignment alone');
}
$plan = modfarm_settings_structural_layout_plan($target, 'convert', '');
check($plan['converted_content'] === '[Header][Body]Authored blocks[Footer]' && $target->post_content === 'Authored blocks', 'Conversion preview wraps the saved content without writing');
$expected_action = modfarm_settings_layout_apply_action($target, $plan);
$_POST = ['sampleId'=>'32','nonce'=>'valid','operation'=>'convert'];
try { modfarm_ajax_settings_layout_apply(); } catch (RuntimeException $e) {
    check($e->getCode() === 200 && $target->post_content === $plan['converted_content'] && $assigned_template === 'default', 'Applying conversion assigns Default PPB');
}
check(!modfarm_settings_structural_layout_plan($target, 'convert', ''), 'Already-zoned content cannot be converted again');

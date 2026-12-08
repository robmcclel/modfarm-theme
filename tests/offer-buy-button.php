<?php
// Exercise display selection through the live Theme callback with Store doubles.
define('ABSPATH', __DIR__);
function get_template_directory() { return dirname(__DIR__) . '/modfarm-theme/modfarm-theme'; }
function absint($value) { return abs((int) $value); }
function get_post_type($id) { return $id > 0 ? 'mf_offer' : ''; }
function get_the_ID() { return $GLOBALS['loop_id']; }
function is_singular($type) { return $GLOBALS['singular']; }
function get_queried_object_id() { return 42; }
function get_block_wrapper_attributes($attrs) { return 'class="' . $attrs['class'] . '"'; }
function modfarm_store_get_offer_purchase_readiness($id) { return ['ready' => false]; }
class ModFarm_Store_Offer_Render {
    public static function buy_button($id, $args) {
        $GLOBALS['single_args'] = $args;
        return 'single:' . $id;
    }
}
if (($argv[1] ?? '') !== 'without-store-group') {
    class ModFarm_Store_Offer_Helpers {
        public static function get_format_group($args) {
            $GLOBALS['group_id'] = $args['current_offer_id'];
            return array_map(static fn($id) => ['offer_id' => $id], $GLOBALS['formats']);
        }
    }
    class ModFarm_Store_Format_Render {
        public static function group($args) {
            $GLOBALS['cluster_args'] = $args;
            return 'cluster';
        }
    }
}
require get_template_directory() . '/blocks/offer-buy-button/render.php';
function check($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
$loop_id = 42;
$singular = false;
$formats = [42, 43];
$render = static fn($attrs = [], $block = null) => modfarm_render_offer_buy_button_block($attrs, '', $block);
if (($argv[1] ?? '') === 'without-store-group') {
    check(str_contains($render(), 'single:42'), 'Missing sibling API falls back to single');
    echo "Missing sibling API fallback passed.\n";
    exit;
}
check($render() === 'cluster', 'Unspecified mode detects siblings');
check($render(['displayMode' => 'auto']) === 'cluster', 'Automatic detects siblings');
check(str_contains($render(['displayMode' => 'single']), 'single:42'), 'Explicit single overrides siblings');
$formats = [42];
check(str_contains($render(), 'single:42'), 'One edition uses single');
check($render(['displayMode' => 'sibling_cluster']) === 'cluster', 'Explicit cluster remains supported');
$formats = [];
check(str_contains($render(), 'single:42'), 'No group uses single');
$formats = [43, 44];
check(str_contains($render(), 'single:42'), 'A group missing the current Offer cannot replace its purchase action');
$formats = [42, 42];
check(str_contains($render(), 'single:42'), 'Duplicate rows do not count as siblings');
$formats = [42, 43];
$loop_id = 999;
$singular = true;
check($render() === 'cluster' && $group_id === 42, 'Detection matches Store queried Offer context');
$singular = false;
$block = (object) ['context' => ['postId' => 42]];
check($render([], $block) === 'cluster' && $group_id === 42, 'Block context supports editor previews');
$attrs = ['offerId' => 42, 'clusterHeading' => 'Choose an edition', 'alignment' => 'center', 'type' => 'secondary'];
check($render($attrs) === 'cluster', 'Explicit Offer selection detects siblings');
check($cluster_args['heading'] === 'Choose an edition' && $cluster_args['alignment'] === 'center', 'Cluster presentation retained');
$formats = [42];
check(str_contains($render($attrs), 'single:42') && $single_args['button_type'] === 'secondary', 'Single presentation retained');
$loop_id = 0;
check(str_contains($render(), 'single:0'), 'Missing Offer stays on existing unavailable path');
$metadata = json_decode(file_get_contents(get_template_directory() . '/blocks/offer-buy-button/block.json'), true, 512, JSON_THROW_ON_ERROR);
check($metadata['attributes']['displayMode']['default'] === 'auto', 'Block defaults to Automatic');
echo "Automatic Buy button display tests passed.\n";

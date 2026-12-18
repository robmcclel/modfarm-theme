<?php
/** Set MF_WP_HTML_DIR to WordPress html-api sources, with class-wp-token-map.php copied alongside. */
define('ABSPATH', __DIR__);
$directory = getenv('MF_WP_HTML_DIR');
if (!$directory) throw new RuntimeException('Set MF_WP_HTML_DIR to WordPress html-api sources.');
require_once "$directory/class-wp-token-map.php";
require_once "$directory/html5-named-character-references.php";
foreach (['attribute-token', 'span', 'text-replacement', 'decoder', 'tag-processor'] as $class) require_once "$directory/class-wp-html-$class.php";
function add_action(...$args) {}
function is_admin() { return $GLOBALS['admin'] ?? false; }
function get_option($key, $default = []) { return $GLOBALS['settings'] ?? $default; }
function esc_attr($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false); }
function sanitize_text_field($value) { return trim(strip_tags($value)); }
function add_settings_error(...$args) { $GLOBALS['errors'][] = $args; }
function _doing_it_wrong(...$args) { throw new RuntimeException('WordPress API misuse'); }
function check($value, $message) { if (!$value) throw new RuntimeException($message); }
require dirname(__DIR__) . '/modfarm-theme/modfarm-theme/inc/site-verification.php';

foreach (modfarm_verification_services() as $name => $label) {
    $result = modfarm_sanitize_site_verification([$name => "<meta content='abc&amp;123' name='$name' />"]);
    check($result[$name] === 'abc&123', "$label full tag parsed");
    check(modfarm_sanitize_site_verification([$name => 'plain-token'])[$name] === 'plain-token', "$label token accepted");
}
foreach ([
    '<script>alert(1)</script>',
    '<meta name="x-verification" content="token" onload="evil()">',
    '<meta http-equiv="refresh" content="0;url=https://example.com">',
    '<meta name="robots" content="noindex">',
    '<meta name="x-verification" content="">',
    '<meta name="x-verification" content="a"><meta name="x-verification" content="b">',
    '<meta name="x-verification" content="a">trailing',
] as $bad) check(modfarm_parse_verification_tag($bad) === null, "Rejected $bad");
check(modfarm_sanitize_site_verification(['msvalidate.01' => '<meta name="google-site-verification" content="wrong">'])['msvalidate.01'] === '', 'Wrong service rejected');
$clean = modfarm_sanitize_site_verification([
    'google-site-verification' => 'one',
    'custom' => [
        ['label' => 'Duplicate', 'enabled' => 1, 'tag' => '<meta name="google-site-verification" content="one">'],
        ['label' => 'ChatGPT Ads', 'enabled' => 1, 'tag' => '<meta name="business-profile-verification" content="a&amp;b&quot;&lt;script&gt;">'],
        ['label' => 'Disabled', 'enabled' => 0, 'tag' => '<meta name="other-verification" content="saved">'],
        ['label' => 'Second owner', 'enabled' => 1, 'tag' => '<meta name="google-site-verification" content="two">'],
    ],
]);
check(!$clean['custom'][0]['enabled'], 'Duplicate disabled');
check(count($clean['custom']) === 4, 'Disabled tags retained');
$again = modfarm_sanitize_site_verification($clean);
check($again === $clean, 'Repeated saves preserve encoding and values');
$GLOBALS['settings'] = ['site_verification' => $clean];
ob_start(); modfarm_output_site_verification(); $output = ob_get_clean();
check(substr_count($output, '<meta ') === 3, 'Enabled unique tags emitted');
check(strpos($output, '<script>') === false && str_contains($output, '&lt;script&gt;'), 'Output escaped');
check(!str_contains($output, 'other-verification'), 'Disabled tag omitted');
$GLOBALS['admin'] = true;
ob_start(); modfarm_output_site_verification(); check(ob_get_clean() === '', 'Admin output omitted');
$GLOBALS['admin'] = false;
$GLOBALS['settings'] = [];
ob_start(); modfarm_output_site_verification(); check(ob_get_clean() === '', 'Existing sites unchanged');
echo "Site verification tests passed.\n";

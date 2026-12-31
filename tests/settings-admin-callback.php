<?php
/** Exercise the production renderer with WP action and Site Starter arguments. */
$source = file_get_contents( __DIR__ . '/../modfarm-theme/modfarm-theme/inc/modfarm-settings.php' );
$tokens = token_get_all( $source ); $capture = false; $depth = 0; $opened = false; $function = '';
foreach ( $tokens as $index => $token ) {
    if ( is_array( $token ) && T_FUNCTION === $token[0] ) {
        $next = $index + 1;
        while ( isset( $tokens[$next] ) && is_array( $tokens[$next] ) && T_WHITESPACE === $tokens[$next][0] ) $next++;
        $capture = isset( $tokens[$next] ) && is_array( $tokens[$next] ) && 'modfarm_render_settings_page' === $tokens[$next][1];
    }
    if ( !$capture ) continue;
    $function .= is_array( $token ) ? $token[1] : $token;
    if ( '{' === $token ) { $depth++; $opened = true; }
    if ( '}' === $token && 0 === --$depth && $opened ) break;
}
if ( !$function ) throw new RuntimeException( 'Production settings renderer not found.' );
eval( $function );
class SettingsHeaderRendered extends RuntimeException {}
function get_option( $name, $default = false ) { return $default; }
function admin_url( $path ) { return 'https://demo.test/wp-admin/' . $path; }
function esc_url( $url ) { throw new SettingsHeaderRendered(); }
$_GET = [];
foreach ( [ [[], 'ModFarm Settings'], [[''], 'ModFarm Settings'], [[[]], 'ModFarm Settings'], [[['form_id' => 'starter-draft']], 'Site Starter'] ] as [$args, $title] ) {
    ob_start();
    try { call_user_func_array( 'modfarm_render_settings_page', $args ); }
    catch ( SettingsHeaderRendered $expected ) {}
    finally { $html = ob_get_clean(); }
    if ( strpos( $html, '>' . $title . '</h1>' ) === false ) throw new RuntimeException( 'Incorrect settings mode for callback arguments.' );
}
echo "Settings admin callback and Site Starter draft modes passed.\n";

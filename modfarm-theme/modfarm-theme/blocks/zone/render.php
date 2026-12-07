<?php
if (!function_exists('modfarm_render_zone_block')) {
    function modfarm_render_zone_block($attributes = [], $content = '', $block = null) {
        unset($block);
        if (!empty($GLOBALS['mf_runtime_using_hybrid']) && in_the_loop() && is_main_query()
            && get_the_ID() === get_queried_object_id()
            && in_array($attributes['slot'] ?? '', ['header', 'footer'], true)) {
            return '';
        }

        // Zone wrappers are editor/admin affordances only. Frontend output should
        // render only the inner blocks with no visible wrapper or label.
        return (string) $content;
    }
}

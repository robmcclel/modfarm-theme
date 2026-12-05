<?php
/** Read-only layout previews use the selected item's real frontend request. */
defined('ABSPATH') || exit;

/** Resolve only explicitly changed zones, retaining the saved layout elsewhere. */
function modfarm_settings_content_preview_plan($post, array $patterns, bool $local = false): array {
    $blocks = parse_blocks((string) $post->post_content);
    $summary = modfarm_get_ppb_zone_summary_for_post($post->ID, $post->post_type);
    $zoned = ($summary['content_state'] ?? '') === 'Zoned';
    $hybrid = str_starts_with((string) ($summary['layout_mode'] ?? ''), 'Hybrid');
    $plan = ['replacements' => [], 'chrome' => [], 'messages' => []];
    foreach (['header', 'body', 'footer'] as $zone) {
        if (!isset($patterns[$zone]) || !is_string($patterns[$zone])) continue;
        $slug = $patterns[$zone];
        if ($slug !== '' && !modfarm_ppb_pattern_exists($slug)) {
            $plan['messages'][] = ucfirst($zone) . ' pattern is unavailable; the saved layout is retained.';
            continue;
        }
        if ($zoned) {
            $block = modfarm_find_zone_block_by_slot($blocks, $zone);
            if (!$block) {
                $plan['messages'][] = ucfirst($zone) . ' zone is absent; the saved content is retained.';
                continue;
            }
            if (!empty($block['attrs']['locked'])) {
                $plan['messages'][] = ucfirst($zone) . ' zone is locked and is retained.';
                continue;
            }
            $incoming = parse_blocks(modfarm_ppb_get_pattern_content_by_slug($slug));
            $payloads = modfarm_ppb_extract_slot_payloads_from_blocks($block['innerBlocks'] ?? [], $zone);
            $changed = false;
            $incoming = modfarm_ppb_hydrate_empty_slots_in_blocks($incoming, $payloads, $changed);
            $plan['replacements'][$zone] = [
                'slug' => $slug,
                'content' => serialize_blocks($incoming),
            ];
            if ($zone === 'body' || $local) {
                $plan['messages'][] = 'Replacing the ' . $zone . ' can remove blocks outside matching Content Slots.';
            }
        } elseif ($hybrid && $zone !== 'body') {
            if (!$local && modfarm_ppb_get_local_chrome_override_slug($post->ID, $zone) !== '') {
                $plan['messages'][] = ucfirst($zone) . ' has a local override and is retained.';
                continue;
            }
            $plan['chrome'][$zone] = $slug;
        } else {
            $plan['messages'][] = $zone === 'body' && $hybrid
                ? 'The Hybrid body is authored content and is retained.'
                : 'This content is not zoned; its saved content is retained. Convert it to PPB before replacing zones.';
        }
    }
    return $plan;
}

/** Replace only the target item's saved zones, never other posts or stored data. */
function modfarm_settings_content_preview_replace(string $content, array $replacements): string {
    if (!$replacements) return $content;
    $walk = static function (array $blocks) use (&$walk, $replacements): array {
        foreach ($blocks as &$block) {
            $zone = ($block['blockName'] ?? '') === 'modfarm/zone'
                ? modfarm_get_zone_slot_from_block_attrs($block['attrs'] ?? []) : '';
            if (isset($replacements[$zone]) && empty($block['attrs']['locked'])) {
                $replacement = $replacements[$zone];
                $block['attrs']['pattern'] = $replacement['slug'];
                $block['innerBlocks'] = parse_blocks($replacement['content']);
                $block['innerHTML'] = '';
                $block['innerContent'] = array_fill(0, count($block['innerBlocks']), null);
            } elseif (!empty($block['innerBlocks'])) {
                $block['innerBlocks'] = $walk($block['innerBlocks']);
            }
        }
        unset($block);
        return $blocks;
    };
    return serialize_blocks($walk(parse_blocks($content)));
}

/** Frontend execution is restricted to an authenticated editor and a signed item URL. */
function modfarm_settings_content_preview_request(): void {
    if (!isset($_GET['mf_settings_preview'])) return;
    $id = absint($_GET['mf_settings_preview']);
    $nonce = $_GET['mf_settings_nonce'] ?? '';
    if (!is_string($nonce) || !current_user_can('edit_theme_options') || !current_user_can('edit_post', $id)
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($nonce)), 'modfarm_settings_content_preview_' . $id)
        || !is_singular() || get_queried_object_id() !== $id) {
        wp_die('This layout preview has expired or is unavailable.', '', ['response' => 403]);
    }
    if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
    nocache_headers();
    show_admin_bar(false);
    $raw = $_GET['mf_settings_patterns'] ?? '';
    $patterns = is_string($raw) ? json_decode(wp_unslash($raw), true) : [];
    $plan = modfarm_settings_content_preview_plan(get_post($id), is_array($patterns) ? $patterns : [], isset($_GET['mf_settings_local']));
    if ($plan['replacements']) {
        add_filter('the_content', static function ($content) use ($id, $plan) {
            if (get_the_ID() !== $id || !in_the_loop() || !is_main_query()) return $content;
            return modfarm_settings_content_preview_replace($content, $plan['replacements']);
        }, 8);
    }
    if ($plan['chrome']) {
        add_filter('modfarm_ppb_hybrid_chrome_slugs', static function ($slugs, $post_id) use ($id, $plan) {
            return $post_id === $id ? array_merge($slugs, $plan['chrome']) : $slugs;
        }, 10, 2);
    }
}
add_action('template_redirect', 'modfarm_settings_content_preview_request', 1);

/** Bind approval to the item, its stored content, and the exact previewed changes. */
function modfarm_settings_layout_apply_action($post, array $plan): string {
    return 'modfarm_settings_layout_apply_' . $post->ID . '_' . hash('sha256', serialize([
        $post->post_content, $post->post_modified_gmt, $plan,
        modfarm_ppb_get_local_chrome_override_slug($post->ID, 'header'),
        modfarm_ppb_get_local_chrome_override_slug($post->ID, 'footer'),
    ]));
}

function modfarm_ajax_settings_layout_apply(): void {
    $id = absint($_POST['sampleId'] ?? 0);
    $post = get_post($id);
    if (!$id || !$post || !in_array($post->post_type, ['page', 'post', 'book'], true)
        || !current_user_can('edit_theme_options') || !current_user_can('edit_post', $id)
        || in_array($post->post_status, ['trash', 'auto-draft'], true)) {
        wp_send_json_error(['message' => 'You cannot apply a layout to this item.'], 403);
    }

    $raw_patterns = $_POST['patterns'] ?? '';
    $patterns = is_string($raw_patterns) ? json_decode(wp_unslash($raw_patterns), true) : null;
    $plan = modfarm_settings_content_preview_plan($post, is_array($patterns) ? $patterns : [], true);
    $nonce = $_POST['nonce'] ?? '';
    if (!is_string($nonce) || !wp_verify_nonce(wp_unslash($nonce), modfarm_settings_layout_apply_action($post, $plan))) {
        wp_send_json_error(['message' => 'The item or layout has changed. Refresh the preview and try again.'], 409);
    }

    if ($plan['replacements']) {
        $content = modfarm_settings_content_preview_replace($post->post_content, $plan['replacements']);
        $result = wp_update_post(['ID' => $id, 'post_content' => wp_slash($content)], true);
        if (!$result || is_wp_error($result)) {
            wp_send_json_error(['message' => 'The layout could not be saved.'], 500);
        }
    }

    $keys = modfarm_ppb_local_chrome_override_meta_keys();
    foreach ($plan['chrome'] as $zone => $slug) {
        if (get_post_meta($id, $keys[$zone], true) !== $slug && !update_post_meta($id, $keys[$zone], $slug)) {
            wp_send_json_error(['message' => 'The layout could not be fully saved. Refresh the preview to see the current layout.'], 500);
        }
    }

    wp_send_json_success();
}
add_action('wp_ajax_modfarm_settings_layout_apply', 'modfarm_ajax_settings_layout_apply');

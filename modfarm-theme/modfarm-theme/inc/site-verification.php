<?php
/** Site-scoped ownership verification; never outputs submitted HTML. */
defined('ABSPATH') || exit;

function modfarm_verification_services(): array {
    return [
        'google-site-verification' => 'Google',
        'facebook-domain-verification' => 'Meta',
        'msvalidate.01' => 'Bing',
        'p:domain_verify' => 'Pinterest',
    ];
}

/** Accept exactly one meta element with only name/content attributes. */
function modfarm_parse_verification_tag($input): ?array {
    if (!is_string($input) || !preg_match('/^\s*<meta\s+[^<>]+>\s*$/iD', $input)) return null;
    $processor = new WP_HTML_Tag_Processor($input);
    if (!$processor->next_tag('META')) return null;
    $attrs = $processor->get_attribute_names_with_prefix('') ?? [];
    if (count($attrs) !== 2 || array_diff($attrs, ['name', 'content'])) return null;
    $name = $processor->get_attribute('name');
    $content = $processor->get_attribute('content');
    if (!is_string($name) || !preg_match('/^[a-zA-Z0-9_.:-]+$/D', $name) || !is_string($content) || trim($content) === '') return null;
    // Keep custom entries limited to ownership verification metadata.
    if (!preg_match('/verif|validate/i', $name)) return null;
    return ['name' => $name, 'content' => trim($content)];
}

function modfarm_sanitize_site_verification($input): array {
    $input = is_array($input) ? $input : [];
    $clean = ['custom' => []];
    $seen = [];
    $invalid = false;
    foreach (modfarm_verification_services() as $name => $label) {
        $value = $input[$name] ?? '';
        $value = is_string($value) ? trim($value) : '';
        if (strpos($value, '<') !== false || strpos($value, '>') !== false) {
            $tag = modfarm_parse_verification_tag($value);
            if (!$tag || strcasecmp($tag['name'], $name) !== 0) { $invalid = true; $value = ''; }
            else $value = $tag['content'];
        }
        $clean[$name] = $value;
        if ($value !== '') $seen[strtolower($name) . "\0" . $value] = true;
    }
    foreach ((array) ($input['custom'] ?? []) as $row) {
        if (!is_array($row)) continue;
        $raw = $row['tag'] ?? '';
        if (!is_string($raw) || trim($raw) === '') continue;
        $tag = modfarm_parse_verification_tag($raw);
        if (!$tag) { $invalid = true; continue; }
        $enabled = !empty($row['enabled']);
        $key = strtolower($tag['name']) . "\0" . $tag['content'];
        if ($enabled && isset($seen[$key])) {
            $enabled = false;
            if (function_exists('add_settings_error')) add_settings_error('modfarm_theme_settings', 'verification_duplicate', 'A duplicate verification tag was disabled.', 'warning');
        }
        if ($enabled) $seen[$key] = true;
        $clean['custom'][] = [
            'label' => sanitize_text_field(is_string($row['label'] ?? null) ? $row['label'] : ''),
            'tag' => sprintf('<meta name="%s" content="%s">', esc_attr($tag['name']), esc_attr($tag['content'])),
            'enabled' => $enabled,
        ];
    }
    if ($invalid && function_exists('add_settings_error')) add_settings_error('modfarm_theme_settings', 'verification_invalid', 'Invalid verification tags were omitted. Paste one meta tag containing only name and content attributes.');
    return $clean;
}

function modfarm_output_site_verification(): void {
    if (is_admin()) return;
    $settings = get_option('modfarm_theme_settings', []);
    $values = $settings['site_verification'] ?? [];
    if (!is_array($values)) return;
    $tags = [];
    foreach (modfarm_verification_services() as $name => $label) {
        $value = $values[$name] ?? '';
        if (is_string($value) && $value !== '') $tags[] = ['name' => $name, 'content' => $value];
    }
    foreach ((array) ($values['custom'] ?? []) as $row) {
        if (!is_array($row) || empty($row['enabled'])) continue;
        $tag = modfarm_parse_verification_tag($row['tag'] ?? '');
        if ($tag) $tags[] = $tag;
    }
    $seen = [];
    foreach ($tags as $tag) {
        $key = strtolower($tag['name']) . "\0" . $tag['content'];
        if (isset($seen[$key])) continue;
        $seen[$key] = true;
        printf("<meta name=\"%s\" content=\"%s\">\n", esc_attr($tag['name']), esc_attr($tag['content']));
    }
}
add_action('wp_head', 'modfarm_output_site_verification', 5);

function modfarm_render_site_verification_settings($values): void {
    $values = is_array($values) ? $values : [];
    ?>
    <div class="mf-settings-group" id="mf-site-verification">
        <h3 class="mf-group-title">Site Verification</h3>
        <p>Verify ownership with external services. Enabled tags appear in the head of every public page. Paste a verification value or the full meta tag for a named service.</p>
        <table class="form-table mf-form-table"><tbody>
        <?php foreach (modfarm_verification_services() as $name => $label): ?>
            <tr><th scope="row"><label for="mf-verify-<?php echo esc_attr($name); ?>"><?php echo esc_html($label); ?></label></th><td>
                <input class="large-text" type="text" autocomplete="off" spellcheck="false" id="mf-verify-<?php echo esc_attr($name); ?>" name="modfarm_theme_settings[site_verification][<?php echo esc_attr($name); ?>]" value="<?php echo esc_attr($values[$name] ?? ''); ?>">
            </td></tr>
        <?php endforeach; ?>
        </tbody></table>
        <h4>Custom verification tags</h4>
        <p>Give each entry a name and paste one verification meta tag with name and content attributes.</p>
        <div data-verification-rows>
        <?php foreach (array_values((array) ($values['custom'] ?? [])) as $index => $row) modfarm_render_verification_row($index, $row); ?>
        </div>
        <template data-verification-template><?php modfarm_render_verification_row('__INDEX__', ['enabled' => true]); ?></template>
        <button type="button" class="button" data-verification-add>Add another verification tag</button>
    </div>
    <script>
    (function () {
        const panel = document.getElementById('mf-site-verification');
        if (!panel || panel.dataset.initialized) return;
        panel.dataset.initialized = '1';
        const rows = panel.querySelector('[data-verification-rows]');
        let index = rows.children.length;
        panel.addEventListener('click', function (event) {
            if (event.target.closest('[data-verification-add]')) {
                rows.insertAdjacentHTML('beforeend', panel.querySelector('template').innerHTML.replace(/__INDEX__/g, String(index++)));
                rows.lastElementChild.querySelector('input').focus();
            }
            const remove = event.target.closest('[data-verification-remove]');
            if (remove) remove.closest('[data-verification-row]').remove();
        });
    }());
    </script>
    <?php
}

function modfarm_render_verification_row($index, array $row): void {
    $prefix = 'modfarm_theme_settings[site_verification][custom][' . $index . ']';
    ?>
    <fieldset data-verification-row style="margin: 0 0 16px; padding: 12px; border: 1px solid #ccc;">
        <legend>Custom verification</legend>
        <p><label>Label <input type="text" class="regular-text" name="<?php echo esc_attr($prefix); ?>[label]" value="<?php echo esc_attr($row['label'] ?? ''); ?>" placeholder="ChatGPT Ads"></label></p>
        <p><label>Meta tag <input type="text" class="large-text" spellcheck="false" name="<?php echo esc_attr($prefix); ?>[tag]" value="<?php echo esc_attr($row['tag'] ?? ''); ?>"></label></p>
        <input type="hidden" name="<?php echo esc_attr($prefix); ?>[enabled]" value="0">
        <label><input type="checkbox" name="<?php echo esc_attr($prefix); ?>[enabled]" value="1" <?php checked(!empty($row['enabled'])); ?>> Enabled</label>
        <button type="button" class="button" data-verification-remove>Remove</button>
    </fieldset>
    <?php
}

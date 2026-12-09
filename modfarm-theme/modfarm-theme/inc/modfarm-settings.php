<?php
require_once __DIR__ . "/settings-review.php";
require_once __DIR__ . "/ppb-visualizer-assets.php";
/**
 * ModFarm Theme Settings Panel
 *
 * DROP-IN VERSION (with PPB pattern dropdowns filtered by Pattern Category Ã¢â‚¬Å“lanesÃ¢â‚¬Â)
 */

/**
 * Register the settings and (legacy) sections/fields.
 * We still register them for sanitation/compatibility, but the UI is custom.
 */
function modfarm_register_settings() {
    register_setting('modfarm_theme_settings_group', 'modfarm_site_identity', 'modfarm_save_site_identity');
    register_setting(
        'modfarm_theme_settings_group',
        'modfarm_theme_settings',
        'modfarm_sanitize_settings'
    );

    // Legacy sections Ã¢â‚¬â€œ kept for compatibility but not used by do_settings_sections().
    add_settings_section('modfarm_section_colors',      'Colors',                     null, 'modfarm_theme_settings');
    add_settings_section('modfarm_section_fonts',       'Fonts',                      null, 'modfarm_theme_settings');
    add_settings_section('modfarm_section_navigation',  'Navigation',                 null, 'modfarm_theme_settings');
    add_settings_section('modfarm_section_layout',      'Layout',                     null, 'modfarm_theme_settings');
    add_settings_section('modfarm_section_templates',   'Default Layout Templates',   null, 'modfarm_theme_settings');
    add_settings_section('modfarm_section_book_cards',  'Book Cards & Buttons',       null, 'modfarm_theme_settings');

    // === Color fields (existing) ===
    modfarm_add_color_field('primary_color',       'Primary Color',             'modfarm_section_colors');
    modfarm_add_color_field('header_text_color',   'Header Text Color',         'modfarm_section_colors');
    modfarm_add_color_field('body_text_color',     'Body Text Color',           'modfarm_section_colors');
    modfarm_add_color_field('link_color',          'Link Color',                'modfarm_section_colors');
    modfarm_add_color_field('button_color',        'Button Background Color',   'modfarm_section_colors');
    modfarm_add_color_field('button_text_color',   'Button Text Color',         'modfarm_section_colors');
    modfarm_add_color_field('background_color',    'Site Background Color',     'modfarm_section_colors');
    modfarm_add_color_field('secondary_color',     'Secondary Color',           'modfarm_section_colors');

    // === Book Cards & Buttons Ã¢â‚¬â€œ COLORS (already working) ===
    add_settings_field(
        'book_card_button_bg_color',
        'Primary Button Background',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_button_bg_color']
    );

    add_settings_field(
        'book_card_button_text_color',
        'Primary Button Text Color',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_button_text_color']
    );

    add_settings_field(
        'book_card_button_border_color',
        'Primary Button Border Color',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_button_border_color']
    );

    // Audio/sample CTA
    add_settings_field(
        'book_card_sample_bg_color',
        'Sample Button Background',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_sample_bg_color']
    );

    add_settings_field(
        'book_card_sample_text_color',
        'Sample Button Text Color',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_sample_text_color']
    );

    add_settings_field(
        'book_card_sample_border_color',
        'Sample Button Border Color',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_sample_border_color']
    );

    // Pagination theme
    add_settings_field(
        'book_card_pagination_accent_color',
        'Pagination Color',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_pagination_accent_color']
    );

    // === Book Cards & Buttons Ã¢â‚¬â€œ SHAPE / LAYOUT / EFFECT ===
    add_settings_field(
        'book_card_cover_shape',
        'Cover Shape (Default)',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        [
            'id' => 'book_card_cover_shape',
            'options' => [
                ''         => 'Square (inherit)',
                'rounded'  => 'Rounded corners',
            ],
        ]
    );

    add_settings_field(
        'book_card_button_shape',
        'Primary Button Shape (Default)',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        [
            'id' => 'book_card_button_shape',
            'options' => [
                ''         => 'Square',
                'rounded'  => 'Rounded',
                'pill'     => 'Pill',
            ],
        ]
    );

    add_settings_field(
        'book_card_sample_shape',
        'Sample Button Shape (Default)',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        [
            'id' => 'book_card_sample_shape',
            'options' => [
                ''         => 'Square',
                'rounded'  => 'Rounded',
                'pill'     => 'Pill',
            ],
        ]
    );

    add_settings_field(
        'book_card_cta_mode',
        'CTA Spacing (Default)',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        [
            'id' => 'book_card_cta_mode',
            'options' => [
                ''        => 'Auto / Theme default',
                'joined'  => 'Joined (button touches cover)',
                'gap'     => 'Gap (space between cover & button)',
            ],
        ]
    );

    add_settings_field(
        'book_card_shadow_style',
        'Shadow Style (Default)',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        [
            'id' => 'book_card_shadow_style',
            'options' => [
                ''           => 'Flat (no extra shadows)',
                'shadow-sm'  => 'Small shadow',
                'shadow-md'  => 'Medium shadow',
                'shadow-lg'  => 'Large shadow',
                'emboss'     => 'Embossed (inset effect)',
            ],
        ]
    );

    // === Book Cards & Buttons Ã¢â‚¬â€œ VISIBILITY TOGGLES ===
    add_settings_field(
        'book_card_hide_title',
        'Hide Title on Book Cards',
        'modfarm_checkbox_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_hide_title']
    );

    add_settings_field(
        'book_card_hide_series',
        'Hide Series on Book Cards',
        'modfarm_checkbox_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_hide_series']
    );

    add_settings_field(
        'book_card_hide_primary_button',
        'Hide Primary Button on Book Cards',
        'modfarm_checkbox_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_hide_primary_button']
    );

    add_settings_field(
        'book_card_hide_sample_button',
        'Hide Sample Button on Book Cards',
        'modfarm_checkbox_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_card_hide_sample_button']
    );

    // === Book Page Buttons (NEW) ===
    // Primary (Filled)
    add_settings_field(
        'book_page_primary_bg_color',
        'Book Page Primary Button Background',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_primary_bg_color']
    );

    add_settings_field(
        'book_page_primary_text_color',
        'Book Page Primary Button Text',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_primary_text_color']
    );

    add_settings_field(
        'book_page_primary_border_color',
        'Book Page Primary Button Border',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_primary_border_color']
    );

    // Secondary (Outline)
    add_settings_field(
        'book_page_secondary_bg_color',
        'Book Page Secondary Button Background',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_secondary_bg_color']
    );

    add_settings_field(
        'book_page_secondary_text_color',
        'Book Page Secondary Button Text',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_secondary_text_color']
    );

    add_settings_field(
        'book_page_secondary_border_color',
        'Book Page Secondary Button Border',
        'modfarm_color_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_secondary_border_color']
    );

    // Shared
    add_settings_field(
        'book_page_button_border_width',
        'Book Page Button Border Width (px)',
        'modfarm_text_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_button_border_width']
    );

    add_settings_field(
        'book_page_button_radius',
        'Book Page Button Border Radius (px)',
        'modfarm_text_field',
        'modfarm_theme_settings',
        'modfarm_section_book_cards',
        ['id' => 'book_page_button_radius']
    );

    // === Fonts (existing) ===
    add_settings_field('heading_font',     'Heading Font',     'modfarm_font_dropdown',  'modfarm_theme_settings', 'modfarm_section_fonts',      ['id' => 'heading_font']);
    add_settings_field('body_font',        'Body Font',        'modfarm_font_dropdown',  'modfarm_theme_settings', 'modfarm_section_fonts',      ['id' => 'body_font']);
    add_settings_field('site_title_font',  'Site Title Font',  'modfarm_font_dropdown',  'modfarm_theme_settings', 'modfarm_section_fonts',      ['id' => 'site_title_font']);
    add_settings_field('site_title_font_size', 'Site Title Font Size', 'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_fonts', ['id' => 'site_title_font_size']);
    add_settings_field('nav_font',         'Navigation Font',  'modfarm_font_dropdown',  'modfarm_theme_settings', 'modfarm_section_fonts',      ['id' => 'nav_font']);

    // === Navigation (existing) ===
    add_settings_field('mobile_nav_bg_color', 'Mobile Menu Background Color', 'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'mobile_nav_bg_color']);
    add_settings_field('mobile_nav_text_color', 'Mobile Menu Text Color', 'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'mobile_nav_text_color']);
    add_settings_field('nav_bg_color',     'Nav Background Color',    'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'nav_bg_color']);
    add_settings_field('nav_text_color',   'Nav Text Color',          'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'nav_text_color']);
    add_settings_field('nav_hover_color',  'Nav Hover Color',         'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'nav_hover_color']);
    add_settings_field('submenu_bg_color', 'Submenu Background Color','modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'submenu_bg_color']);
    add_settings_field('submenu_text_color','Submenu Text Color',     'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'submenu_text_color']);

    // === Footer Navigation (NEW) ===
    add_settings_field(
        'footer_nav_mode',
        'Footer Nav Style Mode',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_navigation',
        [
            'id'      => 'footer_nav_mode',
            'options' => [
                'inherit' => 'Inherit Header Nav',
                'manual'  => 'Manual Footer Colors',
                'auto'    => 'Auto (Contrast from Site Background)',
            ],
        ]
    );

    add_settings_field('footer_nav_bg_color',      'Footer Nav Background Color',     'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'footer_nav_bg_color']);
    add_settings_field('footer_nav_text_color',    'Footer Nav Text Color',           'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'footer_nav_text_color']);
    add_settings_field('footer_nav_hover_color',   'Footer Nav Hover Color',          'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'footer_nav_hover_color']);
    add_settings_field('footer_submenu_bg_color',  'Footer Submenu Background Color', 'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'footer_submenu_bg_color']);
    add_settings_field('footer_submenu_text_color','Footer Submenu Text Color',       'modfarm_color_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'footer_submenu_text_color']);

    add_settings_field('footer_nav_transparent',   'Footer Transparent Background',   'modfarm_checkbox_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'footer_nav_transparent']);

    add_settings_field(
        'nav_font_size',
        'Nav Font Size',
        'modfarm_text_field',
        'modfarm_theme_settings',
        'modfarm_section_navigation',
        ['id' => 'nav_font_size']
    );

    add_settings_field(
        'nav_padding',
        'Nav Padding',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_navigation',
        [
            'id'      => 'nav_padding',
            'options' => [
                'compact'  => 'Compact',
                'regular'  => 'Regular',
                'spacious' => 'Spacious',
            ],
        ]
    );

    // Logo sizing
    add_settings_field('nav_logo_max_width',  'Logo Max Width (px)',  'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id'=>'nav_logo_max_width']);
    add_settings_field('nav_logo_max_height', 'Logo Max Height (px)', 'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id'=>'nav_logo_max_height']);

    // Icon sizing
    add_settings_field('nav_icon_max_width',  'Icon Max Width (px)',  'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id'=>'nav_icon_max_width']);
    add_settings_field('nav_icon_max_height', 'Icon Max Height (px)', 'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id'=>'nav_icon_max_height']);

    // Brand spacing
    add_settings_field('nav_brand_gap', 'Brand IconÃ¢â‚¬â€œTitle Gap (px)', 'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id'=>'nav_brand_gap']);

    add_settings_field('nav_transparent', 'Transparent Background', 'modfarm_checkbox_field', 'modfarm_theme_settings', 'modfarm_section_navigation', ['id' => 'nav_transparent']);

    // === Layout (existing) ===
    add_settings_field('content_width', 'Content Width (e.g., 1100px or 90%)', 'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_layout', ['id' => 'content_width']);
    add_settings_field('wide_width', 'Wide Width (e.g., 1300px)', 'modfarm_text_field', 'modfarm_theme_settings', 'modfarm_section_layout', ['id' => 'wide_width', 'default' => '1300px']);
    add_settings_field(
        'default_post_template',
        'Default Post Template',
        'modfarm_select_field',
        'modfarm_theme_settings',
        'modfarm_section_layout',
        [
            'id' => 'default_post_template',
            'options' => [
                'singular-hybrid.php' => 'Hybrid',
                'singular-hybrid-sidebar.php' => 'Hybrid with Right Sidebar',
            ],
        ]
    );

    // === Template pattern selectors (existing) ===
    // BOOK Layout
    add_settings_field('book_header_pattern', 'Book Header Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'book_header_pattern']);
    add_settings_field('book_body_pattern',   'Book Body Pattern',    'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'book_body_pattern']);
    add_settings_field('book_footer_pattern', 'Book Footer Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'book_footer_pattern']);

    // PAGE Layout
    add_settings_field('page_header_pattern', 'Page Header Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'page_header_pattern']);
    add_settings_field('page_body_pattern',   'Page Body Pattern',    'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'page_body_pattern']);
    add_settings_field('page_footer_pattern', 'Page Footer Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'page_footer_pattern']);

    // POST Layout
    add_settings_field('post_header_pattern', 'Post Header Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'post_header_pattern']);
    add_settings_field('post_body_pattern',   'Post Body Pattern',    'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'post_body_pattern']);
    add_settings_field('post_footer_pattern', 'Post Footer Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'post_footer_pattern']);

    add_settings_field('update_header_pattern', 'Update Header Pattern', 'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'update_header_pattern']);
    add_settings_field('update_body_pattern',   'Update Body Pattern',   'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'update_body_pattern']);
    add_settings_field('update_footer_pattern', 'Update Footer Pattern', 'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'update_footer_pattern']);

    add_settings_field('event_header_pattern', 'Event Header Pattern', 'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'event_header_pattern']);
    add_settings_field('event_body_pattern',   'Event Body Pattern',   'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'event_body_pattern']);
    add_settings_field('event_footer_pattern', 'Event Footer Pattern', 'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'event_footer_pattern']);

    // OFFER Layout
    add_settings_field('offer_header_pattern', 'Offer Header Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'offer_header_pattern']);
    add_settings_field('offer_body_pattern',   'Offer Body Pattern',    'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'offer_body_pattern']);
    add_settings_field('offer_footer_pattern', 'Offer Footer Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'offer_footer_pattern']);

    // ARCHIVE Layout
    add_settings_field('archive_header_pattern',              'Archive Header Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_header_pattern']);
    add_settings_field('archive_body_pattern',                'Archive Body Pattern',        'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern']);
    add_settings_field('archive_body_pattern_post_index',     'Blog Index Archive Pattern',  'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_post_index']);
    add_settings_field('archive_body_pattern_category',       'Category Archive Pattern',    'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_category']);
    add_settings_field('archive_body_pattern_post_tag',       'Tag Archive Pattern',         'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_post_tag']);
    add_settings_field('archive_body_pattern_author',         'Author Archive Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_author']);
    add_settings_field('archive_body_pattern_search',         'Search Results Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_search']);
    add_settings_field('archive_body_pattern_date',           'Date Archive Pattern',        'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_date']);
    add_settings_field('archive_body_pattern_mf_offer',       'Offers Archive Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_mf_offer']);
    add_settings_field('archive_body_pattern_mf_update',      'Updates Archive Pattern',     'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_mf_update']);
    add_settings_field('archive_body_pattern_modfarm_event',  'Events Archive Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_modfarm_event']);
    add_settings_field('archive_body_pattern_book_series',    'Book Series Archive Pattern', 'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_book_series']);
    add_settings_field('archive_body_pattern_book_genre',     'Genre Archive Pattern',       'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_book_genre']);
    add_settings_field('archive_body_pattern_book_authors',   'Author Archive Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_body_pattern_book_authors']);
    add_settings_field('archive_footer_pattern',              'Archive Footer Pattern',      'modfarm_pattern_dropdown', 'modfarm_theme_settings', 'modfarm_section_templates', ['id' => 'archive_footer_pattern']);
}
add_action('admin_init', 'modfarm_register_settings');


/** Helper field callbacks (unchanged) **/

function modfarm_add_color_field($id, $label, $section) {
    add_settings_field($id, $label, function () use ($id) {
        $options = get_option('modfarm_theme_settings');
        $value = $options[$id] ?? '';
        echo '<input type="text" class="modfarm-color-field" name="modfarm_theme_settings[' . esc_attr($id) . ']" value="' . esc_attr($value) . '" />';
    }, 'modfarm_theme_settings', $section);
}

/**
 * Ensure the shared font catalog is available before rendering settings.
 *
 * The catalog normally loads from functions.php. Loading it defensively here
 * prevents a partially deployed theme update from truncating the entire
 * settings page. The small fallback keeps existing system-font values usable
 * when the provider file itself is missing.
 */
function modfarm_settings_font_library() {
    if (!function_exists('modfarm_font_library')) {
        $library_path = get_template_directory() . '/inc/font-library.php';
        if (file_exists($library_path)) {
            require_once $library_path;
        }
    }

    $library = function_exists('modfarm_font_library') ? modfarm_font_library() : [
        'Arial' => ['label' => 'Arial'],
        'Georgia' => ['label' => 'Georgia'],
        'Times New Roman' => ['label' => 'Times New Roman'],
        'Verdana' => ['label' => 'Verdana'],
    ];

    foreach (modfarm_get_installed_custom_fonts() as $family => $font) {
        $library[$family] = [
            'family'   => $family,
            'label'    => $font['label'] . ' (Custom)',
            'variants' => [],
            'fallback' => 'sans-serif',
            'source'   => 'custom',
        ];
    }

    return $library;
}

/**
 * Read locally installed families from WordPress' Font Library storage.
 * The native management UI stays disabled; ModFarm owns their presentation.
 */
function modfarm_get_installed_custom_fonts(): array {
    $families = [];

    // ModFarm's registry is authoritative for fonts uploaded through its UI.
    // Keeping it separate from Core's internal CPT query makes picker discovery
    // resilient to WordPress changing Font Library visibility/query behavior.
    $registry = get_option('modfarm_custom_fonts', []);
    if (is_array($registry)) {
        foreach ($registry as $family => $font) {
            $family = trim(wp_strip_all_tags((string) $family), " \t\n\r\0\x0B\"'");
            if ($family === '' || !is_array($font) || empty($font['faces']) || !is_array($font['faces'])) {
                continue;
            }
            $families[$family] = [
                'label' => sanitize_text_field((string) ($font['label'] ?? $family)),
                'faces' => array_values(array_filter($font['faces'], 'is_array')),
            ];
        }
    }

    if (!post_type_exists('wp_font_family')) {
        return $families;
    }

    $posts = get_posts([
        'post_type'              => 'wp_font_family',
        'post_status'            => 'any',
        'posts_per_page'         => -1,
        'orderby'                => 'title',
        'order'                  => 'ASC',
        'no_found_rows'          => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
    ]);

    foreach ($posts as $family_post) {
        $settings = json_decode((string) $family_post->post_content, true);
        $family = is_array($settings) && !empty($settings['fontFamily'])
            ? (string) $settings['fontFamily']
            : (string) $family_post->post_title;
        $family = trim(wp_strip_all_tags($family), " \t\n\r\0\x0B\"'");
        if ($family === '') {
            continue;
        }

        $faces = get_posts([
            'post_type'              => 'wp_font_face',
            'post_status'            => 'any',
            'post_parent'            => (int) $family_post->ID,
            'posts_per_page'         => -1,
            'orderby'                => 'ID',
            'order'                  => 'ASC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ]);

        $face_settings = [];
        foreach ($faces as $face_post) {
            $face = json_decode((string) $face_post->post_content, true);
            if (is_array($face) && !empty($face['src'])) {
                $face_settings[] = $face;
            }
        }

        if ($face_settings) {
            if (!isset($families[$family])) {
                $families[$family] = [
                    'label' => (string) $family_post->post_title ?: $family,
                    'faces' => [],
                ];
            }
            foreach ($face_settings as $face) {
                $encoded_face = wp_json_encode($face);
                $known_faces = array_map('wp_json_encode', $families[$family]['faces']);
                if (!in_array($encoded_face, $known_faces, true)) {
                    $families[$family]['faces'][] = $face;
                }
            }
        }
    }

    return $families;
}

function modfarm_font_dropdown($args) {
    $id = $args['id'];
    $options = get_option('modfarm_theme_settings');
    $value = $options[$id] ?? '';

    $fonts = modfarm_settings_font_library();
    $selected_family = function_exists('modfarm_font_family_from_setting')
        ? modfarm_font_family_from_setting($value)
        : trim(explode(',', (string) $value)[0], " \t\n\r\0\x0B\"'");

    echo '<select name="modfarm_theme_settings[' . esc_attr($id) . ']">';
    echo '<option value="" ' . selected($value, '', false) . '>Default</option>';
    foreach ($fonts as $family => $font) {
        echo '<option value="' . esc_attr($family) . '" ' . selected($selected_family, $family, false) . '>' . esc_html($font['label']) . '</option>';
    }
    echo '</select>';
}

function modfarm_text_field($args) {
    $id = $args['id'];
    $options = get_option('modfarm_theme_settings');
    $value = $options[$id] ?? ($args['default'] ?? '');
    echo '<input type="text" id="mf-' . esc_attr(str_replace('_', '-', $id)) . '" name="modfarm_theme_settings[' . esc_attr($id) . ']" value="' . esc_attr($value) . '" />';
}

function modfarm_global_color_fields(): array {
    return [
        'primary_color'     => 'Primary Color',
        'secondary_color'   => 'Secondary Color',
        'background_color'  => 'Site Background Color',
        'header_text_color' => 'Header Text Color',
        'body_text_color'   => 'Body Text Color',
        'link_color'        => 'Link Color',
        'button_color'      => 'Button Background Color',
        'button_text_color' => 'Button Text Color',
    ];
}

function modfarm_color_field($args) {
    $id = $args['id'];
    $options = get_option('modfarm_theme_settings');
    $value = $args['value'] ?? ($options[$id] ?? '');
    $name = $args['name'] ?? 'modfarm_theme_settings[' . $id . ']';
    echo '<input type="text" class="modfarm-color-field" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"';
    if (isset($args['label'])) echo ' aria-label="' . esc_attr($args['label']) . '"';
    if (isset($args['source_color'])) {
        echo ' data-color="' . esc_attr($id) . '" data-source-color="' . esc_attr($args['source_color']) . '"';
    }
    echo ' />';
}

function modfarm_select_field($args) {
    $id = $args['id'];
    $options = $args['options'] ?? [];
    $settings = get_option('modfarm_theme_settings');
    $value = $settings[$id] ?? '';

    echo '<select id="mf-' . esc_attr(str_replace('_', '-', $id)) . '" name="modfarm_theme_settings[' . esc_attr($id) . ']">';
    foreach ($options as $key => $label) {
        echo '<option value="' . esc_attr($key) . '" ' . selected($value, $key, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
}

function modfarm_checkbox_field($args) {
    $id = $args['id'];
    $options = get_option('modfarm_theme_settings');
    $value = $options[$id] ?? '';
    echo '<input type="checkbox" name="modfarm_theme_settings[' . esc_attr($id) . ']" value="1" ' . checked($value, '1', false) . ' />';
}

/**
 * ============================================================
 * PPB Pattern Lanes (NEW)
 * ============================================================
 *
 * We filter dropdown options by block pattern category so PPB
 * selectors don't get cluttered.
 *
 * IMPORTANT: Categories MUST match those you register in functions.php.
 */
function modfarm_ppb_pattern_category_map(): array {
    $map = [
        // Book Layout
        'book_header_pattern' => 'modfarm-book-header',
        'book_body_pattern'   => 'modfarm-book-body',
        'book_footer_pattern' => 'modfarm-book-footer',

        // Page Layout
        'page_header_pattern' => 'modfarm-page-header',
        'page_body_pattern'   => 'modfarm-page-body',
        'page_footer_pattern' => 'modfarm-page-footer',

        // Post Layout
        'post_header_pattern' => 'modfarm-post-header',
        'post_body_pattern'   => 'modfarm-post-body',
        'post_footer_pattern' => 'modfarm-post-footer',

        'update_header_pattern' => 'modfarm-post-header',
        'update_body_pattern'   => 'modfarm-post-body',
        'update_footer_pattern' => 'modfarm-post-footer',

        'event_header_pattern' => 'modfarm-post-header',
        'event_body_pattern'   => 'modfarm-post-body',
        'event_footer_pattern' => 'modfarm-post-footer',

        // Offer Layout
        'offer_header_pattern' => 'modfarm-offer-header',
        'offer_body_pattern'   => 'modfarm-offer-body',
        'offer_footer_pattern' => 'modfarm-offer-footer',

        // Archive Layout
        'archive_header_pattern' => 'modfarm-archive-header',
        'archive_body_pattern'   => 'modfarm-archive-body',
        'archive_footer_pattern' => 'modfarm-archive-footer',

        // Archive overrides
        'archive_body_pattern_post_index'   => 'modfarm-archive-body',
        'archive_body_pattern_category'     => 'modfarm-archive-body',
        'archive_body_pattern_post_tag'     => 'modfarm-archive-body',
        'archive_body_pattern_author'       => 'modfarm-archive-body',
        'archive_body_pattern_search'       => 'modfarm-archive-body',
        'archive_body_pattern_date'         => 'modfarm-archive-body',
        'archive_body_pattern_mf_offer'     => 'modfarm-archive-body',
        'archive_body_pattern_mf_update'    => 'modfarm-archive-body',
        'archive_body_pattern_modfarm_event'=> 'modfarm-archive-body',
        'archive_body_pattern_book_series'  => 'modfarm-archive-body',
        'archive_body_pattern_book_genre'   => 'modfarm-archive-body',
        'archive_body_pattern_book_authors' => 'modfarm-archive-body',

        'archive_default_book_series_books_in_row'   => '25%',
        'archive_default_book_series_display_order'  => 'ASC',
        'archive_default_book_authors_books_in_row'  => '25%',
        'archive_default_book_authors_display_order' => 'DESC',
        'archive_default_book_authors_list_mode'     => 'flat',
        'archive_default_book_genre_books_in_row'    => '25%',
        'archive_default_book_genre_display_order'   => 'DESC',
        'archive_default_book_format_books_in_row'   => '25%',
        'archive_default_book_format_display_order'  => 'DESC',
        'archive_default_book_language_books_in_row' => '25%',
        'archive_default_book_language_display_order'=> 'DESC',
        'archive_default_book_tags_books_in_row'     => '25%',
        'archive_default_book_tags_display_order'    => 'DESC',

        // Collection layouts use per-type pseudo field IDs.
        'mfc_collection_single_header'  => 'modfarm-collection-header',
        'mfc_collection_single_body'    => 'modfarm-collection-body',
        'mfc_collection_single_footer'  => 'modfarm-collection-footer',
        'mfc_collection_archive_body'   => 'modfarm-archive-body',
    ];
    foreach (modfarm_archive_layout_contexts() as $context => $definition) {
        foreach (['header', 'body', 'footer'] as $zone) $map[modfarm_archive_layout_field($context, $zone)] = 'modfarm-archive-' . $zone;
    }
    return $map;
}

/**
 * Return registered patterns limited to a block-pattern category slug.
 *
 * @param string $category_slug e.g. "modfarm-book-header"
 * @param bool   $include_user_patterns include user/* patterns if they are registered with that category
 * @return array [slug => title]
 */
function modfarm_get_registered_patterns_by_category(string $category_slug, bool $include_user_patterns = true): array {
    $patterns = [];

    if (!class_exists('WP_Block_Patterns_Registry') || did_action('init') === 0) {
        return $patterns;
    }

    $registry = WP_Block_Patterns_Registry::get_instance();

    foreach ($registry->get_all_registered() as $pattern) {
        $slug  = $pattern['name']  ?? ($pattern['slug'] ?? '');
        $title = $pattern['title'] ?? '';

        if (!$slug || !$title) continue;

        if (!$include_user_patterns && str_starts_with($slug, 'user/')) {
            continue;
        }

        $cats = $pattern['categories'] ?? [];
        if (!is_array($cats)) $cats = [];

        if (in_array($category_slug, $cats, true)) {
            $patterns[$slug] = $title;
        }
    }

    asort($patterns, SORT_NATURAL | SORT_FLAG_CASE);

    return $patterns;
}

/**
 * Return patterns for a given PPB field ID using the lane map.
 *
 * If a field isn't mapped, fall back to previous behavior:
 * show all modfarm/* + user/* patterns.
 */
function modfarm_get_registered_patterns_for_field(string $field_id): array {
    $map = modfarm_ppb_pattern_category_map();
    $map_field_id = isset($map[$field_id]) ? $field_id : preg_replace('/__.*/', '', $field_id);
    $map_field_id = is_string($map_field_id) ? $map_field_id : $field_id;

    if (!empty($map[$map_field_id])) {
        return modfarm_get_registered_patterns_by_category($map[$map_field_id], true);
    }

    // Fallback: old behavior (all modfarm/* + user/*)
    $patterns = [];

    if (!class_exists('WP_Block_Patterns_Registry') || did_action('init') === 0) {
        return $patterns;
    }

    $registry = WP_Block_Patterns_Registry::get_instance();

    foreach ($registry->get_all_registered() as $pattern) {
        $slug  = $pattern['name']  ?? ($pattern['slug'] ?? '');
        $title = $pattern['title'] ?? '';

        if (!$slug || !$title) continue;

        if (str_starts_with($slug, 'modfarm/') || str_starts_with($slug, 'user/')) {
            $patterns[$slug] = $title;
        }
    }

    asort($patterns, SORT_NATURAL | SORT_FLAG_CASE);

    return $patterns;
}

/**
 * Pattern dropdown (PPB selector) Ã¢â‚¬â€œ now category-scoped by lane map.
 */
function modfarm_pattern_dropdown($args) {
    $id      = $args['id'];
    $options = get_option('modfarm_theme_settings');
    $value   = isset($args['archive_context']) ? modfarm_archive_layout_raw($args['archive_context'], $args['archive_zone'], (array) $options) : ($options[$id] ?? '');
    $selected_value = modfarm_ppb_normalize_admin_pattern_value($value);

    $patterns = modfarm_get_registered_patterns_for_field($id);
    if ($selected_value !== 'default' && !isset($patterns[$selected_value])) {
        $patterns[$selected_value] = __('Current selection', 'modfarm') . ' — ' . $selected_value;
    }

    echo '<select name="modfarm_theme_settings[' . esc_attr($id) . ']">';
    echo '<option value="default"' . selected($selected_value, 'default', false) . '>' . esc_html__('Default', 'modfarm') . '</option>';

    foreach ($patterns as $slug => $title) {
        echo '<option value="' . esc_attr($slug) . '" ' . selected($selected_value, $slug, false) . '>' . esc_html($title) . '</option>';
    }

    echo '</select>';

    // Optional lane hint (comment out if you don't want it)
    $map = modfarm_ppb_pattern_category_map();
    if (!empty($map[$id])) {
        echo '<p class="description">Showing patterns in: <code>' . esc_html($map[$id]) . '</code></p>';
    }
}

/**
 * Normalize PPB admin dropdown values so legacy blank/none states show as the
 * explicit "Default" choice in the UI.
 */
function modfarm_ppb_normalize_admin_pattern_value($value): string {
    if (!is_string($value)) {
        return 'default';
    }

    $normalized = strtolower(trim($value, " \t\n\r\0\x0B-—"));
    if ($normalized === '' || $normalized === 'none' || $normalized === 'default') {
        return 'default';
    }

    if (function_exists('modfarm_ppb_normalize_slug')) {
        $mapped = modfarm_ppb_normalize_slug($value);
        if ($mapped !== '') {
            return $mapped;
        }
    }

    return $value;
}

function modfarm_get_collection_type_defs_for_settings(): array {
    $defs = get_option('mfc_content_defs', []);
    if (!is_array($defs)) {
        return [];
    }

    $types = isset($defs['types']) && is_array($defs['types']) ? $defs['types'] : [];
    $clean = [];

    foreach ($types as $slug => $def) {
        $slug = sanitize_key((string) $slug);
        if ($slug === '' || !is_array($def)) {
            continue;
        }

        $clean[$slug] = $def;
    }

    $clean = apply_filters('modfarm_collection_type_defs', $clean);

    return is_array($clean) ? $clean : [];
}

function modfarm_get_collection_type_label_for_settings(string $slug, array $def): string {
    $labels = isset($def['labels']) && is_array($def['labels']) ? $def['labels'] : [];
    $plural = isset($labels['plural']) ? sanitize_text_field((string) $labels['plural']) : '';
    $singular = isset($labels['singular']) ? sanitize_text_field((string) $labels['singular']) : '';

    return $plural !== '' ? $plural : ($singular !== '' ? $singular : $slug);
}

function modfarm_get_collection_ppb_value_for_settings(string $type, string $context, string $slot): string {
    $types = modfarm_get_collection_type_defs_for_settings();
    $value = $types[$type]['ppb'][$context][$slot] ?? '';

    return is_string($value) ? modfarm_ppb_normalize_admin_pattern_value($value) : 'default';
}

function modfarm_collection_pattern_field_id(string $context, string $slot): string {
    return 'mfc_collection_' . sanitize_key($context) . '_' . sanitize_key($slot);
}

function modfarm_collection_pattern_dropdown(string $type, string $context, string $slot): void {
    $type = sanitize_key($type);
    $context = sanitize_key($context);
    $slot = sanitize_key($slot);

    if ($type === '' || !in_array($context, ['single', 'archive'], true) || !in_array($slot, ['header', 'body', 'footer'], true)) {
        return;
    }

    $field_id = modfarm_collection_pattern_field_id($context, $slot);
    $map = modfarm_ppb_pattern_category_map();
    $category = $map[$field_id] ?? '';
    $patterns = $category !== '' ? modfarm_get_registered_patterns_by_category($category, true) : [];
    $selected_value = modfarm_get_collection_ppb_value_for_settings($type, $context, $slot);

    printf(
        '<select name="mfc_collection_ppb[%1$s][%2$s][%3$s]" data-mf-ppb-field-id="%4$s">',
        esc_attr($type),
        esc_attr($context),
        esc_attr($slot),
        esc_attr($field_id . '__' . $type)
    );
    echo '<option value="default"' . selected($selected_value, 'default', false) . '>' . esc_html__('Use default / none', 'modfarm') . '</option>';

    foreach ($patterns as $slug => $title) {
        echo '<option value="' . esc_attr($slug) . '" ' . selected($selected_value, $slug, false) . '>' . esc_html($title) . '</option>';
    }

    echo '</select>';

    if ($category !== '') {
        echo '<p class="description">Showing patterns in: <code>' . esc_html($category) . '</code></p>';
    }
}

function modfarm_get_collection_layout_mode_for_settings(string $type): string {
    return function_exists('modfarm_get_collection_layout_mode')
        ? modfarm_get_collection_layout_mode($type)
        : 'ppb';
}

function modfarm_collection_layout_mode_dropdown(string $type): void {
    $type = sanitize_key($type);
    if ($type === '') {
        return;
    }

    $value = modfarm_get_collection_layout_mode_for_settings($type);
    $options = [
        'ppb' => __('PPB', 'modfarm'),
        'hybrid' => __('Hybrid', 'modfarm'),
        'hybrid-sidebar' => __('Hybrid with Right Sidebar', 'modfarm'),
    ];

    echo '<select name="mfc_collection_layout_mode[' . esc_attr($type) . ']">';
    foreach ($options as $mode => $label) {
        echo '<option value="' . esc_attr($mode) . '"' . selected($value, $mode, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select>';
}

/**
 * Build supported content-type options for Apply All preview.
 */
function modfarm_get_ppb_apply_all_content_types(): array {
    $types = [
        'book' => 'Books',
        'page' => 'Pages',
        'post' => 'Posts',
    ];

    if (post_type_exists('offer')) {
        $types['offer'] = 'Offers';
    }

    if (post_type_exists('mf_offer')) {
        $types['mf_offer'] = 'Offers';
    }

    if (post_type_exists('mf_update')) {
        $types['mf_update'] = 'Updates';
    }

    if (post_type_exists('modfarm_event')) {
        $types['modfarm_event'] = 'Events';
    } elseif (post_type_exists('mf_event')) {
        $types['mf_event'] = 'Events';
    }

    foreach (modfarm_get_collection_type_defs_for_settings() as $slug => $def) {
        $types[$slug] = modfarm_get_collection_type_label_for_settings($slug, $def);
    }

    return $types;
}

/**
 * Build a lightweight pattern matrix for the Apply All preview UI.
 */
function modfarm_get_ppb_apply_all_pattern_matrix(): array {
    $matrix = [];

    foreach (array_keys(modfarm_get_ppb_apply_all_content_types()) as $post_type) {
        foreach (['header', 'body', 'footer'] as $zone) {
            $field_id = function_exists('modfarm_ppb_get_field_id_for_post_zone')
                ? modfarm_ppb_get_field_id_for_post_zone($post_type, $zone)
                : '';
            $matrix[$post_type][$zone] = [];

            if ($field_id === '') {
                continue;
            }

            foreach (modfarm_get_registered_patterns_for_field($field_id) as $slug => $title) {
                $matrix[$post_type][$zone][] = [
                    'value' => $slug,
                    'label' => $title,
                ];
            }
        }
    }

    return $matrix;
}

/**
 * Build visualizer content type definitions for the PPB layout browser.
 */
function modfarm_get_ppb_visualizer_content_types(): array {
    $types = [
        'book' => [
            'label' => __('Books', 'modfarm'),
            'sample_label' => __('Sample Book', 'modfarm'),
            'fields' => [
                'header' => 'book_header_pattern',
                'body' => 'book_body_pattern',
                'footer' => 'book_footer_pattern',
            ],
        ],
        'page' => [
            'label' => __('Pages', 'modfarm'),
            'sample_label' => __('Sample Page', 'modfarm'),
            'fields' => [
                'header' => 'page_header_pattern',
                'body' => 'page_body_pattern',
                'footer' => 'page_footer_pattern',
            ],
        ],
        'post' => [
            'label' => __('Posts', 'modfarm'),
            'sample_label' => __('Sample Post', 'modfarm'),
            'fields' => [
                'header' => 'post_header_pattern',
                'body' => 'post_body_pattern',
                'footer' => 'post_footer_pattern',
            ],
        ],
    ];

    if (post_type_exists('offer')) {
        $types['offer'] = [
            'label' => __('Offers', 'modfarm'),
            'sample_label' => __('Sample Offer', 'modfarm'),
            'fields' => [
                'header' => 'offer_header_pattern',
                'body' => 'offer_body_pattern',
                'footer' => 'offer_footer_pattern',
            ],
        ];
    } elseif (post_type_exists('mf_offer')) {
        $types['mf_offer'] = [
            'label' => __('Offers', 'modfarm'),
            'sample_label' => __('Sample Offer', 'modfarm'),
            'fields' => [
                'header' => 'offer_header_pattern',
                'body' => 'offer_body_pattern',
                'footer' => 'offer_footer_pattern',
            ],
        ];
    }

    if (post_type_exists('mf_update')) {
        $types['mf_update'] = [
            'label' => __('Updates', 'modfarm'),
            'sample_label' => __('Sample Update', 'modfarm'),
            'fields' => [
                'header' => 'update_header_pattern',
                'body' => 'update_body_pattern',
                'footer' => 'update_footer_pattern',
            ],
        ];
    }

    $event_post_type = post_type_exists('modfarm_event') ? 'modfarm_event' : (post_type_exists('mf_event') ? 'mf_event' : '');
    if ($event_post_type !== '') {
        $types[$event_post_type] = [
            'label' => __('Events', 'modfarm'),
            'sample_label' => __('Sample Event', 'modfarm'),
            'fields' => [
                'header' => 'event_header_pattern',
                'body' => 'event_body_pattern',
                'footer' => 'event_footer_pattern',
            ],
        ];
    }

    $types['archive'] = [
        'label' => __('Other Archives', 'modfarm'),
        'sample_label' => __('Archive Context', 'modfarm'),
        'fields' => [
            'header' => 'archive_header_pattern',
            'body' => 'archive_body_pattern',
            'footer' => 'archive_footer_pattern',
        ],
    ];

    foreach (modfarm_get_collection_type_defs_for_settings() as $slug => $def) {
        $label = modfarm_get_collection_type_label_for_settings($slug, $def);

        $types['mfc_collection_single__' . $slug] = [
            'label' => $label,
            'sample_label' => sprintf(__('Sample %s', 'modfarm'), $label),
            'fields' => [
                'header' => 'mfc_collection_single_header__' . $slug,
                'body' => 'mfc_collection_single_body__' . $slug,
                'footer' => 'mfc_collection_single_footer__' . $slug,
            ],
        ];

    }

    foreach (modfarm_archive_layout_contexts() as $context => $definition) {
        $fields = [];
        foreach (['header', 'body', 'footer'] as $zone) $fields[$zone] = modfarm_archive_layout_field($context, $zone);
        $types['archive_context__' . $context] = ['label' => $definition['label'], 'sample_label' => 'Archive layout preview', 'fields' => $fields, 'hidden_tab' => true];
    }
    return $types;
}

/**
 * Return sample posts for the visualizer. These are only used as render context.
 */
function modfarm_get_ppb_visualizer_samples(): array {
    $samples = [];

    foreach (modfarm_get_ppb_visualizer_content_types() as $post_type => $config) {
        if (str_starts_with($post_type, 'mfc_collection_single__')) {
            $collection_type = substr($post_type, strlen('mfc_collection_single__'));
            $query_post_type = sanitize_key($collection_type);
        } else {
            $query_post_type = $post_type;
        }

        if ($post_type === 'archive' || !post_type_exists($query_post_type)) {
            $samples[$post_type] = [];
            continue;
        }

        $posts = get_posts([
            'post_type' => $query_post_type,
            'post_status' => ['publish', 'draft', 'private'],
            'posts_per_page' => in_array($post_type, ['page', 'post', 'book'], true) ? -1 : 12,
            'orderby' => 'date',
            'order' => 'DESC',
            'suppress_filters' => false,
        ]);

        $posts = array_values(array_filter($posts, static function ($post) { return current_user_can('edit_post', $post->ID); }));
        $samples[$post_type] = array_map(static function ($post) {
            return [
                'value' => (string) $post->ID,
                'label' => get_the_title($post) ?: __('Untitled', 'modfarm'),
            ];
        }, $posts);
    }

    return $samples;
}

/**
 * Return one representative book for the Book Presentation preview.
 */
function modfarm_get_book_presentation_preview_sample(): array {
    $fallback = [
        'title' => __('Book Title', 'modfarm'),
        'series' => __('Series Name', 'modfarm'),
        'coverUrl' => '',
        'hasRealBook' => false,
    ];

    if (!post_type_exists('book')) {
        return $fallback;
    }

    $books = get_posts([
        'post_type' => 'book',
        'post_status' => ['publish', 'draft', 'private'],
        'posts_per_page' => 8,
        'orderby' => 'date',
        'order' => 'DESC',
        'suppress_filters' => false,
    ]);

    foreach ($books as $book) {
        $book_id = (int) $book->ID;
        $cover_url = get_the_post_thumbnail_url($book_id, 'large') ?: '';

        foreach (['cover_ebook', 'cover_image_kindle', 'cover_image_flat', 'cover_image_3d', 'cover_image_audio', 'cover_image_composite'] as $meta_key) {
            if ($cover_url !== '') {
                break;
            }

            $meta_value = get_post_meta($book_id, $meta_key, true);
            if (!$meta_value) {
                continue;
            }

            $cover_url = is_numeric($meta_value)
                ? (wp_get_attachment_image_url((int) $meta_value, 'large') ?: '')
                : esc_url_raw((string) $meta_value);
        }

        $series = '';
        $series_terms = get_the_terms($book_id, 'book-series');
        if (!empty($series_terms) && !is_wp_error($series_terms)) {
            $series = $series_terms[0]->name;
            $series_position = get_post_meta($book_id, 'series_position', true);
            if ($series_position !== '') {
                $series .= ' ' . __('Book', 'modfarm') . ' ' . $series_position;
            }
        }

        if ($cover_url !== '') {
            return [
                'title' => get_the_title($book_id) ?: $fallback['title'],
                'series' => $series ?: $fallback['series'],
                'coverUrl' => $cover_url,
                'hasRealBook' => true,
            ];
        }
    }

    if (!empty($books)) {
        $book_id = (int) $books[0]->ID;
        return [
            'title' => get_the_title($book_id) ?: $fallback['title'],
            'series' => $fallback['series'],
            'coverUrl' => '',
            'hasRealBook' => true,
        ];
    }

    return $fallback;
}

/**
 * Resolve a submitted visualizer slug against the field's central default.
 */
function modfarm_ppb_visualizer_resolve_slug(string $field_id, string $submitted, array $options): string {
    $submitted = trim($submitted);
    if ($submitted !== '' && $submitted !== 'default') {
        return function_exists('modfarm_ppb_normalize_slug') ? modfarm_ppb_normalize_slug($submitted) : $submitted;
    }

    foreach (modfarm_archive_layout_contexts() as $context => $definition) {
        foreach (['header', 'body', 'footer'] as $zone) {
            if ($field_id === modfarm_archive_layout_field($context, $zone)) {
                return modfarm_resolve_archive_zone_pattern($zone, array_merge($options, [$field_id => '']), $context);
            }
        }
    }

    if (str_starts_with($field_id, 'mfc_collection_')) {
        if (preg_match('/^mfc_collection_(single|archive)_(header|body|footer)__(.+)$/', $field_id, $matches) && function_exists('modfarm_get_collection_patterns')) {
            $patterns = modfarm_get_collection_patterns(sanitize_key($matches[3]), sanitize_key($matches[1]));
            $slot = sanitize_key($matches[2]);
            return isset($patterns[$slot]) ? (string) $patterns[$slot] : '';
        }

        return '';
    }

    return function_exists('modfarm_ppb_resolve_pattern_slug')
        ? modfarm_ppb_resolve_pattern_slug($field_id, '', $options)
        : '';
}

/**
 * Return frontend stylesheet URLs needed by ModFarm blocks inside the preview iframe.
 */
function modfarm_ppb_visualizer_stylesheet_urls(): array {
    $theme_dir = get_template_directory();
    $theme_uri = get_template_directory_uri();
    $urls = [
        includes_url('css/dist/block-library/style.min.css'),
        get_stylesheet_uri(),
        $theme_uri . '/assets/css/common.css',
        $theme_uri . '/assets/css/book-cards.css',
        $theme_uri . '/assets/css/footers.css',
    ];

    if (function_exists('modfarm_font_stylesheet_urls')) {
        $settings = get_option('modfarm_theme_settings', []);
        $catalog = modfarm_font_library(); $families = [];
        foreach (['body_font','heading_font','site_title_font','nav_font'] as $key) {
            $family = modfarm_effective_font_family($settings[$key] ?? '', $key === 'heading_font' ? 'Merriweather' : 'Source Sans Pro');
            if (isset($catalog[$family])) $families[$family] = modfarm_google_font_family_query($catalog[$family]);
        }
        $urls = array_merge($urls, modfarm_font_stylesheet_urls($families));
    }

    $block_json_files = glob($theme_dir . '/blocks/*/block.json') ?: [];
    foreach ($block_json_files as $block_json) {
        $block_data = json_decode((string) file_get_contents($block_json), true);
        if (!is_array($block_data) || empty($block_data['style'])) {
            continue;
        }

        $styles = is_array($block_data['style']) ? $block_data['style'] : [$block_data['style']];
        foreach ($styles as $style) {
            if (!is_string($style) || !str_starts_with($style, 'file:')) {
                continue;
            }

            $relative = ltrim(substr($style, 5), './\\');
            $path = dirname($block_json) . '/' . str_replace('\\', '/', $relative);
            if (!file_exists($path)) {
                continue;
            }

            $urls[] = $theme_uri . '/blocks/' . basename(dirname($block_json)) . '/' . str_replace('\\', '/', $relative);
        }
    }

    return array_values(array_unique(array_filter($urls)));
}

/**
 * Capture inline design-token styles normally printed into frontend/admin heads.
 */
function modfarm_ppb_visualizer_inline_token_styles(): string {
    $callbacks = [
        'modfarm_output_frontend_design_styles',
        'modfarm_output_global_color_tokens',
        'modfarm_output_navigation_tokens',
        'modfarm_output_book_card_design_tokens',
        'modfarm_output_book_page_button_design_tokens',
    ];

    ob_start();
    foreach ($callbacks as $callback) {
        if (function_exists($callback)) {
            $callback();
        }
    }

    return (string) ob_get_clean();
}

/**
 * Render a small iframe document for the PPB visualizer.
 */
function modfarm_build_ppb_visualizer_document(array $args): string {
    $types = modfarm_get_ppb_visualizer_content_types();
    $content_type = sanitize_key($args['content_type'] ?? 'book');
    if (!isset($types[$content_type])) {
        $content_type = 'book';
    }

    $preview_scope = sanitize_key($args['preview_scope'] ?? 'ppb_layout');
    if ($preview_scope === '') {
        $preview_scope = 'ppb_layout';
    }

    $active_zone = sanitize_key($args['active_zone'] ?? 'header');
    if (!in_array($active_zone, ['header', 'body', 'footer'], true)) {
        $active_zone = 'header';
    }

    $options = get_option('modfarm_theme_settings', []);
    if (!is_array($options)) {
        $options = [];
    }

    $sample_id = absint($args['sample_id'] ?? 0);
    $sample_is_active = false;
    if ($sample_id > 0 && $content_type !== 'archive') {
        $sample_post = get_post($sample_id);
        $expected_post_type = str_starts_with($content_type, 'mfc_collection_single__')
            ? sanitize_key(substr($content_type, strlen('mfc_collection_single__')))
            : $content_type;
        if ($sample_post && $sample_post->post_type === $expected_post_type) {
            $GLOBALS['post'] = $sample_post;
            setup_postdata($sample_post);
            $sample_is_active = true;
        }
    }

    $fields = $types[$content_type]['fields'];
    $submitted_patterns = is_array($args['patterns'] ?? null) ? $args['patterns'] : [];
    $zone_markup = [];
    $resolved = [];

    $rendered_preview = modfarm_ppb_visualizer_capture_styles(static function () use ($fields, $submitted_patterns, $options, &$resolved) {
        $zone_markup = [];
        foreach (['header', 'body', 'footer'] as $zone) {
            $field_id = $fields[$zone] ?? '';
            $slug = $field_id ? modfarm_ppb_visualizer_resolve_slug($field_id, (string) ($submitted_patterns[$zone] ?? ''), $options) : '';
            $resolved[$zone] = $slug;
            $content = ($slug && function_exists('modfarm_ppb_get_pattern_content_by_slug'))
                ? modfarm_ppb_get_pattern_content_by_slug($slug)
                : '';
    
            $zone_markup[$zone] = sprintf(
                '<div class="mf-ppb-viz-zone mf-ppb-viz-zone--%1$s" data-zone="%1$s">%2$s</div>',
                esc_attr($zone),
                do_blocks($content)
            );
        }
        return $zone_markup;
    });
    $zone_markup = $rendered_preview['content'];

    $body_classes = get_body_class([
        'mf-ppb-visualizer-doc',
        'mf-ppb-visualizer-doc--scope-' . sanitize_html_class($preview_scope),
        'mf-ppb-visualizer-doc--' . sanitize_html_class($content_type),
        'wp-site-blocks',
    ]);
    $global_styles = function_exists('wp_get_global_stylesheet') ? wp_get_global_stylesheet() : '';

    $document = '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    foreach (modfarm_ppb_visualizer_stylesheet_urls() as $stylesheet_url) {
        $document .= '<link rel="stylesheet" href="' . esc_url($stylesheet_url) . '">';
    }
    $document .= $rendered_preview['styles'];
    $document .= modfarm_ppb_visualizer_inline_token_styles();
    if ($global_styles !== '') {
        $document .= '<style id="global-styles-inline-css">' . str_replace('</style', '<\/style', $global_styles) . '</style>';
    }
    $document .= '<style>
      html{margin:0;padding:0;background:var(--mfs-background,#fff);overflow-x:hidden;overflow-y:auto;}
      body{margin:0;padding:0;background:var(--mfs-background,#fff);color:var(--mfs-body,#1d2327);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;font-size:13px;line-height:1.45;overflow-x:hidden;overflow-y:auto;}
      a{color:var(--mfs-link,#2271b1);}
      h1,h2,h3,h4,h5,h6{color:var(--mfs-heading,var(--mfs-body,#1d2327));}
      .mf-ppb-viz-canvas{width:100%;min-height:100vh;background:var(--mfs-background,#fff);overflow:visible;}
      .mf-ppb-viz-zone{position:relative;min-height:24px;overflow:visible;}
      .mf-ppb-viz-zone:empty::after{content:"Pattern preview unavailable";display:block;padding:24px;color:#646970;background:#f6f7f7;}
      .mf-ppb-viz-zone > *:first-child{margin-top:0;}
      .mf-ppb-viz-zone > *:last-child{margin-bottom:0;}
      .wp-site-blocks{padding:0;}
      img{max-width:100%;height:auto;}
    </style>';
    $document .= '</head><body class="' . esc_attr(implode(' ', $body_classes)) . '"><div class="wp-site-blocks"><main class="mf-ppb-viz-canvas">';
    $document .= $zone_markup['header'] . $zone_markup['body'] . $zone_markup['footer'];
    $document .= '</main></div></body></html>';

    if ($sample_is_active) {
        wp_reset_postdata();
    }

    return $document;
}

/**
 * AJAX endpoint for the PPB layout browser visual preview.
 */
function modfarm_ajax_ppb_visualizer_preview() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => __('You do not have permission to preview PPB layouts.', 'modfarm')], 403);
    }

    check_ajax_referer('modfarm_ppb_visualizer_preview', 'nonce');

    $patterns = [];
    $raw_patterns = isset($_POST['patterns']) ? wp_unslash($_POST['patterns']) : '';
    if (is_string($raw_patterns) && $raw_patterns !== '') {
        $decoded = json_decode($raw_patterns, true);
        if (is_array($decoded)) {
            $patterns = $decoded;
        }
    }

    $sample_id = isset($_POST['sampleId']) ? absint($_POST['sampleId']) : 0;
    $content_type = isset($_POST['contentType']) ? sanitize_key(wp_unslash($_POST['contentType'])) : 'book';
    $types = modfarm_get_ppb_visualizer_content_types();
    if ($sample_id > 0) {
        $post = get_post($sample_id);
        $expected = str_starts_with($content_type, 'mfc_collection_single__')
            ? substr($content_type, strlen('mfc_collection_single__')) : $content_type;
        if (!$post || !isset($types[$content_type]) || $post->post_type !== $expected || !current_user_can('edit_post', $sample_id)) {
            wp_send_json_error(['message' => 'Choose content you can edit in this content type.'], 403);
        }
        if (isset($_POST['operation'])) {
            $operation = is_string($_POST['operation']) ? wp_unslash($_POST['operation']) : '';
            $value = isset($_POST['value']) && is_string($_POST['value']) ? wp_unslash($_POST['value']) : '';
            $plan = modfarm_settings_structural_layout_plan($post, $operation, $value);
            if (!$plan) wp_send_json_error(['message' => 'This layout change is no longer available.'], 409);
            $url = $post->post_status === 'publish' ? get_permalink($post) : get_preview_post_link($post);
            $url = add_query_arg([
                'mf_settings_preview' => $sample_id,
                'mf_settings_nonce' => wp_create_nonce('modfarm_settings_content_preview_' . $sample_id),
                'mf_settings_operation' => $operation,
                'mf_settings_value' => $value,
            ], $url);
            wp_send_json_success([
                'url' => $url,
                'message' => $operation === 'convert'
                    ? 'Conversion switches to Default (PPB), keeps the saved blocks in the Body, and adds empty Header and Footer zones.'
                    : 'Previewing the assigned template with the saved content.',
                'apply' => [
                    'nonce' => wp_create_nonce(modfarm_settings_layout_apply_action($post, $plan)),
                    'operation' => $operation,
                    'value' => $value,
                ],
            ]);
        }
        $raw_changed = isset($_POST['changedPatterns']) ? wp_unslash($_POST['changedPatterns']) : '';
        $changed = is_string($raw_changed) ? json_decode($raw_changed, true) : [];
        $local = isset($_POST['localLayout']) && in_array($content_type, ['page', 'post', 'book'], true);
        $resolved = [];
        foreach (['header', 'body', 'footer'] as $zone) {
            if (!is_array($changed) || !isset($changed[$zone]) || !is_string($changed[$zone])) continue;
            $field = $types[$content_type]['fields'][$zone] ?? '';
            if ($local && (!$field || !isset(modfarm_get_registered_patterns_for_field($field)[$changed[$zone]]))) continue;
            if ($field) $resolved[$zone] = modfarm_ppb_visualizer_resolve_slug($field, $changed[$zone], get_option('modfarm_theme_settings', []));
        }
        $plan = modfarm_settings_content_preview_plan($post, $resolved, $local);
        $url = $post->post_status === 'publish' ? get_permalink($post) : get_preview_post_link($post);
        $url = add_query_arg([
            'mf_settings_preview' => $sample_id,
            'mf_settings_nonce' => wp_create_nonce('modfarm_settings_content_preview_' . $sample_id),
            'mf_settings_patterns' => wp_json_encode($resolved),
        ], $url);
        if ($local) $url = add_query_arg('mf_settings_local', '1', $url);
        $message = $resolved ? 'Previewing layout changes. ' : 'Current page. ';
        $message .= implode(' ', $plan['messages']);
        if ($resolved && !$local) $message .= ' Saving defaults does not apply replacements to this page.';
        $applicable = $plan['replacements'] + $plan['chrome'];
        $apply = $local && $applicable && count($applicable) === count($resolved) ? [
            'nonce' => wp_create_nonce(modfarm_settings_layout_apply_action($post, $plan)),
            'patterns' => $resolved,
            'confirm' => (bool) $plan['replacements'],
        ] : null;
        wp_send_json_success(['url' => $url, 'message' => trim($message), 'apply' => $apply]);
    }

    $html = modfarm_build_ppb_visualizer_document([
        'content_type' => isset($_POST['contentType']) ? sanitize_key(wp_unslash($_POST['contentType'])) : 'book',
        'sample_id' => isset($_POST['sampleId']) ? absint($_POST['sampleId']) : 0,
        'active_zone' => isset($_POST['activeZone']) ? sanitize_key(wp_unslash($_POST['activeZone'])) : 'header',
        'preview_scope' => isset($_POST['previewScope']) ? sanitize_key(wp_unslash($_POST['previewScope'])) : 'ppb_layout',
        'patterns' => $patterns,
    ]);

    wp_send_json_success(['html' => $html]);
}
add_action('wp_ajax_modfarm_ppb_visualizer_preview', 'modfarm_ajax_ppb_visualizer_preview');

/**
 * Persistent option names for chunked PPB Apply All runs.
 */
function modfarm_ppb_apply_all_active_runs_option_name(): string {
    return 'modfarm_ppb_apply_all_active_runs';
}

function modfarm_ppb_apply_all_run_log_option_name(): string {
    return 'modfarm_ppb_apply_all_run_log';
}

/**
 * Resolve a persistent run type label for admin UI.
 */
function modfarm_ppb_get_run_type_label(array $run): string {
    $run_type = (string) ($run['run_type'] ?? 'apply_all');
    return $run_type === 'safe_convert' ? 'Safe Convert' : 'Apply All';
}

/**
 * Resolve the primary action label for progress and results.
 */
function modfarm_ppb_get_run_primary_action_label(array $run): string {
    $run_type = (string) ($run['run_type'] ?? 'apply_all');
    return $run_type === 'safe_convert' ? 'Converted' : 'Updated';
}

/**
 * Read and write active Apply All run records.
 */
function modfarm_ppb_get_apply_all_active_runs(): array {
    $runs = get_option(modfarm_ppb_apply_all_active_runs_option_name(), []);
    return is_array($runs) ? $runs : [];
}

function modfarm_ppb_save_apply_all_active_runs(array $runs): void {
    update_option(modfarm_ppb_apply_all_active_runs_option_name(), $runs, false);
}

function modfarm_ppb_get_apply_all_run(string $run_id): array {
    $runs = modfarm_ppb_get_apply_all_active_runs();
    $run = $runs[$run_id] ?? [];
    return is_array($run) ? $run : [];
}

function modfarm_ppb_store_apply_all_run(array $run): void {
    if (empty($run['run_id']) || !is_string($run['run_id'])) {
        return;
    }

    $runs = modfarm_ppb_get_apply_all_active_runs();
    $runs[$run['run_id']] = $run;
    modfarm_ppb_save_apply_all_active_runs($runs);
}

function modfarm_ppb_delete_apply_all_run(string $run_id): void {
    $runs = modfarm_ppb_get_apply_all_active_runs();
    unset($runs[$run_id]);
    modfarm_ppb_save_apply_all_active_runs($runs);
}

/**
 * Read and append recent completed Apply All runs.
 */
function modfarm_ppb_get_apply_all_run_log(): array {
    $log = get_option(modfarm_ppb_apply_all_run_log_option_name(), []);
    return is_array($log) ? $log : [];
}

function modfarm_ppb_append_apply_all_run_log(array $run): void {
    $log = modfarm_ppb_get_apply_all_run_log();
    array_unshift($log, $run);
    $log = array_slice($log, 0, 15);
    update_option(modfarm_ppb_apply_all_run_log_option_name(), $log, false);
}

/**
 * Shape an active run into lightweight progress data for the admin UI.
 */
function modfarm_ppb_get_apply_all_run_progress(array $run): array {
    $eligible_total = (int) ($run['eligible_total'] ?? 0);
    $remaining = is_array($run['queue'] ?? null) ? count($run['queue']) : 0;
    $processed = max(0, $eligible_total - $remaining);
    $percent = $eligible_total > 0 ? (int) floor(($processed / $eligible_total) * 100) : 100;

    return [
        'run_id' => (string) ($run['run_id'] ?? ''),
        'run_type' => (string) ($run['run_type'] ?? 'apply_all'),
        'run_type_label' => modfarm_ppb_get_run_type_label($run),
        'primary_action_label' => modfarm_ppb_get_run_primary_action_label($run),
        'status' => (string) ($run['status'] ?? 'queued'),
        'content_type' => (string) ($run['content_type'] ?? ''),
        'zone' => (string) ($run['zone'] ?? ''),
        'pattern' => (string) ($run['pattern'] ?? ''),
        'eligible_total' => $eligible_total,
        'processed' => $processed,
        'remaining' => $remaining,
        'percent' => $percent,
        'totals' => is_array($run['totals'] ?? null) ? $run['totals'] : [],
        'started_at' => (string) ($run['started_at'] ?? ''),
        'updated_at' => (string) ($run['updated_at'] ?? ''),
        'finished_at' => (string) ($run['finished_at'] ?? ''),
    ];
}

/**
 * Process one Apply All batch and return the updated run record.
 */
function modfarm_ppb_process_apply_all_run_batch(array $run): array {
    $queue = array_values(array_map('intval', is_array($run['queue'] ?? null) ? $run['queue'] : []));
    $batch_size = max(1, (int) ($run['batch_size'] ?? 25));
    $batch = array_splice($queue, 0, $batch_size);

    $run['status'] = 'running';
    $run['queue'] = $queue;

    foreach ($batch as $post_id) {
        $item = modfarm_get_ppb_apply_all_item_preview($post_id, (string) $run['content_type'], (string) $run['zone']);
        $action = (string) ($item['action'] ?? '');

        if ($action !== 'will_update') {
            if ($action === 'skip_locked') {
                $run['totals']['skipped_locked'] = (int) ($run['totals']['skipped_locked'] ?? 0) + 1;
            } else {
                $run['totals']['skipped_legacy'] = (int) ($run['totals']['skipped_legacy'] ?? 0) + 1;
            }
            continue;
        }

        $preserves_slots = !empty($item['zone']['contains_content_slot']);
        $updated = function_exists('modfarm_ppb_replace_post_zone_with_pattern')
            ? modfarm_ppb_replace_post_zone_with_pattern($post_id, (string) $run['zone'], (string) $run['pattern'])
            : false;

        if ($updated) {
            $run['totals']['updated'] = (int) ($run['totals']['updated'] ?? 0) + 1;
            if ($preserves_slots) {
                $run['totals']['slot_content_preserved'] = (int) ($run['totals']['slot_content_preserved'] ?? 0) + 1;
            }
            if (count($run['updated_items'] ?? []) < 100) {
                $run['updated_items'][] = [
                    'post_id' => $post_id,
                    'title' => $item['title'] ?? sprintf('#%d', $post_id),
                ];
            }
            continue;
        }

        $run['totals']['failed'] = (int) ($run['totals']['failed'] ?? 0) + 1;
        if (count($run['failed_items'] ?? []) < 100) {
            $run['failed_items'][] = [
                'post_id' => $post_id,
                'title' => $item['title'] ?? sprintf('#%d', $post_id),
                'message' => __('Replacement did not produce a content change.', 'modfarm'),
            ];
        }
    }

    $run['updated_at'] = gmdate('c');

    if (empty($run['queue'])) {
        $run['status'] = 'completed';
        $run['finished_at'] = gmdate('c');
    }

    return $run;
}

/**
 * Process one Safe Convert batch and return the updated run record.
 */
function modfarm_ppb_process_safe_convert_run_batch(array $run): array {
    $queue = array_values(array_map('intval', is_array($run['queue'] ?? null) ? $run['queue'] : []));
    $batch_size = max(1, (int) ($run['batch_size'] ?? 25));
    $batch = array_splice($queue, 0, $batch_size);

    $run['status'] = 'running';
    $run['queue'] = $queue;

    foreach ($batch as $post_id) {
        $item = function_exists('modfarm_get_ppb_safe_convert_item_preview')
            ? modfarm_get_ppb_safe_convert_item_preview($post_id, (string) $run['content_type'])
            : [];
        $action = (string) ($item['action'] ?? '');

        if ($action !== 'will_convert') {
            $run['totals']['skipped_zoned'] = (int) ($run['totals']['skipped_zoned'] ?? 0) + 1;
            continue;
        }

        $converted = function_exists('modfarm_ppb_safe_convert_post_to_zoned')
            ? modfarm_ppb_safe_convert_post_to_zoned($post_id)
            : false;

        if ($converted) {
            $run['totals']['updated'] = (int) ($run['totals']['updated'] ?? 0) + 1;
            if (!empty($item['has_slot_content'])) {
                $run['totals']['slot_content_preserved'] = (int) ($run['totals']['slot_content_preserved'] ?? 0) + 1;
            }
            if (count($run['updated_items'] ?? []) < 100) {
                $run['updated_items'][] = [
                    'post_id' => $post_id,
                    'title' => $item['title'] ?? sprintf('#%d', $post_id),
                ];
            }
            continue;
        }

        $run['totals']['failed'] = (int) ($run['totals']['failed'] ?? 0) + 1;
        if (count($run['failed_items'] ?? []) < 100) {
            $run['failed_items'][] = [
                'post_id' => $post_id,
                'title' => $item['title'] ?? sprintf('#%d', $post_id),
                'message' => __('Safe Convert did not produce a content change.', 'modfarm'),
            ];
        }
    }

    $run['updated_at'] = gmdate('c');

    if (empty($run['queue'])) {
        $run['status'] = 'completed';
        $run['finished_at'] = gmdate('c');
    }

    return $run;
}

/**
 * Process one batch for any persistent PPB run type.
 */
function modfarm_ppb_process_run_batch(array $run): array {
    $run_type = (string) ($run['run_type'] ?? 'apply_all');
    if ($run_type === 'safe_convert') {
        return modfarm_ppb_process_safe_convert_run_batch($run);
    }

    return modfarm_ppb_process_apply_all_run_batch($run);
}

/**
 * Render a lightweight persistent run log for recent PPB batch activity.
 */
function modfarm_render_ppb_apply_all_run_log_markup(): string {
    $runs = modfarm_ppb_get_apply_all_run_log();

    ob_start();
    ?>
    <div class="mf-ppb-run-log">
        <h4>Recent PPB Runs</h4>
        <?php if (empty($runs)) : ?>
            <p class="description">No completed PPB runs have been logged yet.</p>
        <?php else : ?>
            <ul class="mf-ppb-run-log__items">
                <?php foreach ($runs as $run) :
                    $content_type_label = modfarm_get_ppb_apply_all_content_types()[$run['content_type'] ?? ''] ?? ucfirst((string) ($run['content_type'] ?? 'Items'));
                    $zone_label = ucfirst((string) ($run['zone'] ?? 'zone'));
                    $totals = is_array($run['totals'] ?? null) ? $run['totals'] : [];
                    ?>
                    <li class="mf-ppb-run-log__item">
                        <div class="mf-ppb-run-log__title">
                            <strong><?php echo esc_html($content_type_label . ' · ' . $zone_label . ' Zone'); ?></strong>
                            <span><?php echo esc_html((string) ($run['finished_at'] ?? $run['started_at'] ?? '')); ?></span>
                        </div>
                        <div class="mf-ppb-run-log__meta">
                            <span><?php echo esc_html((string) ($run['pattern'] ?? '')); ?></span>
                            <span>Eligible: <?php echo esc_html((string) ($run['eligible_total'] ?? 0)); ?></span>
                            <span>Updated: <?php echo esc_html((string) ($totals['updated'] ?? 0)); ?></span>
                            <span>Skipped locked: <?php echo esc_html((string) ($totals['skipped_locked'] ?? 0)); ?></span>
                            <span>Skipped non-zoned: <?php echo esc_html((string) ($totals['skipped_legacy'] ?? 0)); ?></span>
                            <span>Failed: <?php echo esc_html((string) ($totals['failed'] ?? 0)); ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * Render a lightweight persistent run log for recent PPB batch activity.
 */
function modfarm_render_ppb_run_log_markup(): string {
    $runs = modfarm_ppb_get_apply_all_run_log();

    ob_start();
    ?>
    <div class="mf-ppb-run-log">
        <h4>Recent PPB Runs</h4>
        <?php if (empty($runs)) : ?>
            <p class="description">No completed PPB runs have been logged yet.</p>
        <?php else : ?>
            <ul class="mf-ppb-run-log__items">
                <?php foreach ($runs as $run) :
                    $content_type_label = modfarm_get_ppb_apply_all_content_types()[$run['content_type'] ?? ''] ?? ucfirst((string) ($run['content_type'] ?? 'Items'));
                    $run_type = (string) ($run['run_type'] ?? 'apply_all');
                    $run_type_label = modfarm_ppb_get_run_type_label($run);
                    $zone = (string) ($run['zone'] ?? '');
                    $totals = is_array($run['totals'] ?? null) ? $run['totals'] : [];
                    $primary_action_label = modfarm_ppb_get_run_primary_action_label($run);
                    ?>
                    <li class="mf-ppb-run-log__item">
                        <div class="mf-ppb-run-log__title">
                            <strong><?php echo esc_html($content_type_label . ' - ' . $run_type_label . ($zone !== '' ? ' - ' . ucfirst($zone) . ' Zone' : '')); ?></strong>
                            <span><?php echo esc_html((string) ($run['finished_at'] ?? $run['started_at'] ?? '')); ?></span>
                        </div>
                        <div class="mf-ppb-run-log__meta">
                            <span><?php echo esc_html((string) ($run['pattern'] ?? '')); ?></span>
                            <span>Eligible: <?php echo esc_html((string) ($run['eligible_total'] ?? 0)); ?></span>
                            <span><?php echo esc_html($primary_action_label); ?>: <?php echo esc_html((string) ($totals['updated'] ?? 0)); ?></span>
                            <?php if ($run_type === 'safe_convert') : ?>
                                <span>Skipped zoned: <?php echo esc_html((string) ($totals['skipped_zoned'] ?? 0)); ?></span>
                            <?php else : ?>
                                <span>Skipped locked: <?php echo esc_html((string) ($totals['skipped_locked'] ?? 0)); ?></span>
                                <span>Skipped non-zoned: <?php echo esc_html((string) ($totals['skipped_legacy'] ?? 0)); ?></span>
                            <?php endif; ?>
                            <span>Failed: <?php echo esc_html((string) ($totals['failed'] ?? 0)); ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * Render the Apply All preview report as admin HTML.
 */
function modfarm_render_ppb_apply_all_preview_markup(array $report): string {
    $totals = $report['totals'] ?? [];
    $items = $report['items'] ?? [];
    $content_type_label = modfarm_get_ppb_apply_all_content_types()[$report['content_type'] ?? ''] ?? ucfirst((string) ($report['content_type'] ?? 'Items'));
    $zone_label = ucfirst((string) ($report['zone'] ?? 'zone'));
    $pattern_slug = (string) ($report['pattern'] ?? '');

    ob_start();
    ?>
    <div class="mf-ppb-preview-report">
        <div class="mf-ppb-preview-header">
            <div>
                <h4>Apply All Preview</h4>
                <p>
                    <?php echo esc_html($content_type_label); ?> ·
                    <?php echo esc_html($zone_label); ?> Zone ·
                    <?php echo $pattern_slug !== '' ? esc_html($pattern_slug) : esc_html__('No pattern selected', 'modfarm'); ?>
                </p>
            </div>
        </div>

        <div class="mf-ppb-preview-stats">
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Total items</span>
                <strong><?php echo esc_html((string) ($totals['items'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Will update</span>
                <strong><?php echo esc_html((string) ($totals['will_update'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Skipped locked</span>
                <strong><?php echo esc_html((string) ($totals['skipped_locked'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Skipped legacy/unzoned</span>
                <strong><?php echo esc_html((string) ($totals['skipped_legacy'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Slot content detected</span>
                <strong><?php echo esc_html((string) ($totals['slot_content_detected'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Potential conflicts</span>
                <strong><?php echo esc_html((string) ($totals['potential_conflicts'] ?? 0)); ?></strong>
            </div>
        </div>

        <div class="mf-ppb-preview-list">
            <h5>Affected items</h5>
            <p class="description">Showing summary counts first. Use the filters below to inspect only the subset you care about.</p>
        </div>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * Render a compact execution summary for Apply All zoned runs.
 */
function modfarm_render_ppb_apply_all_result_markup(array $result): string {
    $totals = $result['totals'] ?? [];
    $content_type_label = modfarm_get_ppb_apply_all_content_types()[$result['content_type'] ?? ''] ?? ucfirst((string) ($result['content_type'] ?? 'Items'));
    $zone_label = ucfirst((string) ($result['zone'] ?? 'zone'));
    $pattern_slug = (string) ($result['pattern'] ?? '');
    $updated_items = $result['updated_items'] ?? [];
    $failed_items = $result['failed_items'] ?? [];

    ob_start();
    ?>
    <div class="mf-ppb-preview-report mf-ppb-preview-report--result">
        <div class="mf-ppb-preview-header">
            <div>
                <h4>Apply Result</h4>
                <p>
                    <?php echo esc_html($content_type_label); ?> ·
                    <?php echo esc_html($zone_label); ?> Zone ·
                    <?php echo esc_html($pattern_slug); ?>
                </p>
            </div>
        </div>

        <div class="mf-ppb-preview-stats">
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Updated</span>
                <strong><?php echo esc_html((string) ($totals['updated'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Skipped locked</span>
                <strong><?php echo esc_html((string) ($totals['skipped_locked'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Skipped legacy/unzoned</span>
                <strong><?php echo esc_html((string) ($totals['skipped_legacy'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Slot content preserved</span>
                <strong><?php echo esc_html((string) ($totals['slot_content_preserved'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Potential conflicts</span>
                <strong><?php echo esc_html((string) ($totals['potential_conflicts'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Failed</span>
                <strong><?php echo esc_html((string) ($totals['failed'] ?? 0)); ?></strong>
            </div>
        </div>

        <?php if (!empty($updated_items)) : ?>
            <div class="mf-ppb-preview-list">
                <h5>Updated items</h5>
                <ul class="mf-ppb-preview-items">
                    <?php foreach ($updated_items as $item) : ?>
                        <li class="mf-ppb-preview-item">
                            <div class="mf-ppb-preview-item__top">
                                <strong><?php echo esc_html($item['title'] ?? 'Untitled'); ?></strong>
                                <span class="mf-ppb-preview-pill is-update">Updated</span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($failed_items)) : ?>
            <div class="mf-ppb-preview-list">
                <h5>Failed items</h5>
                <ul class="mf-ppb-preview-items">
                    <?php foreach ($failed_items as $item) : ?>
                        <li class="mf-ppb-preview-item">
                            <div class="mf-ppb-preview-item__top">
                                <strong><?php echo esc_html($item['title'] ?? 'Untitled'); ?></strong>
                                <span class="mf-ppb-preview-pill is-skip">Failed</span>
                            </div>
                            <?php if (!empty($item['message'])) : ?>
                                <div class="mf-ppb-preview-item__notes"><?php echo esc_html($item['message']); ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * Render a compact preview summary for Bulk Safe Convert.
 */
function modfarm_render_ppb_safe_convert_preview_markup(array $report): string {
    $totals = $report['totals'] ?? [];
    $items = array_slice($report['items'] ?? [], 0, 50);
    $content_type_label = modfarm_get_ppb_apply_all_content_types()[$report['content_type'] ?? ''] ?? ucfirst((string) ($report['content_type'] ?? 'Items'));

    ob_start();
    ?>
    <div class="mf-ppb-preview-report">
        <div class="mf-ppb-preview-header">
            <div>
                <h4>Safe Convert Preview</h4>
                <p><?php echo esc_html($content_type_label); ?> - Convert Legacy or Plain content into explicit Header, Body, and Footer zones.</p>
            </div>
        </div>

        <div class="mf-ppb-preview-stats">
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Total items</span>
                <strong><?php echo esc_html((string) ($totals['items'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Will convert</span>
                <strong><?php echo esc_html((string) ($totals['will_convert'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Skipped zoned</span>
                <strong><?php echo esc_html((string) ($totals['skipped_zoned'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Slot content detected</span>
                <strong><?php echo esc_html((string) ($totals['slot_content_detected'] ?? 0)); ?></strong>
            </div>
        </div>

        <div class="mf-ppb-preview-list">
            <h5>Preview items</h5>
            <p class="description">Showing the first 50 matching items. Existing content will be preserved inside Body Zone, with empty Header and Footer zones added.</p>
            <?php if (empty($items)) : ?>
                <p class="description">No matching items were found for this preview.</p>
            <?php else : ?>
                <ul class="mf-ppb-preview-items">
                    <?php foreach ($items as $item) : ?>
                        <li class="mf-ppb-preview-item">
                            <div class="mf-ppb-preview-item__top">
                                <strong>
                                    <?php if (!empty($item['edit_link'])) : ?>
                                        <a href="<?php echo esc_url($item['edit_link']); ?>"><?php echo esc_html($item['title'] ?? 'Untitled'); ?></a>
                                    <?php else : ?>
                                        <?php echo esc_html($item['title'] ?? 'Untitled'); ?>
                                    <?php endif; ?>
                                </strong>
                                <span class="mf-ppb-preview-pill <?php echo ($item['action'] ?? '') === 'will_convert' ? 'is-update' : 'is-skip'; ?>">
                                    <?php echo ($item['action'] ?? '') === 'will_convert' ? esc_html__('Will convert', 'modfarm') : esc_html__('Skipped zoned', 'modfarm'); ?>
                                </span>
                            </div>
                            <div class="mf-ppb-preview-item__meta">
                                <span><?php echo esc_html((string) ($item['content_state'] ?? 'Unknown')); ?></span>
                                <span><?php echo esc_html((string) ($item['layout_mode'] ?? 'Unknown layout')); ?></span>
                                <span><?php echo esc_html('Status: ' . ((string) ($item['status'] ?? 'unknown'))); ?></span>
                                <?php if (!empty($item['has_slot_content'])) : ?>
                                    <span>Content-slot preserved</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($item['notes'])) : ?>
                                <div class="mf-ppb-preview-item__notes"><?php echo esc_html(implode(' ', (array) $item['notes'])); ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * Render a compact execution summary for Bulk Safe Convert.
 */
function modfarm_render_ppb_safe_convert_result_markup(array $result): string {
    $totals = $result['totals'] ?? [];
    $content_type_label = modfarm_get_ppb_apply_all_content_types()[$result['content_type'] ?? ''] ?? ucfirst((string) ($result['content_type'] ?? 'Items'));
    $updated_items = $result['updated_items'] ?? [];
    $failed_items = $result['failed_items'] ?? [];

    ob_start();
    ?>
    <div class="mf-ppb-preview-report mf-ppb-preview-report--result">
        <div class="mf-ppb-preview-header">
            <div>
                <h4>Safe Convert Result</h4>
                <p><?php echo esc_html($content_type_label); ?> - Bulk Safe Convert to Zoned PPB</p>
            </div>
        </div>

        <div class="mf-ppb-preview-stats">
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Converted</span>
                <strong><?php echo esc_html((string) ($totals['updated'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Skipped zoned</span>
                <strong><?php echo esc_html((string) ($totals['skipped_zoned'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Slot content preserved</span>
                <strong><?php echo esc_html((string) ($totals['slot_content_preserved'] ?? 0)); ?></strong>
            </div>
            <div class="mf-ppb-preview-stat">
                <span class="mf-ppb-preview-stat__label">Failed</span>
                <strong><?php echo esc_html((string) ($totals['failed'] ?? 0)); ?></strong>
            </div>
        </div>

        <?php if (!empty($updated_items)) : ?>
            <div class="mf-ppb-preview-list">
                <h5>Converted items</h5>
                <ul class="mf-ppb-preview-items">
                    <?php foreach ($updated_items as $item) : ?>
                        <li class="mf-ppb-preview-item">
                            <div class="mf-ppb-preview-item__top">
                                <strong><?php echo esc_html($item['title'] ?? 'Untitled'); ?></strong>
                                <span class="mf-ppb-preview-pill is-update">Converted</span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($failed_items)) : ?>
            <div class="mf-ppb-preview-list">
                <h5>Failed items</h5>
                <ul class="mf-ppb-preview-items">
                    <?php foreach ($failed_items as $item) : ?>
                        <li class="mf-ppb-preview-item">
                            <div class="mf-ppb-preview-item__top">
                                <strong><?php echo esc_html($item['title'] ?? 'Untitled'); ?></strong>
                                <span class="mf-ppb-preview-pill is-skip">Failed</span>
                            </div>
                            <?php if (!empty($item['message'])) : ?>
                                <div class="mf-ppb-preview-item__notes"><?php echo esc_html($item['message']); ?></div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
    <?php

    return (string) ob_get_clean();
}

/**
 * AJAX preview endpoint for read-only Apply All analysis.
 */
function modfarm_ajax_ppb_apply_all_preview() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => __('You do not have permission to run this preview.', 'modfarm')], 403);
    }

    check_ajax_referer('modfarm_ppb_apply_all_preview', 'nonce');

    $content_type = sanitize_key((string) ($_POST['contentType'] ?? ''));
    $zone = sanitize_key((string) ($_POST['zone'] ?? ''));
    $pattern = sanitize_text_field(wp_unslash((string) ($_POST['pattern'] ?? '')));

    if (!isset(modfarm_get_ppb_apply_all_content_types()[$content_type])) {
        wp_send_json_error(['message' => __('Unsupported content type for preview.', 'modfarm')], 400);
    }

    if (!in_array($zone, ['header', 'body', 'footer'], true)) {
        wp_send_json_error(['message' => __('Unsupported zone for preview.', 'modfarm')], 400);
    }

    $pattern_matrix = modfarm_get_ppb_apply_all_pattern_matrix();
    $available_patterns = $pattern_matrix[$content_type][$zone] ?? [];
    $valid_pattern_values = wp_list_pluck($available_patterns, 'value');

    if ($pattern === '' || !in_array($pattern, $valid_pattern_values, true)) {
        wp_send_json_error(['message' => __('Select a valid pattern before running the preview.', 'modfarm')], 400);
    }

    $report = modfarm_get_ppb_apply_all_preview_report($content_type, $zone, $pattern);

    wp_send_json_success([
        'html' => modfarm_render_ppb_apply_all_preview_markup($report),
        'report' => $report,
    ]);
}
add_action('wp_ajax_modfarm_ppb_apply_all_preview', 'modfarm_ajax_ppb_apply_all_preview');

/**
 * AJAX preview endpoint for Bulk Safe Convert analysis.
 */
function modfarm_ajax_ppb_safe_convert_preview() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => __('You do not have permission to run this preview.', 'modfarm')], 403);
    }

    check_ajax_referer('modfarm_ppb_safe_convert_preview', 'nonce');

    $content_type = sanitize_key((string) ($_POST['contentType'] ?? ''));
    if (!isset(modfarm_get_ppb_apply_all_content_types()[$content_type])) {
        wp_send_json_error(['message' => __('Unsupported content type for Safe Convert.', 'modfarm')], 400);
    }

    $report = function_exists('modfarm_get_ppb_safe_convert_preview_report')
        ? modfarm_get_ppb_safe_convert_preview_report($content_type)
        : [];

    wp_send_json_success([
        'html' => modfarm_render_ppb_safe_convert_preview_markup($report),
        'report' => $report,
    ]);
}
add_action('wp_ajax_modfarm_ppb_safe_convert_preview', 'modfarm_ajax_ppb_safe_convert_preview');

/**
 * AJAX execution start endpoint for chunked zoned Apply All runs.
 */
function modfarm_ajax_ppb_apply_all_execute() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => __('You do not have permission to run this action.', 'modfarm')], 403);
    }

    check_ajax_referer('modfarm_ppb_apply_all_execute', 'nonce');

    $content_type = sanitize_key((string) ($_POST['contentType'] ?? ''));
    $zone = sanitize_key((string) ($_POST['zone'] ?? ''));
    $pattern = sanitize_text_field(wp_unslash((string) ($_POST['pattern'] ?? '')));

    if (!isset(modfarm_get_ppb_apply_all_content_types()[$content_type])) {
        wp_send_json_error(['message' => __('Unsupported content type for Apply All.', 'modfarm')], 400);
    }

    if (!in_array($zone, ['header', 'body', 'footer'], true)) {
        wp_send_json_error(['message' => __('Apply All execution is currently limited to Header, Body, and Footer zones.', 'modfarm')], 400);
    }

    $pattern_matrix = modfarm_get_ppb_apply_all_pattern_matrix();
    $available_patterns = $pattern_matrix[$content_type][$zone] ?? [];
    $valid_pattern_values = wp_list_pluck($available_patterns, 'value');
    if ($pattern === '' || !in_array($pattern, $valid_pattern_values, true)) {
        wp_send_json_error(['message' => __('Select a valid pattern before applying changes.', 'modfarm')], 400);
    }

    $preview = modfarm_get_ppb_apply_all_preview_report($content_type, $zone, $pattern);
    $eligible_items = array_values(array_filter($preview['items'] ?? [], static function ($item) {
        return (($item['action'] ?? '') === 'will_update') && !empty($item['post_id']);
    }));
    $eligible_ids = array_map(static function ($item) {
        return (int) $item['post_id'];
    }, $eligible_items);

    $run = [
        'run_id' => wp_generate_uuid4(),
        'run_type' => 'apply_all',
        'content_type' => $content_type,
        'zone' => $zone,
        'pattern' => $pattern,
        'status' => 'queued',
        'batch_size' => 25,
        'eligible_total' => count($eligible_ids),
        'queue' => $eligible_ids,
        'started_at' => gmdate('c'),
        'updated_at' => gmdate('c'),
        'finished_at' => '',
        'totals' => [
            'updated' => 0,
            'skipped_locked' => (int) ($preview['totals']['skipped_locked'] ?? 0),
            'skipped_legacy' => (int) ($preview['totals']['skipped_legacy'] ?? 0),
            'slot_content_preserved' => 0,
            'potential_conflicts' => (int) ($preview['totals']['potential_conflicts'] ?? 0),
            'failed' => 0,
        ],
        'updated_items' => [],
        'failed_items' => [],
    ];
    $run = modfarm_ppb_process_run_batch($run);

    $completed = (($run['status'] ?? '') === 'completed');
    if ($completed) {
        modfarm_ppb_append_apply_all_run_log($run);
    } else {
        modfarm_ppb_store_apply_all_run($run);
    }

    $response = [
        'runId' => (string) $run['run_id'],
        'completed' => $completed,
        'run' => modfarm_ppb_get_apply_all_run_progress($run),
    ];

    if ($completed) {
        $response['html'] = modfarm_render_ppb_apply_all_result_markup($run);
        $response['runLogHtml'] = modfarm_render_ppb_run_log_markup();
    }

    wp_send_json_success($response);
}
add_action('wp_ajax_modfarm_ppb_apply_all_execute', 'modfarm_ajax_ppb_apply_all_execute');

/**
 * AJAX execution start endpoint for chunked Bulk Safe Convert runs.
 */
function modfarm_ajax_ppb_safe_convert_execute() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => __('You do not have permission to run this action.', 'modfarm')], 403);
    }

    check_ajax_referer('modfarm_ppb_safe_convert_execute', 'nonce');

    $content_type = sanitize_key((string) ($_POST['contentType'] ?? ''));
    if (!isset(modfarm_get_ppb_apply_all_content_types()[$content_type])) {
        wp_send_json_error(['message' => __('Unsupported content type for Safe Convert.', 'modfarm')], 400);
    }

    $preview = function_exists('modfarm_get_ppb_safe_convert_preview_report')
        ? modfarm_get_ppb_safe_convert_preview_report($content_type)
        : [];
    $eligible_items = array_values(array_filter($preview['items'] ?? [], static function ($item) {
        return (($item['action'] ?? '') === 'will_convert') && !empty($item['post_id']);
    }));
    $eligible_ids = array_map(static function ($item) {
        return (int) $item['post_id'];
    }, $eligible_items);

    $run = [
        'run_id' => wp_generate_uuid4(),
        'run_type' => 'safe_convert',
        'content_type' => $content_type,
        'zone' => '',
        'pattern' => '',
        'status' => 'queued',
        'batch_size' => 25,
        'eligible_total' => count($eligible_ids),
        'queue' => $eligible_ids,
        'started_at' => gmdate('c'),
        'updated_at' => gmdate('c'),
        'finished_at' => '',
        'totals' => [
            'updated' => 0,
            'skipped_zoned' => (int) ($preview['totals']['skipped_zoned'] ?? 0),
            'slot_content_preserved' => 0,
            'failed' => 0,
        ],
        'updated_items' => [],
        'failed_items' => [],
    ];
    $run = modfarm_ppb_process_run_batch($run);

    $completed = (($run['status'] ?? '') === 'completed');
    if ($completed) {
        modfarm_ppb_append_apply_all_run_log($run);
    } else {
        modfarm_ppb_store_apply_all_run($run);
    }

    $response = [
        'runId' => (string) $run['run_id'],
        'completed' => $completed,
        'run' => modfarm_ppb_get_apply_all_run_progress($run),
    ];

    if ($completed) {
        $response['html'] = modfarm_render_ppb_safe_convert_result_markup($run);
        $response['runLogHtml'] = modfarm_render_ppb_run_log_markup();
    }

    wp_send_json_success($response);
}
add_action('wp_ajax_modfarm_ppb_safe_convert_execute', 'modfarm_ajax_ppb_safe_convert_execute');

/**
 * AJAX batch-processing endpoint for active Apply All runs.
 */
function modfarm_ajax_ppb_apply_all_process_run() {
    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => __('You do not have permission to run this action.', 'modfarm')], 403);
    }

    check_ajax_referer('modfarm_ppb_apply_all_process_run', 'nonce');

    $run_id = sanitize_text_field(wp_unslash((string) ($_POST['runId'] ?? '')));
    if ($run_id === '') {
        wp_send_json_error(['message' => __('A valid Apply All run was not provided.', 'modfarm')], 400);
    }

    $run = modfarm_ppb_get_apply_all_run($run_id);
    if (empty($run)) {
        wp_send_json_error(['message' => __('That Apply All run could not be found.', 'modfarm')], 404);
    }

    $run = modfarm_ppb_process_run_batch($run);
    $completed = (($run['status'] ?? '') === 'completed');

    if ($completed) {
        modfarm_ppb_delete_apply_all_run($run_id);
        modfarm_ppb_append_apply_all_run_log($run);
    } else {
        modfarm_ppb_store_apply_all_run($run);
    }

    $response = [
        'runId' => (string) $run['run_id'],
        'completed' => $completed,
        'run' => modfarm_ppb_get_apply_all_run_progress($run),
    ];

    if ($completed) {
        $response['html'] = (($run['run_type'] ?? 'apply_all') === 'safe_convert')
            ? modfarm_render_ppb_safe_convert_result_markup($run)
            : modfarm_render_ppb_apply_all_result_markup($run);
        $response['runLogHtml'] = modfarm_render_ppb_run_log_markup();
    }

    wp_send_json_success($response);
}
add_action('wp_ajax_modfarm_ppb_apply_all_process_run', 'modfarm_ajax_ppb_apply_all_process_run');


/**
 * Sanitization: keep as-is, just aware of all keys.
 */
function modfarm_sanitize_settings($settings, bool $save_site = true) {
    if ($save_site) modfarm_save_collection_ppb_settings_from_request();

    $allowed_keys = [
        'primary_color',
        'header_text_color',
        'body_text_color',
        'link_color',
        'button_color',
        'button_text_color',
        'background_color',
        'secondary_color',
        'hero_default_image',
        'hero_edge_preset',
        'hero_edge_color',
        'heading_font',
        'body_font',
        'site_title_font',
        'site_title_font_size',
        'nav_font',
        'facebook_pixel_id',
        'google_tag_id',
        'nav_font_size',
        'mobile_nav_bg_color',
        'mobile_nav_text_color',
        'nav_bg_color',
        'nav_text_color',
        'nav_hover_color',
        'submenu_bg_color',
        'submenu_text_color',
        'nav_padding',
        'nav_logo_max_width',
        'nav_logo_max_height',
        'nav_icon_max_width',
        'nav_icon_max_height',
        'nav_brand_gap',
        'nav_transparent',
        'footer_nav_mode',
        'footer_nav_bg_color',
        'footer_nav_text_color',
        'footer_nav_hover_color',
        'footer_submenu_bg_color',
        'footer_submenu_text_color',
        'footer_nav_transparent',
        'content_width',
        'wide_width',
        'default_post_template',
        'book_header_pattern',
        'book_body_pattern',
        'book_footer_pattern',
        'page_header_pattern',
        'page_body_pattern',
        'page_footer_pattern',
        'post_header_pattern',
        'post_body_pattern',
        'post_footer_pattern',
        'update_header_pattern',
        'update_body_pattern',
        'update_footer_pattern',
        'event_header_pattern',
        'event_body_pattern',
        'event_footer_pattern',
        'offer_header_pattern',
        'offer_body_pattern',
        'offer_footer_pattern',
        'archive_header_pattern',
        'archive_body_pattern',
        'archive_body_pattern_post_index',
        'archive_body_pattern_category',
        'archive_body_pattern_post_tag',
        'archive_body_pattern_author',
        'archive_body_pattern_search',
        'archive_body_pattern_date',
        'archive_body_pattern_mf_offer',
        'archive_body_pattern_mf_update',
        'archive_body_pattern_modfarm_event',
        'archive_body_pattern_book_series',
        'archive_body_pattern_book_genre',
        'archive_body_pattern_book_authors',
        'archive_footer_pattern',
        'archive_default_book_series_books_in_row',
        'archive_default_book_series_display_order',
        'archive_default_book_authors_books_in_row',
        'archive_default_book_authors_display_order',
        'archive_default_book_authors_list_mode',
        'archive_default_book_genre_books_in_row',
        'archive_default_book_genre_display_order',
        'archive_default_book_format_books_in_row',
        'archive_default_book_format_display_order',
        'archive_default_book_language_books_in_row',
        'archive_default_book_language_display_order',
        'archive_default_book_tags_books_in_row',
        'archive_default_book_tags_display_order',

        // Book Cards & Buttons Ã¢â‚¬â€œ colors
        'book_card_button_bg_color',
        'book_card_button_text_color',
        'book_card_button_border_color',
        'book_card_sample_bg_color',
        'book_card_sample_text_color',
        'book_card_sample_border_color',
        'book_card_pagination_accent_color',
        'book_card_pagination_surface_color',
        'book_card_pagination_text_color',

        // Book Cards & Buttons Ã¢â‚¬â€œ shape/layout/effect
        'book_card_cover_shape',
        'book_card_button_shape',
        'book_card_sample_shape',
        'book_card_cta_mode',
        'book_card_shadow_style',

        // Book Cards & Buttons Ã¢â‚¬â€œ visibility toggles
        'book_card_hide_title',
        'book_card_hide_series',
        'book_card_hide_primary_button',
        'book_card_hide_sample_button',

        // Book Page Buttons (NEW)
        'book_page_primary_bg_color',
        'book_page_primary_text_color',
        'book_page_primary_border_color',
        'book_page_secondary_bg_color',
        'book_page_secondary_text_color',
        'book_page_secondary_border_color',
        'book_page_button_border_width',
        'book_page_button_radius',
    ];

    foreach (modfarm_archive_layout_contexts() as $context => $definition) {
        foreach (['header', 'body', 'footer'] as $zone) $allowed_keys[] = modfarm_archive_layout_field($context, $zone);
    }
    $clean = [];

    foreach ($allowed_keys as $key) {
        if (!isset($settings[$key])) {
            continue;
        }
        $val = $settings[$key];

        switch ($key) {
            case 'content_width':
            case 'wide_width':
                $clean[$key] = modfarm_sanitize_layout_width($val);
                break;
            case 'hero_default_image':
                $clean[$key] = absint($val);
                break;
            case 'hero_edge_preset':
            case 'hero_edge_color':
                $options = modfarm_hero_presentation_options();
                $choices = $key === 'hero_edge_preset' ? $options['presets'] : $options['colors'];
                $clean[$key] = is_string($val) && isset($choices[$val]) ? $val : ($key === 'hero_edge_preset' ? 'none' : 'background');
                break;
            case 'heading_font':
            case 'body_font':
            case 'site_title_font':
            case 'nav_font':
                $family = function_exists('modfarm_font_family_from_setting')
                    ? modfarm_font_family_from_setting(sanitize_text_field((string) $val))
                    : sanitize_text_field((string) $val);
                $clean[$key] = isset(modfarm_settings_font_library()[$family]) ? $family : '';
                break;

            case 'facebook_pixel_id':
                $pixel_id = trim((string) $val);
                $clean[$key] = preg_match('/^\d{5,20}$/', $pixel_id) ? $pixel_id : '';
                break;

            case 'google_tag_id':
                $clean[$key] = modfarm_normalize_google_tag_id($val);
                break;

            case 'nav_logo_max_width':
            case 'nav_logo_max_height':
            case 'nav_icon_max_width':
            case 'nav_icon_max_height':
            case 'nav_brand_gap':
            case 'nav_font_size':
            case 'site_title_font_size':
            case 'book_page_button_border_width':
            case 'book_page_button_radius':
                $num = intval($val);
                $clean[$key] = $num > 0 ? (string) $num : '';
                break;

            case 'archive_default_book_series_books_in_row':
            case 'archive_default_book_authors_books_in_row':
            case 'archive_default_book_genre_books_in_row':
            case 'archive_default_book_format_books_in_row':
            case 'archive_default_book_language_books_in_row':
            case 'archive_default_book_tags_books_in_row':
                $val = sanitize_text_field($val);
                $clean[$key] = in_array($val, ['', '50%', '33.333%', '25%', '20%', '16.666%'], true) ? $val : '';
                break;

            case 'archive_default_book_series_display_order':
                $val = sanitize_text_field($val);
                $clean[$key] = in_array($val, ['', 'ASC', 'DESC', 'rand', 'reading_order', 'series_position'], true) ? $val : '';
                break;

            case 'archive_default_book_authors_display_order':
            case 'archive_default_book_genre_display_order':
            case 'archive_default_book_format_display_order':
            case 'archive_default_book_language_display_order':
            case 'archive_default_book_tags_display_order':
                $val = sanitize_text_field($val);
                $clean[$key] = in_array($val, ['', 'ASC', 'DESC', 'rand'], true) ? $val : '';
                break;

            case 'archive_default_book_authors_list_mode':
                $val = sanitize_text_field($val);
                $clean[$key] = in_array($val, ['', 'flat', 'grouped-by-series'], true) ? $val : '';
                break;

            default:
                $clean[$key] = sanitize_text_field($val);
        }

        if ($key === 'default_post_template') {
            $allowed_templates = function_exists('modfarm_get_hybrid_singular_template_slugs')
                ? modfarm_get_hybrid_singular_template_slugs()
                : ['singular-hybrid.php', 'singular-hybrid-sidebar.php'];
            if (!in_array($clean[$key], $allowed_templates, true)) {
                $clean[$key] = 'singular-hybrid.php';
            }
        }

        // Normalize placeholder/default values so runtime fallback logic can apply.
        if (str_contains($key, '_pattern')) {
            $normalized = strtolower(trim((string) $clean[$key], " \t\n\r\0\x0B-Ã¢â‚¬â€"));
            if ($normalized === '' || $normalized === 'none' || $normalized === 'default') {
                $clean[$key] = '';
            } elseif (function_exists('modfarm_ppb_normalize_slug')) {
                $mapped = modfarm_ppb_normalize_slug($clean[$key]);
                if ($mapped !== '') {
                    $clean[$key] = $mapped;
                }
            }
        }
    }

    // Keep selections belonging to inactive modules and old taxonomy aliases.
    foreach ((array) get_option('modfarm_theme_settings', []) as $key => $value) {
        if (preg_match('/^archive_(header|body|footer)_pattern/', $key) && !array_key_exists($key, $clean) && is_string($value)) $clean[$key] = $value;
    }
    if ($save_site) $clean['navigation_profiles'] = modfarm_sanitize_navigation_profiles($settings['navigation_profiles'] ?? []);
    return $clean;
}

function modfarm_save_collection_ppb_settings_from_request(): void {
    if (!current_user_can('edit_theme_options')) {
        return;
    }

    if (
        (!isset($_POST['mfc_collection_ppb']) || !is_array($_POST['mfc_collection_ppb'])) &&
        (!isset($_POST['mfc_collection_layout_mode']) || !is_array($_POST['mfc_collection_layout_mode']))
    ) {
        return;
    }

    $defs = get_option('mfc_content_defs', []);
    if (!is_array($defs)) {
        $defs = [];
    }

    $defs['types'] = isset($defs['types']) && is_array($defs['types']) ? $defs['types'] : [];
    $available_defs = modfarm_get_collection_type_defs_for_settings();
    $raw = isset($_POST['mfc_collection_ppb']) && is_array($_POST['mfc_collection_ppb'])
        ? wp_unslash($_POST['mfc_collection_ppb'])
        : [];
    $raw_modes = isset($_POST['mfc_collection_layout_mode']) && is_array($_POST['mfc_collection_layout_mode'])
        ? wp_unslash($_POST['mfc_collection_layout_mode'])
        : [];

    foreach ($raw as $type => $contexts) {
        $type = sanitize_key((string) $type);
        if ($type !== '' && empty($defs['types'][$type]) && !empty($available_defs[$type]) && is_array($available_defs[$type])) {
            do_action('modfarm_save_external_collection_ppb_settings', $type, $contexts, $raw_modes[$type] ?? null);
            continue;
        }
        if ($type === '' || empty($defs['types'][$type]) || !is_array($defs['types'][$type]) || !is_array($contexts)) {
            continue;
        }

        if (!isset($defs['types'][$type]['ppb']) || !is_array($defs['types'][$type]['ppb'])) {
            $defs['types'][$type]['ppb'] = [];
        }

        foreach (['single', 'archive'] as $context) {
            if (!isset($defs['types'][$type]['ppb'][$context]) || !is_array($defs['types'][$type]['ppb'][$context])) {
                $defs['types'][$type]['ppb'][$context] = [];
            }

            foreach (['header', 'body', 'footer'] as $slot) {
                $value = '';
                if (isset($contexts[$context]) && is_array($contexts[$context]) && isset($contexts[$context][$slot])) {
                    $value = sanitize_text_field((string) $contexts[$context][$slot]);
                }

                $normalized = strtolower(trim($value));
                if ($normalized === '' || $normalized === 'none' || $normalized === 'default') {
                    $value = '';
                } elseif (function_exists('modfarm_ppb_normalize_slug')) {
                    $value = modfarm_ppb_normalize_slug($value);
                }

                $defs['types'][$type]['ppb'][$context][$slot] = $value;
            }
        }
    }

    foreach ($raw_modes as $type => $mode) {
        $type = sanitize_key((string) $type);
        if ($type !== '' && empty($defs['types'][$type]) && !empty($available_defs[$type]) && is_array($available_defs[$type])) {
            // Types represented in $raw were saved by the external hook above.
            if (!array_key_exists($type, $raw)) {
                do_action('modfarm_save_external_collection_ppb_settings', $type, [], $mode);
            }
            continue;
        }
        if ($type === '' || empty($defs['types'][$type]) || !is_array($defs['types'][$type])) {
            continue;
        }

        $mode = sanitize_key((string) $mode);
        if (!in_array($mode, ['ppb', 'hybrid', 'hybrid-sidebar'], true)) {
            $mode = 'ppb';
        }

        if (!isset($defs['types'][$type]['ppb']) || !is_array($defs['types'][$type]['ppb'])) {
            $defs['types'][$type]['ppb'] = [];
        }

        $defs['types'][$type]['ppb']['layout_mode'] = $mode;
    }

    update_option('mfc_content_defs', $defs, false);
}


/**
 * Add the ModFarm Settings page under Appearance.
 */
function modfarm_add_settings_page() {
    add_theme_page(
        'ModFarm Settings',
        'ModFarm Settings',
        'edit_theme_options',
        'modfarm_theme_settings',
        static function () { modfarm_render_settings_page(); }
    );
}
add_action('admin_menu', 'modfarm_add_settings_page');

function modfarm_integrations_settings_url(): string {
    return add_query_arg(
        ['page' => 'modfarm_theme_settings', 'mf_section' => 'integrations'],
        admin_url('themes.php')
    );
}

function modfarm_custom_font_redirect(string $status, string $message = ''): void {
    $url = add_query_arg(
        [
            'page' => 'modfarm_theme_settings',
            'mf_font_status' => $status,
            'mf_font_message' => $message,
        ],
        admin_url('themes.php')
    );
    wp_safe_redirect($url . '#mf-tab-theme-fonts');
    exit;
}

/**
 * Verify font containers by their binary magic bytes before overriding a
 * platform-specific MIME disagreement in WordPress' upload validation.
 */
function modfarm_font_file_has_valid_signature(string $file, string $extension): bool {
    $handle = @fopen($file, 'rb');
    if (!$handle) {
        return false;
    }
    $signature = fread($handle, 4);
    fclose($handle);

    $signatures = [
        'ttf'   => ["\x00\x01\x00\x00", 'true'],
        'otf'   => ['OTTO'],
        'woff'  => ['wOFF'],
        'woff2' => ['wOF2'],
    ];

    return isset($signatures[$extension]) && in_array($signature, $signatures[$extension], true);
}

/**
 * Install one local font face through a tightly scoped ModFarm admin form.
 */
function modfarm_handle_custom_font_upload(): void {
    if (!current_user_can('edit_theme_options')) {
        wp_die(esc_html__('You are not allowed to install fonts.', 'modfarm'));
    }
    check_admin_referer('modfarm_upload_custom_font');

    if (!post_type_exists('wp_font_family') || !post_type_exists('wp_font_face') || !function_exists('wp_get_font_dir')) {
        modfarm_custom_font_redirect('error', __('Custom fonts require WordPress 6.5 or newer.', 'modfarm'));
    }

    $family = sanitize_text_field(wp_unslash((string) ($_POST['font_family'] ?? '')));
    $family = trim($family, " \t\n\r\0\x0B\"'");
    $weight = sanitize_text_field(wp_unslash((string) ($_POST['font_weight'] ?? '400')));
    $style = sanitize_key(wp_unslash((string) ($_POST['font_style'] ?? 'normal')));
    $allowed_weights = ['100', '200', '300', '400', '500', '600', '700', '800', '900'];
    $allowed_styles = ['normal', 'italic'];

    if ($family === '' || strlen($family) > 100) {
        modfarm_custom_font_redirect('error', __('Enter a valid font-family name.', 'modfarm'));
    }
    if (function_exists('modfarm_font_library') && isset(modfarm_font_library()[$family])) {
        modfarm_custom_font_redirect('error', __('That family name is already in the ModFarm font catalog. Use the catalog version or give the custom family a distinct name.', 'modfarm'));
    }
    if (!in_array($weight, $allowed_weights, true) || !in_array($style, $allowed_styles, true)) {
        modfarm_custom_font_redirect('error', __('Choose a valid font weight and style.', 'modfarm'));
    }
    if (empty($_FILES['font_file']['name']) || !is_array($_FILES['font_file'])) {
        modfarm_custom_font_redirect('error', __('Choose a font file to upload.', 'modfarm'));
    }

    $requested_extension = strtolower(pathinfo((string) $_FILES['font_file']['name'], PATHINFO_EXTENSION));
    $temporary_file = (string) ($_FILES['font_file']['tmp_name'] ?? '');
    if (!in_array($requested_extension, ['ttf', 'otf', 'woff', 'woff2'], true)
        || !modfarm_font_file_has_valid_signature($temporary_file, $requested_extension)) {
        modfarm_custom_font_redirect('error', __('The uploaded file is not a valid TTF, OTF, WOFF, or WOFF2 font.', 'modfarm'));
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    $font_mimes = class_exists('WP_Font_Utils')
        ? WP_Font_Utils::get_allowed_font_mime_types()
        : [
            'otf'   => 'application/vnd.ms-opentype',
            'ttf'   => PHP_VERSION_ID >= 70400 ? 'font/sfnt' : (PHP_VERSION_ID >= 70300 ? 'application/font-sfnt' : 'application/x-font-ttf'),
            'woff'  => PHP_VERSION_ID >= 80112 ? 'font/woff' : 'application/font-woff',
            'woff2' => PHP_VERSION_ID >= 80112 ? 'font/woff2' : 'application/font-woff2',
        ];
    $font_mime_filter = static function (array $mimes) use ($font_mimes): array {
        return array_merge($mimes, $font_mimes);
    };
    $font_type_filter = static function (array $data, string $file, string $filename) use ($temporary_file, $requested_extension, $font_mimes): array {
        if (wp_normalize_path($file) !== wp_normalize_path($temporary_file)) {
            return $data;
        }
        if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== $requested_extension) {
            return $data;
        }

        // The container signature was validated immediately above. Normalize
        // libmagic aliases such as application/x-font-ttf to Core's expected
        // PHP-version-specific MIME value for this file only.
        $data['ext'] = $requested_extension;
        $data['type'] = $font_mimes[$requested_extension];
        $data['proper_filename'] = false;
        return $data;
    };
    $font_dir_filter = static function (array $uploads): array {
        $uploads['path'] = untrailingslashit($uploads['basedir']) . '/fonts';
        $uploads['url'] = untrailingslashit($uploads['baseurl']) . '/fonts';
        $uploads['subdir'] = '';
        $uploads['basedir'] = $uploads['path'];
        $uploads['baseurl'] = $uploads['url'];
        $uploads['error'] = false;
        return $uploads;
    };
    // Multisite filters the normal upload list through Network Settings. Add
    // only WordPress Core's font MIME map back for this nonce/capability-
    // protected ModFarm request, after the network restriction has run.
    add_filter('upload_mimes', $font_mime_filter, 999);
    add_filter('wp_check_filetype_and_ext', $font_type_filter, 999, 3);
    add_filter('upload_dir', $font_dir_filter);
    $upload = wp_handle_upload(
        $_FILES['font_file'],
        [
            'test_form' => false,
            'mimes' => $font_mimes,
        ]
    );
    remove_filter('upload_dir', $font_dir_filter);
    remove_filter('wp_check_filetype_and_ext', $font_type_filter, 999);
    remove_filter('upload_mimes', $font_mime_filter, 999);

    if (!empty($upload['error'])) {
        modfarm_custom_font_redirect('error', sanitize_text_field((string) $upload['error']));
    }

    $slug = sanitize_title($family);
    $family_post = get_page_by_path($slug, OBJECT, 'wp_font_family');
    if (!$family_post) {
        $family_id = wp_insert_post([
            'post_type'    => 'wp_font_family',
            'post_status'  => 'publish',
            'post_title'   => $family,
            'post_name'    => $slug,
            'post_content' => wp_json_encode(['fontFamily' => $family]),
        ], true);
        if (is_wp_error($family_id)) {
            wp_delete_file((string) $upload['file']);
            modfarm_custom_font_redirect('error', $family_id->get_error_message());
        }
    } else {
        $family_id = (int) $family_post->ID;
    }

    $extension = strtolower(pathinfo((string) $upload['file'], PATHINFO_EXTENSION));
    $face_settings = [
        'fontFamily'  => $family,
        'fontStyle'   => $style,
        'fontWeight'  => $weight,
        'fontDisplay' => 'swap',
        // Inherit the page scheme so multisite/reverse-proxy installations
        // cannot persist an HTTP font URL that browsers block on HTTPS pages.
        'src'         => set_url_scheme(esc_url_raw((string) $upload['url']), 'relative'),
    ];
    $face_id = wp_insert_post([
        'post_type'    => 'wp_font_face',
        'post_status'  => 'publish',
        'post_parent'  => (int) $family_id,
        'post_title'   => sanitize_title($family . '-' . $style . '-' . $weight),
        'post_content' => wp_json_encode($face_settings),
    ], true);

    if (is_wp_error($face_id)) {
        wp_delete_file((string) $upload['file']);
        modfarm_custom_font_redirect('error', $face_id->get_error_message());
    }

    $font_dir = wp_get_font_dir();
    $relative_file = ltrim(str_replace(wp_normalize_path($font_dir['basedir']), '', wp_normalize_path((string) $upload['file'])), '/');
    add_post_meta((int) $face_id, '_wp_font_face_file', $relative_file);
    add_post_meta((int) $face_id, '_modfarm_managed_font', '1');

    $registry = get_option('modfarm_custom_fonts', []);
    if (!is_array($registry)) {
        $registry = [];
    }
    if (empty($registry[$family]) || !is_array($registry[$family])) {
        $registry[$family] = ['label' => $family, 'faces' => []];
    }
    if (empty($registry[$family]['faces']) || !is_array($registry[$family]['faces'])) {
        $registry[$family]['faces'] = [];
    }
    $registry[$family]['label'] = $family;
    $registry[$family]['faces'][] = $face_settings;
    update_option('modfarm_custom_fonts', $registry, false);

    modfarm_custom_font_redirect('success', sprintf(__('“%s” is now available in the ModFarm font pickers.', 'modfarm'), $family));
}
add_action('admin_post_modfarm_upload_custom_font', 'modfarm_handle_custom_font_upload');

/**
 * Register installed local faces using WordPress' validated font-face printer.
 */
function modfarm_print_installed_custom_font_faces(): void {
    if (is_admin()) {
        $screen = function_exists('get_current_screen') ? get_current_screen() : null;
        $is_block_editor = $screen && method_exists($screen, 'is_block_editor') && $screen->is_block_editor();
        $is_settings_page = sanitize_key(wp_unslash((string) ($_GET['page'] ?? ''))) === 'modfarm_theme_settings';
        if (!$is_block_editor && !$is_settings_page) {
            return;
        }
    }

    $css = '';
    foreach (modfarm_get_installed_custom_fonts() as $family => $font) {
        foreach ($font['faces'] as $face) {
            $sources = is_array($face['src']) ? $face['src'] : [$face['src']];
            $sources = array_values(array_filter(array_map('esc_url_raw', $sources)));
            if (!$sources) {
                continue;
            }

            $family_css = str_replace(["\\", "'"], ['', "\\'"], $family);
            $style = in_array(($face['fontStyle'] ?? 'normal'), ['normal', 'italic'], true)
                ? (string) $face['fontStyle']
                : 'normal';
            $weight = preg_match('/^(?:[1-9]00|normal|bold)$/', (string) ($face['fontWeight'] ?? '400'))
                ? (string) $face['fontWeight']
                : '400';

            foreach ($sources as $source) {
                // Also repair fonts uploaded before scheme normalization was
                // introduced. A // URL inherits HTTPS from the current page.
                $source = set_url_scheme($source, 'relative');
                $path = (string) wp_parse_url($source, PHP_URL_PATH);
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $formats = [
                    'ttf' => 'truetype',
                    'otf' => 'opentype',
                    'woff' => 'woff',
                    'woff2' => 'woff2',
                ];
                if (!isset($formats[$extension])) {
                    continue;
                }
                $source_css = str_replace(["\\", "'", "\r", "\n"], ['', '%27', '', ''], $source);
                $css .= "@font-face{font-family:'{$family_css}';src:url('{$source_css}') format('{$formats[$extension]}');font-style:{$style};font-weight:{$weight};font-display:swap;}";
            }
        }
    }

    if ($css !== '') {
        echo '<style id="modfarm-custom-font-faces">' . wp_strip_all_tags($css) . '</style>';
    }
}
add_action('wp_head', 'modfarm_print_installed_custom_font_faces', 8);
add_action('admin_head', 'modfarm_print_installed_custom_font_faces', 8);

// Gutenberg's canvas is an iframe, so admin_head alone cannot make uploaded
// faces available to block typography previews. Attach the same validated CSS
// to an editor stylesheet that WordPress loads inside the canvas.
function modfarm_enqueue_custom_font_faces_for_block_editor(): void {
    if (!is_admin()) {
        return;
    }
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$screen || !method_exists($screen, 'is_block_editor') || !$screen->is_block_editor()) {
        return;
    }

    ob_start();
    modfarm_print_installed_custom_font_faces();
    $style_tag = (string) ob_get_clean();
    if ($style_tag === '') {
        return;
    }
    $css = preg_replace('/^<style[^>]*>|<\/style>$/', '', $style_tag);
    if (!is_string($css) || $css === '') {
        return;
    }
    wp_enqueue_style('wp-block-library');
    wp_add_inline_style('wp-block-library', $css);
}
add_action('enqueue_block_assets', 'modfarm_enqueue_custom_font_faces_for_block_editor', 9);


/**
 * New tabbed ModFarm Settings UI.
 */
function modfarm_settings_supports_starter(): bool {
    return true;
}

function modfarm_render_settings_page(array $draft = []) {
    $is_draft = !empty($draft['form_id']);
    $option_group = 'modfarm_theme_settings_group';
    $option_name  = 'modfarm_theme_settings';
    $opts         = get_option($option_name, []);
    ?>
    <div class="wrap modfarm-settings-wrap">
        <h1 class="wp-heading-inline"><?php echo $is_draft ? 'Site Starter' : 'ModFarm Settings'; ?></h1>

        <?php if (!empty($_GET['mf_font_status'])) : ?>
            <?php
            $font_status = sanitize_key(wp_unslash((string) $_GET['mf_font_status']));
            $font_message = sanitize_text_field(wp_unslash((string) ($_GET['mf_font_message'] ?? '')));
            ?>
            <div class="notice <?php echo $font_status === 'success' ? 'notice-success' : 'notice-error'; ?> is-dismissible">
                <p><?php echo esc_html($font_message); ?></p>
            </div>
        <?php endif; ?>

        <?php if (!$is_draft) : ?>
        <form id="modfarm-font-upload-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
            <input type="hidden" name="action" value="modfarm_upload_custom_font">
            <?php wp_nonce_field('modfarm_upload_custom_font'); ?>
        </form>

        <?php do_action('modfarm_integration_settings_forms'); ?>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url($is_draft ? admin_url('admin-post.php') : admin_url('options.php')); ?>" class="modfarm-settings-form">
            <?php if (!$is_draft) settings_fields($option_group); ?>

			<div class="mf-settings-actions" role="region" aria-label="Settings actions">
				<span class="mf-settings-actions__context"><?php echo $is_draft ? 'Start with your source and pages. You can switch tabs without saving. Create site uses the selections currently on screen.' : 'Changes apply to this site.'; ?></span>
                <?php if ($is_draft) : ?>
                    <div class="mf-starter-actions">
                    <span data-starter-save-status role="status"><?php echo !empty($draft['selections_saved']) ? 'Saved selections restored.' : ''; ?></span>
                    <button type="button" class="button" data-starter-save disabled>Save Selections</button>
                    <button type="submit" form="<?php echo esc_attr($draft['form_id']); ?>" class="button button-primary"<?php if (isset($draft['source_ready']) && !$draft['source_ready']) echo ' disabled'; ?>>Create site</button>
                    </div>
                <?php else : ?>
                    <?php submit_button(__('Save Changes', 'modfarm'), 'primary', 'submit', false); ?>
                <?php endif; ?>
			</div>

            <div class="modfarm-settings-shell" data-site-url="<?php echo esc_url($is_draft ? $draft['site_url'] : home_url('/')); ?>"<?php if ($is_draft) echo ' data-starter-draft'; ?>>

                <!-- Top-level tabs -->
				<input class="mf-tab-control" type="radio" name="modfarm_settings_active_tab" id="mf-tab-control-site-basics" value="site-basics" checked>
				<input class="mf-tab-control" type="radio" name="modfarm_settings_active_tab" id="mf-tab-control-theme-fonts" value="theme-fonts">
				<input class="mf-tab-control" type="radio" name="modfarm_settings_active_tab" id="mf-tab-control-book-presentation" value="book-presentation">
				<input class="mf-tab-control" type="radio" name="modfarm_settings_active_tab" id="mf-tab-control-page-layouts" value="page-layouts">
				<input class="mf-tab-control" type="radio" name="modfarm_settings_active_tab" id="mf-tab-control-marketing" value="marketing">
                <input class="mf-tab-control" type="radio" name="modfarm_settings_active_tab" id="mf-tab-control-navigation" value="navigation">
<nav class="mf-tabs" role="tablist" aria-label="ModFarm settings sections">
                    <label
                            class="mf-tab is-active"
                            for="mf-tab-control-site-basics"
                            data-tab="site-basics"
                            role="tab"
                            aria-selected="true">
                        Site Basics
                    </label>
                    <label
                            class="mf-tab"
                            for="mf-tab-control-theme-fonts"
                            data-tab="theme-fonts"
                            role="tab"
                            aria-selected="false">
                        Theme &amp; Fonts
                    </label>
                    <label
                            class="mf-tab"
                            for="mf-tab-control-book-presentation"
                            data-tab="book-presentation"
                            role="tab"
                            aria-selected="false">
                        Book Presentation
                    </label>
                    <label
                            class="mf-tab"
                            for="mf-tab-control-page-layouts"
                            data-tab="page-layouts"
                            role="tab"
                            aria-selected="false">
                        Page Layouts
                    </label>
                    <label
                            class="mf-tab"
                            for="mf-tab-control-marketing"
                            data-tab="marketing"
                            role="tab"
                            aria-selected="false">
                        Integrations
                    </label>
                <label class="mf-tab" for="mf-tab-control-navigation" data-tab="navigation" role="tab" aria-selected="false">Navigation</label>
</nav>

                <div class="mf-tab-panels">
<section id="mf-tab-navigation" class="mf-tab-panel" role="tabpanel" aria-label="Navigation"><div class="mf-panel-inner"><h2 class="mf-panel-title">Navigation</h2>
                                    <!-- Navigation -->
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Shared navigation</h3>
<?php modfarm_navigation_profiles_field($is_draft ? ($draft['source_menus'] ?? []) : null); ?>
<h3 class="mf-group-title">Navigation appearance</h3>
<table class="form-table mf-form-table"><tr><th scope="row">Navigation Font</th><td><?php modfarm_font_dropdown(['id'=>'nav_font']); ?></td></tr></table>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Mobile Menu Background Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'mobile_nav_bg_color']); ?><p class="description">Applies to mobile drawers, overlays, and below-header menus. Blank uses submenu colors.</p></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Mobile Menu Text Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'mobile_nav_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Nav Background Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'nav_bg_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Nav Text Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'nav_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Nav Hover Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'nav_hover_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Submenu Background Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'submenu_bg_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Submenu Text Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'submenu_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Nav Font Size</label></th>
                                                <td>
                                                    <?php modfarm_text_field(['id' => 'nav_font_size']); ?>
                                                    <p class="description">Optional; numeric pixels (e.g. <code>15</code>).</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Nav Padding</label></th>
                                                <td>
                                                    <?php
                                                    modfarm_select_field([
                                                        'id'      => 'nav_padding',
                                                        'options' => [
                                                            'compact'  => 'Compact',
                                                            'regular'  => 'Regular',
                                                            'spacious' => 'Spacious',
                                                        ],
                                                    ]);
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Logo Max Width (px)</label></th>
                                                <td><?php modfarm_text_field(['id' => 'nav_logo_max_width']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Logo Max Height (px)</label></th>
                                                <td><?php modfarm_text_field(['id' => 'nav_logo_max_height']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Icon Max Width (px)</label></th>
                                                <td><?php modfarm_text_field(['id' => 'nav_icon_max_width']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Icon Max Height (px)</label></th>
                                                <td><?php modfarm_text_field(['id' => 'nav_icon_max_height']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Brand IconÃ¢â‚¬â€œTitle Gap (px)</label></th>
                                                <td><?php modfarm_text_field(['id' => 'nav_brand_gap']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Transparent Background</label></th>
                                                <td><?php modfarm_checkbox_field(['id' => 'nav_transparent']); ?></td>
                                            </tr>

                                            <tr>
                                              <th scope="row"><label style="font-weight:800;">Footer Navigation</label></th>
                                              <td><em>Separate styling for footer menus so header Ã¢â‚¬Å“heroÃ¢â‚¬Â settings donÃ¢â‚¬â„¢t break footer visibility.</em></td>
                                            </tr>

                                            <tr>
                                              <th scope="row"><label>Footer Nav Style Mode</label></th>
                                              <td>
                                                <?php modfarm_select_field([
                                                  'id' => 'footer_nav_mode',
                                                  'options' => [
                                                    'inherit' => 'Inherit Header Nav',
                                                    'manual'  => 'Manual Footer Colors',
                                                    'auto'    => 'Auto (Contrast from Site Background)',
                                                  ],
                                                ]); ?>
                                                <p class="description">
                                                  <strong>Auto</strong> chooses readable text colors based on the Site Background Color.
                                                </p>
                                              </td>
                                            </tr>

                                            <tr>
                                              <th scope="row"><label>Footer Nav Background Color</label></th>
                                              <td><?php modfarm_color_field(['id' => 'footer_nav_bg_color']); ?></td>
                                            </tr>
                                            <tr>
                                              <th scope="row"><label>Footer Nav Text Color</label></th>
                                              <td><?php modfarm_color_field(['id' => 'footer_nav_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                              <th scope="row"><label>Footer Nav Hover Color</label></th>
                                              <td><?php modfarm_color_field(['id' => 'footer_nav_hover_color']); ?></td>
                                            </tr>
                                            <tr>
                                              <th scope="row"><label>Footer Submenu Background Color</label></th>
                                              <td><?php modfarm_color_field(['id' => 'footer_submenu_bg_color']); ?></td>
                                            </tr>
                                            <tr>
                                              <th scope="row"><label>Footer Submenu Text Color</label></th>
                                              <td><?php modfarm_color_field(['id' => 'footer_submenu_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                              <th scope="row"><label>Footer Transparent Background</label></th>
                                              <td><?php modfarm_checkbox_field(['id' => 'footer_nav_transparent']); ?></td>
                                            </tr>

                                            </tbody>
                                        </table>
    </div></div></section>

                    <!-- SITE BASICS -->
                    <section id="mf-tab-site-basics"
                             class="mf-tab-panel is-active"
                             role="tabpanel">
                        <div class="mf-panel-inner">
                            <h2 class="mf-panel-title">Site Basics</h2>
                            <p class="mf-panel-intro">
                                High-level defaults for how your site is laid out.
                            </p>

                            <div class="mf-settings-grid">
                                <div class="mf-settings-main">
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Layout</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                             <tr>
                                                 <th scope="row">
                                                     <label for="mf-content-width">Content Width</label>
                                                 </th>
                                                <td>
                                                    <?php
                                                    modfarm_text_field([
                                                        'id' => 'content_width',
                                                        'default' => '1100px',
                                                    ]);
                                                    ?>
                                                    <p class="description">
                                                        Default: <code>1100px</code> or <code>90%</code>.
                                                        This controls the maximum width for most content areas.
                                                    </p>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <th scope="row"><label for="mf-wide-width">Wide Width</label></th>
                                                 <td>
                                                     <?php modfarm_text_field(['id' => 'wide_width', 'default' => '1300px']); ?>
                                                     <p class="description">Default: <code>1300px</code>. Maximum width for blocks aligned Wide. Groups can override either width for a specific layout.</p>
                                                 </td>
                                             </tr>
                                             <tr>
                                                 <th scope="row">
                                                     <label for="mf-default-post-template">Default Post Template</label>
                                                 </th>
                                                 <td>
                                                     <?php
                                                     modfarm_select_field([
                                                         'id' => 'default_post_template',
                                                         'options' => [
                                                             'singular-hybrid.php' => 'Hybrid',
                                                             'singular-hybrid-sidebar.php' => 'Hybrid with Right Sidebar',
                                                         ],
                                                     ]);
                                                     ?>
                                                     <p class="description">
                                                         Standard posts use Hybrid by default. Choose the sidebar chassis when posts should render with the Post Sidebar widget area.
                                                     </p>
                                                 </td>
                                              </tr>
                                             <?php foreach (modfarm_get_collection_type_defs_for_settings() as $mf_layout_collection_slug => $mf_layout_collection_def) : ?>
                                                 <?php $mf_layout_collection_label = modfarm_get_collection_type_label_for_settings($mf_layout_collection_slug, $mf_layout_collection_def); ?>
                                                 <tr>
                                                     <th scope="row">
                                                         <label><?php echo esc_html($mf_layout_collection_label); ?> Layout Mode</label>
                                                     </th>
                                                     <td>
                                                         <?php modfarm_collection_layout_mode_dropdown($mf_layout_collection_slug); ?>
                                                         <p class="description">
                                                             PPB assembles Header, Body, and Footer zones for new items. Hybrid keeps imported or authored body content intact and uses PPB Header/Footer chrome.
                                                         </p>
                                                     </td>
                                                 </tr>
                                             <?php endforeach; ?>
                                             </tbody>
                                         </table>
                                     </div>

                                 </div>

                                 <aside class="mf-settings-preview">
                                    <div class="mf-preview-card">
                                        <div class="mf-preview-cover"></div>
                                        <div class="mf-preview-meta">
                                            <div class="mf-preview-title">Site Layout</div>
                                            <div class="mf-preview-author">Central content column</div>
                                        </div>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    </section>

                    <!-- THEME & FONTS -->
                    <section id="mf-tab-theme-fonts"
                             class="mf-tab-panel"
                             role="tabpanel">
                        <div class="mf-panel-inner">
                            <h2 class="mf-panel-title">Theme &amp; Fonts</h2>
                            <p class="mf-panel-intro">
                                Global colors, typography, and navigation styles.
                            </p>

                            <div class="mf-settings-grid">
                                <div class="mf-settings-main">

                                    <div class="mf-settings-group" data-design-section="branding">
                                        <h3 class="mf-group-title">Site identity</h3>
                                        <p class="description">Set the name and images readers recognize across your site.</p>
                                        <?php if (!$is_draft) modfarm_site_identity_fields(); else echo '<p>Set the site name in Starter. The source site supplies the initial logo and icon.</p>'; ?>
                                    </div>
                                    <!-- Colors -->
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Global Colors</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <?php
                                            foreach (modfarm_global_color_fields() as $field_id => $label) : ?>
                                                <tr>
                                                    <th scope="row"><label><?php echo esc_html($label); ?></label></th>
                                                    <td><?php modfarm_color_field(['id' => $field_id]); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php if (!$is_draft) : ?>
                                        <?php modfarm_hero_settings_fields(); ?>
                                    <?php elseif (function_exists('modfarm_hero_presentation_options')) : ?>
                                        <div class="mf-settings-group" data-design-section="branding">
                                            <h3 class="mf-group-title">Hero Presentation</h3>
                                            <?php $hero_choices = modfarm_hero_presentation_options(); ?>
                                            <label for="mf-hero-edge-preset">Hero / Cover gradation</label>
                                            <?php modfarm_select_field(['id' => 'hero_edge_preset', 'options' => $hero_choices['presets']]); ?>
                                            <label for="mf-hero-edge-color">Fade / border color</label>
                                            <?php modfarm_select_field(['id' => 'hero_edge_color', 'options' => $hero_choices['colors']]); ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Fonts -->
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Fonts</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Heading Font</label></th>
                                                <td><?php modfarm_font_dropdown(['id' => 'heading_font']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Body Font</label></th>
                                                <td><?php modfarm_font_dropdown(['id' => 'body_font']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Site Title Font</label></th>
                                                <td><?php modfarm_font_dropdown(['id' => 'site_title_font']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Site Title Font Size</label></th>
                                                <td>
                                                    <?php modfarm_text_field(['id' => 'site_title_font_size']); ?>
                                                    <p class="description">Optional; numeric pixels (e.g. <code>32</code>).</p>
                                                </td>
                                            </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                    <?php if (!$is_draft) : ?>
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Upload Custom Font</h3>
                                        <p class="description">Install a local WOFF2, WOFF, TTF, or OTF face. It will appear in the ModFarm font pickers above and in block typography controls. Add each weight or italic face separately under the same family name.</p>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label for="modfarm-font-family">Family Name</label></th>
                                                <td><input form="modfarm-font-upload-form" id="modfarm-font-family" name="font_family" type="text" class="regular-text" maxlength="100" required placeholder="Example Sans"></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label for="modfarm-font-weight">Weight</label></th>
                                                <td>
                                                    <select form="modfarm-font-upload-form" id="modfarm-font-weight" name="font_weight">
                                                        <?php foreach (['100','200','300','400','500','600','700','800','900'] as $font_weight) : ?>
                                                            <option value="<?php echo esc_attr($font_weight); ?>" <?php selected($font_weight, '400'); ?>><?php echo esc_html($font_weight); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label for="modfarm-font-style">Style</label></th>
                                                <td>
                                                    <select form="modfarm-font-upload-form" id="modfarm-font-style" name="font_style">
                                                        <option value="normal">Normal</option>
                                                        <option value="italic">Italic</option>
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label for="modfarm-font-file">Font File</label></th>
                                                <td>
                                                    <input form="modfarm-font-upload-form" id="modfarm-font-file" name="font_file" type="file" accept=".woff2,.woff,.ttf,.otf" required>
                                                    <p><button form="modfarm-font-upload-form" type="submit" class="button button-secondary">Upload Font Face</button></p>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php endif; ?>

                                </div>

                                <!-- Theme preview -->
                                <aside class="mf-settings-preview">
                                    <div class="mf-theme-visualizer" id="mf-theme-live-preview">
                                        <header class="mf-theme-visualizer__nav">
                                            <div class="mf-theme-visualizer__brand">
                                                <span class="mf-theme-visualizer__mark"></span>
                                                <span class="mf-theme-visualizer__site-title"><?php echo esc_html(get_bloginfo('name')); ?></span>
                                            </div>
                                            <nav class="mf-theme-visualizer__links" aria-label="Preview navigation">
                                                <a href="#">Books</a>
                                                <a href="#">About</a>
                                                <a href="#">Updates</a>
                                            </nav>
                                        </header>
                                        <main class="mf-theme-visualizer__page">
                                            <section class="mf-theme-visualizer__hero">
                                                <p class="mf-theme-visualizer__eyebrow">Featured Series</p>
                                                <h3>Void Drifter</h3>
                                                <p>Action-forward science fiction with cinematic covers, fast entry points, and clean reader paths.</p>
                                                <div class="mf-theme-visualizer__actions">
                                                    <a class="mf-theme-visualizer__button" href="#">Start Reading</a>
                                                    <a class="mf-theme-visualizer__text-link" href="#">Latest News</a>
                                                </div>
                                            </section>
                                            <section class="mf-theme-visualizer__book-row" aria-label="Preview books">
                                                <div class="mf-theme-visualizer__book"></div>
                                                <div class="mf-theme-visualizer__book"></div>
                                                <div class="mf-theme-visualizer__book"></div>
                                            </section>
                                        </main>
                                        <footer class="mf-theme-visualizer__footer">
                                            <a href="#">Home</a>
                                            <a href="#">Catalog</a>
                                            <a href="#">Contact</a>
                                        </footer>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    </section>

                    <!-- BOOK PRESENTATION -->
                    <section id="mf-tab-book-presentation"
                             class="mf-tab-panel"
                             role="tabpanel">
                        <div class="mf-panel-inner">
                            <h2 class="mf-panel-title">Book Presentation</h2>
                            <p class="mf-panel-intro">
                                Default card style, cover type, and button layout for book blocks.
                            </p>

                            <div class="mf-settings-grid">
                                <div class="mf-settings-main">
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Button &amp; Sample Colors</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Primary Button Background</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_button_bg_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Primary Button Text Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_button_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Primary Button Border Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_button_border_color']); ?></td>
                                            </tr>

                                            <tr>
                                                <th scope="row"><label>Sample Button Background</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_sample_bg_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Sample Button Text Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_sample_text_color']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Sample Button Border Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_sample_border_color']); ?></td>
                                            </tr>

                                            <tr>
                                                <th scope="row"><label>Pagination Accent Color</label></th>
                                                <td><?php modfarm_color_field(['id' => 'book_card_pagination_accent_color']); ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Shapes &amp; Effects</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Cover Shape (Default)</label></th>
                                                <td>
                                                    <?php
                                                    modfarm_select_field([
                                                        'id' => 'book_card_cover_shape',
                                                        'options' => [
                                                            ''         => 'Square (inherit)',
                                                            'rounded'  => 'Rounded corners',
                                                        ],
                                                    ]);
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Primary Button Shape (Default)</label></th>
                                                <td>
                                                    <?php
                                                    modfarm_select_field([
                                                        'id' => 'book_card_button_shape',
                                                        'options' => [
                                                            ''        => 'Square',
                                                            'rounded' => 'Rounded',
                                                            'pill'    => 'Pill',
                                                        ],
                                                    ]);
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Sample Button Shape (Default)</label></th>
                                                <td>
                                                    <?php
                                                    modfarm_select_field([
                                                        'id' => 'book_card_sample_shape',
                                                        'options' => [
                                                            ''        => 'Square',
                                                            'rounded' => 'Rounded',
                                                            'pill'    => 'Pill',
                                                        ],
                                                    ]);
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>CTA Spacing (Default)</label></th>
                                                <td>
                                                    <?php
                                                    modfarm_select_field([
                                                        'id' => 'book_card_cta_mode',
                                                        'options' => [
                                                            ''        => 'Auto / Theme default',
                                                            'joined'  => 'Joined (button touches cover)',
                                                            'gap'     => 'Gap (space between cover & button)',
                                                        ],
                                                    ]);
                                                    ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Shadow Style (Default)</label></th>
                                                <td>
                                                    <?php
                                                    modfarm_select_field([
                                                        'id' => 'book_card_shadow_style',
                                                        'options' => [
                                                            ''           => 'Flat (no extra shadows)',
                                                            'shadow-sm'  => 'Small shadow',
                                                            'shadow-md'  => 'Medium shadow',
                                                            'shadow-lg'  => 'Large shadow',
                                                            'emboss'     => 'Embossed (inset effect)',
                                                        ],
                                                    ]);
                                                    ?>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Visibility</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Hide Title on Book Cards</label></th>
                                                <td><?php modfarm_checkbox_field(['id' => 'book_card_hide_title']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Hide Series on Book Cards</label></th>
                                                <td><?php modfarm_checkbox_field(['id' => 'book_card_hide_series']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Hide Primary Button on Book Cards</label></th>
                                                <td><?php modfarm_checkbox_field(['id' => 'book_card_hide_primary_button']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Hide Sample Button on Book Cards</label></th>
                                                <td><?php modfarm_checkbox_field(['id' => 'book_card_hide_sample_button']); ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mf-settings-group">
                                    <h3 class="mf-group-title">Book Page Buttons</h3>
                                    <table class="form-table mf-form-table">
                                        <tbody>
                                        <tr>
                                            <th scope="row"><label>Primary (Filled) Background</label></th>
                                            <td><?php modfarm_color_field(['id' => 'book_page_primary_bg_color']); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><label>Primary (Filled) Text</label></th>
                                            <td><?php modfarm_color_field(['id' => 'book_page_primary_text_color']); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><label>Primary (Filled) Border</label></th>
                                            <td><?php modfarm_color_field(['id' => 'book_page_primary_border_color']); ?></td>
                                        </tr>

                                        <tr>
                                            <th scope="row"><label>Secondary (Outline) Background</label></th>
                                            <td><?php modfarm_color_field(['id' => 'book_page_secondary_bg_color']); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><label>Secondary (Outline) Text</label></th>
                                            <td><?php modfarm_color_field(['id' => 'book_page_secondary_text_color']); ?></td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><label>Secondary (Outline) Border</label></th>
                                            <td><?php modfarm_color_field(['id' => 'book_page_secondary_border_color']); ?></td>
                                        </tr>

                                        <tr>
                                            <th scope="row"><label>Border Width (px)</label></th>
                                            <td>
                                                <?php modfarm_text_field(['id' => 'book_page_button_border_width']); ?>
                                                <p class="description">Numeric pixels (e.g. <code>1</code>).</p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row"><label>Border Radius (px)</label></th>
                                            <td>
                                                <?php modfarm_text_field(['id' => 'book_page_button_radius']); ?>
                                                <p class="description">Numeric pixels (e.g. <code>0</code>, <code>6</code>, <code>20</code>).</p>
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                                </div>

                                <!-- Book card preview -->
                                <aside class="mf-settings-preview">
                                    <div class="mf-book-visualizer" id="mf-book-live-preview">
                                        <article class="mf-book-visualizer__card">
                                            <div class="mf-book-visualizer__cover">
                                                <span>BOOK<br>TITLE</span>
                                            </div>
                                            <a class="mf-book-visualizer__primary" href="#">See The Book</a>
                                            <a class="mf-book-visualizer__sample" href="#">Read Sample</a>
                                            <div class="mf-book-visualizer__meta">
                                                <div class="mf-book-visualizer__title">Book Title</div>
                                                <div class="mf-book-visualizer__series">Series Name</div>
                                            </div>
                                        </article>
                                        <div class="mf-book-visualizer__page-buttons">
                                            <a class="mf-book-visualizer__page-primary" href="#">Buy Now</a>
                                            <a class="mf-book-visualizer__page-secondary" href="#">Read Sample</a>
                                        </div>
                                        <nav class="mf-book-visualizer__pagination" aria-label="Preview pagination">
                                            <a href="#">1</a>
                                            <span>2</span>
                                            <a href="#">3</a>
                                        </nav>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    </section>

                    <!-- PAGE LAYOUTS / PATTERNS -->
                    <section id="mf-tab-page-layouts"
                             class="mf-tab-panel"
                             role="tabpanel">
                        <div class="mf-panel-inner">
                            <h2 class="mf-panel-title">Content Layouts</h2>
                            <p class="mf-panel-intro">
                                ModFarm’s Pattern-Based Page Builder (PPB) lets you design and redesign content using pattern selections. Preview layouts here before saving defaults for future content. Use PPB Apply All below to update existing pages. Dynamic archives and Hybrid headers and footers follow saved defaults unless locally overridden.
                            </p>

                            <div class="mf-ppb-layout-tabs" role="tablist" aria-label="Content type">
                                <?php $mf_viz_types = modfarm_get_ppb_visualizer_content_types(); ?>
                                <?php foreach ($mf_viz_types as $value => $type_config) : ?>
                                    <?php if (!empty($type_config['hidden_tab'])) continue; ?>
                                    <button
                                        type="button"
                                        class="mf-ppb-layout-tab<?php echo $value === 'book' ? ' is-active' : ''; ?>"
                                        data-ppb-layout-type="<?php echo esc_attr($value); ?>"
                                        aria-selected="<?php echo $value === 'book' ? 'true' : 'false'; ?>">
                                        <?php echo esc_html($type_config['label']); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <div class="mf-settings-grid">
                                <div class="mf-settings-main">
                                    <div class="mf-settings-group mf-ppb-layout-sample">
                                        <h3 class="mf-group-title">Preview Content</h3>
                                        <label for="mf-ppb-visualizer-sample" class="screen-reader-text">Preview Content</label>
                                        <p class="description">Shows the selected item’s saved content and layout. Change a pattern to preview that zone; saving defaults does not replace existing page content.</p><select id="mf-ppb-visualizer-sample"></select>
                                        <div id="mf-ppb-local-layout" hidden>
                                            <h4>Layout for selected item</h4>
                                            <div data-local-patterns></div>
                                            <p>
                                                <button type="button" class="button button-primary" data-local-apply disabled>Apply Layout</button>
                                                <button type="button" class="button" data-local-discard>Discard Preview</button>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mf-settings-group mf-ppb-layout-panel is-active" data-ppb-layout-type="book">
                                        <h3 class="mf-group-title">Book Page Layout</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Book Header Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'book_header_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Book Body Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'book_body_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Book Footer Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'book_footer_pattern']); ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="page">
                                        <h3 class="mf-group-title">Page Layout</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Page Header Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'page_header_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Page Body Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'page_body_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Page Footer Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'page_footer_pattern']); ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="post">
                                        <h3 class="mf-group-title">Post Layout</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Post Header Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'post_header_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Post Body Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'post_body_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Post Footer Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'post_footer_pattern']); ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php if (post_type_exists('mf_update')) : ?>
                                        <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="mf_update">
                                            <h3 class="mf-group-title">Update Layout</h3>
                                            <p class="description">Compose Updates use Hybrid by default, so Header and Footer are applied dynamically while authored Body content remains intact.</p>
                                            <table class="form-table mf-form-table">
                                                <tbody>
                                                <tr>
                                                    <th scope="row"><label>Update Header Pattern</label></th>
                                                    <td><?php modfarm_pattern_dropdown(['id' => 'update_header_pattern']); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row"><label>Update Body Pattern</label></th>
                                                    <td><?php modfarm_pattern_dropdown(['id' => 'update_body_pattern']); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row"><label>Update Footer Pattern</label></th>
                                                    <td><?php modfarm_pattern_dropdown(['id' => 'update_footer_pattern']); ?></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>

                                    <?php $mf_event_layout_type = post_type_exists('modfarm_event') ? 'modfarm_event' : (post_type_exists('mf_event') ? 'mf_event' : ''); ?>
                                    <?php if ($mf_event_layout_type !== '') : ?>
                                        <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="<?php echo esc_attr($mf_event_layout_type); ?>">
                                            <h3 class="mf-group-title">Event Layout</h3>
                                            <p class="description">Compose Events use Hybrid by default, so Header and Footer are applied dynamically while authored Body content remains intact.</p>
                                            <table class="form-table mf-form-table">
                                                <tbody>
                                                <tr>
                                                    <th scope="row"><label>Event Header Pattern</label></th>
                                                    <td><?php modfarm_pattern_dropdown(['id' => 'event_header_pattern']); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row"><label>Event Body Pattern</label></th>
                                                    <td><?php modfarm_pattern_dropdown(['id' => 'event_body_pattern']); ?></td>
                                                </tr>
                                                <tr>
                                                    <th scope="row"><label>Event Footer Pattern</label></th>
                                                    <td><?php modfarm_pattern_dropdown(['id' => 'event_footer_pattern']); ?></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="<?php echo post_type_exists('offer') ? 'offer' : 'mf_offer'; ?>">
                                        <h3 class="mf-group-title">Offer Layout</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label>Offer Header Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'offer_header_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Offer Body Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'offer_body_pattern']); ?></td>
                                            </tr>
                                            <tr>
                                                <th scope="row"><label>Offer Footer Pattern</label></th>
                                                <td><?php modfarm_pattern_dropdown(['id' => 'offer_footer_pattern']); ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <?php modfarm_render_content_archive_layout_settings(); ?>
                                    <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="book">
                                        <details class="mf-archive-display-defaults"><summary class="mf-major-title">Book Archive Display Defaults</summary><p class="description">Set book counts and ordering for these book-related pages. Individual archive settings override these defaults.</p>
                                                    <?php
                                                    $mf_archive_tax_defaults = [
                                                        'book_series' => 'Series',
                                                        'book_authors' => 'Authors',
                                                        'book_genre' => 'Genres',
                                                        'book_format' => 'Formats',
                                                        'book_language' => 'Languages',
                                                        'book_tags' => 'Book Tags',
                                                    ];
                                                    $mf_archive_row_options = [
                                                        '' => 'Theme default',
                                                        '50%' => '2 per row',
                                                        '33.333%' => '3 per row',
                                                        '25%' => '4 per row',
                                                        '20%' => '5 per row',
                                                        '16.666%' => '6 per row',
                                                    ];
                                                    $mf_archive_order_options = [
                                                        '' => 'Theme default',
                                                        'ASC' => 'Oldest first',
                                                        'DESC' => 'Most recent first',
                                                        'rand' => 'Random',
                                                    ];
                                                    $mf_archive_series_order_options = $mf_archive_order_options + [
                                                        'reading_order' => 'Reading Order',
                                                        'series_position' => 'Series Position',
                                                    ];
                                                    $mf_archive_list_mode_options = [
                                                        '' => 'Theme default',
                                                        'flat' => 'Flat book list',
                                                        'grouped-by-series' => 'Grouped by series',
                                                    ];
                                                    ?>
                                                    <table class="widefat striped" style="max-width:860px;">
                                                        <thead>
                                                            <tr>
                                                                <th>Taxonomy</th>
                                                                <th>Books Per Row</th>
                                                                <th>Book Order</th>
                                                                <th>List Mode</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($mf_archive_tax_defaults as $mf_archive_tax_key => $mf_archive_tax_label) : ?>
                                                                <tr>
                                                                    <td><?php echo esc_html($mf_archive_tax_label); ?></td>
                                                                    <td><?php modfarm_select_field(['id' => 'archive_default_' . $mf_archive_tax_key . '_books_in_row', 'options' => $mf_archive_row_options]); ?></td>
                                                                    <td><?php modfarm_select_field(['id' => 'archive_default_' . $mf_archive_tax_key . '_display_order', 'options' => 'book_series' === $mf_archive_tax_key ? $mf_archive_series_order_options : $mf_archive_order_options]); ?></td>
                                                                    <td>
                                                                        <?php if ('book_authors' === $mf_archive_tax_key) : ?>
                                                                            <?php modfarm_select_field(['id' => 'archive_default_book_authors_list_mode', 'options' => $mf_archive_list_mode_options]); ?>
                                                                        <?php else : ?>
                                                                            <span class="description">Flat book list</span>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                    <p class="description">Individual archive settings override these display defaults.</p>
                                        </details>
                                    </div>

                                    <?php $mf_collection_types = modfarm_get_collection_type_defs_for_settings(); ?>
                                    <?php if (empty($mf_collection_types)) : ?>
                                        <div class="mf-settings-group" hidden>
                                            <h3 class="mf-group-title">Collection Layouts</h3>
                                            <p class="description">
                                                Configure PPB layouts for custom Collection Types such as documentation, webcomics, reviews, podcasts, and other structured content.
                                            </p>
                                            <p>No Collection Types exist yet. Create one in ModFarm Collections, then return here to assign its page layout. Collection archive body selectors appear in the Archive Layout panel.</p>
                                        </div>
                                    <?php else : ?>
                                        <?php foreach ($mf_collection_types as $mf_collection_slug => $mf_collection_def) : ?>
                                            <?php $mf_collection_label = modfarm_get_collection_type_label_for_settings($mf_collection_slug, $mf_collection_def); ?>
                                            <div class="mf-settings-group mf-ppb-layout-panel" data-ppb-layout-type="mfc_collection_single__<?php echo esc_attr($mf_collection_slug); ?>">
                                                <h3 class="mf-group-title">Collection Layouts</h3>
                                                <p class="description">
                                                    Configure PPB layouts for custom Collection Types such as documentation, webcomics, reviews, podcasts, and other structured content.
                                                </p>
                                                <h4><?php echo esc_html($mf_collection_label); ?> <code><?php echo esc_html($mf_collection_slug); ?></code></h4>
                                                <h4>Single Layout</h4>
                                                <table class="form-table mf-form-table">
                                                    <tbody>
                                                    <tr>
                                                        <th scope="row"><label>Header Pattern</label></th>
                                                        <td><?php modfarm_collection_pattern_dropdown($mf_collection_slug, 'single', 'header'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row"><label>Body Pattern</label></th>
                                                        <td><?php modfarm_collection_pattern_dropdown($mf_collection_slug, 'single', 'body'); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row"><label>Footer Pattern</label></th>
                                                        <td><?php modfarm_collection_pattern_dropdown($mf_collection_slug, 'single', 'footer'); ?></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (!$is_draft) : ?>
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title mf-major-title">PPB Apply All</h3>
                                        <p class="description">
                                            PPB Apply All makes mass changes across the site, bringing pages to a common layout or supporting a site redesign. Read the help below before experimenting.
                                        </p>
                                        <p class="description">
                                            Preview the affected pages first, then confirm the change. Locked zones are skipped. Manual content in matching content slots is preserved; other manual edits within a replaced zone may be removed.
                                        </p>

                                        <div class="mf-ppb-preview-controls" id="mf-ppb-apply-all-preview">
                                            <div class="mf-ppb-preview-field">
                                                <label for="mf-ppb-preview-content-type">Content Type</label>
                                                <select id="mf-ppb-preview-content-type">
                                                    <?php foreach (modfarm_get_ppb_apply_all_content_types() as $value => $label) : ?>
                                                        <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="mf-ppb-preview-field">
                                                <label for="mf-ppb-preview-zone">Zone</label>
                                                <select id="mf-ppb-preview-zone">
                                                    <option value="header">Header</option>
                                                    <option value="body">Body</option>
                                                    <option value="footer">Footer</option>
                                                </select>
                                            </div>

                                            <div class="mf-ppb-preview-field mf-ppb-preview-field--pattern">
                                                <label for="mf-ppb-preview-pattern">Pattern</label>
                                                <select id="mf-ppb-preview-pattern"></select>
                                                <p class="description mf-ppb-preview-pattern-note" id="mf-ppb-preview-pattern-note"></p>
                                            </div>

                                            <div class="mf-ppb-preview-actions">
                                                <button type="button" class="button button-secondary" id="mf-ppb-preview-run">
                                                    Preview Impact
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mf-ppb-preview-feedback" id="mf-ppb-preview-feedback" aria-live="polite"></div>
                                        <div class="mf-ppb-preview-results" id="mf-ppb-preview-results"></div>
                                        <div class="mf-ppb-preview-execute" id="mf-ppb-preview-execute" hidden>
                                            <label class="mf-ppb-preview-confirm">
                                                <input type="checkbox" id="mf-ppb-preview-confirm">
                                                <span>I understand this will update the previewed Header, Body, or Footer zones sitewide for matching zoned items only.</span>
                                            </label>
                                            <button type="button" class="button button-primary" id="mf-ppb-preview-apply" disabled>
                                                Apply Previewed Change
                                            </button>
                                        </div>

                                        <div class="mf-settings-group">
                                            <h4 class="mf-group-title">Bulk Safe Convert</h4>
                                            <p class="description">
                                                Safe Convert adds empty Header and Footer zones and preserves all existing content inside Body Zone. This is intended for Legacy PPB and Plain content that needs the full PPB toolset.
                                            </p>

                                            <div class="mf-ppb-preview-controls" id="mf-ppb-safe-convert-preview">
                                                <div class="mf-ppb-preview-field">
                                                    <label for="mf-ppb-safe-convert-content-type">Content Type</label>
                                                    <select id="mf-ppb-safe-convert-content-type">
                                                        <?php foreach (modfarm_get_ppb_apply_all_content_types() as $value => $label) : ?>
                                                            <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <div class="mf-ppb-preview-actions">
                                                    <button type="button" class="button button-secondary" id="mf-ppb-safe-convert-run">
                                                        Preview Safe Convert
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="mf-ppb-preview-feedback" id="mf-ppb-safe-convert-feedback" aria-live="polite"></div>
                                            <div class="mf-ppb-preview-results" id="mf-ppb-safe-convert-results"></div>
                                            <div class="mf-ppb-preview-execute" id="mf-ppb-safe-convert-execute" hidden>
                                                <label class="mf-ppb-preview-confirm">
                                                    <input type="checkbox" id="mf-ppb-safe-convert-confirm">
                                                    <span>I understand this will convert the previewed Legacy or Plain items to Zoned PPB by preserving current content inside Body Zone and adding empty Header and Footer zones.</span>
                                                </label>
                                                <button type="button" class="button button-primary" id="mf-ppb-safe-convert-apply" disabled>
                                                    Run Safe Convert
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mf-ppb-run-log-wrap" id="mf-ppb-run-log">
                                            <?php echo modfarm_render_ppb_run_log_markup(); ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <aside class="mf-settings-preview mf-ppb-visualizer" id="mf-ppb-visualizer">
                                    <div class="mf-ppb-visualizer__head">
                                        <div>
                                            <h3 class="mf-ppb-visualizer__title">Preview</h3>
                                            <p class="description">Live view of the selected Header, Body, and Footer patterns.</p>
                                        </div>
                                    </div>

                                    <div class="mf-ppb-visualizer__viewports" role="group" aria-label="Preview viewport">
                                        <button type="button" class="mf-ppb-visualizer__viewport is-active" data-viewport="desktop" data-width="1200" aria-pressed="true">Desktop</button>
                                        <button type="button" class="mf-ppb-visualizer__viewport" data-viewport="tablet" data-width="768" aria-pressed="false">Tablet</button>
                                        <button type="button" class="mf-ppb-visualizer__viewport" data-viewport="mobile" data-width="390" aria-pressed="false">Phone</button>
                                    </div>

                                    <div class="mf-ppb-visualizer__frame-wrap" data-viewport="desktop">
                                        <iframe
                                            id="mf-ppb-visualizer-frame"
                                            class="mf-ppb-visualizer__frame"
                                            title="PPB layout preview"
                                            scrolling="yes"
                                            sandbox="allow-same-origin">
                                        </iframe>
                                    </div>

                                    <div class="mf-ppb-visualizer__feedback" id="mf-ppb-visualizer-feedback" aria-live="polite"></div>
                                    <div class="mf-preview-card">
                                        <div class="mf-preview-cover"></div>
                                        <div class="mf-preview-meta">
                                            <div class="mf-preview-title">Apply Layout</div>
                                            <div class="mf-preview-author">Header Ã‚Â· Body Ã‚Â· Footer</div>
                                        </div>
                                    </div>
                                </aside>
                            </div>
                        </div>
                    </section>

                    <!-- INTEGRATIONS -->
                    <section id="mf-tab-marketing"
                             class="mf-tab-panel"
                             role="tabpanel">
                        <div class="mf-panel-inner">
                            <h2 class="mf-panel-title">Integrations</h2>
                            <p class="mf-panel-intro">Manage external services used by this site.</p>

                            <div class="mf-settings-grid">
                                <div class="mf-settings-main">
                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Facebook Pixel</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label for="modfarm-facebook-pixel-id">Pixel ID</label></th>
                                                <td>
                                                    <input
                                                        id="modfarm-facebook-pixel-id"
                                                        type="text"
                                                        inputmode="numeric"
                                                        pattern="[0-9]*"
                                                        autocomplete="off"
                                                        name="modfarm_theme_settings[facebook_pixel_id]"
                                                        value="<?php echo esc_attr($opts['facebook_pixel_id'] ?? ''); ?>"
                                                        class="regular-text"
                                                        placeholder="123456789012345">
                                                    <p class="description">Enter the numeric Meta Pixel ID. Leave blank to disable the pixel. The base pixel loads in the header on every public page and records PageView.</p>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mf-settings-group">
                                        <h3 class="mf-group-title">Google Tag</h3>
                                        <table class="form-table mf-form-table">
                                            <tbody>
                                            <tr>
                                                <th scope="row"><label for="modfarm-google-tag-id">Google Tag ID</label></th>
                                                <td>
                                                    <input
                                                        id="modfarm-google-tag-id"
                                                        type="text"
                                                        autocomplete="off"
                                                        spellcheck="false"
                                                        name="modfarm_theme_settings[google_tag_id]"
                                                        value="<?php echo esc_attr($opts['google_tag_id'] ?? ''); ?>"
                                                        class="regular-text"
                                                        placeholder="AW-18474709286">
                                                    <p class="description">Enter a Google tag ID such as <code>AW-18474709286</code> for Google Ads or <code>G-XXXXXXXXXX</code> for Google Analytics. Leave blank to disable it. Do not enter a <code>GTM-</code> container ID here.</p>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php if (!$is_draft) do_action('modfarm_integration_settings'); ?>
                                </div>
                            </div>
                        </div>
                    </section>

                </div><!-- .mf-tab-panels -->
            </div><!-- .modfarm-settings-shell -->

            <?php if (!$is_draft) submit_button(__('Save Changes', 'modfarm')); ?>
        </form>
        <?php
        // Some admin asset optimizers have been observed to retain the settings
        // stylesheet while omitting or delaying its paired script. Recover only
        // when the normal enqueued initializer did not run; the marker also
        // protects against duplicate handlers.
        $settings_js_path = get_template_directory() . '/assets/js/modfarm-settings-ui.js';
        $settings_js_url  = add_query_arg(
            'ver',
            file_exists($settings_js_path) ? filemtime($settings_js_path) : '1.0.0',
            get_template_directory_uri() . '/assets/js/modfarm-settings-ui.js'
        );
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.modfarmSettingsUiLoaded) return;
            var script = document.createElement('script');
            script.src = <?php echo wp_json_encode(esc_url($settings_js_url)); ?>;
            script.dataset.modfarmSettingsRecovery = 'true';
            document.head.appendChild(script);
        });
        </script>
    </div>
    <?php
}


/**
 * Enqueue admin assets for the settings UI.
 */
function modfarm_admin_enqueue_scripts($hook) {
    // Menu-management plugins may relocate this page and therefore change the
    // hook suffix (for example, from appearance_page_* to settings_page_*).
    // The page slug is the stable identity and must remain the asset gate.
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
    if ($page !== 'modfarm_theme_settings' && !($page === 'mfc-site-starter' && class_exists('MFC_Site_Starter') && MFC_Site_Starter::allowed())) {
        return;
    }

    // Color picker for .modfarm-color-field
    wp_enqueue_style('wp-color-picker');
    $color_picker_js_path = get_template_directory() . '/assets/js/color-picker-init.js';
    wp_enqueue_script(
        'modfarm-color-picker',
        get_template_directory_uri() . '/assets/js/color-picker-init.js',
        ['wp-color-picker'],
        file_exists($color_picker_js_path) ? filemtime($color_picker_js_path) : '1.0.0',
        true
    );

    // Tabbed UI styles + script
    $settings_css_path = get_template_directory() . '/assets/css/modfarm-settings-ui.css';
    $settings_js_path = get_template_directory() . '/assets/js/modfarm-settings-ui.js';

    wp_enqueue_style(
        'modfarm-settings-ui',
        get_template_directory_uri() . '/assets/css/modfarm-settings-ui.css',
        [],
        file_exists($settings_css_path) ? filemtime($settings_css_path) : '1.0.0'
    );
    wp_enqueue_script(
        'modfarm-settings-ui',
        get_template_directory_uri() . '/assets/js/modfarm-settings-ui.js',
        ['modfarm-visualizer'],
        file_exists($settings_js_path) ? filemtime($settings_js_path) : '1.0.0',
        true
    );

    wp_localize_script('modfarm-settings-ui', 'modfarmSettingsUi', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'previewNonce' => wp_create_nonce('modfarm_ppb_apply_all_preview'),
        'executeNonce' => wp_create_nonce('modfarm_ppb_apply_all_execute'),
        'safeConvertPreviewNonce' => wp_create_nonce('modfarm_ppb_safe_convert_preview'),
        'safeConvertExecuteNonce' => wp_create_nonce('modfarm_ppb_safe_convert_execute'),
        'processNonce' => wp_create_nonce('modfarm_ppb_apply_all_process_run'),
        'visualizerNonce' => wp_create_nonce('modfarm_ppb_visualizer_preview'),
        'applyAllPatterns' => modfarm_get_ppb_apply_all_pattern_matrix(),
        'contentTypeLabels' => modfarm_get_ppb_apply_all_content_types(),
        'visualizerTypes' => modfarm_get_ppb_visualizer_content_types(),
        'visualizerSamples' => modfarm_get_ppb_visualizer_samples(),
        'bookPreviewSample' => modfarm_get_book_presentation_preview_sample(),
        'appearanceNonce' => wp_create_nonce('modfarm_settings_appearance'),
        'themeUrl' => get_template_directory_uri(),
        'messages' => [
            'loading' => __('Scanning matching items...', 'modfarm'),
            'missingPattern' => __('Select a valid pattern before running the preview.', 'modfarm'),
            'noPatterns' => __('No central PPB patterns are registered for this content type and zone yet.', 'modfarm'),
            'error' => __('Preview could not be generated.', 'modfarm'),
            'executing' => __('Applying the previewed change...', 'modfarm'),
            'executingConvert' => __('Converting the previewed items to Zoned PPB...', 'modfarm'),
            'processing' => __('Processing the next Apply All batch...', 'modfarm'),
            'processingConvert' => __('Processing the next Safe Convert batch...', 'modfarm'),
            'confirmRequired' => __('Confirm the change before applying it.', 'modfarm'),
            'executionUnavailable' => __('Apply All execution is currently available for Header, Body, and Footer zones only.', 'modfarm'),
            'convertConfirmRequired' => __('Confirm the conversion before running Safe Convert.', 'modfarm'),
        ],
        'previewPageSize' => 50,
    ]);
}
add_action('admin_enqueue_scripts', 'modfarm_admin_enqueue_scripts');

/**
 * Print the standard Meta/Facebook Pixel base code on every public page.
 * Only a numeric ID is stored, so this is not a general-purpose script field.
 */
function modfarm_output_facebook_pixel(): void {
    if (is_admin()) {
        return;
    }

    $settings = get_option('modfarm_theme_settings', []);
    $pixel_id = trim((string) ($settings['facebook_pixel_id'] ?? ''));
    if (!preg_match('/^\d{5,20}$/', $pixel_id)) {
        return;
    }
    ?>
    <!-- Facebook Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window,document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', <?php echo wp_json_encode($pixel_id); ?>);
    fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
             src="https://www.facebook.com/tr?id=<?php echo $pixel_id; ?>&ev=PageView&noscript=1"
             alt="">
    </noscript>
    <!-- End Facebook Pixel Code -->
    <?php
}
add_action('wp_head', 'modfarm_output_facebook_pixel', 20);

/**
 * Normalize a Google tag destination ID and reject arbitrary script input.
 */
function modfarm_normalize_google_tag_id($value): string {
    $tag_id = strtoupper(trim((string) $value));
    return preg_match('/^(?:G-[A-Z0-9]+|GT-[A-Z0-9]+|AW-\d+|DC-\d+)$/', $tag_id)
        ? $tag_id
        : '';
}

/**
 * Print the standard Google tag on every public page.
 * A validated destination/tag ID is stored instead of arbitrary script HTML.
 */
function modfarm_output_google_tag(): void {
    if (is_admin()) {
        return;
    }

    $settings = get_option('modfarm_theme_settings', []);
    $tag_id = modfarm_normalize_google_tag_id($settings['google_tag_id'] ?? '');
    if ($tag_id === '') {
        return;
    }
    ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr(rawurlencode($tag_id)); ?>"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', <?php echo wp_json_encode($tag_id); ?>);
    </script>
    <?php
}
add_action('wp_head', 'modfarm_output_google_tag', 21);


/**
 * Bridge ModFarm Theme Settings Ã¢â€ â€™ Book Card CSS design tokens.
 * (unchanged)
 */
function modfarm_output_book_card_design_tokens() {
    $opts = get_option('modfarm_theme_settings', []);

    // Global fallbacks
    $primary    = $opts['primary_color']        ?? '';
    $secondary  = $opts['secondary_color']      ?? '';
    $body_text  = $opts['body_text_color']      ?? '#222222';
    $background = $opts['background_color']     ?? '#ffffff';
    $btn_bg     = $opts['button_color']         ?? ($primary ?: '#f2b100');
    $btn_text   = $opts['button_text_color']    ?? '#111111';

    // Book-card-specific overrides, falling back to global colors
    $button_bg         = $opts['book_card_button_bg_color']       ?? $btn_bg;
    $button_text       = $opts['book_card_button_text_color']     ?? $btn_text;
    $button_border     = $opts['book_card_button_border_color']   ?? $button_bg;

    $sample_bg         = $opts['book_card_sample_bg_color']       ?? 'transparent';
    $sample_text       = $opts['book_card_sample_text_color']     ?? $body_text;
    $sample_border     = $opts['book_card_sample_border_color']   ?? $body_text;

    // Pagination Ã¢â‚¬â€œ "single color" first, overrides optional
    $pag_accent_setting  = $opts['book_card_pagination_accent_color']  ?? '';
    $pag_surface_setting = $opts['book_card_pagination_surface_color'] ?? '';
    $pag_text_setting    = $opts['book_card_pagination_text_color']    ?? '';

    $pag_base    = $pag_accent_setting ?: ($primary ?: '#111111');
    $pag_surface = $pag_surface_setting !== '' ? $pag_surface_setting : $background;
    $pag_text    = $pag_text_setting !== ''    ? $pag_text_setting    : $pag_base;

    $accent_is_dark = modfarm_hex_is_dark($pag_base);
    $on_accent      = $accent_is_dark ? '#ffffff' : '#111111';

    $vars = [];

    if ($button_bg)     $vars['--mfb-btn-bg']        = $button_bg;
    if ($button_text)   $vars['--mfb-btn-fg']        = $button_text;
    if ($button_border) $vars['--mfb-btn-border']    = $button_border;

    if ($sample_bg)     $vars['--mfb-sample-bg']     = $sample_bg;
    if ($sample_text)   $vars['--mfb-sample-fg']     = $sample_text;
    if ($sample_border) $vars['--mfb-sample-border'] = $sample_border;

    if ($pag_base)    $vars['--mfb-accent']      = $pag_base;
    if ($pag_surface) $vars['--mfb-surface']     = $pag_surface;
    if ($pag_text)    $vars['--mfb-text']        = $pag_text;

    if ($pag_base) {
        $vars['--mfb-border']     = $pag_base;
        $vars['--mfb-text-muted'] = '#666666';
        $vars['--mfb-on-accent']  = $on_accent;
    }

    if (empty($vars)) {
        return;
    }

    echo "<style id='modfarm-book-card-design-tokens'>\n:root{\n";
    foreach ($vars as $name => $value) {
        echo '  ' . esc_attr($name) . ': ' . esc_html($value) . ";\n";
    }
    echo "}\n</style>\n";
}

/**
 * Bridge ModFarm Theme Settings Ã¢â€ â€™ Global semantic color tokens (Primary/Secondary/Button).
 * Used by Block Styles (Group + Button) and general theme helpers.
 */
function modfarm_output_global_color_tokens() {
    $opts = get_option('modfarm_theme_settings', []);

    $primary    = $opts['primary_color']      ?? '';
    $secondary  = $opts['secondary_color']    ?? '';
    $background = $opts['background_color']   ?? '#ffffff';
    $header     = $opts['header_text_color']  ?? '';
    $body       = $opts['body_text_color']    ?? '#1d2327';
    $link       = $opts['link_color']         ?? ($primary ?: $body);
    $btn_bg     = $opts['button_color']       ?? ($primary ?: '#222222');
    $btn_fg     = $opts['button_text_color']  ?? '#ffffff';

    $vars = [];

    if ($primary)    $vars['--mfs-primary']    = $primary;
    if ($secondary)  $vars['--mfs-secondary']  = $secondary;
    if ($background) $vars['--mfs-background'] = $background;
    if ($header)     $vars['--mfs-heading']    = $header;
    if ($body)       $vars['--mfs-body']       = $body;
    if ($link)       $vars['--mfs-link']       = $link;

    // These are the "site button" defaults you want the style to use.
    if ($btn_bg)    $vars['--mfs-button-bg'] = $btn_bg;
    if ($btn_fg)    $vars['--mfs-button-fg'] = $btn_fg;

    if (empty($vars)) {
        return;
    }

    echo "<style id='modfarm-global-color-tokens'>\n:root{\n";
    foreach ($vars as $name => $value) {
        echo '  ' . esc_attr($name) . ': ' . esc_html($value) . ";\n";
    }
    echo "}\n</style>\n";
}
add_action('wp_head', 'modfarm_output_global_color_tokens', 19);
add_action('admin_head', 'modfarm_output_global_color_tokens', 19);

function modfarm_output_navigation_tokens() {
    $opts = get_option('modfarm_theme_settings', []);

    // Header (existing nav settings)
    $nav_bg    = $opts['nav_bg_color']       ?? '';
    $nav_text  = $opts['nav_text_color']     ?? '';
    $nav_hover = $opts['nav_hover_color']    ?? '';
    $sub_bg    = $opts['submenu_bg_color']   ?? '';
    $sub_text  = $opts['submenu_text_color'] ?? '';
    $nav_trans = !empty($opts['nav_transparent']);

    // Site context for Auto mode
    $site_bg   = $opts['background_color'] ?? '#ffffff';
    $body_text = $opts['body_text_color'] ?? '#222222';
    $link      = $opts['link_color'] ?? $body_text;

    $site_is_dark = modfarm_hex_is_dark($site_bg);

    // Footer settings
    $footer_mode = $opts['footer_nav_mode'] ?? 'inherit';

    $foot_bg    = $opts['footer_nav_bg_color']       ?? '';
    $foot_text  = $opts['footer_nav_text_color']     ?? '';
    $foot_hover = $opts['footer_nav_hover_color']    ?? '';
    $foot_subbg = $opts['footer_submenu_bg_color']   ?? '';
    $foot_subtx = $opts['footer_submenu_text_color'] ?? '';
    $foot_trans = !empty($opts['footer_nav_transparent']);

    // Auto defaults (contrast)
    $auto_text  = $site_is_dark ? '#ffffff' : '#111111';
    $auto_hover = $site_is_dark ? '#ffffff' : ($link ?: '#111111');
    $auto_subbg = $site_is_dark ? '#111111' : '#ffffff';
    $auto_subtx = $site_is_dark ? '#ffffff' : '#111111';

    // Resolve footer values by mode
    if ($footer_mode === 'inherit') {
        $resolved_bg    = $nav_trans ? 'transparent' : ($nav_bg ?: 'transparent');
        $resolved_text  = $nav_text  ?: $body_text;
        $resolved_hover = $nav_hover ?: $resolved_text;
        $resolved_subbg = $sub_bg    ?: $auto_subbg;
        $resolved_subtx = $sub_text  ?: $auto_subtx;
    } elseif ($footer_mode === 'auto') {
        $resolved_bg    = $foot_trans ? 'transparent' : ($foot_bg ?: 'transparent');
        $resolved_text  = $foot_text  ?: $auto_text;
        $resolved_hover = $foot_hover ?: $auto_hover;
        $resolved_subbg = $foot_subbg ?: $auto_subbg;
        $resolved_subtx = $foot_subtx ?: $auto_subtx;
    } else { // manual
        $resolved_bg    = $foot_trans ? 'transparent' : ($foot_bg ?: 'transparent');
        $resolved_text  = $foot_text  ?: $body_text;
        $resolved_hover = $foot_hover ?: ($link ?: $resolved_text);
        $resolved_subbg = $foot_subbg ?: 'transparent';
        $resolved_subtx = $foot_subtx ?: $resolved_text;
    }

    // Build vars
    $vars = [];

    // Header tokens (used by .mfs-nav mapping)
    if ($nav_bg !== '')   $vars['--mfs-nav-bg']    = $nav_trans ? 'transparent' : $nav_bg;
    if ($nav_text !== '') $vars['--mfs-nav-fg']    = $nav_text;
    if ($nav_hover !== '')$vars['--mfs-nav-hover'] = $nav_hover;
    if ($sub_bg !== '')   $vars['--mfs-sub-bg']    = $sub_bg;
    if ($sub_text !== '') $vars['--mfs-sub-fg']    = $sub_text;

    // Footer tokens (used by .mfs-nav-footer mapping)
    $vars['--mfs-footnav-bg']    = $resolved_bg;
    $vars['--mfs-footnav-fg']    = $resolved_text;
    $vars['--mfs-footnav-hover'] = $resolved_hover;
    $vars['--mfs-footsub-bg']    = $resolved_subbg;
    $vars['--mfs-footsub-fg']    = $resolved_subtx;

    echo "<style id='modfarm-navigation-tokens'>\n:root{\n";
    foreach ($vars as $name => $value) {
        if ($value === '' || $value === null) continue;
        echo '  ' . esc_attr($name) . ': ' . esc_html($value) . ";\n";
    }
    echo "}\n</style>\n";
}
add_action('wp_head', 'modfarm_output_navigation_tokens', 18);
add_action('admin_head', 'modfarm_output_navigation_tokens', 18);

function modfarm_hex_is_dark(string $hex): bool {
    $hex = trim($hex);
    if ($hex === '') {
        return false;
    }

    if ($hex[0] === '#') {
        $hex = substr($hex, 1);
    }
    if (strlen($hex) === 3) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    if (strlen($hex) !== 6) {
        return false;
    }

    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    $luminance = (0.2126 * $r + 0.7152 * $g + 0.0722 * $b) / 255;

    return $luminance < 0.5;
}

add_action('wp_head', 'modfarm_output_book_card_design_tokens', 20);
add_action('admin_head', 'modfarm_output_book_card_design_tokens');

/**
 * Bridge ModFarm Theme Settings Ã¢â€ â€™ Book Page Button design tokens.
 */
function modfarm_output_book_page_button_design_tokens() {
    $opts = get_option('modfarm_theme_settings', []);

    // Global fallbacks
    $primary    = $opts['primary_color']     ?? '';
    $body_text  = $opts['body_text_color']   ?? '#222222';
    $btn_bg     = $opts['button_color']      ?? ($primary ?: '#f2b100');
    $btn_text   = $opts['button_text_color'] ?? '#111111';

    // Primary (filled) defaults
    $p_bg     = $opts['book_page_primary_bg_color']     ?? $btn_bg;
    $p_fg     = $opts['book_page_primary_text_color']   ?? $btn_text;
    $p_border = $opts['book_page_primary_border_color'] ?? $p_bg;

    // Secondary (outline) defaults
    $s_bg     = array_key_exists('book_page_secondary_bg_color', $opts)
        ? ($opts['book_page_secondary_bg_color'] ?? '')
        : 'transparent';
    if ($s_bg === '') $s_bg = 'transparent';

    $s_fg     = $opts['book_page_secondary_text_color']   ?? $body_text;
    $s_border = $opts['book_page_secondary_border_color'] ?? $body_text;

    // Shared
    $border_w = isset($opts['book_page_button_border_width']) && $opts['book_page_button_border_width'] !== ''
        ? max(0, intval($opts['book_page_button_border_width']))
        : 1;

    $radius   = isset($opts['book_page_button_radius']) && $opts['book_page_button_radius'] !== ''
        ? max(0, intval($opts['book_page_button_radius']))
        : 0;

    $vars = [
        '--mfb-bp-primary-bg'        => $p_bg,
        '--mfb-bp-primary-fg'        => $p_fg,
        '--mfb-bp-primary-border'    => $p_border,

        '--mfb-bp-secondary-bg'      => $s_bg,
        '--mfb-bp-secondary-fg'      => $s_fg,
        '--mfb-bp-secondary-border'  => $s_border,

        '--mfb-bp-btn-border-width'  => $border_w . 'px',
        '--mfb-bp-btn-radius'        => $radius . 'px',
    ];

    echo "<style id='modfarm-book-page-button-design-tokens'>\n:root{\n";
    foreach ($vars as $name => $value) {
        if ($value === '' || $value === null) continue;
        echo '  ' . esc_attr($name) . ': ' . esc_html($value) . ";\n";
    }
    echo "}\n</style>\n";
}

add_action('wp_head', 'modfarm_output_book_page_button_design_tokens', 21);
add_action('admin_head', 'modfarm_output_book_page_button_design_tokens');

function modfarm_compute_book_card_body_classes() {
    $opts    = get_option('modfarm_theme_settings', []);
    $classes = [];

    $cover_shape = $opts['book_card_cover_shape'] ?? '';
    if ($cover_shape === 'rounded') {
        $classes[] = 'mfb-default-cover-rounded';
    }

    $button_shape = $opts['book_card_button_shape'] ?? '';
    if ($button_shape === 'rounded') {
        $classes[] = 'mfb-default-button-rounded';
    } elseif ($button_shape === 'pill') {
        $classes[] = 'mfb-default-button-pill';
    }

    $sample_shape = $opts['book_card_sample_shape'] ?? '';
    if ($sample_shape === 'rounded') {
        $classes[] = 'mfb-default-sample-rounded';
    } elseif ($sample_shape === 'pill') {
        $classes[] = 'mfb-default-sample-pill';
    }

    $cta_mode = $opts['book_card_cta_mode'] ?? '';
    if ($cta_mode === 'gap') {
        $classes[] = 'mfb-default-cta-gap';
    } elseif ($cta_mode === 'joined') {
        $classes[] = 'mfb-default-cta-joined';
    }

    $shadow = $opts['book_card_shadow_style'] ?? '';
    if ($shadow === 'shadow-sm') {
        $classes[] = 'mfb-default-effect-shadow-sm';
    } elseif ($shadow === 'shadow-md') {
        $classes[] = 'mfb-default-effect-shadow-md';
    } elseif ($shadow === 'shadow-lg') {
        $classes[] = 'mfb-default-effect-shadow-lg';
    } elseif ($shadow === 'emboss') {
        $classes[] = 'mfb-default-effect-emboss';
    } else {
        $classes[] = 'mfb-default-effect-flat';
    }

    if (!empty($opts['book_card_hide_title'])) {
        $classes[] = 'mfb-hide-title';
    }
    if (!empty($opts['book_card_hide_series'])) {
        $classes[] = 'mfb-hide-series';
    }
    if (!empty($opts['book_card_hide_primary_button'])) {
        $classes[] = 'mfb-hide-primary-button';
    }
    if (!empty($opts['book_card_hide_sample_button'])) {
        $classes[] = 'mfb-hide-sample-button';
    }

    return $classes;
}

function modfarm_book_card_body_classes($classes) {
    $extra = modfarm_compute_book_card_body_classes();
    if (!empty($extra)) {
        $classes = array_merge($classes, $extra);
    }
    return $classes;
}
add_filter('body_class', 'modfarm_book_card_body_classes');

function modfarm_admin_book_card_body_classes($classes) {
    $extra = modfarm_compute_book_card_body_classes();
    if (empty($extra)) {
        return $classes;
    }

    $extra_str = implode(
        ' ',
        array_map('sanitize_html_class', $extra)
    );

    if (!empty($classes)) {
        $classes .= ' ' . $extra_str;
    } else {
        $classes  = $extra_str;
    }

    return $classes;
}
add_filter('admin_body_class', 'modfarm_admin_book_card_body_classes');

/**
 * Block Style CSS (applies on frontend + editor).
 */
function modfarm_enqueue_block_style_css() {
    $css = <<<CSS
/* ==========================================================
   ModFarm Block Styles (Phase 1)
   Group: Primary / Secondary (background only)
   Button: Button / Ghost Button (from site button settings)
   ========================================================== */

/* Group backgrounds */
.wp-block-group.is-style-mf-primary {
  background-color: var(--mfs-primary);
}
.wp-block-group.is-style-mf-secondary {
  background-color: var(--mfs-secondary);
}

/* Buttons (core/button uses .wp-block-button__link) */
.wp-block-button.is-style-mf-button .wp-block-button__link {
  background-color: var(--mfs-button-bg);
  color: var(--mfs-button-fg);
  border: 1px solid var(--mfs-button-bg);
}

.wp-block-button.is-style-mf-ghost-button .wp-block-button__link {
  background-color: transparent;
  color: var(--mfs-button-bg);
  border: 1px solid var(--mfs-button-bg);
}
CSS;

    // Attach to a handle that exists everywhere. 'wp-block-library' is safe.
    wp_add_inline_style('wp-block-library', $css);
}
add_action('enqueue_block_assets', 'modfarm_enqueue_block_style_css', 20);

function modfarm_nav_token_css(): string {
    $css = <<<CSS
/* ==========================================================
   ModFarm Nav Tokens: header vs footer mapping
   ========================================================== */

/* Default (Header / general nav instance): bind to header tokens */
.mfs-nav{
  --mf-nav-bg: var(--mfs-nav-bg, transparent);
  --mf-nav-color: var(--mfs-nav-fg, #111);
  --mf-nav-hover-color: var(--mfs-nav-hover, currentColor);
  --submenu-bg: var(--mfs-sub-bg, #ffffff);
  --submenu-color: var(--mfs-sub-fg, #111111);
}

/* Footer instance: bind to footer tokens */
.mfs-nav.mfs-nav-footer{
  --mf-nav-bg: var(--mfs-footnav-bg, transparent);
  --mf-nav-color: var(--mfs-footnav-fg, #111);
  --mf-nav-hover-color: var(--mfs-footnav-hover, currentColor);
  --submenu-bg: var(--mfs-footsub-bg, #ffffff);
  --submenu-color: var(--mfs-footsub-fg, #111111);
}

/* Ensure hover uses the var name referenced by the block CSS */
.mfs-nav-menu li a:hover,
.mfs-nav-menu li a:focus,
.mfs-nav-menu li a:active{
  color: var(--mf-nav-hover-color);
}
CSS;

    return $css;
}

function modfarm_enqueue_nav_token_css() {
    wp_add_inline_style('wp-block-library', modfarm_nav_token_css());
}

add_action('enqueue_block_assets', 'modfarm_enqueue_nav_token_css', 21);

/**
 * Register ModFarm Block Styles (Primary/Secondary for Group; Button/Ghost for Button).
 */
function modfarm_register_block_styles_editor_assets() {
    // Only in editor, but safe either way.
    wp_register_script('modfarm-block-styles', '', ['wp-blocks'], '1.0.0', true);

    $js = <<<JS
(function(wp){
  if (!wp || !wp.blocks || !wp.blocks.registerBlockStyle) return;

  var r = wp.blocks.registerBlockStyle;

  // Group styles: Primary / Secondary
  r('core/group',  { name: 'mf-primary',   label: 'Primary'   });
  r('core/group',  { name: 'mf-secondary', label: 'Secondary' });

  // Button styles: Button / Ghost Button
  r('core/button', { name: 'mf-button',       label: 'Button' });
  r('core/button', { name: 'mf-ghost-button', label: 'Ghost Button' });

})(window.wp);
JS;

    wp_add_inline_script('modfarm-block-styles', $js);
    wp_enqueue_script('modfarm-block-styles');
}
add_action('enqueue_block_editor_assets', 'modfarm_register_block_styles_editor_assets');

/**
 * Inject ModFarm Settings colors into the editor palette (optional; currently disabled in your file).
 */
function modfarm_inject_editor_palette($settings) {
    $opts = get_option('modfarm_theme_settings', []);

    $primary   = $opts['primary_color']     ?? '';
    $secondary = $opts['secondary_color']   ?? '';
    $btn_bg    = $opts['button_color']      ?? '';
    $btn_fg    = $opts['button_text_color'] ?? '';

    $palette = [];
    if ($primary)   $palette[] = ['name' => 'Primary',     'slug' => 'mf-primary',     'color' => $primary];
    if ($secondary) $palette[] = ['name' => 'Secondary',   'slug' => 'mf-secondary',   'color' => $secondary];
    if ($btn_bg)    $palette[] = ['name' => 'Button',      'slug' => 'mf-button',      'color' => $btn_bg];
    if ($btn_fg)    $palette[] = ['name' => 'Button Text', 'slug' => 'mf-button-text', 'color' => $btn_fg];

    if (empty($palette)) return $settings;

    if (!isset($settings['__experimentalFeatures'])) {
        $settings['__experimentalFeatures'] = [];
    }
    if (!isset($settings['__experimentalFeatures']['color'])) {
        $settings['__experimentalFeatures']['color'] = [];
    }

    // Override the palette shown in ColorPalette / styles UI.
    $settings['__experimentalFeatures']['color']['palette'] = $palette;

    // Optional: also enable custom colors (leave true unless you want to lock it down)
    if (!isset($settings['__experimentalFeatures']['color']['custom'])) {
        $settings['__experimentalFeatures']['color']['custom'] = true;
    }

    return $settings;
}
// add_filter('block_editor_settings_all', 'modfarm_inject_editor_palette', 100);

// Shared Presentation geometry is available to theme and Core workspaces.
add_action('admin_enqueue_scripts', function () {
    $path = get_template_directory() . '/assets/js/modfarm-visualizer.js';
    wp_enqueue_script('modfarm-visualizer', get_template_directory_uri() . '/assets/js/modfarm-visualizer.js', [], filemtime($path), true);
}, 1);

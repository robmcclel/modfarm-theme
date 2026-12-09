<?php
/** Frontend design rules shared with isolated Theme projections. */
defined('ABSPATH') || exit;
function modfarm_output_frontend_design_styles() {
    $settings = get_option('modfarm_theme_settings', []);
    $vars = [
        '--mf-primary'         => $settings['primary_color'] ?? '#336699',
        '--mf-header-text'     => $settings['header_text_color'] ?? '#ffffff',
        '--mf-body-text'       => $settings['body_text_color'] ?? '#111111',
        '--mf-link-color'      => $settings['link_color'] ?? '#0066cc',
        '--mf-button-bg'       => $settings['button_color'] ?? '#336699',
        '--mf-button-text'     => $settings['button_text_color'] ?? '#ffffff',
        '--mf-background'      => $settings['background_color'] ?? '#ffffff',
        '--mf-secondary'       => $settings['secondary_color'] ?? '#eeeeee',
        '--mf-heading-font'    => modfarm_font_css_value(modfarm_effective_font_family($settings['heading_font'] ?? '')),
        '--mf-body-font'       => modfarm_font_css_value(modfarm_effective_font_family($settings['body_font'] ?? '')),
        '--mf-site-title-font' => modfarm_font_css_value(modfarm_effective_font_family($settings['site_title_font'] ?? '')),
        '--mf-site-title-font-size' => !empty($settings['site_title_font_size'])
            ? max(1, intval($settings['site_title_font_size'])) . 'px'
            : 'inherit',
        '--mf-nav-font'        => modfarm_font_css_value(modfarm_effective_font_family($settings['nav_font'] ?? '')),
        '--mf-nav-font-size'   => max(1, intval($settings['nav_font_size'] ?? 16)) . 'px',
		'--modfarm-font-heading' => modfarm_font_css_value(modfarm_effective_font_family($settings['heading_font'] ?? '')),
		'--modfarm-font-body'    => modfarm_font_css_value(modfarm_effective_font_family($settings['body_font'] ?? '')),
        '--mf-content-width'   => modfarm_layout_widths()['contentSize'],
        '--mf-wide-width'      => modfarm_layout_widths()['wideSize'],
        '--mf-nav-center-max-width'   => $settings['nav_center_max_width'] ?? '250px',
    ];

    echo '<style>:root {';
    foreach ($vars as $var => $value) {
        echo "$var: " . esc_attr($value) . ";\n";
    }
    echo '}</style>';

    // Global Styles can be printed after linked theme styles. Emit the actual
    // typography rules here as well so saved ModFarm choices win on every
    // classic, hybrid, and block-template frontend path.
    echo '<style id="modfarm-global-typography">';
    $typography_css = sprintf(
        'body{font-family:%1$s!important;}body :where(h1,h2,h3,h4,h5,h6,.wp-block-post-title,.wp-block-query-title){font-family:%2$s!important;}body :where(.wp-block-site-title,.wp-block-site-title a,.mfs-brand__text,.site-title,.site-title a){font-family:%3$s!important;}body :where(.wp-block-navigation,.wp-block-navigation-item,.wp-block-navigation-item__content,.modfarm-menu,.modfarm-menu a){font-family:%4$s!important;}',
        modfarm_font_css_value(modfarm_effective_font_family($settings['body_font'] ?? '')),
        modfarm_font_css_value(modfarm_effective_font_family($settings['heading_font'] ?? '', 'Merriweather')),
        modfarm_font_css_value(modfarm_effective_font_family($settings['site_title_font'] ?? '')),
        modfarm_font_css_value(modfarm_effective_font_family($settings['nav_font'] ?? ''))
    );
    echo wp_strip_all_tags($typography_css);
    if (!empty($settings['site_title_font_size'])) {
        echo 'body :where(.wp-block-site-title,.wp-block-site-title a,.mfs-brand__text,.site-title,.site-title a){font-size:var(--mf-site-title-font-size)!important;}';
    }
    echo '</style>';
}

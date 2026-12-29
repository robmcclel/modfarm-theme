<?php
/**
 * Registers all dynamic ModFarm blocks using render_callback.
 * This file is FINALIZED and should not be changed unless adding new blocks.
 */

add_action('init', function () {
    $book_options_script = get_template_directory() . '/assets/js/book-options.js';
    if (file_exists($book_options_script)) {
        wp_register_script(
            'modfarm-book-options',
            get_template_directory_uri() . '/assets/js/book-options.js',
            [],
            filemtime($book_options_script),
            true
        );
    }

    $blocks = [
        // Book Page blocks
        'book-cover-art'             => 'modfarm_render_book_cover_art_block',
        'book-page-audio'            => 'modfarm_render_book_page_audio_block',
        'book-page-buttons'          => 'modfarm_render_book_page_buttons_block',
        'book-page-description'      => 'modfarm_render_book_page_description_block',
        'book-page-series'           => 'modfarm_render_book_page_series_block',
        'book-page-sales-links'      => 'modfarm_render_book_page_sales_links_block',
        'book-author-credit'         => 'modfarm_render_book_author_credit_block',
        'book-details'               => 'modfarm_render_book_details_block',
        'book-page-tax'              => 'modfarm_render_book_page_tax_block',
        'advanced-book-details'      => 'modfarm_render_advanced_book_details_block',
        'series-nav'                 => 'modfarm_render_series_nav_block',
        'book-page-short-description' => 'modfarm_render_book_page_short_description_block',
        'hero-cover'                 => 'modfarm_render_hero_cover_block',
        'hero-area'                  => 'modfarm_render_hero_area_block',

        // Author/utility blocks
        'multi-tax-format'           => 'modfarm_render_multi_tax_format_block',
        'handpicked-books'           => 'modfarm_render_handpicked_books_block',
        'content-slot'               => 'modfarm_render_content_slot_block',
        'theme-icon'                 => 'modfarm_render_theme_icon_block',
        'author-social-links'        => 'modfarm_render_author_social_links_block',
        'interview-qa'               => 'modfarm_render_interview_qa_block',
        'taxonomy-grid'              => 'modfarm_render_taxonomy_grid_block',
        'tax-description'            => 'modfarm_render_tax_description_block',
        'coming-soon-list'           => 'modfarm_render_coming_soon_list_block',
        'generic-cards'              => 'modfarm_render_generic_cards_block',

        // Page utility blocks
        'columns'                    => 'modfarm_render_columns_block',
        'column'                     => 'modfarm_render_column_block',
        'navigation-menu'            => 'modfarm_render_navigation_menu_block',
        'archive-book-list'          => 'modfarm_render_archive_book_list_block',
        'world'                      => 'modfarm_render_world_block',
        'reviews-coverage'           => 'modfarm_render_reviews_coverage_block',
        'archive-description'        => 'modfarm_render_archive_description_block',
        'archive-layout-loader'      => 'modfarm_render_archive_layout_loader_block',
        'search-results'             => 'modfarm_render_search_results_block',
        'zone'                       => 'modfarm_render_zone_block',
        'simple-tabs'                => 'modfarm_render_simple_tabs_block',
        'series-explorer'            => 'modfarm_render_series_explorer_block',
        'series-feature'             => 'modfarm_render_series_feature_block',
        'tab-panel'                  => 'modfarm_render_tab_panel',
        'smart-sequence'             => 'modfarm_render_smart_sequence_block',
        'smart-step'                 => 'modfarm_render_smart_step_block',
        'featured-book'              => 'modfarm_render_featured_book_block',
        'creator-credit'             => 'modfarm_render_creator_credit_block',
        'site-background'            => 'modfarm_render_site_background_block',
        'table-of-contents'          => 'modfarm_render_table_of_contents_block',
        'simple-gallery'             => 'modfarm_render_simple_gallery_block',
        'format-icons'               => 'modfarm_render_format_icons_block',
        'featured-banner'            => 'modfarm_render_featured_banner_block',

        // Store blocks
        'theme-product-card'         => 'modfarm_render_theme_product_card_block',
        'related-products'           => 'modfarm_render_related_products_block',
        'offer-price'                => 'modfarm_render_offer_price_block',
        'offer-buy-button'           => 'modfarm_render_offer_buy_button_block',
        'offer-details'              => 'modfarm_render_offer_details_block'
    ];

    foreach ($blocks as $slug => $callback) {
        $block_dir     = get_template_directory() . '/blocks/' . $slug;
        $block_json    = $block_dir . '/block.json';
        $render_php    = $block_dir . '/render.php';
        $editor_script = $block_dir . '/index.js';
        $script_handle = "modfarm-{$slug}-editor";

        // 🔥 FIXED: Read block.json early so it's available before logs
        $block_data = file_exists($block_json)
            ? json_decode(file_get_contents($block_json), true)
            : [];

        // Register editor script if index.js exists
        if (file_exists($editor_script)) {
            $script_deps = [ 'wp-blocks', 'wp-element', 'wp-components', 'wp-i18n', 'wp-block-editor', 'wp-data', 'wp-api-fetch', 'wp-server-side-render' ];
            if ($slug === 'reviews-coverage') {
                wp_register_style('modfarm-reviews-coverage-style', get_template_directory_uri() . '/blocks/reviews-coverage/style.css', [], filemtime($block_dir . '/style.css'));
                wp_register_script('modfarm-reviews-coverage-preview', get_template_directory_uri() . '/blocks/reviews-coverage/view.js', [], filemtime($block_dir . '/view.js'), true);
                $script_deps[] = 'modfarm-reviews-coverage-preview';
            }
            if ($slug === 'series-explorer') {
                wp_register_script('modfarm-series-explorer-preview', get_template_directory_uri() . '/blocks/series-explorer/view.js', [], filemtime($block_dir . '/view.js'), true);
                $script_deps[] = 'modfarm-series-explorer-preview';
            }
            if ($slug === 'series-feature') {
                $composer = get_template_directory() . '/blocks/shared/composite-regions.js';
                wp_register_script('modfarm-composite-regions', get_template_directory_uri() . '/blocks/shared/composite-regions.js', ['wp-element', 'wp-components'], filemtime($composer), true);
                $script_deps[] = 'modfarm-composite-regions';
            }
            if ($slug === 'world') {
                // One versioned stylesheet for frontend and both editor canvas modes.
                wp_register_style('modfarm-world-style', get_template_directory_uri() . '/blocks/world/style.css', [], filemtime($block_dir . '/style.css'));
                $world_view = $block_dir . '/view.js';
                wp_register_script('modfarm-world-preview', get_template_directory_uri() . '/blocks/world/view.js', [], filemtime($world_view), true);
                $script_deps[] = 'modfarm-world-preview';
            }
            if (wp_script_is('modfarm-book-options', 'registered')) {
                $script_deps[] = 'modfarm-book-options';
            }

            wp_register_script(
                $script_handle,
                get_template_directory_uri() . "/blocks/{$slug}/index.js",
                $script_deps,
                filemtime($editor_script),
                true
            );

            if ($slug === 'series-feature') {
                wp_localize_script($script_handle, 'modfarmSeriesFeatureConfig', json_decode(file_get_contents($block_dir . '/contract.json'), true));
            }
            if ($slug === 'navigation-menu' && function_exists('modfarm_settings_font_library')) {
                $font_options = [];
                foreach (modfarm_settings_font_library() as $family => $font) {
                    $font_options[] = [
                        'label' => (string) ($font['label'] ?? $family),
                        'value' => (string) $family,
                    ];
                }
                wp_localize_script($script_handle, 'modfarmNavigationFonts', [
                    'fonts' => $font_options,
                ]);
            }
        }

        // Check if render is declared in block.json
        $uses_render_in_json = isset($block_data['render']) && str_starts_with($block_data['render'], 'file:');

        // Include PHP render file if NOT using "render": "file:..."
        if (!$uses_render_in_json && file_exists($render_php)) {
            require_once $render_php;
        }

        // Register the block
        if (file_exists($block_json)) {
            $register_args = [];

            if (!$uses_render_in_json) {
                $register_args['render_callback'] = $callback;
            }

            register_block_type($block_dir, $register_args);
        }
    }
});




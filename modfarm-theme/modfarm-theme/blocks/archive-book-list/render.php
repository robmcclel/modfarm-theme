<?php
/**
 * Server render for modfarm/archive-book-list
 */

defined( 'ABSPATH' ) || exit;
require_once get_template_directory() . '/blocks/shared/book-options.php';

// Simple helpers for archive meta/images
if ( ! function_exists( 'mfs_get_archive_term_meta' ) ) {
    function mfs_get_archive_term_meta( $term_id, $key, $default = '' ) {
        $val = get_term_meta( $term_id, $key, true );
        return ( $val === '' || $val === null ) ? $default : $val;
    }

    function mfs_get_archive_term_media( $term_id, $which = 'hero', $size = 'full' ) {
        $meta_key = ( $which === 'default' ) ? 'archive_default_image' : 'archive_hero_image';
        $att_id   = absint( get_term_meta( $term_id, $meta_key, true ) );
        if ( ! $att_id ) return '';
        $url = wp_get_attachment_image_url( $att_id, $size );
        return $url ?: '';
    }
}

if ( ! function_exists( 'modfarm_archive_book_list_taxonomy_defaults' ) ) {
    function modfarm_archive_book_list_taxonomy_defaults( $taxonomy ) {
        $taxonomy = (string) $taxonomy;
        $keys = array(
            'book-series'   => 'book_series',
            'book-genre'    => 'book_genre',
            'book-author'   => 'book_authors',
            'book-authors'  => 'book_authors',
            'book-format'   => 'book_format',
            'book-language' => 'book_language',
            'book-tags'     => 'book_tags',
        );
        $settings_key = $keys[ $taxonomy ] ?? str_replace( '-', '_', $taxonomy );
        $settings = get_option( 'modfarm_theme_settings', array() );
        $base = array(
            'books-in-row' => '25%',
            'display-order' => 'DESC',
            'book-list-mode' => 'flat',
        );
        if ( 'book-series' === $taxonomy ) {
            $base['display-order'] = 'ASC';
        }

        return array(
            'books-in-row'   => (string) ( $settings[ 'archive_default_' . $settings_key . '_books_in_row' ] ?? $base['books-in-row'] ) ?: $base['books-in-row'],
            'display-order'  => (string) ( $settings[ 'archive_default_' . $settings_key . '_display_order' ] ?? $base['display-order'] ) ?: $base['display-order'],
            'book-list-mode' => (string) ( $settings[ 'archive_default_' . $settings_key . '_list_mode' ] ?? $base['book-list-mode'] ) ?: $base['book-list-mode'],
        );
    }
}

if ( ! function_exists( 'modfarm_render_archive_book_list_block' ) ) :
function modfarm_render_archive_book_list_block( $attributes, $content = '', $block = null, $series_term = null, $feature_book_ids = null ) {

    // --------------------------------------------------
    // 1. BASIC ATTRIBUTES + ARCHIVE CONTEXT
    // --------------------------------------------------
    $defaults = array(
        'image-type'      => 'featured',

        'books-in-row'    => '25%',
        'book-list-mode'  => 'flat',
        'display-layout'  => 'grid',
        'display-order'   => 'DESC',
        'order-date-key'   => 'publication_date',
        'books-per-page'  => 12,
        'show-pagination' => false,

        'button-text'     => 'See The Book',
        'button-link'     => 'bookpage',
        'button-target'   => '_self',
        'tracker-loc'     => '',

        'samplebtn-text'  => 'Play Sample',

        'audio-mode'      => 'auto',

        'volume-text'     => 'Book',

        'book-format'     => array( 'id' => 0 ),

        // Card grammar defaults
        'cardUseGlobal'   => true,
        'cardCoverShape'  => 'inherit',
        'cardButtonShape' => 'inherit',
        'cardSampleShape' => 'inherit',
        'cardCtaMode'     => 'inherit',
        'cardShadowStyle' => 'inherit',

        'cardShowTitle'         => true,
        'cardShowSeries'        => true,
        'cardShowPrimaryButton' => true,
        'cardShowSampleButton'  => true,

        'cardButtonBg'          => '',
        'cardButtonFg'          => '',
        'cardSampleBg'          => '',
        'cardSampleFg'          => '',
    );

    // Series Feature supplies its already-filtered catalog IDs in reading order.
    // This is an internal PHP argument, not a public block attribute.
    $feature = is_array( $feature_book_ids ) && $series_term instanceof WP_Term && 'book-series' === $series_term->taxonomy;
    if ( $feature && ! $feature_book_ids ) return '';
    $a   = wp_parse_args( $attributes, $defaults );
    $display_layout  = in_array( (string) ( $a['display-layout'] ?? 'grid' ), array( 'grid', 'horizontal' ), true )
        ? (string) $a['display-layout']
        : 'grid';
    $horizontal_cols = max( 3, min( 5, (int) ( $a['horizontal-columns'] ?? 4 ) ) );
    $horizontal_width = 'calc(' . round( 100 / $horizontal_cols, 6 ) . '% - ' . round( 10 * ( $horizontal_cols - 1 ) / $horizontal_cols, 4 ) . 'px)';
    // An explicit Series lets the World block reuse archive cards on Book and
    // landing pages without changing the global query or queried object.
    $qo  = $series_term instanceof WP_Term && 'book-series' === $series_term->taxonomy ? $series_term : get_queried_object();

    // --------------------------------------------------
    // ✅ SmartLinks toggle (default ON; matches other upgraded blocks)
    // --------------------------------------------------
    $use_smartlinks = array_key_exists( 'use-smartlinks', $a )
        ? (bool) $a['use-smartlinks']
        : true;

    // --------------------------------------------------
    // 1a. ARCHIVE TERM → IMAGE VARIANT + FLAGS
    // --------------------------------------------------
    $archive_show_title  = null;
    $archive_show_series = null;
    $archive_show_button = null;
    $archive_show_sample = null;

    if ( $qo instanceof WP_Term && ! $feature ) {
        $taxonomy_defaults = modfarm_archive_book_list_taxonomy_defaults( (string) $qo->taxonomy );

        if ( ! empty( $taxonomy_defaults['books-in-row'] ) ) {
            $a['books-in-row'] = $taxonomy_defaults['books-in-row'];
        }
        if ( ! empty( $taxonomy_defaults['display-order'] ) ) {
            $a['display-order'] = $taxonomy_defaults['display-order'];
        }
        if ( ! empty( $taxonomy_defaults['book-list-mode'] ) ) {
            $a['book-list-mode'] = $taxonomy_defaults['book-list-mode'];
        }

        // Image variant mapping
        $variant = mfs_get_archive_term_meta( $qo->term_id, 'archive_image_variant', 'featured' );
        $image_map = array(
            'featured'  => 'featured',
            'flat'      => 'cover_image_flat',
            '3d'        => 'cover_image_3d',
            'audio'     => 'cover_image_audio',
            'composite' => 'cover_image_composite',
            'cover_ebook' => 'cover_ebook',
            'cover_paperback' => 'cover_paperback',
            'cover_hardcover' => 'cover_hardcover',
            'cover_image_audio' => 'cover_image_audio',
            'cover_image_flat' => 'cover_image_flat',
            'cover_image_3d' => 'cover_image_3d',
            'cover_ebook_3d' => 'cover_ebook_3d',
            'cover_paperback_3d' => 'cover_paperback_3d',
            'cover_hardcover_3d' => 'cover_hardcover_3d',
            'cover_image_audio_3d' => 'cover_image_audio_3d',
            'cover_image_composite' => 'cover_image_composite',
        );
        if ( ( empty( $a['image-type'] ) || $a['image-type'] === 'featured' ) && ! empty( $image_map[ $variant ] ) ) {
            $a['image-type'] = $image_map[ $variant ];
        }
        $term_image_aspect = mfs_get_archive_term_meta( $qo->term_id, 'archive_image_aspect', 'auto' );
        if ( in_array( $term_image_aspect, array( 'auto', '2-3', '1-1', '4-3' ), true ) ) {
            $a['cardImageAspect'] = $term_image_aspect;
        }

        $term_books_in_row = mfs_get_archive_term_meta( $qo->term_id, 'archive_books_in_row', '' );
        if ( in_array( $term_books_in_row, array( '50%', '33.333%', '25%', '20%', '16.666%' ), true ) ) {
            $a['books-in-row'] = $term_books_in_row;
        }

        $term_display_order = mfs_get_archive_term_meta( $qo->term_id, 'archive_display_order', '' );
        $term_order_options = array( 'ASC', 'DESC', 'rand' );
        if ( 'book-series' === $qo->taxonomy ) {
            $term_order_options = array_merge( $term_order_options, array( 'reading_order', 'series_position' ) );
        }
        if ( in_array( $term_display_order, $term_order_options, true ) ) {
            $a['display-order'] = $term_display_order;
        }

        $term_order_date_key = mfs_get_archive_term_meta( $qo->term_id, 'archive_order_date_key', '' );
        if ( in_array( $term_order_date_key, array( 'publication_date', 'paperback_publication_date', 'hardcover_publication_date', 'audiobook_publication_date', 'reading_order', 'series_position' ), true ) ) {
            $a['order-date-key'] = $term_order_date_key;
        }

        // Archive-level visibility flags (null = "no preference")
        $term_bool = function( $value ) {
            return filter_var( $value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );
        };

        $term_visibility = function( $key ) use ( $qo, $term_bool ) {
            if ( ! metadata_exists( 'term', $qo->term_id, $key ) ) {
                return null;
            }

            return $term_bool( get_term_meta( $qo->term_id, $key, true ) );
        };

        $t = $term_visibility( 'archive_show_title' );
        if ( null !== $t ) $archive_show_title = $t;

        $t = $term_visibility( 'archive_show_series' );
        if ( null !== $t ) $archive_show_series = $t;

        $t = $term_visibility( 'archive_show_button' );
        if ( null !== $t ) $archive_show_button = $t;

        $t = $term_visibility( 'archive_show_sample' );
        if ( null !== $t ) $archive_show_sample = $t;
    }

    // --------------------------------------------------
    // 2. GLOBAL vs LOCAL CARD SETTINGS (MATCHES MULTI-TAX)
    // --------------------------------------------------
    $opts            = get_option( 'modfarm_theme_settings', array() );
    $card_use_global = array_key_exists( 'cardUseGlobal', $a )
        ? (bool) $a['cardUseGlobal']
        : true;

    $pick_token = function( $local, $allowed, $global, $default ) {
        $local  = (string) $local;
        $global = (string) $global;

        if ( $local && $local !== 'inherit' && in_array( $local, $allowed, true ) ) {
            return $local;
        }
        if ( $global && in_array( $global, $allowed, true ) ) {
            return $global;
        }
        return $default;
    };

    // Shapes
    $global_cover_shape  = $opts['book_card_cover_shape']  ?? '';
    $global_button_shape = $opts['book_card_button_shape'] ?? '';
    $global_sample_shape = $opts['book_card_sample_shape'] ?? '';

    $local_cover_shape   = $card_use_global ? 'inherit' : ( $a['cardCoverShape']  ?? 'inherit' );
    $local_image_aspect  = $a['cardImageAspect'] ?? 'auto';
    $local_button_shape  = $card_use_global ? 'inherit' : ( $a['cardButtonShape'] ?? 'inherit' );
    $local_sample_shape  = $card_use_global ? 'inherit' : ( $a['cardSampleShape'] ?? 'inherit' );

    $cover_shape  = $pick_token( $local_cover_shape,  array( 'square','rounded' ),               $global_cover_shape,  'square' );
    $button_shape = $pick_token( $local_button_shape, array( 'square','rounded','pill' ),        $global_button_shape, 'square' );
    $sample_shape = $pick_token( $local_sample_shape, array( 'square','rounded','pill' ),        $global_sample_shape, 'pill' );

    // CTA spacing
    $global_cta_mode = $opts['book_card_cta_mode'] ?? '';
    $local_cta_mode  = $card_use_global ? 'inherit' : ( $a['cardCtaMode'] ?? 'inherit' );
    $cta_mode        = $pick_token( $local_cta_mode, array( 'joined','gap' ), $global_cta_mode, 'joined' );

    // Shadow/effect
    $global_shadow = $opts['book_card_shadow_style'] ?? '';
    $local_shadow  = $card_use_global ? 'inherit' : ( $a['cardShadowStyle'] ?? 'inherit' );
    $effect        = $pick_token(
        $local_shadow,
        array( 'flat','shadow-sm','shadow-md','shadow-lg','emboss' ),
        $global_shadow,
        'flat'
    );

    // --------------------------------------------------
    // 3. VISIBILITY (title / series / buttons / sample)
    // --------------------------------------------------
    if ( $card_use_global ) {
        $show_title         = true;
        $show_series        = true;
        $show_primary_btn   = true;
        $show_sample_btn    = true;
    } else {
        $show_title         = ! empty( $a['cardShowTitle'] );
        $show_series        = ! empty( $a['cardShowSeries'] );
        $show_primary_btn   = ! empty( $a['cardShowPrimaryButton'] );
        $show_sample_btn    = ! empty( $a['cardShowSampleButton'] );
    }

    // Archive-level flags override those (if present)
    if ( $archive_show_title  !== null ) $show_title       = $archive_show_title;
    if ( $archive_show_series !== null ) $show_series      = $archive_show_series;
    if ( $archive_show_button !== null ) $show_primary_btn = $archive_show_button;
    if ( $archive_show_sample !== null ) $show_sample_btn  = $archive_show_sample;

    // Audio mode (local or forced off if sample button is hidden)
    $audio_mode_attr = $a['audio-mode'] ?? 'auto';
    $audio_mode      = $show_sample_btn ? $audio_mode_attr : 'off';

    // --------------------------------------------------
    // 4. PER-BLOCK COLOR OVERRIDES & CSS TOKENS
    // --------------------------------------------------
    $card_btn_bg    = $a['cardButtonBg']   ?? '';
    $card_btn_fg    = $a['cardButtonFg']   ?? '';
    $card_sample_bg = $a['cardSampleBg']   ?? '';
    $card_sample_fg = $a['cardSampleFg']   ?? '';

    $custom_vars = array();

    if ( $card_btn_bg ) {
        $custom_vars[] = '--mfb-btn-bg:'     . $card_btn_bg;
        $custom_vars[] = '--mfb-btn-border:' . $card_btn_bg;
    }
    if ( $card_btn_fg ) {
        $custom_vars[] = '--mfb-btn-fg:' . $card_btn_fg;
    }
    if ( $card_sample_bg ) {
        $custom_vars[] = '--mfb-sample-bg:'     . $card_sample_bg;
        $custom_vars[] = '--mfb-sample-border:' . $card_sample_bg;
    }
    if ( $card_sample_fg ) {
        $custom_vars[] = '--mfb-sample-fg:' . $card_sample_fg;
    }

    // CTA gap
    if ( $cta_mode === 'gap' ) {
        $custom_vars[] = '--mfb-cta-gap:10px';
    } else {
        $custom_vars[] = '--mfb-cta-gap:0px';
    }

    // Button shape radius
    if ( $button_shape === 'square' ) {
        $custom_vars[] = '--mfb-button-radius:0px';
    } elseif ( $button_shape === 'rounded' ) {
        $custom_vars[] = '--mfb-button-radius:16px';
    } elseif ( $button_shape === 'pill' ) {
        $custom_vars[] = '--mfb-button-radius:9999px';
    }

    // Sample shape radius
    if ( $sample_shape === 'square' ) {
        $custom_vars[] = '--mfb-sample-radius:0px';
    } elseif ( $sample_shape === 'rounded' ) {
        $custom_vars[] = '--mfb-sample-radius:16px';
    } elseif ( $sample_shape === 'pill' ) {
        $custom_vars[] = '--mfb-sample-radius:9999px';
    }

    // Local visibility override for sample/audio button
    if ( $show_sample_btn ) {
        $custom_vars[] = '--mfb-audio-cta-display:inline-flex';
    } else {
        $custom_vars[] = '--mfb-audio-cta-display:none';
    }

    // --------------------------------------------------
    // 5. ARCHIVE CONTEXT → TAX QUERY
    // --------------------------------------------------
    $tax_query       = array();
    $context_tax_query = array();
    $is_books_archive = is_post_type_archive( 'book' ) || ( is_post_type_archive() && get_query_var( 'post_type' ) === 'book' );

    if ( $qo instanceof WP_Term ) {
        $context_tax_query[] = array(
            'taxonomy' => $qo->taxonomy,
            'field'    => 'term_id',
            'terms'    => (int) $qo->term_id,
            'include_children' => ! $feature,
        );
    } elseif ( ! $is_books_archive ) {
        if ( ! is_admin() ) {
            return '<div class="mfb-wrapper"><p>No archive context detected.</p></div>';
        }
    }

    // Optional book-format filter (align with multi-tax)
    $format_term = ( isset( $a['book-format']['id'] ) && $a['book-format']['id'] )
        ? (int) $a['book-format']['id']
        : null;

    if ( ! $feature && $qo instanceof WP_Term && $qo->taxonomy !== 'book-format' ) {
        $term_format = absint( mfs_get_archive_term_meta( $qo->term_id, 'archive_format_filter', 0 ) );
        if ( $term_format ) {
            $format_term = $term_format;
        }
    }

    if ( $format_term && ! term_exists( $format_term, 'book-format' ) ) {
        $format_term = null;
    }

    $tax_query = $context_tax_query;

    if ( $format_term ) {
        $tax_query[] = array(
            'taxonomy' => 'book-format',
            'field'    => 'term_id',
            'terms'    => $format_term,
        );
    }

    // --------------------------------------------------
    // 6. QUERY
    // --------------------------------------------------
    $paged         = max( 1, get_query_var( 'paged' ) ?: get_query_var( 'page' ) ?: 1 );
    $order_setting = $a['display-order'];
    $order_keys    = array( 'publication_date', 'paperback_publication_date', 'hardcover_publication_date', 'audiobook_publication_date', 'reading_order', 'series_position' );
    $order_date_key = in_array( $a['order-date-key'], $order_keys, true ) ? $a['order-date-key'] : 'publication_date';
    $numeric_order = in_array( $order_date_key, array( 'reading_order', 'series_position' ), true );
    $orderby       = ( $order_setting === 'rand' ) ? 'rand' : 'meta_value';
    $order         = ( $order_setting === 'ASC' )  ? 'ASC'  : 'DESC';

    $ppp = (int) $a['books-per-page'];
    $ppp = $display_layout === 'horizontal' ? max( 1, $ppp ) : ( ! empty( $a['show-pagination'] ) ? max( 1, $ppp ) : -1 );
    $query_has_pagination = $display_layout !== 'horizontal' && ! empty( $a['show-pagination'] );

    $args = array(
        'post_type'      => 'book',
        'post_status'    => 'publish',
        'posts_per_page' => $ppp,
        'paged'          => $query_has_pagination ? $paged : 1,
        'tax_query'      => $tax_query,
        'no_found_rows'  => ! $query_has_pagination,
    );

    $series_order = $qo instanceof WP_Term && 'book-series' === $qo->taxonomy
        && in_array( $order_setting, array( 'reading_order', 'series_position' ), true );

    if ( $series_order ) {
        $args['orderby'] = 'date';
    } elseif ( $orderby === 'rand' ) {
        $args['orderby'] = 'rand';
    } else {
        $args['orderby']   = $numeric_order ? 'meta_value_num' : 'meta_value';
        $args['meta_key']  = $order_date_key;
        $args['meta_type'] = $numeric_order ? 'NUMERIC' : 'DATE';
        $args['order']     = $order;
    }

    $query_books = static function( $query_args ) use ( $attributes, $series_order, $order_setting ) {
        $query_args = modfarm_filter_books_by_language( $query_args, $attributes );
        if ( ! $series_order ) {
            return new WP_Query( $query_args );
        }

        $query = new WP_Query();
        $order_books = static function( $orderby, $current_query ) use ( $query, $order_setting ) {
            if ( $current_query !== $query ) {
                return $orderby;
            }

            global $wpdb;
            // An optional scalar lookup keeps unnumbered books in the results
            // and gives pagination a stable order without duplicating posts.
            $rank = $wpdb->prepare(
                "SELECT CASE WHEN TRIM(series_meta.meta_value) REGEXP '^[+-]?([0-9]+([.][0-9]*)?|[.][0-9]+)$'
                    THEN CAST(series_meta.meta_value AS DECIMAL(30,10)) END
                 FROM {$wpdb->postmeta} AS series_meta
                 WHERE series_meta.post_id = {$wpdb->posts}.ID AND series_meta.meta_key = %s
                 ORDER BY series_meta.meta_id ASC LIMIT 1",
                $order_setting
            );
            return "($rank) IS NULL ASC, ($rank) ASC, {$wpdb->posts}.post_date ASC, {$wpdb->posts}.ID ASC";
        };

        add_filter( 'posts_orderby', $order_books, 10, 2 );
        try {
            $query->query( $query_args );
        } finally {
            remove_filter( 'posts_orderby', $order_books, 10 );
        }

        return $query;
    };

    if ( $feature ) {
        // Retain exact direct Series membership, visibility and order; never
        // require a publication-date meta row or inherit the archive filters.
        $query_has_pagination = false;
        $query = new WP_Query( array(
            'post_type' => 'book', 'post_status' => 'publish', 'has_password' => false,
            'post__in' => array_map( 'absint', $feature_book_ids ),
            'posts_per_page' => -1, 'orderby' => 'post__in', 'no_found_rows' => true,
            'tax_query' => $context_tax_query,
        ) );
    } else {
        $query = $query_books( $args );
    }

    if ( ! $feature && $format_term && ! $query->have_posts() ) {
        $fallback_args = $args;
        $fallback_args['tax_query'] = $context_tax_query;
        $query = $query_books( $fallback_args );
    }

    // --------------------------------------------------
    // 7. WRAPPER CLASSES + GRID STYLE
    // --------------------------------------------------
    $books_per_row   = (string) $a['books-in-row'];
    $image_type      = (string) $a['image-type'];
    $show_pagination = $query_has_pagination;
    $btn_link        = (string) $a['button-link'];
    $btn_text        = (string) $a['button-text'];
    $btn_target      = (string) $a['button-target'];
    $tracker         = (string) $a['tracker-loc'];
    $volume_txt      = (string) $a['volume-text'];
    $sample_btn_text = (string) ( $a['samplebtn-text'] ?? __( 'Play Sample', 'modfarm' ) );
    $book_list_mode  = in_array( (string) ( $a['book-list-mode'] ?? 'flat' ), array( 'flat', 'grouped-by-series' ), true )
        ? (string) $a['book-list-mode']
        : 'flat';
    $is_author_archive = $qo instanceof WP_Term && in_array( (string) $qo->taxonomy, array( 'book-author', 'book-authors' ), true );
    if ( ! $is_author_archive && 'grouped-by-series' === $book_list_mode ) {
        $book_list_mode = 'flat';
    }

    $render_card_item = function( $book_id ) use (
        $btn_link,
        $btn_text,
        $show_primary_btn,
        $btn_target,
        $use_smartlinks,
        $image_type,
        $local_image_aspect,
        $show_title,
        $show_series,
        $volume_txt,
        $audio_mode,
        $sample_btn_text,
        $card_btn_bg,
        $card_btn_fg,
        $tracker
    ) {
        $book_id = (int) $book_id;
        $permalink = get_permalink( $book_id );

        $btn_meta_key = modfarm_book_option_normalize_link_source( (string) $btn_link );
        $button_url   = $show_primary_btn ? modfarm_book_link_url( $book_id, $btn_meta_key, (string) $permalink ) : '';

        if ( $show_primary_btn && $button_url === '' && $btn_meta_key !== '__none__' ) {
            $btn_meta_key = 'permalink';
            $button_url   = $permalink;
        }

        $button_is_internal_bookpage = modfarm_book_link_is_internal( $btn_meta_key );
        $resolved_target = $btn_target;
        if ( ! $button_is_internal_bookpage && ( $resolved_target === '' || $resolved_target === '_self' ) ) {
            $resolved_target = '_blank';
        }

        if ( $button_url !== '' && ! $button_is_internal_bookpage && $use_smartlinks && function_exists( 'modfarm_smartlink_url' ) ) {
            $button_url = modfarm_smartlink_url( $button_url, array(
                'context'  => 'book_list',
                'book_id'  => $book_id,
                'origin'   => 'archive-list',
                'meta_key' => $btn_meta_key,
            ) );
        }

        $dest_host = '';
        $parsed = wp_parse_url( $button_url );
        if ( ! empty( $parsed['host'] ) ) {
            $dest_host = strtolower( $parsed['host'] );
        }

        $image_source = modfarm_book_option_normalize_cover_source( (string) $image_type );
        $cover_data   = modfarm_book_cover_data( $book_id, $image_source );
        $img_url      = (string) $cover_data['url'];
        $aspect       = modfarm_book_cover_aspect( (string) $cover_data['source'], (string) $local_image_aspect );
        $image_fit    = modfarm_book_cover_image_fit( (string) $cover_data['source'], (string) $local_image_aspect );

        $series_terms = get_the_terms( $book_id, 'book-series' );
        $series_name  = ( ! empty( $series_terms ) && ! is_wp_error( $series_terms ) ) ? $series_terms[0]->name : '';
        $series_pos   = get_post_meta( $book_id, 'series_position', true );

        $audio_embed  = (string) get_post_meta( $book_id, 'audio_player_embed', true );
        $audio_sample = (string) get_post_meta( $book_id, 'audio_sample_url', true );
        $audio_date   = get_post_meta( $book_id, 'audiobook_publication_date', true ) ?: null;
        $audible_asin = (string) get_post_meta( $book_id, 'audible_asin', true );
        $amazon_asin  = (string) get_post_meta( $book_id, 'asin_kindle', true );

        if ( $audio_mode !== 'off' ) {
            $has_sample    = ( $audio_sample !== '' );
            $has_construct = ( $audible_asin !== '' || $amazon_asin !== '' );
            $card_audio_mode = ( ! $has_sample && ! $has_construct ) ? 'off' : $audio_mode;
        } else {
            $card_audio_mode = 'off';
        }

        $card = array(
            'id'        => $book_id,
            'title'     => get_the_title( $book_id ),
            'permalink' => $permalink,
            'image_url' => $img_url,
            'aspect'    => $aspect,
            'image_fit' => $image_fit,
            'format'    => null,

            'show_title'      => $show_title,
            'series_name'     => $show_series ? $series_name : '',
            'series_position' => $show_series ? $series_pos : '',
            'volume_text'     => $volume_txt,

            'audio_mode'   => $card_audio_mode,
            'audio_embed'  => $audio_embed,
            'audio_sample' => $audio_sample,
            'audible_asin' => $audible_asin,
            'amazon_asin'  => $amazon_asin,
            'audio_date'   => $audio_date,

            'audio_player_embed'         => $audio_embed,
            'audio_sample_url'           => $audio_sample,
            'audiobook_publication_date' => $audio_date,

            'sample_button_text' => $sample_btn_text,

            'button' => ( $show_primary_btn && $button_url !== '' ) ? array(
                'text'       => $btn_text,
                'url'        => $button_url,
                'target'     => $resolved_target,
                'bg'         => $card_btn_bg,
                'fg'         => $card_btn_fg,
                'tracker'    => $tracker,
                'origin'     => 'archive-list',
                'smartlinks' => ( ! $button_is_internal_bookpage && $use_smartlinks ),
                'dest_host'  => $dest_host,
                'meta_key'   => $btn_meta_key,
            ) : array(
                'text'   => '',
                'url'    => '',
                'origin' => 'archive-list',
            ),
        );

        ob_start();
        echo '<div class="mfb-item">';
        if ( function_exists( 'modfarm_render_book_card' ) ) {
            modfarm_render_book_card( $card );
        } else {
            echo '<article class="mfb-card"><div class="mfb-media">';
            echo '<a class="mfb-image" href="' . esc_url( $card['permalink'] ) . '">';
            if ( ! empty( $card['image_url'] ) ) {
                echo '<img src="' . esc_url( $card['image_url'] ) . '" alt="' . esc_attr( $card['title'] ) . '"/>';
            }
            echo '</a></div>';
            if ( ! empty( $card['title'] ) ) {
                echo '<span class="mfb-title">' . esc_html( $card['title'] ) . '</span>';
            }
            echo '</article>';
        }
        echo '</div>';
        return ob_get_clean();
    };

    $wrapper_classes = array(
        'mfb-wrapper',
        'is-archive',
        'mfb-effect--' . sanitize_html_class( $effect ),
        'mfb-cover--'  . sanitize_html_class( $cover_shape ),
        'mfb-button--' . sanitize_html_class( $button_shape ),
        'mfb-sample--' . sanitize_html_class( $sample_shape ),
        'mfb-cta--'    . sanitize_html_class( $cta_mode ),
        'mfb-wrapper--' . sanitize_html_class( $display_layout ),
        'mfb-list-mode--' . sanitize_html_class( $book_list_mode ),
    );

    $pct  = floatval( str_replace( '%', '', $books_per_row ) );
    $cols = ( $pct > 0 ) ? max( 1, (int) round( 100 / $pct ) ) : 4;
    $grid_style = '--mfb-cols:' . (int) $cols . ';--mfb-scroll-cols:' . (int) $horizontal_cols . ';--mfb-scroll-card-width:' . $horizontal_width . ';';

    $wrapper_style = $grid_style;
    if ( ! empty( $custom_vars ) ) {
        $wrapper_style .= implode( ';', $custom_vars ) . ';';
    }

    // --------------------------------------------------
    // 8. OUTPUT
    // --------------------------------------------------
    ob_start();

    // Archive hero/default images (above grid)
    if ( $qo instanceof WP_Term && ! $feature ) {
        $display_hero    = (bool) mfs_get_archive_term_meta( $qo->term_id, 'archive_display_hero',    0 );
        $display_default = (bool) mfs_get_archive_term_meta( $qo->term_id, 'archive_display_default', 0 );

        if ( $display_hero ) {
            $hero_url = mfs_get_archive_term_media( $qo->term_id, 'hero', 'full' );
            if ( $hero_url ) {
                echo '<div class="mfs-archive-hero"><img src="' . esc_url( $hero_url ) . '" alt="" loading="lazy" decoding="async"></div>';
            }
        }

        if ( $display_default ) {
            $def_url = mfs_get_archive_term_media( $qo->term_id, 'default', 'large' );
            if ( $def_url ) {
                echo '<div class="mfs-archive-default"><img src="' . esc_url( $def_url ) . '" alt="" loading="lazy" decoding="async"></div>';
            }
        }
    }

    static $scroll_count = 0;
    $scroll_count++;
    $scroll_id = 'mfb-archive-book-list-scroll-' . $scroll_count;

    echo '<div class="' . esc_attr( implode( ' ', array_filter( $wrapper_classes ) ) ) . '"' . ( $display_layout === 'horizontal' ? ' data-mf-card-scroll-wrap' : '' ) . '>';
    if ( $display_layout === 'horizontal' ) {
        echo '<div class="mfb-scroll-head"><div class="mfb-scroll-controls" aria-label="' . esc_attr__( 'Book carousel controls', 'modfarm' ) . '">';
        echo '<button type="button" class="mfb-scroll-control mfb-scroll-control--prev" data-mf-card-scroll-target="' . esc_attr( $scroll_id ) . '" data-mf-card-scroll-direction="-1" aria-label="' . esc_attr__( 'Previous books', 'modfarm' ) . '"><span aria-hidden="true">&larr;</span></button>';
        echo '<button type="button" class="mfb-scroll-control mfb-scroll-control--next" data-mf-card-scroll-target="' . esc_attr( $scroll_id ) . '" data-mf-card-scroll-direction="1" aria-label="' . esc_attr__( 'Next books', 'modfarm' ) . '"><span aria-hidden="true">&rarr;</span></button>';
        echo '</div></div>';
    }
    if ( 'grouped-by-series' === $book_list_mode && $query->have_posts() ) {
        $groups = array();
        $standalone = array();

        while ( $query->have_posts() ) {
            $query->the_post();
            $book_id = get_the_ID();
            $series_terms = get_the_terms( $book_id, 'book-series' );

            if ( ! empty( $series_terms ) && ! is_wp_error( $series_terms ) ) {
                $series = $series_terms[0];
                $key = 'series-' . (int) $series->term_id;
                if ( empty( $groups[ $key ] ) ) {
                    $groups[ $key ] = array(
                        'term' => $series,
                        'books' => array(),
                    );
                }
                $groups[ $key ]['books'][] = $book_id;
            } else {
                $standalone[] = $book_id;
            }
        }

        $sort_by_series_position = static function( &$book_ids ) {
            usort( $book_ids, static function( $a, $b ) {
                $a_pos = (float) get_post_meta( (int) $a, 'series_position', true );
                $b_pos = (float) get_post_meta( (int) $b, 'series_position', true );

                if ( $a_pos === $b_pos ) {
                    return strcasecmp( get_the_title( (int) $a ), get_the_title( (int) $b ) );
                }

                return $a_pos <=> $b_pos;
            } );
        };

        echo '<div class="mfb-series-groups" style="' . esc_attr( $wrapper_style ) . '">';
        foreach ( $groups as $group ) {
            $term = $group['term'];
            $book_ids = $group['books'];
            $sort_by_series_position( $book_ids );
            $term_link = get_term_link( $term );

            echo '<section class="mfb-series-group">';
            if ( ! is_wp_error( $term_link ) ) {
                echo '<h2 class="mfb-series-group__title"><a href="' . esc_url( $term_link ) . '">' . esc_html( $term->name ) . '</a></h2>';
            } else {
                echo '<h2 class="mfb-series-group__title">' . esc_html( $term->name ) . '</h2>';
            }
            echo '<div class="mfb-grid">';
            foreach ( $book_ids as $book_id ) {
                echo $render_card_item( $book_id );
            }
            echo '</div></section>';
        }

        if ( ! empty( $standalone ) ) {
            echo '<section class="mfb-series-group mfb-series-group--standalone">';
            echo '<h2 class="mfb-series-group__title">' . esc_html__( 'Standalone Books', 'modfarm' ) . '</h2>';
            echo '<div class="mfb-grid">';
            foreach ( $standalone as $book_id ) {
                echo $render_card_item( $book_id );
            }
            echo '</div></section>';
        }
        echo '</div></div>';
    } else {
    echo '<div id="' . esc_attr( $scroll_id ) . '" class="mfb-grid' . ( $display_layout === 'horizontal' ? ' mfb-grid--horizontal' : '' ) . '" style="' . esc_attr( $wrapper_style ) . '"' . ( $display_layout === 'horizontal' ? ' data-mf-card-scroll-rail' : '' ) . '>';

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $book_id   = get_the_ID();
            $permalink = get_permalink( $book_id );

            // Primary button link
            $btn_meta_key = modfarm_book_option_normalize_link_source( (string) $btn_link );
            $button_url   = $show_primary_btn ? modfarm_book_link_url( (int) $book_id, $btn_meta_key, (string) $permalink ) : '';

            if ( $show_primary_btn && $button_url === '' && $btn_meta_key !== '__none__' ) {
                $btn_meta_key = 'permalink';
                $button_url   = $permalink;
            }

            $button_is_internal_bookpage = modfarm_book_link_is_internal( $btn_meta_key );
            $resolved_target = $btn_target;
            if ( ! $button_is_internal_bookpage && ( $resolved_target === '' || $resolved_target === '_self' ) ) {
                $resolved_target = '_blank';
            }

            // ✅ SmartLinks: only apply to outbound (non-bookpage) URLs
            if ( $button_url !== '' && ! $button_is_internal_bookpage && $use_smartlinks && function_exists( 'modfarm_smartlink_url' ) ) {
                $button_url = modfarm_smartlink_url( $button_url, array(
                    'context'  => 'book_list',
                    'book_id'  => $book_id,
                    'origin'   => 'archive-list',
                    'meta_key' => $btn_meta_key,
                ) );
            }

            // ✅ Destination host tracking (best-effort from final href)
            $dest_host = '';
            $parsed = wp_parse_url( $button_url );
            if ( ! empty( $parsed['host'] ) ) {
                $dest_host = strtolower( $parsed['host'] );
            }

            // Image + fallbacks
            $image_source = modfarm_book_option_normalize_cover_source( (string) $image_type );
            $cover_data   = modfarm_book_cover_data( (int) $book_id, $image_source );
            $img_url      = (string) $cover_data['url'];
            $aspect       = modfarm_book_cover_aspect( (string) $cover_data['source'], (string) $local_image_aspect );
            $image_fit    = modfarm_book_cover_image_fit( (string) $cover_data['source'], (string) $local_image_aspect );

            // Series
            $series_terms = get_the_terms( $book_id, 'book-series' );
            $series_name  = ( ! empty( $series_terms ) && ! is_wp_error( $series_terms ) ) ? $series_terms[0]->name : '';
            $series_pos   = get_post_meta( $book_id, 'series_position', true );

            // AUDIO — aligned with multi-tax / book-page-audio
            $audio_embed  = (string) get_post_meta( $book_id, 'audio_player_embed',       true );
            $audio_sample = (string) get_post_meta( $book_id, 'audio_sample_url',         true );
            $audio_date   =         get_post_meta( $book_id, 'audiobook_publication_date', true ) ?: null;
            $audible_asin = (string) get_post_meta( $book_id, 'audible_asin',             true );
            $amazon_asin  = (string) get_post_meta( $book_id, 'asin_kindle',              true );

            if ( $audio_mode !== 'off' ) {
                $has_sample    = ( $audio_sample !== '' );
                $has_construct = ( $audible_asin !== '' || $amazon_asin !== '' );

                if ( ! $has_sample && ! $has_construct ) {
                    $card_audio_mode = 'off';
                } else {
                    $card_audio_mode = $audio_mode;
                }
            } else {
                $card_audio_mode = 'off';
            }

            // BUILD CARD
            $card = array(
                'id'        => $book_id,
                'title'     => get_the_title(),
                'permalink' => $permalink,
                'image_url' => $img_url,
                'aspect'    => $aspect,
                'image_fit' => $image_fit,
                'format'    => null,

                'show_title'      => $show_title,
                'series_name'     => $show_series ? $series_name : '',
                'series_position' => $show_series ? $series_pos  : '',
                'volume_text'     => $volume_txt,

                'audio_mode'   => $card_audio_mode,
                'audio_embed'  => $audio_embed,
                'audio_sample' => $audio_sample,
                'audible_asin' => $audible_asin,
                'amazon_asin'  => $amazon_asin,
                'audio_date'   => $audio_date,

                // Legacy mirrors (safe to keep)
                'audio_player_embed'         => $audio_embed,
                'audio_sample_url'           => $audio_sample,
                'audiobook_publication_date' => $audio_date,

                'sample_button_text' => $sample_btn_text,

                'button' => ( $show_primary_btn && $button_url !== '' ) ? array(
                    'text'       => $btn_text,
                    'url'        => $button_url,
                    'target'     => $resolved_target,
                    'bg'         => $card_btn_bg,
                    'fg'         => $card_btn_fg,
                    'tracker'    => $tracker,
                    'origin'     => 'archive-list',

                    // ✅ Same upgrades as other blocks
                    'smartlinks' => ( ! $button_is_internal_bookpage && $use_smartlinks ),
                    'dest_host'  => $dest_host,
                    'meta_key'   => $btn_meta_key,
                ) : array(
                    'text'   => '',
                    'url'    => '',
                    'origin' => 'archive-list',
                ),
            );

            echo '<div class="mfb-item">';

            if ( function_exists( 'modfarm_render_book_card' ) ) {
                modfarm_render_book_card( $card );
            } else {
                // minimal fallback
                echo '<article class="mfb-card"><div class="mfb-media">';
                echo '<a class="mfb-image" href="' . esc_url( $card['permalink'] ) . '">';
                if ( ! empty( $card['image_url'] ) ) {
                    echo '<img src="' . esc_url( $card['image_url'] ) . '" alt="' . esc_attr( $card['title'] ) . '"/>';
                }
                echo '</a></div>';
                if ( ! empty( $card['title'] ) ) {
                    echo '<span class="mfb-title">' . esc_html( $card['title'] ) . '</span>';
                }
                echo '</article>';
            }

            echo '</div>'; // .mfb-item
        }
    }

    echo '</div></div>'; // grid + wrapper
    }

    // Pagination
    if ( $show_pagination && ! empty( $query->max_num_pages ) ) {
        $pagination = paginate_links( array(
            'total'     => $query->max_num_pages,
            'current'   => $paged,
            'type'      => 'list',
            'prev_text' => '« Prev',
            'next_text' => 'Next »',
        ) );
        if ( $pagination ) {
            echo '<nav class="mfb-pagination" aria-label="Books pagination">' . $pagination . '</nav>';
        }
    }

    wp_reset_postdata();
    return ob_get_clean();
}
endif;


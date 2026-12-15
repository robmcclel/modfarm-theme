<?php
/** Reader presentation of the BMS public Coverage Library projection. */
defined( 'ABSPATH' ) || exit;

function modfarm_coverage_region_defaults(): array {
    return array( 'id' => 'coverage-default', 'title' => 'Reviews & coverage', 'enabled' => true, 'type' => 'all', 'featured' => false, 'limit' => 12, 'layout' => 'cards', 'columns' => 3, 'width' => 'main', 'headingAlign' => 'inherit', 'textAlign' => 'inherit', 'showHeading' => true, 'showTitles' => true, 'showSource' => true, 'showDate' => false, 'background' => '', 'text' => '', 'accent' => '' );
}

/** Validate serialized presentation independently of editor controls. */
function modfarm_coverage_regions( $input ): array {
    if ( null === $input ) return array( modfarm_coverage_region_defaults() );
    if ( ! is_array( $input ) || count( $input ) > 32 ) return array();
    $regions = array(); $seen = array();
    $types = array_keys( modfarm_bms_coverage_types() );
    foreach ( $input as $row ) {
        if ( ! is_array( $row ) ) continue;
        $r = modfarm_coverage_region_defaults();
        if ( ! isset( $row['id'] ) || ! is_string( $row['id'] ) || ! preg_match( '/^coverage-[a-zA-Z0-9_-]{1,80}$/D', $row['id'] ) || isset( $seen[ $row['id'] ] ) ) continue;
        $r['id'] = $row['id']; $seen[ $r['id'] ] = true;
        if ( isset( $row['title'] ) && is_string( $row['title'] ) ) $r['title'] = sanitize_text_field( function_exists( 'mb_substr' ) ? mb_substr( $row['title'], 0, 150 ) : substr( $row['title'], 0, 150 ) );
        foreach ( array( 'enabled', 'featured', 'showHeading', 'showTitles', 'showSource', 'showDate' ) as $key ) if ( isset( $row[$key] ) && is_bool( $row[$key] ) ) $r[$key] = $row[$key];
        foreach ( array( 'type' => array_merge( array( 'all' ), $types ), 'layout' => array( 'cards', 'editorial', 'feature', 'compact' ), 'width' => array( 'main', 'wide', 'full' ), 'headingAlign' => array( 'inherit', 'left', 'center', 'right' ), 'textAlign' => array( 'inherit', 'left', 'center', 'right' ) ) as $key => $allowed ) {
            if ( isset( $row[$key] ) ) {
                // Invalid filters must never broaden the selection to all coverage.
                if ( ! is_string( $row[$key] ) || ! in_array( $row[$key], $allowed, true ) ) continue 2;
                $r[$key] = $row[$key];
            }
        }
        foreach ( array( 'columns' => 4, 'limit' => 100 ) as $key => $max ) if ( isset( $row[$key] ) && is_numeric( $row[$key] ) ) $r[$key] = max( 1, min( $max, (int) $row[$key] ) );
        foreach ( array( 'background', 'text', 'accent' ) as $key ) if ( isset( $row[$key] ) && is_string( $row[$key] ) && preg_match( '/^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/iD', $row[$key] ) ) $r[$key] = $row[$key];
        if ( $r['enabled'] ) $regions[] = $r;
    }
    return $regions;
}

function modfarm_coverage_book_id( array $attributes, $block = null ): int {
    if ( 'manual' === ( $attributes['placement'] ?? 'auto' ) ) return absint( $attributes['bookId'] ?? 0 );
    $id = absint( $block->context['postId'] ?? 0 );
    if ( ! $id && is_singular( 'book' ) ) $id = get_queried_object_id();
    if ( ! $id && defined( 'REST_REQUEST' ) && REST_REQUEST ) $id = get_the_ID();
    return (int) $id;
}

function modfarm_coverage_entry_html( array $entry, array $region ): string {
    $title = (string) ( $entry['title'] ?? '' ); $quote = (string) ( $entry['quote'] ?? '' );
    if ( '' === trim( $title . $quote ) ) return '';
    $html = '<article class="mfcov-entry">';
    $level = $region['showHeading'] && '' !== $region['title'] ? 'h3' : 'h2';
    if ( '' !== $title && ( $region['showTitles'] || '' === trim( $quote ) ) ) $html .= '<' . $level . ' class="mfcov-entry-title">' . esc_html( $title ) . '</' . $level . '>';
    // Coverage is stored as plain text. Preserve wording and paragraph breaks;
    // do not interpret source quotes as HTML or truncate them for a layout.
    if ( '' !== trim( $quote ) ) $html .= '<blockquote class="mfcov-quote">' . wpautop( esc_html( $quote ) ) . '</blockquote>';
    $credit = '';
    if ( ! empty( $entry['attribution'] ) ) $credit .= '<span class="mfcov-attribution">' . esc_html( $entry['attribution'] ) . '</span>';
    if ( ! empty( $entry['attribution_detail'] ) ) $credit .= '<span class="mfcov-detail">' . esc_html( $entry['attribution_detail'] ) . '</span>';
    $url = $region['showSource'] ? esc_url( $entry['source_url'] ?? '', array( 'http', 'https' ) ) : '';
    if ( $url ) $credit .= '<a class="mfcov-source" href="' . $url . '">' . esc_html__( 'Read original source', 'modfarm-theme' ) . '<span class="screen-reader-text">' . esc_html( ' — ' . ( $title ?: ( $entry['attribution'] ?? '' ) ) ) . '</span></a>';
    $date = (string) ( $entry['coverage_date'] ?? '' );
    if ( $region['showDate'] && preg_match( '/^\d{4}-\d{2}-\d{2}$/D', $date ) ) {
        $parsed = DateTimeImmutable::createFromFormat( '!Y-m-d', $date );
        if ( $parsed && $parsed->format( 'Y-m-d' ) === $date ) $credit .= '<time datetime="' . esc_attr( $date ) . '">' . esc_html( wp_date( get_option( 'date_format' ), $parsed->getTimestamp(), new DateTimeZone( 'UTC' ) ) ) . '</time>';
    }
    if ( $credit ) $html .= '<footer class="mfcov-credit">' . $credit . '</footer>';
    return $html . '</article>';
}

function modfarm_render_reviews_coverage_block( $attributes, $content = '', $block = null ): string {
    if ( ! function_exists( 'modfarm_bms_get_public_coverage' ) || ! function_exists( 'modfarm_bms_coverage_types' ) ) return '';
    $id = modfarm_coverage_book_id( $attributes, $block );
    if ( ! $id || 'book' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) || get_post_field( 'post_password', $id ) ) return '';
    // The public projection is the only source; never read protected raw meta.
    $entries = modfarm_bms_get_public_coverage( $id );
    $sections = array();
    foreach ( modfarm_coverage_regions( $attributes['regions'] ?? null ) as $region ) {
        $items = ''; $count = 0;
        foreach ( $entries as $entry ) {
            if ( 'all' !== $region['type'] && $region['type'] !== ( $entry['coverage_type'] ?? '' ) ) continue;
            if ( $region['featured'] && empty( $entry['featured'] ) ) continue;
            $item = modfarm_coverage_entry_html( $entry, $region );
            if ( '' === $item ) continue;
            $items .= $item;
            if ( ++$count >= $region['limit'] ) break;
        }
        if ( $items ) $sections[] = array( 'region' => $region, 'html' => $items );
    }
    if ( ! $sections ) return '';
    $tabs = 'tabs' === ( $attributes['display'] ?? 'sections' ); $uid = wp_unique_id( 'mfcov-' );
    $style = '';
    foreach ( array( 'background', 'text', 'accent' ) as $key ) if ( isset( $attributes[$key] ) && is_string( $attributes[$key] ) && preg_match( '/^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/iD', $attributes[$key] ) ) $style .= '--mfcov-' . $key . ':' . $attributes[$key] . ';';
    $wrapper = get_block_wrapper_attributes( array( 'class' => 'mfcov', 'style' => $style ) );
    $initial = is_string( $attributes['initialRegion'] ?? null ) ? $attributes['initialRegion'] : '';
    $html = '<div ' . $wrapper . ( $tabs ? ' data-coverage-tabs data-coverage-initial="' . esc_attr( $initial ) . '"' : '' ) . '>';
    if ( $tabs ) {
        $html .= '<div class="mfcov-tabs" aria-label="' . esc_attr__( 'Reviews and coverage', 'modfarm-theme' ) . '" hidden>';
        foreach ( $sections as $i => $section ) {
            $r = $section['region'];
            $html .= '<button type="button" id="' . esc_attr( $uid . '-tab-' . $i ) . '" aria-controls="' . esc_attr( $uid . '-panel-' . $i ) . '" data-coverage-tab="' . esc_attr( $r['id'] ) . '">' . esc_html( $r['title'] ?: __( 'Coverage', 'modfarm-theme' ) ) . '</button>';
        }
        $html .= '</div>';
    }
    foreach ( $sections as $i => $section ) {
        $r = $section['region'];
        $style = '--mfcov-columns:' . $r['columns'] . ';--mfcov-heading-align:' . $r['headingAlign'] . ';--mfcov-text-align:' . $r['textAlign'] . ';';
        $style .= '--mfcov-width:' . ( 'full' === $r['width'] ? 'none' : ( 'wide' === $r['width'] ? 'var(--mf-wide-width,1300px)' : 'var(--mf-content-width,1100px)' ) ) . ';';
        foreach ( array( 'background', 'text', 'accent' ) as $key ) if ( $r[$key] ) $style .= '--mfcov-' . $key . ':' . $r[$key] . ';';
        $html .= '<section class="mfcov-region mfcov--' . esc_attr( $r['layout'] ) . '" id="' . esc_attr( $uid . '-panel-' . $i ) . '" data-coverage-panel="' . esc_attr( $r['id'] ) . '" aria-label="' . esc_attr( $r['title'] ?: __( 'Coverage', 'modfarm-theme' ) ) . '" style="' . esc_attr( $style ) . '"><div class="mfcov-inner">';
        if ( $r['showHeading'] && '' !== $r['title'] ) $html .= '<h2 class="mfcov-region-title">' . esc_html( $r['title'] ) . '</h2>';
        $html .= '<div class="mfcov-entries">' . $section['html'] . '</div></div></section>';
    }
    return $html . '</div>';
}

<?php
require_once dirname(__DIR__, 2) . '/inc/book-data.php';
/**
 * Server-side render for Book Page Series block
 */

function modfarm_render_book_page_series_block($attributes, $content = null, $block = null) {
    $post_id = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : (ModFarm_Book_Data::virtual() ? 0 : get_the_ID());
    if (modfarm_book_data('post_type', $post_id) !== 'book') {
        return '';
    }
    //return '<div style="border:1px solid green; padding:10px;">🧪 Block rendered. Success.</div>';

    $display_mode = $attributes['displayMode'] ?? 'auto';
    $volume_label = trim($attributes['volumeLabel'] ?? 'Book');
    $custom_label = trim($attributes['customLabel'] ?? '');
    $alignment = $attributes['alignment'] ?? 'left';
    $font_size = intval($attributes['fontSize'] ?? 16);
    $text_color = esc_attr($attributes['textColor'] ?? '#222222');

    ob_start();

    // CASE: Display Mode 'none'
    if ($display_mode === 'none') {
        ob_end_clean();
        return '';
    }

    // CASE: Custom label
    if ($display_mode === 'custom') {
        if ($custom_label !== '') {
            ?>
            <div class="book-series" style="text-align:<?php echo esc_attr($alignment); ?>; font-size:<?php echo esc_attr($font_size); ?>px; color:<?php echo $text_color; ?>;">
                <?php echo esc_html($custom_label); ?>
            </div>
            <?php
        }
        return ob_get_clean();
    }

    // CASE: Auto – use taxonomy + meta
    $terms = modfarm_book_data('terms', $post_id, 'book-series');
    $series_name = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : '';
    $position = modfarm_book_data('meta', $post_id, 'series_position', true);
    
    if (!$series_name) {
        ob_end_clean();
        return '';
    }
    
    if ($position) {
        $output = '<strong>' . esc_html($series_name) . '</strong> ';
        $output .= esc_html($volume_label) . ' ';
        $output .= '<strong>' . esc_html($position) . '</strong>';
        if (!empty($attributes['showTotal']) && (ModFarm_Book_Data::virtual() || function_exists('modfarm_bms_series_position_label'))) $output = '<strong>' . esc_html($series_name) . '</strong> ' . esc_html(trim(modfarm_book_data('series_label', $position, $terms[0]->term_id ?? 0, $volume_label)));
    } else {
        $output = '<strong>' . esc_html($series_name) . '</strong>';
    }
    if (!empty($attributes['showStatus']) && (ModFarm_Book_Data::virtual() || function_exists('modfarm_bms_get_series_publication'))) {
        $publication = modfarm_book_data('series_publication', $terms[0]->term_id ?? 0);
        if ($publication['status']) $output .= ' <span class="series-status">(' . esc_html($publication['status'] === 'complete' ? __('Completed', 'modfarm') : __('Ongoing', 'modfarm')) . ')</span>';
    }
    
    ?>
    <div class="book-series" style="text-align:<?php echo esc_attr($alignment); ?>; font-size:<?php echo esc_attr($font_size); ?>px; color:<?php echo $text_color; ?>;">
        <?php echo $output; ?>
    </div>
    <?php
    
    return ob_get_clean();
}

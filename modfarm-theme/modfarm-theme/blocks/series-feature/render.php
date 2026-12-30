<?php
/** Series Feature: presentation only. Public catalog, marketing and world projections remain canonical. */
defined('ABSPATH') || exit;
require_once dirname(__DIR__).'/series-explorer/render.php';

function modfarm_sf_contract() {
    static $contract;
    return $contract ??= json_decode(file_get_contents(__DIR__.'/contract.json'), true);
}
function modfarm_sf_string($value, $default = '') {
    return is_string($value) ? $value : $default;
}
function modfarm_sf_choice($value, $options, $default) {
    return in_array($value, $options, true) ? $value : $default;
}
function modfarm_sf_number($value, $min, $max, $default) {
    return is_numeric($value) ? max($min,min($max,(int)$value)) : $default;
}
function modfarm_sf_text($value) {
    return trim(wp_strip_all_tags(strip_shortcodes(modfarm_sf_string($value))));
}
function modfarm_sf_rich($value) {
    $value = modfarm_sf_string($value);
    return modfarm_sf_text($value) ? wp_kses_post(wpautop(strip_shortcodes($value))) : '';
}
function modfarm_sf_meta($term, $key) {
    return modfarm_sf_string(get_term_meta($term->term_id, '_modfarm_marketing_'.$key, true));
}
function modfarm_sf_records($a, $block) {
    $source = modfarm_sf_choice($a['source'] ?? 'auto', ['auto','selected','all'], 'auto');
    if ($source === 'auto') {
        $term = get_queried_object();
        if (!$term instanceof WP_Term || $term->taxonomy !== 'book-series') {
            $post_id = absint($block->context['postId'] ?? 0);
            if (!$post_id && is_singular('book')) $post_id = get_queried_object_id();
            if (!$post_id && defined('REST_REQUEST') && REST_REQUEST) $post_id = get_the_ID();
            if (!$post_id || get_post_type($post_id) !== 'book') return [];
            $terms = get_the_terms($post_id, 'book-series');
            $term = is_array($terms) && count($terms) === 1 ? reset($terms) : null;
        }
        if (!$term instanceof WP_Term || $term->taxonomy !== 'book-series') return [];
        $slugs = [$term->slug];
    } else {
        $slugs = array_values(array_unique(array_filter((array)($a['seriesSlugs'] ?? []), 'is_string')));
    }
    return modfarm_se_catalog(['source'=>$source === 'all' ? 'all' : 'selected', 'seriesSlugs'=>$slugs, 'sortBy'=>$source === 'all' ? 'name' : 'manual']);
}
function modfarm_sf_regions($a) {
    $contract = modfarm_sf_contract();
    $regions = isset($a['regions']) && is_array($a['regions']) ? $a['regions'] : $contract['presets']['series-intro']['regions'];
    $result = [];
    foreach ($contract['regions'] as $name=>$label) {
        $result[$name] = [];
        foreach (array_slice((array)($regions[$name] ?? []),0,16) as $element) {
            if (!is_array($element) || !isset($element['type']) || !is_string($element['type']) || !isset($contract['elements'][$element['type']])) continue;
            $result[$name][] = array_merge($contract['elements'][$element['type']]['defaults'], $element);
        }
    }
    return $result;
}
function modfarm_sf_art($record, $source) {
    $term = $record['term'];
    $first = modfarm_se_first_book($record['books'], current_time('Y-m-d'));
    $cover = $first ? modfarm_book_cover_url($first['id'], 'cover_ebook') : '';
    $hero = modfarm_se_image($term, ['archive_hero_image']);
    $series = modfarm_se_image($term, ['archive_default_image','modfarm_term_image']);
    return $source === 'cover' ? ($cover ?: $series ?: $hero) : ($source === 'series' ? ($series ?: $cover ?: $hero) : ($hero ?: $series ?: $cover));
}
function modfarm_sf_heading($e, $html) {
    $heading = modfarm_sf_text($e['heading'] ?? '');
    return $html && $heading ? '<h3 class="mfsf-element-heading">'.esc_html($heading).'</h3>'.$html : $html;
}
function modfarm_sf_coverage($term, $e) {
    if (!function_exists('modfarm_bms_get_public_series_coverage')) return '';
    $items = ''; $count = 0;
    foreach ((array)modfarm_bms_get_public_series_coverage((int)$term->term_id, ['featured'=>true]) as $entry) {
        $title = modfarm_sf_text($entry['title'] ?? ''); $quote = modfarm_sf_text($entry['quote'] ?? '');
        if (!$title && !$quote) continue;
        $credit = array_filter([modfarm_sf_text($entry['attribution'] ?? ''), modfarm_sf_text($entry['attribution_detail'] ?? '')]);
        $reviewed = absint($entry['reviewed_book_id'] ?? 0);
        if ($reviewed && get_post_status($reviewed) === 'publish' && !get_post_field('post_password',$reviewed)) $credit[] = sprintf(__('On %s','modfarm'),get_the_title($reviewed));
        $url = esc_url(modfarm_sf_string($entry['source_url'] ?? ''),['http','https']);
        $items .= '<li>'.($title ? '<strong>'.esc_html($title).'</strong>' : '').($quote ? '<blockquote>'.wpautop(esc_html($quote)).'</blockquote>' : '');
        if ($credit) $items .= '<small>'.esc_html(implode(' · ',$credit)).'</small>';
        if ($url) $items .= '<small><a href="'.$url.'">'.esc_html__('Original source','modfarm').'</a></small>';
        $items .= '</li>';
        if (++$count >= modfarm_sf_number($e['limit'],1,8,4)) break;
    }
    return $items ? '<ul class="mfsf-coverage" aria-label="'.esc_attr__('Praise and recognition','modfarm').'">'.$items.'</ul>' : '';
}
function modfarm_sf_comparables($term, $e) {
    if (!function_exists('modfarm_series_comparables_document') || !function_exists('modfarm_public_comparables')) return '';
    $items = '';
    $relationships = function_exists('modfarm_book_comparison_relationships') ? modfarm_book_comparison_relationships() : [];
    foreach (array_slice(modfarm_public_comparables(modfarm_series_comparables_document((int)$term->term_id)),0,modfarm_sf_number($e['limit'],1,8,3)) as $card) {
        $name = modfarm_sf_text($card['target_name'] ?? '');
        if (!$name) continue;
        $relationship = $relationships[$card['relationship'] ?? ''] ?? __('Related to','modfarm');
        $items .= '<li><strong>'.esc_html($relationship.' '.$name).'</strong>'.modfarm_sf_rich($card['why'] ?? '').modfarm_sf_rich($card['distinction'] ?? '').(!empty($card['disclosure'])?'<small>'.esc_html(modfarm_sf_text($card['disclosure'])).'</small>':'').'</li>';
    }
    return $items ? '<ul class="mfsf-comparables">'.$items.'</ul>' : '';
}
function modfarm_sf_world($term) {
    // Explicit zero: hide all spoiler-bound, draft, members-only and internal entries.
    return function_exists('modfarm_world_bible_public') ? modfarm_world_bible_public((int)$term->term_id, 0) : [];
}
function modfarm_sf_world_entries($public, $term, $e) {
    $entries = array_filter((array)($public['elements'] ?? []), static fn($item)=>is_array($item) && !empty($item['id']) && !empty($item['name']));
    $kind = modfarm_sf_choice($e['kind'],array_merge(array_keys(modfarm_sf_contract()['worldTypes']),['selected']),'all');
    if ($kind === 'selected') {
        // IDs only apply to the explicit owning Series; never reuse across a catalog.
        if ($e['series'] !== $term->slug || !is_array($e['ids'])) return '';
        $by_id = array_column($entries,null,'id'); $entries = [];
        foreach (array_unique(array_filter($e['ids'],'is_string')) as $id) if (isset($by_id[$id])) $entries[] = $by_id[$id];
    } elseif ($kind !== 'all') {
        $entries = array_filter($entries, static fn($item)=>($item['type'] ?? '') === $kind);
    }
    $html = '';
    foreach (array_slice($entries,0,modfarm_sf_number($e['limit'],1,8,3)) as $entry) {
        $image = !empty($e['images']) && !empty($entry['image_id']) ? wp_get_attachment_image(absint($entry['image_id']),'medium',false,['class'=>'mfsf-world-image','alt'=>'','loading'=>'lazy']) : '';
        $copy = '<h3>'.esc_html($entry['name']).'</h3>';
        if (!empty($entry['summary'])) $copy .= modfarm_sf_rich($entry['summary']);
        if ($e['detail'] === 'full') $copy .= modfarm_sf_rich($entry['description'] ?? '');
        $html .= '<article class="mfsf-world-entry">'.$image.'<div>'.$copy.'</div></article>';
    }
    return $html ? '<div class="mfsf-world-entries">'.$html.'</div>' : '';
}
function modfarm_sf_actions($record,$e) {
    $term = $record['term']; $html = '';
    $first = modfarm_se_first_book($record['books'],current_time('Y-m-d'));
    $link = get_term_link($term);
    $button = static function($url,$label,$primary,$context='') {
        $url = is_string($url) ? esc_url($url,['http','https']) : '';
        $label = modfarm_sf_text($label);
        return $url && $label ? '<a class="mfsf-action '.($primary?'wp-element-button':'mfsf-action-secondary').'" href="'.$url.'"'.($context?' aria-label="'.esc_attr($label.': '.$context).'"':'').'>'.esc_html($label).'</a>' : '';
    };
    if (!empty($e['start']) && $first) $html .= $button(get_permalink($first['id']),$e['startLabel'],true,$first['title']);
    $current = get_queried_object();
    if (!empty($e['series']) && !is_wp_error($link) && !($current instanceof WP_Term && $current->taxonomy === 'book-series' && $current->term_id === $term->term_id)) $html .= $button($link,$e['seriesLabel'],!$html,$term->name);
    $html .= $button($e['customUrl'],$e['customLabel'],!$html);
    return $html ? '<div class="mfsf-actions">'.$html.'</div>' : '';
}
function modfarm_sf_books($record,$e) {
    if (!function_exists('modfarm_render_archive_book_list_block')) require_once dirname(__DIR__).'/archive-book-list/render.php';
    $books = $record['books'];
    usort($books,'modfarm_se_book_order');
    $columns = modfarm_sf_number($e['columns'],2,8,6);
    $cover_only = ($e['display'] ?? '') !== 'cards';
    return modfarm_render_archive_book_list_block([
        'show-pagination'=>false, 'display-layout'=>'grid', 'image-type'=>'cover_ebook',
        'books-in-row'=>(100/$columns).'%', 'cardUseGlobal'=>!$cover_only,
        'cardShowTitle'=>!$cover_only, 'cardShowSeries'=>false, 'cardShowPrimaryButton'=>!$cover_only, 'cardShowSampleButton'=>!$cover_only,
    ],'',null,$record['term'],array_column($books,'id'));
}
function modfarm_sf_element($record,$e,&$state) {
    $term = $record['term']; $html = '';
    switch ($e['type']) {
        case 'artwork':
            $url = modfarm_sf_art($record,$e['source']);
            $ratio = modfarm_sf_choice($e['ratio'],['wide','cinema','portrait','square','natural'],'wide');
            $position = modfarm_sf_choice($e['position'],['top','center','bottom'],'center');
            if ($url) $html = '<div class="mfsf-art mfsf-ratio-'.$ratio.' mfsf-position-'.$position.'">'.modfarm_se_img($url,'mfsf-art-image').'</div>';
            break;
        case 'title':
            if ($state['title']) return '';
            $state['title'] = true;
            $level = modfarm_sf_choice(modfarm_sf_string($e['level'],'2'),['1','2','3','4'],'2');
            $html = '<h'.$level.' class="mfsf-title">'.esc_html($term->name).'</h'.$level.'>';
            break;
        case 'metadata':
            $classification = $e['classification']; $meta = [];
            $genres = implode(' · ',array_values($record['genre'] ?? []));
            $subgenres = implode(' · ',array_values($record['subgenre'] ?? []));
            if ($classification === 'discovery') $meta[] = modfarm_sf_text(modfarm_sf_meta($term,'discovery_label')) ?: ($record['primary'] ?: $genres);
            elseif ($classification === 'genre') $meta[] = $record['primary'] ?: $genres;
            elseif ($classification === 'subgenre') $meta[] = $subgenres ?: ($record['primary'] ?: $genres);
            if (!empty($e['count'])) $meta[] = sprintf(_n('%s book','%s books',count($record['books']),'modfarm'),number_format_i18n(count($record['books'])));
            if (!empty($e['status']) && function_exists('modfarm_bms_get_series_publication')) {
                $status = modfarm_bms_get_series_publication((int)$term->term_id)['status'] ?? '';
                if ($status === 'ongoing') $meta[] = __('Ongoing','modfarm');
                elseif ($status === 'complete') $meta[] = __('Complete','modfarm');
            }
            $meta = array_unique(array_filter($meta));
            if ($meta) $html = '<p class="mfsf-meta">'.esc_html(implode(' · ',$meta)).'</p>';
            break;
        case 'description':
            $source = modfarm_sf_choice($e['source'],['full','hook','pitch','about'],'full');
            if (isset($state['descriptions'][$source])) return '';
            $state['descriptions'][$source] = true;
            $raw = $source === 'full' ? $term->description : modfarm_sf_meta($term,$source === 'about' ? 'about_series' : $source);
            $html = modfarm_sf_rich($raw);
            break;
        case 'coverage': $html = modfarm_sf_coverage($term,$e); break;
        case 'comparables': $html = modfarm_sf_comparables($term,$e); break;
        case 'world-overview':
        case 'world-elements':
            if ($state['world'] === null) $state['world'] = modfarm_sf_world($term);
            $html = $e['type'] === 'world-overview' ? modfarm_sf_rich($state['world']['overview'] ?? '') : modfarm_sf_world_entries($state['world'],$term,$e);
            break;
        case 'actions': $html = modfarm_sf_actions($record,$e); break;
        case 'books':
            if ($state['books']) return '';
            $state['books'] = true;
            $html = modfarm_sf_books($record,$e); break;
        case 'text': $html = modfarm_sf_rich($e['html']); break;
    }
    return $html ? '<div class="mfsf-element mfsf-element-'.esc_attr($e['type']).($e['type']==='description'?' mfsf-description-'.esc_attr($source):'').'">'.modfarm_sf_heading($e,$html).'</div>' : '';
}
function modfarm_sf_region_color($value) {
    // Hex plus WordPress theme color tokens. Never permit arbitrary style strings.
    $value = modfarm_sf_string($value);
    return preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i',$value) || preg_match('/^var\(--(?:wp--preset--color--|mf-)[a-z0-9-]+(?:,\s*#(?:[0-9a-f]{3}|[0-9a-f]{6}))?\)$/i',$value) ? $value : '';
}
function modfarm_sf_region($name,$elements,$record,&$state,$styles) {
    $html = '';
    foreach ($elements as $element) $html .= modfarm_sf_element($record,$element,$state);
    if (!$html) return '';
    $style = is_array($styles[$name] ?? null) ? $styles[$name] : [];
    $bg = modfarm_sf_region_color($style['background'] ?? '');
    $text = modfarm_sf_region_color($style['text'] ?? '');
    $align = modfarm_sf_choice($style['align'] ?? '',['left','center','right'],'');
    $inline = ($bg?'background-color:'.$bg.';':'').($text?'color:'.$text.';':'').($align?'text-align:'.$align.';':'');
    return '<div class="mfsf-region mfsf-region-'.esc_attr($name).($bg?' mfsf-region-tinted':'').'"'.($inline?' style="'.esc_attr($inline).'"':'').'>'.$html.'</div>';
}
function modfarm_render_series_feature_block($attributes,$content='',$block=null) {
    $records = modfarm_sf_records($attributes,$block);
    if (!$records) return '';
    $layout = modfarm_sf_choice($attributes['layout'] ?? '',array_keys(modfarm_sf_contract()['layouts']),'hero');
    $regions = modfarm_sf_regions($attributes);
    $styles = is_array($attributes['regionStyles'] ?? null) ? $attributes['regionStyles'] : [];
    $width = modfarm_sf_number($attributes['columnWidth'] ?? null,25,75,50);
    $gap = modfarm_sf_number($attributes['regionGap'] ?? null,0,64,20);
    $dim = modfarm_sf_number($attributes['overlayDim'] ?? null,40,90,68)/100;
    $output = '';
    foreach ($records as $record) {
        $term = $record['term']; $local = $regions; $art = ''; $art_position = 'center';
        if ($layout === 'overlay') {
            // First Top artwork becomes the backdrop rather than being printed twice.
            foreach ($local['top'] as $i=>$element) if ($element['type'] === 'artwork') {
                $art = modfarm_sf_art($record,$element['source']);
                $art_position = modfarm_sf_choice($element['position'],['top','center','bottom'],'center');
                unset($local['top'][$i]); break;
            }
            if (!$art) $art = modfarm_sf_art($record,'hero');
        }
        $state = ['title'=>false,'descriptions'=>[],'world'=>null,'books'=>false];
        $top = modfarm_sf_region('top',$local['top'],$record,$state,$styles);
        $left = modfarm_sf_region('left',$local['left'],$record,$state,$styles);
        $right = modfarm_sf_region('right',$local['right'],$record,$state,$styles);
        $bottom = modfarm_sf_region('bottom',$local['bottom'],$record,$state,$styles);
        $main = $top.(($left||$right)?'<div class="mfsf-columns'.(!$left||!$right?' mfsf-single-column':'').'">'.$left.$right.'</div>':'');
        if (!$main && !$bottom) continue;
        $output .= '<article class="mfsf-feature" data-series="'.esc_attr($term->slug).'">';
        if ($main) {
            $output .= '<div class="mfsf-main'.($art?' mfsf-has-backdrop mfsf-position-'.$art_position:'').'">';
            if ($art) $output .= modfarm_se_img($art,'mfsf-backdrop').'<div class="mfsf-shade" aria-hidden="true"></div>';
            $output .= '<div class="mfsf-main-content">'.$main.'</div></div>';
        }
        $output .= $bottom.'</article>';
    }
    if (!$output) return '';
    return '<section '.get_block_wrapper_attributes([
        'class'=>'mfsf mfsf-layout-'.$layout.(!empty($attributes['reverseMobile'])?' mfsf-reverse-mobile':''),
        'style'=>'--mfsf-left:'.$width.'%;--mfsf-dim:'.$dim.';--mfsf-gap:'.$gap.'px;',
    ]).'>'.$output.'</section>';
}
add_action('rest_api_init',static function() {
    register_rest_route('modfarm/v1','/series-feature-world',[
        'methods'=>'GET','permission_callback'=>static fn()=>current_user_can('edit_posts'),
        'args'=>['series'=>['type'=>'string','required'=>true]],
        'callback'=>static function($request) {
            $term = get_term_by('slug',sanitize_title($request->get_param('series')),'book-series');
            if (!$term instanceof WP_Term) return rest_ensure_response([]);
            $items = [];
            foreach ((array)(modfarm_sf_world($term)['elements'] ?? []) as $entry) if (!empty($entry['id']) && !empty($entry['name'])) $items[] = ['value'=>(string)$entry['id'],'label'=>$entry['name'],'type'=>$entry['type']];
            return rest_ensure_response($items);
        },
    ]);
});

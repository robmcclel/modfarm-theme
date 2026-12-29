<?php
/** Dynamic, progressively enhanced Series Explorer. */
defined('ABSPATH') || exit;
require_once __DIR__ . '/data.php';
require_once dirname(__DIR__) . '/shared/book-options.php';

function modfarm_se_choice($value, $allowed, $default) {
    return in_array($value, $allowed, true) ? $value : $default;
}
function modfarm_se_range($value, $min, $max) { return max($min, min($max, (int)$value)); }

function modfarm_se_image($term, $keys) {
    if (function_exists('modfarm_data_layer_get_term_image')) return modfarm_data_layer_get_term_image($term, $keys);
    foreach ($keys as $key) {
        $url = modfarm_book_option_value_to_url(get_term_meta($term->term_id, $key, true));
        if ($url) return $url;
    }
    return '';
}

function modfarm_se_img($url, $class) {
    return $url ? '<img class="'.esc_attr($class).'" src="'.esc_url($url).'" alt="" decoding="async" loading="lazy">' : '';
}

function modfarm_se_card($record, $a, $layout) {
    $term = $record['term']; $title = $term->name;
    $link = get_term_link($term); if (is_wp_error($link)) $link = '';
    $first = modfarm_se_first_book($record['books'], current_time('Y-m-d'));
    $cover = $first ? modfarm_book_cover_url($first['id'], 'cover_ebook') : '';
    $series = modfarm_se_image($term, ['archive_default_image','modfarm_term_image']);
    $hero = modfarm_se_image($term, ['archive_hero_image']);
    $source = $a['imageSource'] ?? 'series';
    $image = $source === 'cover' ? ($cover ?: $series ?: $hero) : ($source === 'hero' ? ($hero ?: $series ?: $cover) : ($series ?: $cover ?: $hero));
    $showcase = in_array($layout, ['showcase', 'carousel'], true);
    $mode = modfarm_se_choice($a['descriptionMode'] ?? 'full', ['full','hook','pitch','none'], 'full');
    // Legacy short/long selections resolve to the untruncated canonical description.
    $hook_value = trim(wp_strip_all_tags((string)get_term_meta($term->term_id, '_modfarm_marketing_hook', true)));
    $pitch = trim(wp_strip_all_tags((string)get_term_meta($term->term_id, '_modfarm_marketing_pitch', true)));
    $description = $mode === 'full' ? wp_kses_post(wpautop(strip_shortcodes($term->description))) : '';
    if ($mode === 'hook') $description = $hook_value ? wpautop(esc_html($hook_value)) : '';
    if ($mode === 'pitch') $description = $pitch ? wpautop(esc_html($pitch)) : '';
    $hook = ($a['showHook'] ?? true) && $mode !== 'hook' ? $hook_value : '';
    $about = !empty($a['showAbout']) ? trim(wp_strip_all_tags((string)get_term_meta($term->term_id, '_modfarm_marketing_about_series', true))) : '';
    $world = '';
    if (!empty($a['showWorld']) && function_exists('modfarm_world_bible_public')) {
        $public = modfarm_world_bible_public((int)$term->term_id);
        $world = wp_trim_words(wp_strip_all_tags(strip_shortcodes($public['overview'] ?? ''), true), 36);
    }
    $html = '<article class="mfse-card" data-series="'.esc_attr($term->slug).'">';
    if ($showcase && ($a['showHero'] ?? true) && $hero) $html .= '<div class="mfse-hero">'.modfarm_se_img($hero, 'mfse-hero-img').'</div>';
    $html .= '<div class="mfse-card-body">';
    if (($a['showImage'] ?? true) && $image) $html .= '<div class="mfse-image">'.($link ? '<a href="'.esc_url($link).'" tabindex="-1" aria-hidden="true">' : '').modfarm_se_img($image, 'mfse-image-img').($link ? '</a>' : '').'</div>';
    $html .= '<div class="mfse-copy"><h3 class="mfse-title">'.($link ? '<a href="'.esc_url($link).'">'.esc_html($title).'</a>' : esc_html($title)).'</h3>';
    $meta = [];
    if (($a['showGenre'] ?? true) && $record['primary']) $meta[] = $record['primary'];
    if ($a['showCount'] ?? true) $meta[] = sprintf(_n('%s book','%s books',count($record['books']),'modfarm'),number_format_i18n(count($record['books'])));
    if ($meta) $html .= '<p class="mfse-meta">'.esc_html(implode(' · ', $meta)).'</p>';
    if ($hook) $html .= '<p class="mfse-hook">'.esc_html($hook).'</p>';
    if (!empty($a['showPraise']) && function_exists('modfarm_bms_get_public_series_coverage')) {
        $praise = modfarm_bms_get_public_series_coverage((int)$term->term_id, ['featured'=>true]);
        $rows = ''; $count = 0;
        foreach ($praise as $entry) {
            $title_text = trim((string)($entry['title'] ?? ''));
            $quote = trim((string)($entry['quote'] ?? ''));
            if (!$title_text && !$quote) continue;
            $rows .= '<li>';
            if ($title_text) $rows .= '<strong>'.esc_html($title_text).'</strong>';
            if ($quote) $rows .= '<div>'.wpautop(esc_html($quote)).'</div>';
            $credit = array_filter([$entry['attribution'] ?? '',$entry['attribution_detail'] ?? '']);
            if (!empty($entry['reviewed_book_id'])) $credit[] = sprintf(__('On %s','modfarm'),get_the_title((int)$entry['reviewed_book_id']));
            if ($credit) $rows .= '<small>'.esc_html(implode(' · ',$credit)).'</small>';
            $url = esc_url($entry['source_url'] ?? '', ['http','https']);
            if ($url) $rows .= '<small><a href="'.$url.'">'.esc_html__('Original source','modfarm').'</a></small>';
            $rows .= '</li>';
            if (++$count >= modfarm_se_range($a['praiseLimit'] ?? 4,1,8)) break;
        }
        if ($rows) $html .= '<ul class="mfse-praise" aria-label="'.esc_attr__('Praise and recognition','modfarm').'">'.$rows.'</ul>';
    }
    if ($description) $html .= '<div class="mfse-description">'.$description.'</div>';
    if ($about) $html .= '<div class="mfse-about"><strong>'.esc_html__('About the Series','modfarm').'</strong>'.wpautop(esc_html($about)).'</div>';
    if ($world) $html .= '<div class="mfse-world"><strong>'.esc_html__('Explore the world','modfarm').'</strong><p>'.esc_html($world).'</p></div>';
    $html .= '<div class="mfse-actions">';
    if (($a['showStart'] ?? true) && $first) {
        $url = get_permalink($first['id']);
        if ($url) $html .= '<a class="wp-element-button mfse-action mfse-start" href="'.esc_url($url).'" aria-label="'.esc_attr(sprintf(__('Start reading: %s','modfarm'),$first['title'])).'">'.esc_html($a['startLabel'] ?? __('Start reading','modfarm')).'</a>';
    }
    if ($link) $html .= '<a class="mfse-action mfse-explore" href="'.esc_url($link).'" aria-label="'.esc_attr(sprintf(__('Explore series: %s','modfarm'),$title)).'">'.esc_html($a['seriesLabel'] ?? __('Explore series','modfarm')).'</a>';
    return $html.'</div></div></div></article>';
}


/** The same two label lines are used by desktop tabs and mobile accordions. */
function modfarm_se_nav_label_html($labels, $group, $a) {
    $html = '<span class="mfse-nav-primary">'.esc_html($labels['primary']).'</span>';
    if ($labels['secondary'] !== '') $html .= '<small class="mfse-nav-secondary">'.esc_html($labels['secondary']).'</small>';
    if ($a['showGroupCount'] ?? true) $html .= '<small class="mfse-nav-count">'.esc_html(sprintf(_n('%s series','%s series',count($group['items']),'modfarm'),number_format_i18n(count($group['items'])))).'</small>';
    return $html;
}

function modfarm_render_series_explorer_block($attributes, $content = '', $block = null) {
    $a = $attributes;
    $groups = modfarm_se_groups(modfarm_se_catalog($a),$a);
    if (!$groups) return '';
    foreach ($groups as &$group) $group['labels'] = modfarm_se_nav_labels($group,$a);
    unset($group);
    $layout = modfarm_se_choice($a['layout'] ?? '', ['carousel','directory','gallery','showcase'],'showcase');
    $orientation = modfarm_se_choice($a['orientation'] ?? '', ['horizontal','vertical'],'vertical');
    $height = modfarm_se_choice($a['heightMode'] ?? '', ['auto','minimum','equal'],'equal');
    $mobile = modfarm_se_choice($a['mobileNav'] ?? '', ['tabs','select','accordion'],'select');
    $tab = modfarm_se_choice($a['tabStyle'] ?? '', ['filled','outline','underline'],'filled');
    $ratio = modfarm_se_choice($a['imageRatio'] ?? '', ['2/3','1/1','4/3','16/9'],'2/3');
    $id = wp_unique_id('mfse-');
    $grouped = ($a['groupBy'] ?? 'genre') !== 'none' && count($groups) > 1;
    $per_view = in_array($layout,['carousel','showcase'],true) ? 1 : modfarm_se_range($a['perView'] ?? 6,1,24);
    $style = '--mfse-nav-width:'.modfarm_se_range($a['navWidth'] ?? 32,20,50).'%;--mfse-columns:'.modfarm_se_range($a['columns'] ?? 3,1,5).';--mfse-ratio:'.$ratio.';--mfse-min-height:'.modfarm_se_range($a['minHeight'] ?? 380,0,900).'px;';

    // Font roles use the existing ModFarm global typography; sizes are relative to the inherited block size.
    foreach (['primary'=>'Primary','secondary'=>'Secondary'] as $part=>$suffix) {
        $role = modfarm_se_choice($a['nav'.$suffix.'Font'] ?? '', ['inherit','heading','body'], 'inherit');
        if ($role !== 'inherit') $style .= '--mfse-nav-'.$part.'-font:var(--mf-'.$role.'-font,inherit);';
        $weight = modfarm_se_choice($a['nav'.$suffix.'Weight'] ?? '', ['default','400','500','600','700'], 'default');
        if ($weight !== 'default') $style .= '--mfse-nav-'.$part.'-weight:'.$weight.';';
        $style .= '--mfse-nav-'.$part.'-size:'.modfarm_se_range($a['nav'.$suffix.'Scale'] ?? ($part === 'primary' ? 100 : 76),50,180).'%;';
    }
    foreach (['navBackground'=>'nav-bg','navText'=>'nav-text','activeBackground'=>'active-bg','activeText'=>'active-text','panelBackground'=>'panel-bg'] as $key=>$var) {
        $color = sanitize_hex_color($a[$key] ?? '');
        if ($color) $style .= '--mfse-'.$var.':'.$color.';';
    }
    $classes = 'mfse mfse--'.$layout.' mfse--'.$orientation.' mfse--'.$tab.($grouped ? ' mfse--grouped' : '');
    $wrapper = get_block_wrapper_attributes(['class'=>$classes,'style'=>$style]);
    $html = '<div '.$wrapper.' data-series-explorer data-height="'.esc_attr($height).'" data-mobile="'.esc_attr($mobile).'"><div class="mfse-layout">';
    if ($grouped) {
        $html .= '<div class="mfse-nav" data-mfse-nav role="tablist" aria-label="'.esc_attr__('Series groups','modfarm').'" aria-orientation="'.esc_attr($orientation).'" hidden>';
        $i = 0;
        foreach ($groups as $group) {
            $html .= '<button type="button" role="tab" id="'.esc_attr($id.'-tab-'.$i).'" aria-controls="'.esc_attr($id.'-group-'.$i).'" aria-selected="'.($i===0?'true':'false').'" tabindex="'.($i===0?'0':'-1').'" data-mfse-tab="'.$i.'">'.modfarm_se_nav_label_html($group['labels'],$group,$a);
            $html .= '</button>'; $i++;
        }
        $html .= '</div><label class="mfse-mobile" hidden><select data-mfse-group-select aria-label="'.esc_attr__('Browse series by group','modfarm').'">';
        $i = 0;
        foreach ($groups as $group) {
            $labels = $group['labels'];
            // A native select cannot render styled lines. Keep both labels as one readable option.
            $label = implode(' — ', array_filter([$labels['primary'],$labels['secondary']], static fn($value)=>$value !== ''));
            $html .= '<option value="'.($i++).'">'.esc_html($label).'</option>';
        }
        $html .= '</select></label>';
    }
    $html .= '<div class="mfse-panels">';
    $i = 0;
    foreach ($groups as $group) {
        $pages = array_chunk($group['items'],$per_view);
        if ($grouped && $mobile === 'accordion') {
            $html .= '<h2 class="mfse-accordion-heading" hidden><button type="button" id="'.esc_attr($id.'-accordion-'.$i).'" aria-expanded="false" aria-controls="'.esc_attr($id.'-group-'.$i).'" data-mfse-accordion="'.$i.'"><span class="mfse-accordion-copy">'.modfarm_se_nav_label_html($group['labels'],$group,$a);
            $html .= '</span><span class="mfse-accordion-chevron" aria-hidden="true"></span></button></h2>';
        }
        $html .= '<section class="mfse-panel" id="'.esc_attr($id.'-group-'.$i).'" data-mfse-panel="'.$i.'"'.($grouped?' role="tabpanel" aria-labelledby="'.esc_attr($id.'-tab-'.$i).'"':'').'>';
        $html .= '<div class="mfse-pages">';
        foreach ($pages as $page_index=>$items) {
            $html .= '<div class="mfse-page" data-mfse-page="'.$page_index.'">';
            foreach ($items as $record) $html .= modfarm_se_card($record,$a,$layout);
            $html .= '</div>';
        }
        $html .= '</div>';
        if (count($pages)>1) {
            $html .= '<div class="mfse-controls" data-mfse-controls hidden>';
            if ($layout === 'showcase') {
                $html .= '<div class="mfse-series-choices" role="group" aria-label="'.esc_attr__('Choose a series','modfarm').'">';
                foreach ($group['items'] as $p=>$record) $html .= '<button type="button" data-mfse-choice="'.$p.'" aria-pressed="'.($p===0?'true':'false').'">'.esc_html($record['term']->name).'</button>';
                $html .= '</div>';
            } else {
                $html .= '<button type="button" data-mfse-prev aria-label="'.esc_attr__('Previous series page','modfarm').'">'.esc_html__('Previous','modfarm').'</button><span data-mfse-status aria-live="polite"></span><button type="button" data-mfse-next aria-label="'.esc_attr__('Next series page','modfarm').'">'.esc_html__('Next','modfarm').'</button>';
            }
            $html .= '</div>';
        }
        $html .= '</section>'; $i++;
    }
    return $html.'</div></div></div>';
}

/** Editor-only term choices, including private world taxonomy labels, no private Bible data. */
add_action('rest_api_init', static function() {
    register_rest_route('modfarm/v1','/series-explorer-options',[
        'methods'=>'GET',
        'permission_callback'=>static fn()=>current_user_can('edit_posts'),
        'callback'=>static function() {
            $result = [];
            foreach (['series'=>'book-series','genre'=>'book-genre','author'=>'book-author','tag'=>'book-tags','language'=>'book-language','world'=>'mf-fiction-world'] as $key=>$tax) {
                $result[$key] = [];
                if (!taxonomy_exists($tax)) continue;
                $terms = get_terms(['taxonomy'=>$tax,'hide_empty'=>false,'orderby'=>'name']);
                if (!is_array($terms)) continue;
                foreach ($terms as $term) {
                    $label = $term->name;
                    if ($key === 'genre' && $term->parent) {
                        $parents = [];
                        foreach (array_reverse(get_ancestors($term->term_id,$tax,'taxonomy')) as $parent_id) {
                            $parent = get_term($parent_id,$tax);
                            if ($parent instanceof WP_Term) $parents[] = $parent->name;
                        }
                        $label = implode(' › ', array_merge($parents,[$label]));
                    }
                    $result[$key][] = ['label'=>$label,'value'=>$term->slug];
                }
            }
            return rest_ensure_response($result);
        }
    ]);
});


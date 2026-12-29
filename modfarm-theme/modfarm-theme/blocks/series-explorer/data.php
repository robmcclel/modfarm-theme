<?php
/** Lightweight public presentation projection. Catalog data stays in BMS/Core. */
defined('ABSPATH') || exit;

function modfarm_se_terms($post_id, $taxonomy) {
    if (!taxonomy_exists($taxonomy)) return [];
    $terms = get_the_terms($post_id, $taxonomy);
    return is_array($terms) ? array_values(array_filter($terms, static fn($term) => $term instanceof WP_Term)) : [];
}

function modfarm_se_term_map($terms) {
    $result = [];
    foreach ($terms as $term) if ($term instanceof WP_Term) $result[$term->slug] = $term->name;
    return $result;
}

function modfarm_se_genres($series, $book_genres, $level, $scope) {
    $profile = function_exists('modfarm_get_series_genre_profile') ? modfarm_get_series_genre_profile((int)$series->term_id) : [];
    // Never override Core's explicit classification, even when it is empty.
    $accepted = [];
    foreach ($profile['accepted_genres'] ?? [] as $item) {
        $term = get_term_by('slug', $item['slug'] ?? '', 'book-genre');
        if ($term instanceof WP_Term) $accepted[$term->slug] = $term;
    }
    if (!array_key_exists('accepted_genres', $profile)) {
        // Older Core: use available primary profile, otherwise published-book assignments.
        $primary = get_term_by('slug', $profile['primary_genre_slug'] ?? '', 'book-genre');
        $accepted = $primary instanceof WP_Term ? [$primary->slug => $primary] : $book_genres;
    }
    foreach ($accepted as $term) {
        foreach (get_ancestors($term->term_id, 'book-genre', 'taxonomy') as $id) {
            $parent = get_term($id, 'book-genre');
            if ($parent instanceof WP_Term) $accepted[$parent->slug] = $parent;
        }
    }
    $roots = []; $leaves = []; $branches = []; $parents = [];
    $scope_term = $scope ? get_term_by('slug', $scope, 'book-genre') : null;
    foreach ($accepted as $term) {
        $ancestors = get_ancestors($term->term_id, 'book-genre', 'taxonomy');
        foreach ($ancestors as $id) $parents[(int)$id] = true;
        if (!$ancestors) $roots[$term->slug] = $term->name;
        $path = array_merge(array_reverse($ancestors), [$term->term_id]);
        $at = $scope_term instanceof WP_Term ? array_search($scope_term->term_id, $path, false) : 0;
        if ($at !== false && isset($path[$at + 1])) {
            $branch = get_term($path[$at + 1], 'book-genre');
            if ($branch instanceof WP_Term) $branches[$branch->slug] = $branch->name;
        }
    }
    foreach ($accepted as $term) {
        if (!$term->parent || isset($parents[(int)$term->term_id])) continue;
        if ($scope_term instanceof WP_Term && $term->term_id !== $scope_term->term_id && !in_array((int)$scope_term->term_id, array_map('intval', get_ancestors($term->term_id, 'book-genre', 'taxonomy')), true)) continue;
        $leaves[$term->slug] = $term->name;
    }
    $primary = isset($accepted[$profile['primary_genre_slug'] ?? '']) ? [$profile['primary_genre_slug'] => $accepted[$profile['primary_genre_slug']]->name] : [];
    return ['accepted' => modfarm_se_term_map($accepted), 'genre' => $level === 'primary' ? ($primary ?: $roots) : ($level === 'branch' ? $branches : $roots), 'subgenre' => $leaves, 'primary' => $profile['primary_genre'] ?? ''];
}

function modfarm_se_book_order($left, $right) {
    $position = static function($book) { return is_numeric($book['position']) && (float)$book['position'] > 0 ? (float)$book['position'] : PHP_FLOAT_MAX; };
    return ($position($left) <=> $position($right)) ?: strcmp($left['date'] ?: '9999', $right['date'] ?: '9999') ?: strnatcasecmp($left['title'], $right['title']) ?: ($left['id'] <=> $right['id']);
}

function modfarm_se_first_book($books, $today) {
    $available = array_values(array_filter($books, static fn($book) => !$book['date'] || $book['date'] <= $today));
    usort($available, 'modfarm_se_book_order');
    return $available[0] ?? null;
}

function modfarm_se_catalog($a) {
    if (!taxonomy_exists('book-series') || !post_type_exists('book')) return [];
    $selected = array_values(array_unique(array_filter(array_map('sanitize_title', (array)($a['seriesSlugs'] ?? [])))));
    $manual = ($a['source'] ?? 'all') === 'selected';
    if ($manual && !$selected) return [];
    $args = ['taxonomy'=>'book-series','hide_empty'=>true,'orderby'=>'name','order'=>'ASC'];
    if ($manual) $args['slug'] = $selected;
    $terms = get_terms($args);
    if (!is_array($terms) || !$terms) return [];
    $records = [];
    foreach ($terms as $term) {
        if (!$term instanceof WP_Term) continue;
        $world_id = function_exists('modfarm_bms_world_id') ? modfarm_bms_world_id((int)$term->term_id) : 0;
        $world = $world_id ? get_term($world_id, 'mf-fiction-world') : null;
        $worlds = $world instanceof WP_Term ? [$world->slug => $world->name] : [];
        if (!empty($a['worldScope']) && !isset($worlds[$a['worldScope']])) continue;
        $records[$term->term_id] = ['term'=>$term, 'world'=>$worlds, 'books'=>[], 'book_genres'=>[]];
    }
    if (!$records) return [];
    // One public book query for the selected catalog. Direct membership prevents
    // a parent Series from accidentally absorbing its child Series' books.
    $books = get_posts(['post_type'=>'book','post_status'=>'publish','has_password'=>false,'numberposts'=>-1,
        'no_found_rows'=>true,'update_post_meta_cache'=>true,'update_post_term_cache'=>true,
        'tax_query'=>[['taxonomy'=>'book-series','field'=>'term_id','terms'=>array_keys($records),'include_children'=>false]]]);
    foreach ($books as $post) {
        if (!$post instanceof WP_Post || $post->post_status !== 'publish' || $post->post_password !== '') continue;
        $members = modfarm_se_terms($post->ID, 'book-series');
        $genres = modfarm_se_terms($post->ID, 'book-genre');
        $author = modfarm_se_term_map(array_merge(modfarm_se_terms($post->ID, 'book-author'), modfarm_se_terms($post->ID, 'book-authors')));
        $facets = ['author'=>$author,'tag'=>modfarm_se_term_map(modfarm_se_terms($post->ID, 'book-tags')),'language'=>modfarm_se_term_map(modfarm_se_terms($post->ID, 'book-language'))];
        $matches = true;
        foreach (['author','tag','language'] as $facet) if (!empty($a[$facet.'Scope']) && !isset($facets[$facet][$a[$facet.'Scope']])) $matches = false;
        $date = (string)get_post_meta($post->ID, 'publication_date', true);
        $date = preg_match('/^\d{4}-\d{2}-\d{2}/', $date) ? substr($date, 0, 10) : '';
        $book = array_merge($facets, ['id'=>(int)$post->ID, 'title'=>get_the_title($post), 'date'=>$date, 'position'=>(string)get_post_meta($post->ID,'series_position',true)]);
        foreach ($members as $member) {
            if (!isset($records[$member->term_id])) continue;
            foreach ($genres as $genre) $records[$member->term_id]['book_genres'][$genre->slug] = $genre;
            if ($matches) $records[$member->term_id]['books'][] = $book;
        }
    }
    $result = [];
    foreach ($records as $record) {
        if (!$record['books']) continue;
        $term = $record['term'];
        $profile = modfarm_se_genres($term, $record['book_genres'], $a['genreLevel'] ?? 'root', $a['genreScope'] ?? '');
        if (!empty($a['genreScope']) && !isset($profile['accepted'][$a['genreScope']])) continue;
        $record = array_merge($record, $profile);
        foreach (['author','tag','language'] as $facet) {
            $record[$facet] = [];
            foreach ($record['books'] as $book) $record[$facet] += $book[$facet];
        }
        $record['series'] = [$term->slug=>$term->name];
        $result[$term->slug] = $record;
    }
    $sort = $a['sortBy'] ?? 'name';
    uasort($result, static function($left,$right) use ($sort,$selected) {
        $by_name = strnatcasecmp($left['term']->name, $right['term']->name);
        if ($sort === 'manual') {
            $l = array_search($left['term']->slug,$selected,true); $r = array_search($right['term']->slug,$selected,true);
            return (($l === false ? PHP_INT_MAX : $l) <=> ($r === false ? PHP_INT_MAX : $r)) ?: $by_name;
        }
        if ($sort === 'count') return (count($right['books']) <=> count($left['books'])) ?: $by_name;
        if ($sort === 'latest') return strcmp(max(array_column($right['books'],'date')), max(array_column($left['books'],'date'))) ?: $by_name;
        return $by_name;
    });
    return $result;
}

function modfarm_se_groups($catalog, $a) {
    $mode = $a['groupBy'] ?? 'genre';
    if ($mode === 'none') return $catalog ? ['all'=>['name'=>__('All series','modfarm'),'kind'=>'all','items'=>array_values($catalog)]] : [];
    $groups = []; $remaining = $catalog;
    if ($mode === 'custom') {
        foreach ((array)($a['customGroups'] ?? []) as $group) {
            if (!is_array($group)) continue;
            $name = sanitize_text_field($group['name'] ?? '');
            if (!$name) continue;
            $items = [];
            foreach ((array)($group['series'] ?? []) as $slug) {
                if (!is_string($slug) || !isset($catalog[$slug])) continue;
                $items[$slug] = $catalog[$slug]; unset($remaining[$slug]);
            }
            if ($items) $groups['custom-'.count($groups)] = ['name'=>$name, 'kind'=>'custom', 'items'=>array_values($items), 'subtitle'=>sanitize_text_field($group['subtitle'] ?? '')];
        }
    } else {
        if (!in_array($mode,['genre','subgenre','world','author','tag','language','series'],true)) $mode='genre';
        foreach ($catalog as $slug=>$record) {
            foreach ($record[$mode] ?? [] as $key=>$name) {
                if ($mode === 'language') {
                    $item = $record;
                    $item['books'] = array_values(array_filter($record['books'], static fn($book)=>isset($book['language'][$key])));
                } else $item = $record;
                if (!$item['books']) continue;
                $id = $mode.'-'.$key;
                if (!isset($groups[$id])) $groups[$id] = ['name'=>$name, 'kind'=>$mode, 'items'=>[]];
                $groups[$id]['items'][] = $item; unset($remaining[$slug]);
            }
        }
        if ($mode !== 'series') uasort($groups, static fn($l,$r)=>strnatcasecmp($l['name'],$r['name']));
    }
    if (($a['includeOther'] ?? true) && $remaining) $groups['other'] = ['name'=>__('Other series','modfarm'),'kind'=>'other','items'=>array_values($remaining)];
    return $groups;
}

/** Reader-facing label content is separate from the group's catalog identity. */
function modfarm_se_nav_text($value) {
    return is_string($value) ? trim(sanitize_text_field(strip_shortcodes($value))) : '';
}

function modfarm_se_nav_label_value($source, $group, $record) {
    if ($source === 'group') return modfarm_se_nav_text($group['name']);
    if ($source === 'group-subtitle') return modfarm_se_nav_text($group['subtitle'] ?? '');
    if ($source === 'none') return '';
    // Use the actual taxonomy name when the tab is a genre/subgenre group.
    if (!$record) {
        if ($source === 'genre' && in_array($group['kind'] ?? '', ['genre','subgenre'], true)) return modfarm_se_nav_text($group['name']);
        if ($source === 'subgenre' && ($group['kind'] ?? '') === 'subgenre') return modfarm_se_nav_text($group['name']);
        return '';
    }
    if ($source === 'series') return modfarm_se_nav_text($record['term']->name);
    if ($source === 'genre') return modfarm_se_nav_text($record['primary'] ?: implode(' · ', array_unique($record['genre'] ?? [])));
    if ($source === 'subgenre') return modfarm_se_nav_text(implode(' · ', array_unique($record['subgenre'] ?? [])));
    $keys = ['discovery'=>'_modfarm_marketing_discovery_label','hook'=>'_modfarm_marketing_hook','pitch'=>'_modfarm_marketing_pitch'];
    return isset($keys[$source]) ? modfarm_se_nav_text(get_term_meta((int)$record['term']->term_id, $keys[$source], true)) : '';
}

/** Group labels never borrow marketing copy from a member of a multi-series group. */
function modfarm_se_nav_labels($group, $a) {
    $primary_sources = ['group','group-subtitle','series','genre','subgenre','discovery','hook','pitch'];
    $primary_source = in_array($a['navPrimaryLabel'] ?? '', $primary_sources, true) ? $a['navPrimaryLabel'] : 'group';
    $secondary_sources = array_merge(['none'], $primary_sources);
    $secondary_source = in_array($a['navSecondaryLabel'] ?? '', $secondary_sources, true) ? $a['navSecondaryLabel'] : 'group-subtitle';
    // "Other series" remains a group label even when just one unclassified series remains.
    $record = count($group['items']) === 1 && !in_array($group['kind'] ?? '', ['other','all'],true) ? $group['items'][0] : null;
    $primary = modfarm_se_nav_label_value($primary_source, $group, $record);
    $secondary = modfarm_se_nav_label_value($secondary_source, $group, $record);
    // Discovery positioning is optional; a classified genre is useful when it is absent.
    if (!$primary && $record && $primary_source === 'discovery') $primary = modfarm_se_nav_label_value('genre', $group, $record);
    if (!$primary) $primary = modfarm_se_nav_text($group['name']);
    // A group may have curated descriptive copy even though a series field is inapplicable.
    if (!$secondary && !$record && !in_array($secondary_source, ['none','group','group-subtitle'],true)) $secondary = modfarm_se_nav_text($group['subtitle'] ?? '');
    if ($secondary !== '' && strcasecmp($primary, $secondary) === 0) $secondary = '';
    return ['primary'=>$primary, 'secondary'=>$secondary];
}

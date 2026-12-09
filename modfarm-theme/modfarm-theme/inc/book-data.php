<?php
/** Scoped content reads shared by live Book blocks and virtual projections. */
defined('ABSPATH') || exit;
final class ModFarm_Book_Data {
    private static $provider = null;

    /** Never installs global metadata filters or creates fake WordPress records. */
    public static function with_provider(callable $provider, callable $render) {
        $previous = self::$provider;
        self::$provider = $provider;
        try { return $render(); }
        finally { self::$provider = $previous; }
    }
    public static function virtual(): bool { return self::$provider !== null; }
    public static function read(string $operation, ...$args) {
        // An empty virtual value is authoritative; never fall through to host data.
        if (self::$provider !== null) return (self::$provider)($operation, ...$args);
        switch ($operation) {
            case 'has_context': return !empty($args[0]);
            case 'meta': return get_post_meta(...$args);
            case 'terms': return get_the_terms(...$args);
            case 'post_terms': return wp_get_post_terms(...$args);
            case 'term_url': return get_term_link(...$args);
            case 'post_type': return get_post_type(...$args);
            case 'title': return get_the_title(...$args);
            case 'cover': return modfarm_book_cover_url(...$args);
            case 'language': return function_exists('modfarm_language_context') ? modfarm_language_context(...$args) : 0;
            case 'avatar':
                $id = absint(get_term_meta($args[0]->term_id, 'archive_default_image', true));
                return $id ? wp_get_attachment_image_url($id, 'thumbnail') : '';
            case 'series_url': return modfarm_book_series_permalink(...$args);
            case 'series_label': return modfarm_bms_series_position_label(...$args);
            case 'series_publication': return modfarm_bms_get_series_publication(...$args);
        }
        throw new InvalidArgumentException('Unknown Book data operation: ' . $operation);
    }
}
function modfarm_book_data(string $operation, ...$args) { return ModFarm_Book_Data::read($operation, ...$args); }

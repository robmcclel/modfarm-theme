# Site verification

ModFarm Settings → Integrations → Site Verification stores site ownership tokens independently of the Google Tag and Facebook Pixel tracking controls.

Google, Meta, Bing, and Pinterest accept a token or a complete matching meta tag. Custom entries accept one meta tag with only `name` and `content` attributes; the name must contain `verif` or `validate`. Each custom entry has a label, enable toggle, and remove action. Invalid tags are omitted with a settings error. Duplicate enabled name/content pairs are disabled with a warning; multiple distinct tokens for a service are supported.

Values live in the per-site `modfarm_theme_settings[site_verification]` option. No network inheritance or migration is needed. Front-end `wp_head` output is reconstructed from validated values and escaped; scripts and arbitrary submitted markup are never printed. Disabled entries remain saved. Only ModFarm-managed tags are deduplicated; remove matching SmartCrawl entries after transferring them. Clear page caches after changing verification values.

Validation: `php tests/site-verification.php` with `MF_WP_HTML_DIR` set to WordPress `wp-includes/html-api` sources and `class-wp-token-map.php` from `wp-includes` copied into that directory. Tests use the real WordPress tag processor. Existing tracking regression check: `php tests/google-tag.php`.

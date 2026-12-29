# Series Feature

A dynamic, specialized Gutenberg block and page-element pattern for introducing a Series. It consumes the same public catalog projection as Series Explorer: published, non-password-protected books with direct Series membership. No data is copied into the page or written back to the Series workspace.

## Use in the editor

- **Series source:** Current Series (automatic) resolves on a Series archive or a Book with exactly one Series. Select an editor preview Series when editing a shared template; this preview does not affect the published block. Selected Series supports one or more in manual order. All Series is alphabetical. A Series with no public catalog books does not display.
- **Layout and presets:** Hero above columns, Split feature, Cinematic overlay, Compact feature. A layout change preserves the content arrangement. Apply a preset explicitly to replace regions: Series Introduction, Marketing Showcase, World Introduction, Spotlight. Column width, region spacing, mobile column order and artwork dimming can be adjusted.
- **Content regions:** Top, Left, Right, Bottom. Add a typed element, expand it to set its options, use arrows to reorder, move it to another region, or remove it. Empty elements and regions disappear; a lone column occupies the available width. Native block-level align/color/typography/margin/padding and region-level text alignment/colors complement the site styles. In the cinematic layout, the first Top artwork becomes the background; Bottom is outside the overlay.
- **Elements:** artwork (hero / series / first available cover and fallback), title, classification/count/status, full description / Marketing Hook / Short Pitch / About the Series, featured public praise / promotion, approved public comparable works, public World overview, public World elements (type / handpicked, summary or full), reader actions and local custom text, and actual books (cover-only or standard cards). No visible section headings are added except when specified, the Series title, and World entry names.
- **Reader actions:** first available book; Series archive (omitted on its own archive); optional site-specific action label/link. Books are ordered by positive Series position then publication date, title and ID, and use the existing archive card renderer with an explicit public book set. Archive-specific banners and overrides are not inherited by embedded book lists.
- **World:** reads the Core public projection with a spoiler ceiling of zero. Handpicked entry IDs are scoped to their owning Series and stale or nonpublic entries quietly disappear. No internal notes, drafts, private or member content, or spoiler-bound entries are accessed for rendering.
- **Placement:** use Series Feature on a Books page with individually tailored blocks for priority Series, a selected catalog list for a consistent design, or automatic context in a Series PPB header/body. The page-element pattern is opt-in; no default page or archive pattern is replaced. In a Series archive template, remove a separate Archive Title or Description if configuring those elements within Series Feature. A shared all-taxonomies template should keep its existing header or use this block only in a Series-specific assignment.
- Multiple-Series mode shares the same configuration (including custom text/actions) across all selected Series. Use separate block instances for independently tailored content and links. The block deliberately does not nest arbitrary blocks; ordinary Gutenberg blocks can accompany it.

## Agent and developer contract

`block.json` declares saved attributes. `contract.json` defines supported regions, element options and presets. The shared `blocks/shared/composite-regions.js` composer is presentation-agnostic and can be reused by other specialized blocks. All dynamic rendering is server-side; the editor uses the authenticated catalog and public World choices endpoints. No frontend JavaScript is required.

Validation from repository root:

```sh
php tests/series-feature.php /tmp/series-feature.html
node tests/series-feature-composer.cjs
CHROMIUM_PATH=/path/to/chrome node tests/series-feature-browser.cjs /tmp/series-feature.html
```

# Reviews & Coverage

Insert **Reviews & Coverage** (`modfarm/reviews-coverage`) into a Book PPB pattern or any page. Automatic source follows the current Book, including Query Loop context. For a landing page or a template-editor preview, choose a Book by name. The selected Book is stored as a reference, not a copy of its coverage.

Entries are maintained in the existing Book Marketing Coverage Library. Only public entries on published, non-password-protected Books render. Internal rows and administrative provenance never reach this block. It requires the BMS Coverage Library public API; without BMS it returns no reader markup.

## Regions and formatting

The World Bible's region principles are applied to coverage: ordered regions, each with content filters and an independent layout, width, alignment, visibility controls and inherited or overridden background/text/accent colors. Choose stacked or tabbed navigation without losing region settings. Duplicate, move and remove regions without changing the underlying Marketing entries. An empty region list is intentionally empty. Up to 32 regions are supported.

Each region selects all coverage or one type: author endorsement, editorial review, reader review, article/feature, interview, award, comparison/blurb or other. Featured-only filtering and an entry limit (1–100) are optional. Maintained Coverage Library order is preserved. Content can appear in multiple regions. Empty/disabled regions disappear, including their tabs; an unavailable initial tab falls back to the first available region.

Layouts: Quote cards (1–4 desktop columns, at most two on tablets, one on phones), Editorial rows, Featured quote (larger complete quotes), Compact list. All layouts retain the full quote and attribution. There is no automatic truncation or generated star rating. Titles and quotes remain escaped plain text; paragraph breaks are preserved. Title-only articles/awards remain visible even when entry titles are hidden. Dates and source links have independent visibility controls; attribution is always shown when supplied. External source links use the current tab and only HTTP(S) URLs.

Each region offers standard/wide/full content width and heading/text alignment, with background bands spanning the block. Colors inherit site values unless overridden for the block or region. Standard WordPress block typography and spacing supports apply. The same stylesheet serves the editor and reader page.

Tabs progressively enhance server-rendered sections: all content is readable without JavaScript. Tabs support arrow keys (including RTL), Home/End, unique IDs across instances and roving focus. There is no carousel or auto-rotation.

## Scope and validation

This change adds presentation to Theme only. It does not alter stored coverage, dateModified, Fetch protection, or existing page layouts. Its rendered selections now notify Core for page schema. Insert it into a PPB pattern to make that pattern display coverage. Saved block settings determine presentation; the Marketing tab continues to own content and visibility.

Run `php tests/reviews-coverage.php`, `node tests/reviews-coverage-editor.cjs`, and PHP/JavaScript syntax checks. Generate browser fixtures with `php tests/reviews-coverage.php --fixture > /tmp/reviews-coverage.html`, then run `node tests/reviews-coverage-browser.cjs /tmp/reviews-coverage.html` with Playwright and CHROME_PATH installed. The pull-request workflow performs these checks and retains desktop/tablet/phone screenshots. Renderer tests use WordPress/BMS API doubles; a real Dev check should also verify Book selection, PPB preview/save/reopen, and public/internal visibility changes through the live Marketing editor.

## Book and Series sources; shared page schema

Choose **Coverage belongs to → Book / Series** before selecting Automatic or a named source. Existing blocks default to Book and retain their settings. Series Automatic follows the current Series archive; choose a Series by name on a landing page or in a template preview. Book coverage is never implicitly promoted to Series praise. Entries about a particular volume retain a visible linked Book attribution. The public BMS APIs remain the sole source.

The block now notifies Core through `modfarm_public_marketing_presented` after region/type/featured filters, limits and title/source/date toggles. Core emits a deduplicated supplemental page graph at `wp_footer`; the block itself emits no JSON-LD. Deploy the paired Core Marketing update to enable schema. Public catalog JSON/CIR can contain all public entries even when a page shows a smaller selection.

Core also supplies **Book Reader Fit** and **Series Reader Fit**. The latter retains its existing slug and supports Book series, the Series archive and manual named selection. Both preserve the comparison basis and distinction. Insert the blocks in the intended PPB patterns; deployment does not change existing page designs.

# Book Reviews & Coverage

Insert **Book Reviews & Coverage** (`modfarm/reviews-coverage`) into a Book PPB pattern or any page. Automatic source follows the current Book, including Query Loop context. For a landing page or a template-editor preview, choose a Book by name. The selected Book is stored as a reference, not a copy of its coverage.

Entries are maintained in the existing Book Marketing Coverage Library. Only public entries on published, non-password-protected Books render. Internal rows and administrative provenance never reach this block. It requires the BMS Coverage Library public API; without BMS it returns no reader markup.

## Regions and formatting

The World Bible's region principles are applied to coverage: ordered regions, each with content filters and an independent layout, width, alignment, visibility controls and inherited or overridden background/text/accent colors. Choose stacked or tabbed navigation without losing region settings. Duplicate, move and remove regions without changing the underlying Marketing entries. An empty region list is intentionally empty. Up to 32 regions are supported.

Each region selects all coverage or one type: author endorsement, editorial review, reader review, article/feature, interview, award, comparison/blurb or other. Featured-only filtering and an entry limit (1–100) are optional. Maintained Coverage Library order is preserved. Content can appear in multiple regions. Empty/disabled regions disappear, including their tabs; an unavailable initial tab falls back to the first available region.

Layouts: Quote cards (1–4 desktop columns, at most two on tablets, one on phones), Editorial rows, Featured quote (larger complete quotes), Compact list. All layouts retain the full quote and attribution. There is no automatic truncation or generated star rating. Titles and quotes remain escaped plain text; paragraph breaks are preserved. Title-only articles/awards remain visible even when entry titles are hidden. Dates and source links have independent visibility controls; attribution is always shown when supplied. External source links use the current tab and only HTTP(S) URLs.

Each region offers standard/wide/full content width and heading/text alignment, with background bands spanning the block. Colors inherit site values unless overridden for the block or region. Standard WordPress block typography and spacing supports apply. The same stylesheet serves the editor and reader page.

Tabs progressively enhance server-rendered sections: all content is readable without JavaScript. Tabs support arrow keys (including RTL), Home/End, unique IDs across instances and roving focus. There is no carousel or auto-rotation.

## Scope and validation

This change adds presentation to Theme only. It does not alter stored coverage, public schema, dateModified, Fetch protection, or existing page layouts. Insert it into a PPB pattern to make that pattern display coverage. Saved block settings determine presentation; the Marketing tab continues to own content and visibility.

Run `php tests/reviews-coverage.php`, `node tests/reviews-coverage-editor.cjs`, and PHP/JavaScript syntax checks. Generate browser fixtures with `php tests/reviews-coverage.php --fixture > /tmp/reviews-coverage.html`, then run `node tests/reviews-coverage-browser.cjs /tmp/reviews-coverage.html` with Playwright and CHROME_PATH installed. The pull-request workflow performs these checks and retains desktop/tablet/phone screenshots. Renderer tests use WordPress/BMS API doubles; a real Dev check should also verify Book selection, PPB preview/save/reopen, and public/internal visibility changes through the live Marketing editor.

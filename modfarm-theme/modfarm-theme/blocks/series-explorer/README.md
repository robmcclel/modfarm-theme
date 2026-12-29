# Series Explorer (v1)

Insert **Series Explorer** or the **Series Explorer** page-elements pattern. This is a new dynamic Theme block, not a change to Simple Tabs or a migration of existing series. All settings are serializable block attributes; term references use slugs.

## Data and scope

- The block reads the current site’s `book-series` terms and their directly assigned published, non-password-protected books.
- The existing Core Series genre profile supplies accepted genre/subgenre classifications and author overrides. Genre scope includes accepted ancestors; top-level groups roll descendants upward, branch mode chooses the immediate children of the scope (or the root), and primary mode uses the classified primary genre. Older Core falls back to available primary classification or book genre assignments.
- Fictional world uses BMS's explicit shared-world membership. World names are displayed only when grouping by world; a world is not a public archive, so no fictitious world archive link is generated.
- Author, tag and language are derived from public books, not separate Series fields. Scope filters in those dimensions must match the same book. In language groups, count and starting book use the language-specific books. A series may belong to more than one group. Missing/unmatched classification can appear under Other series.
- Custom groups are local merchandising labels with ordered series references; they do not edit taxonomy. The same series can appear in multiple groups.
- Title and description come from the Series term. Description is Full, Marketing Hook, Short Pitch, or None; no automatic word limit. Existing short/long choices use Full. The hook, optional About the Series, featured public praise, and artwork use saved catalog fields. Starting book uses the shared BMS cover resolver and first positive reading position, then known publication date and title; unreleased dated books are not recommended. Published-but-upcoming book pages remain in the catalog/count.
- Optional world teaser is drawn only from Core's public projection, never internal notes or spoiler-bound elements.

## Editor & display

Source, group mode, layout and navigation are independent. Showcase and carousel show one series at a time; directory and gallery paginate by the configured count. Equalized height provides a stable panel across groups/pages without truncating text; minimum and automatic modes are available. Gallery art has a fixed configurable ratio and mobile collapses to fewer columns. Group tabs can switch to a dropdown or an inline accordion on smaller containers; scrollable tabs remain available. The group title is displayed only in the navigation. All series and links remain available without JavaScript; enhanced navigation isolates each instance and supports keyboard use.

No catalog schema changes or automatic site redesigns are made. The generic PPB page-element pattern is opt-in; dedicated Home Body templates and Visualizer demo interception are TODO. Analytics event wiring and OSMB catalog consultation are TODO. No world metadata is modified. Book-derived author/tag/language membership is provisional; revisit Series-level explicit overrides after testing across multilingual and multi-author catalogs. A future larger-catalog implementation may need lazy/paged server queries rather than rendering all selected groups up front.

## Test checklist

1. NSS: group by broad genre or branches beneath Science Fiction; check E-Day, The Reservist and Old Guns. Try custom reader interests without editing taxonomy.
2. Scott Moon: add curated groups, test multiple membership and unclassified series; verify the selected layout when a series is added.
3. Craig Martelle: test gallery and directory pagination plus manual scope. Change layout without changing groups.
4. A multilingual catalog: confirm first book/number of books by language and that missing assets still render.
5. Two instances on one page, mobile tabs/dropdown/accordion, keyboard controls, no-JS fallback, and editor preview. Check inherited typography/contrast on actual themes.

Run `php tests/series-explorer.php /tmp/series-explorer.html`, then `node tests/series-explorer-browser.cjs /tmp/series-explorer.html` with Playwright and Chromium installed.


## Navigation labels

In Navigation labels choose primary and secondary sources independently: Group name, Custom group subtitle, Series title, Primary genre, Subgenre(s), Discovery Label, Marketing Hook or Short Pitch (or None for the secondary line). Defaults preserve the existing group name/subtitle. Font role (inherit, site's Heading or Body font), weight and relative size are independent. Group counts retain their separate toggle. The grouped showcase's inner series buttons still use actual series names.

Discovery Label is optional Series Marketing content, separate from genre taxonomy. Missing primary discovery text tries the classified genre before the group name. Missing other primary text falls back to the group name; empty or repeated secondary values are omitted. Multi-series and Other groups never use one member's marketing copy; genre groups may use the group taxonomy and custom groups can use their curated subtitle. Desktop tabs and mobile accordion render the same label lines. Native dropdown options combine the two into a single text label without a visible heading.

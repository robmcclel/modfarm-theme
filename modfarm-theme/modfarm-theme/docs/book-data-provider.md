# Book data providers

`ModFarm_Book_Data::with_provider($provider, $render)` scopes a read provider to one render, restoring the previous provider in `finally`, including nested scopes. Without a provider, Book callbacks keep their existing WordPress/BMS reads. With a provider, every supported read is authoritative, including empty values; no virtual read falls back to the managing site.

`modfarm_book_data($operation, ...$args)` covers metadata, terms, term links, cover URLs, titles, language, author avatars, series labels/status and Book context. Catalog identities remain string keys; a projection does not register posts, terms, or attachments. A virtual context can legitimately carry postId zero.

The following native render callbacks use the provider: Book description, short description, cover art, details, advanced details, format icons, author credit, series label, page buttons, sales links and audio. Their HTML and attribute handling remain shared with live rendering. Virtual buttons bypass manual host record lookup, SmartLinks and sample-post lookup. Virtual audio suppresses tracking enqueue and SmartLinks. The projection iframe does not load analytics scripts.

Frontend design output is now a named function, `modfarm_output_frontend_design_styles`, used both by wp_head and the Visualizer token collector, so typography and Theme defaults are available in isolated documents.

This is the singular Book boundary. Collection queries, featured banners, footer renderers and other content types still need provider integration; this change does not claim full frontend parity for every block. New data operations should have a live fallback and an explicit virtual implementation, never a fallback from empty virtual data to host records.

Validation: tests/book-data-provider.php compares actual native callbacks under live and virtual reads, rejects host reads during virtual rendering, checks nested/exception cleanup and verifies an audio sample without tracking enqueue. Content integration tests exercise the real Theme patterns, block defaults and catalog mapping in Chromium.

# Scene Release Parser

This PHP library parses scene release names into metadata. An optional section helps identify the release type.

- Preserve PHP 8.0 support and the public API. Composer maps `ReleaseParser\` to `src/`. Both classes use `namespace ReleaseParser;`.
- `src/ReleaseParser.php` controls parsing. Order and repeated passes matter. Shared regexes and mappings live in `src/ReleasePatterns.php`.
- Prefer the simplest change that covers the confirmed cases. Reuse existing rules and parsing passes before adding special cases, abstractions or dependencies.
- Prefer reusing or extending existing regex patterns over introducing new regex variables or constants. First check whether existing patterns, capture groups and parsing passes can cover the new behavior. Only introduce a new pattern when extending an existing one would compromise correctness, readability or maintainability.
- Before using a synthetic example in analysis, reviews or tests, search PreDB read-only for comparable releases. Prefer a real release and its section. If no match is found or the database is unavailable, say so and label the example as synthetic. Do not treat it alone as proof of a parser bug.
- Check existing coverage first. Add a regression test only for distinct behavior. Extend an existing test if it just needs another assertion. A different release name alone does not justify another test.
- Keep PHP and JavaScript tests in sync. Mirror test additions, changes and removals in `../scene-release-parser/tests/` in the same task. Use the same category, release name, section hint (including omission), asserted fields and expected values and types. Give new tests the same title in both projects. Keep platform-specific checks for imports and CLI behavior.
- After changing tests, run Pest here and `npm test` in `../scene-release-parser/`. Compare test counts per category and verify the individual inputs and assertions. Report any mismatch or unavailable checkout.
- Keep tests in the matching category in `tests/`. Preserve existing titles. Use one Pest `test()` per case without datasets. Assert individual `get()` values.
- Use `$code-review` for code reviews and release readiness checks. Keep reviews read-only and show proposed fixes in chat.
- Pest 5 requires PHP 8.4+. Run `composer install` for setup and `vendor/bin/pest --compact --colors=never` after changes. Shared rules can affect multiple categories.
- Use `$publish` to preview and submit approved release PRs. Target `main` or `maint/X.Y.x`. GitHub Actions owns tags, permanent `versions/X.Y.Z` branches, packages and releases. Keep the existing lockfile policy.

# Scene Release Parser

This PHP library parses scene release names into metadata. An optional section helps identify the release type.

- Preserve PHP 8.0 support and the public API. Composer maps `ReleaseParser\` to `src/`. Both classes use `namespace ReleaseParser;`.
- `src/ReleaseParser.php` controls parsing. Order and repeated passes matter. Shared regexes and mappings live in `src/ReleasePatterns.php`.
- Prefer the simplest change that covers the confirmed cases. Reuse existing rules and parsing passes before adding special cases, abstractions or dependencies.
- Prefer reusing or extending existing regex patterns over introducing new regex variables or constants. First check whether existing patterns, capture groups and parsing passes can cover the new behavior. Only introduce a new pattern when extending an existing one would compromise correctness, readability or maintainability.
- Before using a synthetic example in analysis, reviews or tests, search PreDB read-only for comparable releases. Prefer a real release and its section. If no match is found or the database is unavailable, say so and label the example as synthetic. Do not treat it alone as proof of a parser bug.
- Check existing coverage first. Add a regression test only for distinct behavior. Extend an existing test if it just needs another assertion. A different release name alone does not justify another test.
- Keep tests in the matching category in `tests/`. Preserve existing titles. Use one Pest `test()` per case without datasets. Assert individual `get()` values.
- Use `$code-review` for code reviews and release readiness checks. Keep reviews read-only and show proposed fixes in chat.
- Pest 5 requires PHP 8.4+. Run `composer install` for setup and `vendor/bin/pest --compact --colors=never` after changes. Shared rules can affect multiple categories.

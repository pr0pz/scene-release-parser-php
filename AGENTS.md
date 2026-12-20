# Scene Release Parser

This PHP library parses scene release names into metadata. An optional section helps identify the release type.

- Preserve PHP 8.0 support and the public API. Composer maps `ReleaseParser\` to `src/`. Both classes use `namespace ReleaseParser;`.
- `src/ReleaseParser.php` controls parsing. Order and repeated passes matter. Shared regexes and mappings live in `src/ReleasePatterns.php`.
- Add regression tests to the matching category in `tests/`. Preserve existing titles. Use one Pest `test()` per case without datasets. Assert individual `get()` values.
- Pest 5 requires PHP 8.4+. Run `composer install` for setup and `vendor/bin/pest --compact --colors=never` after changes. Shared rules can affect multiple categories.

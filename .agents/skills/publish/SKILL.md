---
name: publish
description: Prepare or publish a GitHub release of propz/release-parser. Use when the user requests a release preview or wants to publish a new version. Run Pest, update version metadata and the changelog, then commit, tag, push and publish when requested.
---

# Publish Scene Release Parser

Work from the repository root. Run steps 5 and 6 only when the user requests publication. For a preview, perform steps 0–4 in a disposable copy with local tags and all intended changes. Show the proposed version and notes without publishing.

## 0. Test before editing

Install dependencies with `composer install` if needed. Run `vendor/bin/pest --compact --colors=never` without filters. Require a nonempty, fully passing suite. Stop on failure and report the failing tests. Never weaken assertions to publish.

## 1. Choose the version

- Check `git status --short --branch`, the diff, untracked files and `origin` (`pr0pz/scene-release-parser-php`). For publication, check `gh auth status`, fetch tags and confirm the intended branch (normally `main`) includes its remote tip.
- Review all changes since the latest reachable stable `vX.Y.Z` tag, including commits, moves, staged and unstaged work. Keep unrelated work out of the release. Preserve unrelated staged changes. If scope is unclear, resolve it before committing.
- Use an explicit user version first. Reuse an appropriate higher version already prepared in `composer.json`. Otherwise bump the last release by SemVer. Use patch for fixes and maintenance, minor for compatible features, major for breaking changes. Reset lower components. Avoid duplicate releases or bumps on retry.
- Set `base` to the previous tag, `version` to bare `X.Y.Z`, and `tag="v$version"`. Check local and remote tags and GitHub releases for collisions before committing.

## 2. Update metadata

Set `composer.json` fields `version` and `time` (today, `YYYY-MM-DD`). If a local `composer.lock` is stale after the bump, run `composer update --lock --no-install` and verify the locked package versions stayed unchanged. Respect the repository's existing lockfile tracking policy.

Update the file-level `@version` in every added, modified or moved PHP file under `src/` since the previous tag, even if its old version differs. Add missing annotations. Leave unchanged files alone.

## 3. Write the changelog

Prepend or complete one `## X.Y.Z - YYYY-MM-DD` entry in `CHANGELOG.md` below the introduction. Preserve older entries. Write concise English bullets grouped by relevant Keep a Changelog headings. Explain user-visible changes, compatibility and migration steps where needed. Include only verified issue links.

## 4. Check the release and reuse its notes

Stage the reviewed release paths explicitly, including new files and deletions. Use an isolated index if unrelated changes are staged. Inspect the complete staged diff, run `git diff --cached --check` and `composer validate`. Test the exact release tree in isolation if other changes are present. Rerun `vendor/bin/pest --compact --colors=never` and require all tests to pass.

Run each step separately and stop on any error. The helper validates the staged metadata and extracts just this version’s Markdown body. Use the same file for the commit and release.

```sh
notes=$(mktemp)
php .agents/skills/publish/scripts/release-notes.php "$base" "$version" > "$notes"
cat "$notes"
```

## 5. Commit and tag

Use the tag as the subject and the exact notes as the body. Check the resulting commit before tagging it.

```sh
git commit --cleanup=verbatim -m "$tag" -m "$(cat "$notes")"
git show --stat -1
git tag "$tag" HEAD
```

## 6. Publish and verify

For a publication request, push the reviewed branch and the single lightweight tag. Set `branch` to the verified branch name. Confirm both remote refs point at the release commit before creating the release.

```sh
git push origin "HEAD:refs/heads/$branch"
git push origin "refs/tags/$tag"
git ls-remote origin "refs/heads/$branch" "refs/tags/$tag"
```

Once both hashes match `git rev-parse HEAD`, publish and inspect the release.

```sh
gh release create "$tag" --repo pr0pz/scene-release-parser-php --verify-tag --title "$tag" --notes-file "$notes"
gh release view "$tag" --repo pr0pz/scene-release-parser-php --json name,tagName,body,url,isDraft
```

Check the published title, tag, body and status. Report the test result, version, commit and release URL. On partial failure, inspect local and remote state, reuse the same commit, tag and notes and resume only the missing steps. Stop on conflicting refs or content. Never force-push or overwrite a release.

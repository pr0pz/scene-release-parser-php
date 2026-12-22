---
name: publish
description: Prepare or publish a GitHub release of propz/release-parser. Use for release previews and publication requests. Show the version tag and full commit body and wait for approval before committing or publishing.
---

# Publish Scene Release Parser

Work from the repository root. For a preview, perform steps 0–5 in a disposable copy with the full branch history, local tags and all intended changes, then stop. For publication, pause at step 5 for explicit approval before steps 6 and 7.

## 0. Test before editing

Install dependencies with `composer install` if needed. Run `vendor/bin/pest --compact --colors=never` without filters. Require a nonempty, fully passing suite. Stop on failure and report the failing tests. Never weaken assertions to publish.

## 1. Choose the version

Check `git status --short --branch`, the diff, untracked files and `origin` (`pr0pz/scene-release-parser-php`). For publication, check `gh auth status`, fetch tags and confirm the intended branch (normally `main`) includes its remote tip.

Use the latest stable version tag reachable from the release branch as `base`. Include every commit since it, even with a clean working tree. Keep the existing history and prepare one release commit and one tag for the whole range.

```sh
base=$(git tag --merged HEAD --sort=-version:refname | grep -Ex 'v(0|[1-9][0-9]*)(\.(0|[1-9][0-9]*)){2}' | head -n 1)
test -n "$base" || exit 1
git log --reverse --oneline "refs/tags/$base..HEAD"
git diff "refs/tags/$base" HEAD
```

- If no stable tag was found, resolve the base before continuing.
- Review the commits together with intended local changes, including new files, moves and deletions. Preserve unrelated local work and staging.
- Before editing metadata, compare the intended tree with the tag. Stop if there is no net change. Use the cumulative diff for SemVer, source `@version` updates and the changelog. Describe each surviving change once and omit reverted changes.

Use an explicit user version first. Reuse an appropriate higher version already prepared in `composer.json`. Otherwise bump the last release by SemVer. Use patch for fixes and maintenance, minor for compatible features, major for breaking changes. Reset lower components. Avoid duplicate releases or bumps on retry.

Set `version` to bare `X.Y.Z`, and `tag="v$version"`. Check local and remote tags and GitHub releases for collisions before committing.

## 2. Update metadata

Set `composer.json` fields `version` and `time` (today, `YYYY-MM-DD`). If a local `composer.lock` is stale after the bump, run `composer update --lock --no-install` and verify the locked package versions stayed unchanged. Respect the repository's existing lockfile tracking policy.

Update the file-level `@version` in every added, modified or moved PHP file under `src/` since the previous tag, even if its old version differs. Add missing annotations. Leave unchanged files alone.

## 3. Write the changelog

Prepend or complete one `## X.Y.Z - YYYY-MM-DD` entry in `CHANGELOG.md` below the introduction. Preserve older entries. Group English bullets under relevant Keep a Changelog headings. Include only verified issue links.

- Match the short bullets in v1.6.1 and v1.6.2. Give each user-visible change one short line. Skip implementation details.
- Mention PHP versions, API compatibility or migration only when requirements or usage change.
- For measured parsing speedups, lead with the speedup factor and releases per second before and after. Keep benchmark details brief.

## 4. Check the release and reuse its notes

Stage the reviewed release paths explicitly, including new files and deletions. Use an isolated index if unrelated changes are staged. Inspect the release commit with `git diff --cached` and run `git diff --cached --check` and `composer validate`. Test the exact release tree in isolation if other changes are present. Rerun `vendor/bin/pest --compact --colors=never` and require all tests to pass.

Verify the entire release with `git diff --cached "refs/tags/$base"` and `git diff --cached --check "refs/tags/$base"`. Confirm that the changelog covers the full range.

Run each step separately and stop on any error. The helper validates the staged metadata and extracts just this version’s Markdown body. Reuse it verbatim as the commit body and GitHub release notes.

```sh
notes=$(mktemp)
php .agents/skills/publish/scripts/release-notes.php "$base" "$version" > "$notes"
```

## 5. Show the complete commit message and wait

Show the base tag, the count and list of commits since it (short hashes and subjects), and the local changes included in the release. Keep this overview separate from the commit message.

Use only the exact version tag (`vX.Y.Z`) as the commit subject. Follow it with one blank line and the complete release notes. Describe breaking changes in the notes.

```sh
parent=$(git rev-parse HEAD)
tree=$(git write-tree)
message=$(mktemp)
printf '%s\n\n' "$tag" > "$message"
cat "$notes" >> "$message"
message_id=$(git hash-object "$message")
cat "$message"
```

Retain the parent, tree and message hashes across the pause. Show the entire message verbatim in a fenced block in chat, including the subject, blank line and body. A preview ends here. For publication, ask whether to commit this exact message and publish the version. Stop and wait for an explicit reply. The initial publish request alone does not approve the message.

If the user requests changes, revise the proposal and show it again. Keep the changelog and notes in sync. Repeat affected checks and obtain fresh approval if the message, release tree or parent changes.

## 6. Commit the approved message and tag

Resume with the same release index. Verify the approved parent, tree and message before committing. If temporary files are gone, reconstruct them from the reviewed data and verify an exact match. Stop on any mismatch.

```sh
test "$(git rev-parse HEAD)" = "$parent"
test "$(git write-tree)" = "$tree"
test "$(git hash-object "$message")" = "$message_id"
tail -n +3 "$message" | cmp - "$notes"
git commit --cleanup=verbatim -F "$message"
test "$(git rev-parse 'HEAD^{tree}')" = "$tree"
git show -s --format=format:%B HEAD | cmp - "$message"
git show --stat -1
git tag "$tag" HEAD
```

## 7. Publish and verify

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

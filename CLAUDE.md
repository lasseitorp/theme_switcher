# Theme Switcher

Drupal 11 module, released as the Composer package `lasseitorp/theme_switcher` (git@github.com:lasseitorp/theme_switcher.git). Sites install it with `composer update lasseitorp/theme_switcher`. The working copy usually sits in a site's `web/modules/custom/theme_switcher`, where the site's `.gitignore` leaves it out. See `README.md` for features, settings and the theming contract.

## Working copy

- Composer checks out a tag on a detached HEAD, and the local `main` may be old. Before committing, move to an up-to-date main and keep your changes: `git fetch origin && git checkout -B main origin/main`.

## Releasing

1. Pick the version with semver: a new setting or feature is a minor version, a fix is a patch.
2. In the same commit, set `version:` in `theme_switcher.info.yml` to that number. Composer installs from the tag, but Drupal's Extend page shows the info file, so the two must match.
3. Commit to `main`, tag it with the plain number (`1.0.1`, no `v`), and push the branch and the tag: `git push origin main 1.0.1`.
4. In the site, run `composer update lasseitorp/theme_switcher` and commit `composer.lock`.

Commit messages say what changed for the user, in one line.

## Code

- UI strings are in English and wrapped in `t()` / `|t` / `Drupal.t()`. Add new strings with their Swedish translation to `translations/theme_switcher.sv.po` and `translations/theme_switcher.pot`.
- The theme is applied in two places that must agree: the inline script in `ThemeSwitcherHooks::headScript()` (before the first paint) and `apply()` in `js/theme-switcher.js` (after clicks, system changes and other tabs).
- What the module sets on `<html>`, the template's classes and the `themeswitcher:change` event are the theming contract in `README.md`. When you change them, update the README. A changed class or attribute breaks themes, so it needs at least a minor version.
- A new setting goes in `config/install/theme_switcher.settings.yml`, `config/schema/theme_switcher.schema.yml`, the settings form, the README's settings table, and a `theme_switcher.post_update.php` hook that sets the default on existing sites.
- No libraries and no jQuery: `Drupal.behaviors` with `once()`.

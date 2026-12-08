# WP-UserAgent

[![Plugin Check & PHP Compatibility](https://github.com/kyleabaker/wp-useragent/actions/workflows/plugin-check.yml/badge.svg)](https://github.com/kyleabaker/wp-useragent/actions/workflows/plugin-check.yml)
[![WordPress Plugin Version](https://img.shields.io/wordpress/plugin/v/wp-useragent)](https://wordpress.org/plugins/wp-useragent/)
[![WordPress Tested Up To](https://img.shields.io/wordpress/plugin/tested/wp-useragent)](https://wordpress.org/plugins/wp-useragent/)
[![WordPress Active Installs](https://img.shields.io/wordpress/plugin/installs/wp-useragent)](https://wordpress.org/plugins/wp-useragent/)
[![WordPress Plugin Required PHP Version](https://img.shields.io/wordpress/plugin/required-php/wp-useragent)](https://wordpress.org/plugins/wp-useragent/)
[![License: GPLv3 or later](https://img.shields.io/badge/license-GPLv3%2B-blue.svg)](https://www.gnu.org/licenses/gpl-3.0.html)

A lightweight WordPress plugin that detects each commenter's web browser, operating system, device, or trackback client from the stored `comment_agent` string and displays matching icons and/or text alongside comments.

- **WordPress.org Directory:** https://wordpress.org/plugins/wp-useragent/
- **Plugin Homepage:** https://www.kyleabaker.com/goodies/coding/wp-useragent/
- **Support Forum:** https://wordpress.org/support/plugin/wp-useragent/
- **Translations (GlotPress):** https://translate.wordpress.org/projects/wp-plugins/wp-useragent/
- **Changelog:** [CHANGELOG.md](CHANGELOG.md)

> **Note:** This `README.md` is for GitHub users and contributors and is excluded from WordPress.org SVN deployments and release ZIPs via [`.distignore`](.distignore). The WordPress.org Plugin Directory listing is powered by [`readme.txt`](readme.txt).

---

## Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration & Options](#configuration--options)
- [Custom Template Usage & Styling](#custom-template-usage--styling)
- [Uninstall & Data Cleanup](#uninstall--data-cleanup)
- [Repository Layout](#repository-layout)
- [Local Development & Verification](#local-development--verification)
- [Contributing](#contributing)
  - [Pull Request Workflow](#pull-request-workflow)
  - [Coding Standards & Plugin Check Rules](#coding-standards--plugin-check-rules)
  - [Adding a New Browser, OS, Device, or Trackback](#adding-a-new-browser-os-device-or-trackback)
  - [Adding or Changing Plugin Options](#adding-or-changing-plugin-options)
  - [Translations](#translations)
- [CI/CD & GitHub Actions](#cicd--github-actions)
- [Cutting a New Release](#cutting-a-new-release)
  - [Prerequisites (One-Time Setup)](#prerequisites-one-time-setup)
  - [Step-by-Step Release Checklist](#step-by-step-release-checklist)
  - [Updating Only `readme.txt` or Directory Assets (No Code Release)](#updating-only-readmetxt-or-directory-assets-no-code-release)
  - [Rolling Back or Recovering from a Failed Release](#rolling-back-or-recovering-from-a-failed-release)
- [Security Policy](#security-policy)
- [Support & Donations](#support--donations)
- [License](#license)

---

## Features

- Detects hundreds of desktop/mobile web browsers, operating systems, consoles/devices, and trackback/pingback agents using zero external APIs or remote requests.
- Ships with `16×16` and `24×24` PNG icon sets (`370` icons per size) stored locally inside the plugin.
- Displays icons and text, icons only, or text only, with configurable version detail (`Full`, `Simple`, or `No`).
- Optional `rel="nofollow"` links to browser/OS homepages and optional display of the raw User-Agent string.
- Option to hide unknown browsers/platforms and option to restrict output to the WordPress Admin (`Comments`) screen only.
- Flexible placement: before comment text, after comment text, or in a custom theme location via `wpua_custom_output()`.
- Supports safe inline HTML formatting in custom prefix/connector strings (`Using`, `on`, `via`).
- Built on the WordPress Settings API with strict sanitization, late escaping, and a real-time **Comment Preview** on the settings screen.
- Non-autoloaded `wp_options` entries (zero unnecessary memory overhead on non-comment pages) and full database cleanup on uninstall.

---

## Screenshots

| Front-End / Comment Output | Admin Settings Page (`Settings → WP-UserAgent`) |
| :---: | :---: |
| ![Comment output example](.wordpress-org/screenshot-1.png) | ![Settings page screenshot](.wordpress-org/screenshot-2.png) |

---

## Requirements

- **WordPress:** 6.2 or higher (tested up to 7.2)
- **PHP:** 7.4 or higher (syntax-checked in CI across PHP 7.4 – 8.6)
- No Node, Composer, or build step required at runtime.

---

## Installation

### From WordPress.org (Recommended)
1. In your WordPress Admin, go to **Plugins → Add New**.
2. Search for **WP-UserAgent**.
3. Click **Install Now**, then **Activate**.
4. Configure at **Settings → WP-UserAgent**.

### From a GitHub Release ZIP
1. Download the `wp-useragent.zip` attached to the latest [GitHub Release](https://github.com/kyleabaker/wp-useragent/releases).
2. In your WordPress Admin, go to **Plugins → Add New → Upload Plugin**.
3. Upload the ZIP, click **Install Now**, and **Activate**.

### Manual / Local Development Checkout
```bash
cd /path/to/wordpress/wp-content/plugins
git clone https://github.com/kyleabaker/wp-useragent.git
```
Then activate **WP-UserAgent** from **Plugins** in WordPress Admin.

---

## Configuration & Options

Manage all settings under **Settings → WP-UserAgent** (`wp-admin/options-general.php?page=wp-useragent/wp-useragent-options.php`). Requires the `manage_options` capability.

Every setting is registered under the `wpua_options` Settings API group and stored as its own non-autoloaded row in `wp_options`:

| Option Key | Allowed Values / Type | Default | Description |
| :--- | :--- | :--- | :--- |
| `wpua_doctype` | `'html'`, `'xhtml'` | `'html'` | Controls self-closing slashes on generated `<img>` and `<br>` tags. |
| `wpua_icon_size` | `'16'`, `'24'` | `'16'` | Icon dimensions in pixels. |
| `wpua_show_text_icons` | `'icons_and_text'`, `'icons'`, `'text'` | `'icons_and_text'` | Display mode for icons and labels. |
| `wpua_icon_style` | `'default'`, `'inline'`, `'css'` | `'default'` | Image styling mode (`default` applies `border:0px;vertical-align:middle;`). |
| `wpua_icon_style_input` | `string` (`sanitize_text_field`) | `''` | Custom CSS class name(s) or inline CSS (filtered with `safecss_filter_attr()` on output). |
| `wpua_text_using` | `string` (restricted `wp_kses`) | `''` | Optional label before the browser name (e.g., `Using`). |
| `wpua_text_on` | `string` (restricted `wp_kses`) | `''` | Optional label between browser and OS/device (e.g., `on`). |
| `wpua_text_via` | `string` (restricted `wp_kses`) | `''` | Optional label before trackbacks/pingbacks (e.g., `via`). |
| `wpua_show_version` | `'full'`, `'simple'`, `'false'` | `'full'` | Version granularity (`Opera 10.52`, `Opera 10`, or `Opera`). |
| `wpua_text_links` | `'true'`, `'false'` | `'false'` | Wrap browser/OS names in `rel="nofollow"` links to their homepages. |
| `wpua_show_full_ua` | `'true'`, `'false'` | `'true'` | Append the complete raw User-Agent string in `<small>` tags. |
| `wpua_hide_unknown_ua` | `'true'`, `'false'` | `'false'` | Suppress output for unrecognized browsers, platforms, or trackbacks. |
| `wpua_admin_only` | `'true'`, `'false'` | `'false'` | Show output only in WP Admin (`edit-comments.php` and inline Quick Reply). |
| `wpua_output_location` | `'before'`, `'after'`, `'custom'` | `'before'` | Placement relative to comment text, or manual placement via template tag. |

> **Allowed inline HTML** in `wpua_text_using`, `wpua_text_on`, and `wpua_text_via`: `<span>` (`class`, `style`), `<strong>`, `<b>`, `<em>`, `<i>`, `<small>`, `<abbr>` (`title`, `class`), and `<code>` (`class`). All other tags/attributes are stripped by `wp_kses()`.

> **Legacy pre-`1.0.9` installs:** Existing `ua_*` options are automatically migrated to `wpua_*` and cleaned up on first load.

---

## Custom Template Usage & Styling

### Automatic Output (`before` / `after`)
WP-UserAgent hooks into the `comment_text` filter at priority `99` (so WordPress core filters like `wptexturize`, `make_clickable`, `convert_smilies`, and `wpautop` do not mangle the User-Agent string) and wraps output in:

```html
<div class='wp-useragent'>...</div>
```

To unhook it programmatically from a theme or plugin:
```php
remove_filter( 'comment_text', 'wpua_useragent', 99 );
```

### Custom Placement (`custom`)
1. Set **UserAgent Output Location** to **Custom (Advanced)** in **Settings → WP-UserAgent** and save.
2. Call `wpua_custom_output()` inside your comments loop (for example in `comments.php`):

```php
<?php if ( function_exists( 'wpua_custom_output' ) ) : ?>
    <?php wpua_custom_output(); ?>
<?php endif; ?>
```

*(The legacy `useragent_output_custom()` function was deprecated in `v1.0.9` and remains as a thin wrapper around `wpua_custom_output()` for backward compatibility.)*

### Custom CSS
Target `.wp-useragent` in your theme stylesheet, or switch **Inline style or class for images** to **Class** to assign a custom class to every icon `<img>`.

---

## Uninstall & Data Cleanup

- **Deactivating** the plugin leaves all saved settings untouched in the database (reactivating will **not** overwrite them).
- **Deleting** the plugin via WordPress Admin executes [`uninstall.php`](uninstall.php), removing all 14 `wpua_*` options via both `delete_option()` (single site) and `delete_site_option()` (Multisite).

---

## Repository Layout

```text
.
├── .github/
│   └── workflows/
│       ├── plugin-check.yml                  # CI: PHP 7.4–8.6 syntax lint + WordPress Plugin Check (PCP)
│       ├── deploy.yml                        # CD: Tag/version check + WordPress.org SVN deploy + Release ZIP
│       └── deploy-assets.yml                 # Manual sync of readme.txt & .wordpress-org/ assets to SVN
├── .wordpress-org/                           # WordPress.org directory assets (deployed to SVN /assets/)
│   ├── icon-128x128.png
│   ├── icon-256x256.png
│   ├── screenshot-1.png
│   └── screenshot-2.png
├── img/
│   ├── 16/{device,net,os,trackback}/*.png    # 16×16 local icon set
│   └── 24/{device,net,os,trackback}/*.png    # 24×24 local icon set
├── languages/
│   ├── wp-useragent.pot                      # Translation template
│   └── wp-useragent-zh_CN.po                 # Legacy source PO (WP.org GlotPress serves compiled translations)
├── wp-useragent.php                          # Main plugin file, headers, Settings API, hooks, output helpers
├── wp-useragent-options.php                  # Admin settings screen + live jQuery comment preview
├── wp-useragent-detect-device.php            # Console & mobile device detection rules
├── wp-useragent-detect-os.php                # Operating system detection rules
├── wp-useragent-detect-platform.php          # Platform wrapper (device → OS → Unknown)
├── wp-useragent-detect-trackback.php         # Trackback & pingback client detection rules
├── wp-useragent-detect-webbrowser.php        # Web browser detection rules
├── wp-useragent-detect-webbrowser-version.php# Shared browser version extractor
├── uninstall.php                             # Deletes all 14 wpua_* options on uninstall
├── readme.txt                                # WordPress.org Plugin Directory readme
├── README.md                                 # This file (GitHub only, excluded by .distignore)
├── CHANGELOG.md                              # Full release history since v0.1 (GitHub only, excluded by .distignore)
├── .distignore                               # Files/dirs excluded from WordPress.org SVN & release ZIP
└── .gitignore                                # Local Git exclusions
```

---

## Local Development & Verification

There is no build pipeline — edit the PHP/readme files directly inside a WordPress installation (such as Local, Docker/`wp-env`, Laravel Herd, or [WordPress Playground](https://playground.wordpress.net/)).

### Run PHP Syntax Lint Locally
```bash
find . -path './.git' -prune -o -name '*.php' -print0 | xargs -0 -n1 -P4 php -l
```

### Verify Version Parity Locally
```bash
README_VERSION=$(grep -iE '^Stable tag:' readme.txt | head -n 1 | sed -E 's/^Stable tag:[[:space:]]*//I' | tr -d '\r[:space:]')
PHP_VERSION=$(grep -iE '^[[:space:]\*]*Version:' wp-useragent.php | head -n 1 | sed -E 's/^[[:space:]\*]*Version:[[:space:]]*//I' | tr -d '\r[:space:]')
echo "readme.txt:       ${README_VERSION}"
echo "wp-useragent.php: ${PHP_VERSION}"
test "${README_VERSION}" = "${PHP_VERSION}" && echo "OK: versions match" || echo "ERROR: version mismatch"
```

### Manual QA Checklist (Before Merging / Releasing)
- [ ] **Upgrade path:** Install previous release, save non-default settings, overwrite with new branch, and confirm all 14 options persist unchanged.
- [ ] **Settings save:** Update options on **Settings → WP-UserAgent** (including inline HTML like `<em>Using</em>`, quotes, and `Default` / `Inline Style` / `Class` icon modes). Confirm a single green "Settings saved." notice and zero double-escaped entities after reload.
- [ ] **Live preview & Reset Defaults:** Confirm live preview updates on input/select changes and **Reset Defaults** restores every field (including **Show version numbers** → `Full` and re-hiding the custom style input).
- [ ] **Front-end rendering:** Test `Before`, `After`, and `Custom` (`wpua_custom_output()` and deprecated `useragent_output_custom()`) on classic and/or block themes, plus a comment with an empty/`NULL` `comment_agent`.
- [ ] **Comment submission redirect:** Submit a new front-end comment and verify clean redirect to `#comment-<id>` (no `headers already sent` errors).
- [ ] **Admin comments & AJAX reply:** On **Comments** (`edit-comments.php`), submit an inline **Quick Reply** with **Admin Section Only** set to both `Yes` and `No`, and verify the new row renders properly.
- [ ] **Deactivate / reactivate:** Confirm saved options survive deactivation and reactivation.
- [ ] **Uninstall (optional on disposable site):** Delete the plugin and verify all 14 `wpua_*` rows are removed from `wp_options`.

---

## Contributing

Contributions are welcome — bug fixes, new browser/OS/device detections, compatibility fixes, and documentation improvements.

### Pull Request Workflow
1. Fork the repository (or create a branch if you have write access):
   ```bash
   git checkout master
   git pull origin master
   git checkout -b fix/short-descriptive-name
   ```
2. Keep changes focused and minimal (one logical change per PR; avoid unrelated formatting churn).
3. Test locally against a supported WordPress (6.2+) and PHP (7.4+) environment, including `php -l`.
4. Open a Pull Request targeting **`master`** with:
   - A clear description of **what** changed and **why**.
   - Sample raw User-Agent string(s) if adding or modifying detection rules.
   - Confirmation of any manual checks performed.
5. Wait for the **Plugin Check & PHP Compatibility** workflow to finish with **0 errors and 0 warnings**.
   - *Note for external forks:* GitHub restricts `GITHUB_TOKEN` to read-only on fork PRs, so you may see a harmless warning annotation stating PCP could not post a PR summary comment. Inspect the job log or uploaded artifact directly to verify the check results.

### Coding Standards & Plugin Check Rules
All code must pass `wordpress/plugin-check-action@v1` (only `trademarked_term` is ignored because the `wp-useragent` slug/name has been grandfathered on WordPress.org since 2008):

- **Prefix everything:** Prefix all global functions, variables, option keys, and hooks with `wpua_`. Do **not** introduce unprefixed globals.
- **Direct access guard:** Start PHP files with `if ( ! defined( 'ABSPATH' ) ) { exit; }` (or `WP_UNINSTALL_PLUGIN` in `uninstall.php`).
- **No trailing `?>`:** Omit closing `?>` tags in pure-PHP files.
- **Security & escaping:**
  - Validate capabilities (`current_user_can( 'manage_options' )`) and nonces (`settings_fields( 'wpua_options' )` or `wp_verify_nonce()`).
  - Register settings with explicit `sanitize_callback` functions via `register_setting()`.
  - Escape all output late at the point of rendering (`esc_html()`, `esc_attr()`, `esc_url()`, `esc_js()`, `esc_html_e()`, `esc_attr_e()`, `wp_kses()`). Never use unescaped `_e()`.
  - Return filtered content from filter callbacks (`comment_text`) — never `echo` inside a filter.
- **No offloaded assets:** Never hotlink remote images, CSS, or JS (violates WordPress.org guidelines).
- **PHP 7.4 – 8.6 safety:** Guard nullable/non-string values (`is_string()`, `isset()`) before passing them to `preg_match()`, `strpos()`, `strlen()`, or `wp_strip_all_tags()`. Avoid PHP 8.2+ dynamic properties and PHP 8.4+ implicitly nullable typed parameters.
- **Backward compatibility:** Preserve existing `wpua_*` option keys, `.wp-useragent` CSS class, `wpua_custom_output()`, and deprecated `useragent_output_custom()`.
- **`.distignore` syntax:** Do **not** use `!` negation patterns — `10up/action-wordpress-plugin-deploy` passes `.distignore` to `rsync --exclude-from`.
- **`readme.txt` limits:** Keep `Tags:` to **at most 5 tags**, the Short Description **under 150 characters**, and `== Upgrade Notice ==` entries **under 300 characters**. Keep `License: GPLv3 or later`, `Requires at least`, `Requires PHP`, and `Stable tag` aligned with [`wp-useragent.php`](wp-useragent.php).

### Adding a New Browser, OS, Device, or Trackback
1. Add matching **optimized PNG icons** (transparent background) in **both** sizes under the matching category directory:
   - `img/16/<category>/<code>.png` (`16×16` px)
   - `img/24/<category>/<code>.png` (`24×24` px)
   - Categories: `net` (browsers), `os` (operating systems), `device` (phones/tablets/consoles), `trackback` (trackback/pingback clients).
   - Ensure icon artwork is license-compatible / free to redistribute under GPLv3+.
2. Add the detection rule in the corresponding `wp-useragent-detect-*.php` file.
   - **Rule order matters:** Place specific derivatives **before** generic engines/browsers they spoof (e.g., Chromium-based browsers before `Chrome`, `Edg/` before `Chrome`, `Chrome` before `Safari`, `Safari` before `Mozilla`).
   - Use `https://` for `$link` URLs whenever available.
   - Keep `$useragent` read-only (already bound from `global $wpua_useragent` with an `is_string()` guard at the top of each function).
3. Include real sample User-Agent string(s) in your PR description showing the detected title, version (`full` / `simple` / `false`), and icon code.

### Adding or Changing Plugin Options
If a PR introduces a new `wpua_*` option, update **all four** places:
1. `wpua_register_settings()` (with an explicit `sanitize_callback`) and option loading in [`wp-useragent.php`](wp-useragent.php).
2. `wpua_activation()` in [`wp-useragent.php`](wp-useragent.php) (use `add_option( 'wpua_...', '', '', false )` — never overwrite existing values on reactivation).
3. The settings UI and client-side `resetDefaultsPrompt()` handler in [`wp-useragent-options.php`](wp-useragent-options.php).
4. Both `delete_option()` and `delete_site_option()` lists in [`uninstall.php`](uninstall.php).

### Translations
WordPress.org automatically compiles and loads translations from GlotPress for plugins with `Requires at least: 4.6+`, so **do not add `load_plugin_textdomain()`**. Always use the literal text domain `'wp-useragent'` in translation calls. Community translations can be submitted directly at https://translate.wordpress.org/projects/wp-plugins/wp-useragent/.

---

## CI/CD & GitHub Actions

| Workflow | File | Trigger | Purpose |
| :--- | :--- | :--- | :--- |
| **Plugin Check & PHP Compatibility** | [`.github/workflows/plugin-check.yml`](.github/workflows/plugin-check.yml) | Push & PR to `master` | Runs `php -l` matrix on PHP `7.4` – `8.6` and `wordpress/plugin-check-action@v1` (posts summary comment on same-repo PRs). |
| **Deploy to WordPress.org** | [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml) | GitHub Release `published` | Validates semver tag parity with `readme.txt` and `wp-useragent.php`, deploys plugin + `.wordpress-org/` assets to WordPress.org SVN, and attaches `wp-useragent.zip` to the GitHub Release. |
| **Update WordPress.org Readme & Assets** | [`.github/workflows/deploy-assets.yml`](.github/workflows/deploy-assets.yml) | Manual (`workflow_dispatch`) | Syncs `readme.txt` and `.wordpress-org/` assets from `master` to SVN without tagging a new plugin version. |

---

## Cutting a New Release

Releases follow [Semantic Versioning](https://semver.org/) (`MAJOR.MINOR.PATCH`, e.g., `1.1.9`). Git tags use a `v` prefix (`v1.1.9`); `deploy.yml` strips the leading `v` when validating and publishing to WordPress.org SVN (`tags/1.1.9`).

### Prerequisites (One-Time Setup)
Already configured for this repository — verify only if changing maintainers or rotating credentials:
- WordPress.org committer account (`kyleabaker`) with 2FA enabled and a **dedicated SVN password** generated on WordPress.org profile.
- GitHub Repository Secrets configured under **Settings → Secrets and variables → Actions**:
  - `SVN_USERNAME` — WordPress.org username
  - `SVN_PASSWORD` — dedicated WordPress.org SVN password (not your web login password if 2FA uses a separate SVN password)
- GitHub Actions workflow permissions allow the workflow to write releases/comments (both workflows declare explicit minimal `permissions:` blocks).

### Step-by-Step Release Checklist

Replace `X.Y.Z` (e.g., `1.1.9`) with the target version throughout.

#### 1. Prepare the release branch & bump versions
```bash
git checkout master
git pull origin master
git checkout -b release/vX.Y.Z
```

Update the version and release notes in **all three** files:
1. **[`wp-useragent.php`](wp-useragent.php)** — update the plugin header:
   - `Version: X.Y.Z`
   - Update `Requires at least:` and `Requires PHP:` only if minimum requirements changed.
2. **[`readme.txt`](readme.txt)** — update:
   - `Stable tag: X.Y.Z` (must **exactly** match `Version:` in `wp-useragent.php`)
   - `Tested up to:` (must match the latest WordPress release or Plugin Check will fail with `outdated_tested_upto_header`)
   - `Requires at least:` / `Requires PHP:` (must match `wp-useragent.php`)
   - Add a `= X.Y.Z =` section at the top of `== Changelog ==` (move very old entries out to `CHANGELOG.md` if `readme.txt` grows long; keep roughly the last 5 releases).
   - Update `== Upgrade Notice ==` with a concise `= X.Y.Z =` note (under 300 characters).
3. **[`CHANGELOG.md`](CHANGELOG.md)** — add the matching `## vX.Y.Z` section at the top so GitHub's full history stays complete.

#### 2. Verify parity, syntax, and manual QA
Run the local parity check (and `php -l` if PHP is installed locally):
```bash
grep -iE '^Stable tag:|^Tested up to:|^Requires' readme.txt
grep -iE '^\s*\*\s*(Version|Requires|License)' wp-useragent.php
find . -path './.git' -prune -o -name '*.php' -print0 | xargs -0 -n1 -P4 php -l
```
Complete the [Manual QA Checklist](#manual-qa-checklist-before-merging--releasing) on a WordPress test instance.

#### 3. Commit, push, and merge PR to `master`
```bash
git status
git add wp-useragent.php readme.txt CHANGELOG.md
git commit -m "Release vX.Y.Z"
git push -u origin release/vX.Y.Z
```
1. Open a Pull Request from `release/vX.Y.Z` → **`master`** on GitHub.
2. Confirm **all CI jobs pass** (PHP `7.4` – `8.6` lint + WordPress Plugin Check with 0 errors and 0 warnings).
3. Merge the PR into **`master`**.
4. Wait for the `push` CI run on **`master`** to turn green.

*(Note: Never create the release tag from an unmerged branch — always target `master`.)*

#### 4. Publish the GitHub Release (Triggers Automated SVN Deploy)

**Option A — GitHub Web UI (Point & Click):**
1. Go to **https://github.com/kyleabaker/wp-useragent/releases/new**.
2. Click **Choose a tag**, type **`vX.Y.Z`** (e.g., `v1.1.9`), and select **+ Create new tag: vX.Y.Z on publish**.
3. Set **Target** to **`master`**.
4. Set **Release title** to **`vX.Y.Z`**.
5. Paste the bullet points from `## vX.Y.Z` in [`CHANGELOG.md`](CHANGELOG.md) into the description.
6. Leave **Set as the latest release** checked (do **not** save as draft if you want to deploy immediately; drafts do not trigger `deploy.yml`).
7. Click **Publish release**.

**Option B — GitHub CLI (`gh`):**
```bash
gh release create vX.Y.Z \
  --target master \
  --title "vX.Y.Z" \
  --generate-notes
```
*(Or copy the `## vX.Y.Z` section from `CHANGELOG.md` into a temp file and pass `--notes-file release-notes.md` instead of `--generate-notes`.)*

#### 5. Verify the Deployment
1. Open the **Actions** tab and watch **Deploy to WordPress.org** (`deploy.yml`) finish green.
   - Verify step `Verify version parity` reports matching Git tag, `readme.txt`, and `wp-useragent.php` versions.
   - Verify step `Deploy plugin to WordPress.org SVN` succeeds.
   - Verify step `Attach installable ZIP to GitHub Release` succeeds.
2. Return to the published GitHub Release, download the attached **`wp-useragent.zip`**, and confirm non-production files are **absent** (`.git`, `.github`, `.wordpress-org`, `.gitignore`, `.distignore`, `README.md`, `CHANGELOG.md`):
   ```bash
   unzip -l wp-useragent.zip | head -n 40
   ```
3. Check **https://wordpress.org/plugins/wp-useragent/** (allow a few minutes for directory CDN caching) and confirm:
   - Version displays `X.Y.Z`
   - `Tested up to`, `Requires WordPress`, `Requires PHP`, `Tags` (5 max), short description, and `GPLv3 or later` license are accurate
   - Icons and screenshots render cleanly
   - Changelog shows `X.Y.Z`
4. Sync your local `master` and clean up the release branch:
   ```bash
   git checkout master
   git pull --tags origin master
   git branch -d release/vX.Y.Z
   ```

---

### Updating Only `readme.txt` or Directory Assets (No Code Release)

Use this whenever a new WordPress major version ships and you only need to bump **`Tested up to:`**, fix a typo in `readme.txt`, or update icons/screenshots/banners in `.wordpress-org/`:

1. Update [`readme.txt`](readme.txt) and/or files in `.wordpress-org/` (`icon-128x128.png`, `icon-256x256.png`, `screenshot-1.png`, `screenshot-2.png`, or optional `banner-772x250.png` / `banner-1544x500.png`).
   - Do **not** change `Stable tag:` unless you are publishing a new code version or rolling back.
2. Merge the change into **`master`** via PR and confirm CI passes.
3. On GitHub, go to **Actions → Update WordPress.org Readme & Assets → Run workflow** (branch: `master`) → **Run workflow**.
4. Confirm the workflow succeeds and verify the updated listing on WordPress.org.

---

### Rolling Back or Recovering from a Failed Release

- **If `deploy.yml` failed *before* committing to SVN** (e.g., version mismatch or expired `SVN_PASSWORD`):
  1. Fix the issue on `master` (or update the secret).
  2. Delete the GitHub Release and remote tag `vX.Y.Z` (`git push --delete origin vX.Y.Z`).
  3. Re-create and publish the `vX.Y.Z` GitHub Release targeting the fixed `master` commit.
- **If a release was *already* published to WordPress.org SVN:**
  - **Never overwrite an existing SVN tag in place** (WordPress.org caches tag ZIPs and hashes).
  - **Fast emergency rollback:** Update `Stable tag:` in `readme.txt` back to the previous known-good version (e.g., `1.1.8`), merge to `master`, and run **Actions → Update WordPress.org Readme & Assets**. WordPress.org will immediately serve the previous SVN tag again. *(Note: changing `Stable tag` without matching `Version` in `wp-useragent.php` will flag `stable_tag_mismatch` in PCP until a forward fix is released.)*
  - **Forward fix (recommended):** Ship a patch release `X.Y.(Z+1)` following the normal [Step-by-Step Release Checklist](#step-by-step-release-checklist).

---

## Security Policy

Please **do not** report security vulnerabilities through public GitHub issues or the WordPress.org support forum.

- Use GitHub's private vulnerability reporting (**Security → Advisories → Report a vulnerability**) if enabled, or contact the maintainer directly via https://www.kyleabaker.com/ (or email listed in the file license headers).
- Include steps to reproduce, affected versions, and any suggested mitigation.

---

## Support & Donations

- **Usage questions & bug reports:** Open a thread on the [WordPress.org Support Forum](https://wordpress.org/support/plugin/wp-useragent/) or open a [GitHub Issue](https://github.com/kyleabaker/wp-useragent/issues).
- **Support maintenance:** If WP-UserAgent is useful on your site, [donations via PayPal](https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=3S4Q4FH7BH9EG&item_name=Wordpress%20Plugin%20(WP-UserAgent)&no_shipping=1&no_note=1&tax=0&currency_code=USD&bn=PP%2dDonationsBF&charset=UTF%2d8&lc=US) are always appreciated.

---

## License

WP-UserAgent is free software licensed under the **GNU General Public License v3.0 or later (GPLv3+)**. See https://www.gnu.org/licenses/gpl-3.0.html for full license text.

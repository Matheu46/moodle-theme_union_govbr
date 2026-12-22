# Changes

All notable changes to this project will be documented in this file.

## v1.0.4 (2026-12-22)

* **Login Page Illustration Selector**: Add a new **Login Page Settings** section in `settings.php` with a `login_illustration` selector (`default`, `connectivity`, `education`, `community`, `digital`, and `none`) registered via `theme_union_govbr_get_login_illustrations()` in `locallib.php` and injected dynamically in `theme_union_govbr_get_extra_scss()`.
* **New Transparent Gov.br Illustrations**: Add `login2.png` (connectivity) and three transparent PNG illustrations inspired by the Gov.br Design System (`education.png`, `community.png`, `digital.png`) under `pix/illustrations/login/`.
* **Login Page Background Color**: Add per-illustration default background colors (e.g. `#fff5dc` for `connectivity`, `#dbe8fb` for Gov.br blue illustrations) and an optional `login_bgcolor` color picker setting allowing administrators to override the login background color.
* **Legacy Login Arrangement Fix**: Target `#page` in `scss/signin.scss` and `lib.php` for Boost Union's legacy login arrangement so the illustration and background color are no longer hidden behind Boost Union's opaque `#page` gradient.
* **Default Favicon**: Add `pix/favicon.ico` (copied from `theme_boost_union`) so the site displays a default Moodle favicon instead of none when no custom favicon is configured.

## v1.0.3 (2026-12-06)

* **Fatal Error Navigation Footer**: Suppress the sticky navigation footer on fatal error pages in Moodle 5.3+ via `$this->page->set_show_navigation_footer(false)` (guarded with `method_exists()` for Moodle 5.0–5.2 compatibility).
* **Dependencies**: Update `theme_boost_union` minimum dependency in `version.php` from `2024041600` (Moodle 4.4) to `2025041400` (Moodle 5.0+).
* **Testing & CI**: Add PHPUnit unit tests for `theme_union_govbr\output\core_renderer` (`tests/core_renderer_test.php`) and install `moodle-theme_boost_union` in the GitHub Actions CI workflow before running checks.

## v1.0.2 (2026-12-03)

* **Template Escaping & URL Validation**: Properly escape admin-configured header/footer text and titles in `templates/barragovbr.mustache` and `templates/theme_boost/footer.mustache` (using `format_string(..., true, ['escape' => false])` with Mustache `{{ }}`), validate header and footer column URLs with `PARAM_URL`, and set `PARAM_TEXT` on `govbr_header_sign`.
* **Fatal Error Rendering**: Fix double HTML-escaping of fatal error messages in `export_fatal_error_context()`, and safely normalize/validate `continuelink` and `moreinfourl` with `{{ }}` escaping in `templates/fatal_error.mustache`.
* **Logo Caching & Query Optimization**: Use `theme_config::setting_file_url()` for `footer_logo`, pass `theme_get_revision()` for `footer_custom_signature_logo`, and cache resolved logo URLs per request to avoid duplicate file queries.
* **Footer Layout & Drawers**: Fix full-width footer alignment when left/right drawers are open in `scss/footer.scss`, and remove unused CSS properties across `scss/footer.scss`, `scss/inputs.scss`, and `scss/menu.scss`.

## v1.0.1 (2026-10-12)

* **Font Bundling**: Bundle Rawline webfonts locally (WOFF2 and WOFF formats) under SIL Open Font License 1.1 instead of loading from external CDN (`fonts.cdnfonts.com`), adhering to strict CSP and privacy standards, resolves #2.
* **Third-Party Libraries**: Add `thirdpartylibs.xml` documenting the Rawline font family, licensing, and upstream repository.
* **SCSS Callbacks Chaining**: Chain Boost Union's `theme_boost_union_get_pre_scss()` and `theme_boost_union_get_extra_scss()` callbacks in `lib.php` and use `require` for Boost Union `config.php`, ensuring full inheritance of Boost Union settings (custom SCSS, brand colors, flavours, login arrangements).
* **Localization**: Translate fatal error debug labels ('Debug info:', 'Stack trace:', and 'Output buffer:') using language strings and Mustache `{{#str}}` helpers in `templates/fatal_error.mustache`.
* **Settings**: Set default state of Barra Gov.br (`enablebarragovbr`) to disabled (`0`), updating documentation and conditional rendering accordingly.

## v1.0.0 (2026-09-17)

* Initial stable release for Moodle 5.0+.
* Gov.br Design System visual identity integration for Boost Union.
* Support for top Gov.br Bar (`Barra Gov.br`), institutional footer, custom error pages (403, 404, 500), and design tokens.


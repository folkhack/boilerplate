# Boilerplate

A sane Bootstrap 5 WordPress parent theme.

Boilerplate is a classic WordPress theme foundation with a modern asset pipeline. It keeps WordPress templates, hooks, menus, sidebars, comments, and child-theme overrides familiar while using Bootstrap 5, SASS, Vite, Fancybox, Bootstrap Icons, Open Sans, and a configurable light/dark color system.

https://wp-boilerplate.folkhack.com

![Theme Screenshot](screenshot.png)

---

## Contents

- [Requirements](#requirements)
- [Install](#install)
- [Build Commands](#build-commands)
- [Compiled Output](#compiled-output)
- [Theme Architecture](#theme-architecture)
- [Configuration](#configuration)
- [Parent / Child Theme Strategy](#parent--child-theme-strategy)
- [Styling System](#styling-system)
- [JavaScript](#javascript)
- [Navigation](#navigation)
- [Layout](#layout)
- [Templates](#templates)
- [Media](#media)
- [Search, Archives, and Excerpts](#search-archives-and-excerpts)
- [Comments](#comments)
- [Social Sharing](#social-sharing)
- [Performance / Cleanup](#performance--cleanup)
- [Validation](#validation)
- [Documentation Map](#documentation-map)

---

## Requirements

- WordPress
- PHP CLI for local syntax checks
- Node.js 22+
- npm
- Debian 12 or equivalent Linux environment recommended

The theme metadata lives in [`style.css`](style.css). PHP dependency metadata lives in [`composer.json`](composer.json).

---

## Install

From the theme root:

```bash
npm install
```

Then build the assets:

```bash
npm run build
```

Activate the theme from WordPress, or activate a child theme that uses Boilerplate as its parent.

---

## Build Commands

Build scripts are defined in [`package.json`](package.json).

| Command               | Purpose                                                                     |
| --------------------- | --------------------------------------------------------------------------- |
| `npm run build`       | Production build with install/font asset copying enabled.                   |
| `npm run build:dev`   | Development build with sourcemaps and install/font asset copying enabled.   |
| `npm run compile`     | Production compile without install/font asset copying.                      |
| `npm run compile:dev` | Development compile with sourcemaps and without install/font asset copying. |
| `npm run watch`       | Development watch mode with sourcemaps and build-error beep enabled.        |

Use the current `package.json` scripts as the source of truth.

---

## Compiled Output

The Vite config lives in [`vite.config.mjs`](vite.config.mjs). Custom SASS sourcemap support lives in [`vite.plugin.sass_sourcemap.mjs`](vite.plugin.sass_sourcemap.mjs).

Compiled assets are written under `dist/`:

| Output                       | Source                                               |
| ---------------------------- | ---------------------------------------------------- |
| `dist/js/theme.js`           | [`assets/js/main.js`](assets/js/main.js)                            |
| `dist/css/theme.css`         | [`assets/sass/theme.scss`](assets/sass/theme.scss)                       |
| `dist/css/admin.css`         | [`assets/sass/admin.scss`](assets/sass/admin.scss)                       |
| `dist/css/editor.css`        | [`assets/sass/editor.scss`](assets/sass/editor.scss)                      |
| `dist/font/bootstrap_icons/` | `bootstrap-icons` font files copied by Vite          |
| `dist/font/open_sans/`       | `opensans-npm-webfont` font files copied by Vite     |

Build output is ignored in this repo via [`.gitignore`](.gitignore). Generate it locally, deploy it as needed, and avoid editing compiled `dist/` files by hand.

---

## Theme Architecture

Theme bootstrap starts in [`functions.php`](functions.php). It loads configuration first, then the main theme subsystems:

- [`config.php`](config.php) - theme constants and feature flags
- [`lib/wordpress_setup.php`](lib/wordpress_setup.php) - WordPress setup, cleanup, theme supports, helpers
- [`lib/utilities.php`](lib/utilities.php) - general helpers
- [`lib/sharing.php`](lib/sharing.php) - social sharing registry/rendering
- [`lib/color_mode.php`](lib/color_mode.php) - early color-mode configuration/state
- [`lib/navbar_special_items.php`](lib/navbar_special_items.php) - admin-placeable navbar controls
- [`lib/js_css_enqueue.php`](lib/js_css_enqueue.php) - front-end/admin/editor asset loading
- [`lib/bootstrap_navwalker.php`](lib/bootstrap_navwalker.php) - Bootstrap 5 menu walker
- [`lib/bootstrap_loop_pagination.php`](lib/bootstrap_loop_pagination.php) - Bootstrap-compatible pagination
- [`lib/image_sizes.php`](lib/image_sizes.php) - custom image sizes
- [`lib/menus.php`](lib/menus.php) - registered menu locations
- [`lib/widgets.php`](lib/widgets.php) - widget/sidebar registration
- [`lib/comments.php`](lib/comments.php) - comment helpers/output behavior
- [`lib/breadcrumbs.php`](lib/breadcrumbs.php) - breadcrumb generation
- [`lib/smart_excerpt.php`](lib/smart_excerpt.php) - Gutenberg/shortcode-aware excerpts

---

## Configuration

The primary PHP configuration file is [`config.php`](config.php).

Use it for theme-level defaults and feature flags, including:

- build/version constants
- text domain
- WordPress cleanup behavior
- search minimum length and search result badges
- image sizing/quality
- Fancybox enable/disable
- color mode behavior
- navbar behavior
- header/footer/asides
- breadcrumbs
- excerpt behavior
- post/page meta
- comments
- social sharing

Child themes can provide their own `config.php` before the parent fallback is loaded.

---

## Parent / Child Theme Strategy

Boilerplate is designed to be used as a parent theme.

The parent theme should own reusable systems:

- PHP helpers and hooks
- core templates
- layout partials
- Bootstrap integration
- SASS defaults
- JavaScript behavior
- comments/search/archive/media support

Child themes should own project-specific work:

- branding
- template overrides
- project config
- SASS variable overrides
- custom assets
- client-specific behavior

Functions intended to be replaceable use the standard `function_exists()` pattern. Prefer hooks/configuration first, function overrides second, and full template overrides only when markup needs to change.

---

## Styling System

Main SASS entrypoint:

- [`assets/sass/theme.scss`](assets/sass/theme.scss)

Core styling files:

- [`assets/sass/parent_theme/functions.scss`](assets/sass/parent_theme/functions.scss) - `ru()` rhythm-unit helper
- [`assets/sass/parent_theme/variables.scss`](assets/sass/parent_theme/variables.scss) - parent theme design tokens
- [`assets/sass/parent_theme/bootstrap/variables.scss`](assets/sass/parent_theme/bootstrap/variables.scss) - Bootstrap 5 compile-time variable overrides
- [`assets/sass/parent_theme/bootstrap/overrides.scss`](assets/sass/parent_theme/bootstrap/overrides.scss) - runtime Bootstrap/theme alignment
- [`assets/sass/parent_theme/color_mode.scss`](assets/sass/parent_theme/color_mode.scss) - light/dark CSS custom properties
- [`assets/sass/parent_theme/global.scss`](assets/sass/parent_theme/global.scss) - global element/default behavior

The theme uses a rhythm-unit helper:

```scss
margin: 0 0 ru( 1 );
padding: ru( 0.5 );
```

The active color system is exposed through CSS custom properties such as:

- `--bp-body-bg-color`
- `--bp-body-color`
- `--bp-theme-border-color`
- `--bp-link-color`
- `--bp-button-bg-color`
- `--bp-input-bg-color`

Use the tokens instead of hardcoding component colors.

---

## JavaScript

Main JavaScript entrypoint:

- [`assets/js/main.js`](assets/js/main.js)

Imported modules:

- [`assets/js/fancybox.js`](assets/js/fancybox.js) - WordPress gallery/lightbox preparation
- [`assets/js/lazy.js`](assets/js/lazy.js) - `.lazy` image support
- [`assets/js/color_mode.js`](assets/js/color_mode.js) - system/light/dark mode resolution and toggles
- [`assets/js/theme.js`](assets/js/theme.js) - asides, sticky navbar, hash/admin-bar compensation
- [`assets/js/sharing.js`](assets/js/sharing.js) - copy-link and native share support
- [`assets/js/wordpress.js`](assets/js/wordpress.js) - comment reply/hash behavior

Bootstrap 5 is imported through `bootstrap/dist/js/bootstrap.bundle.js` from the same entrypoint.

---

## Navigation

Navigation is WordPress-native and Bootstrap-aware.

Primary files:

- [`lib/menus.php`](lib/menus.php)
- [`lib/bootstrap_navwalker.php`](lib/bootstrap_navwalker.php)
- [`lib/navbar_special_items.php`](lib/navbar_special_items.php)
- [`partials/layout/navbar.php`](partials/layout/navbar.php)
- [`partials/layout/navbar_search.php`](partials/layout/navbar_search.php)
- [`assets/sass/parent_theme/layout/navbar.scss`](assets/sass/parent_theme/layout/navbar.scss)

Registered menu locations:

- `bp-navbar-left`
- `bp-navbar-right`

Special WordPress Custom Link URLs:

```text
#bp-color-mode-toggle
#bp-color-mode-toggle-with-text
#bp-navbar-search
#bp-navbar-search-with-text
```

These are converted into theme controls by [`lib/navbar_special_items.php`](lib/navbar_special_items.php).

---

## Layout

Primary layout files:

- [`header.php`](header.php)
- [`footer.php`](footer.php)
- [`sidebar.php`](sidebar.php)
- [`partials/layout/top.php`](partials/layout/top.php)
- [`partials/layout/bottom.php`](partials/layout/bottom.php)
- [`partials/layout/head.php`](partials/layout/head.php)
- [`partials/layout/navbar.php`](partials/layout/navbar.php)

Layout SASS:

- [`assets/sass/parent_theme/layout/layout.scss`](assets/sass/parent_theme/layout/layout.scss)
- [`assets/sass/parent_theme/layout/header.scss`](assets/sass/parent_theme/layout/header.scss)
- [`assets/sass/parent_theme/layout/footer.scss`](assets/sass/parent_theme/layout/footer.scss)
- [`assets/sass/parent_theme/layout/navbar.scss`](assets/sass/parent_theme/layout/navbar.scss)
- [`assets/sass/parent_theme/layout/asides.scss`](assets/sass/parent_theme/layout/asides.scss)
- [`assets/sass/parent_theme/layout/typography.scss`](assets/sass/parent_theme/layout/typography.scss)

Responsive aside and sticky-navbar behavior is handled in [`assets/js/theme.js`](assets/js/theme.js).

---

## Templates

Boilerplate uses normal WordPress PHP templates. No Twig, Blade, or custom routing layer.

Core templates:

- [`page.php`](page.php)
- [`single.php`](single.php)
- [`archive.php`](archive.php)
- [`category.php`](category.php)
- [`tag.php`](tag.php)
- [`author.php`](author.php)
- [`search.php`](search.php)
- [`404.php`](404.php)

Post partials:

- [`partials/posts/loop.php`](partials/posts/loop.php)
- [`partials/posts/article.php`](partials/posts/article.php)
- [`partials/posts/article_single.php`](partials/posts/article_single.php)
- [`partials/posts/article_summary.php`](partials/posts/article_summary.php)
- [`partials/posts/meta_author_time.php`](partials/posts/meta_author_time.php)
- [`partials/posts/meta_categories.php`](partials/posts/meta_categories.php)
- [`partials/posts/meta_comments.php`](partials/posts/meta_comments.php)
- [`partials/posts/meta_reading_estimate.php`](partials/posts/meta_reading_estimate.php)
- [`partials/posts/meta_tags.php`](partials/posts/meta_tags.php)
- [`partials/posts/page_links.php`](partials/posts/page_links.php)
- [`partials/posts/password.php`](partials/posts/password.php)
- [`partials/posts/tools.php`](partials/posts/tools.php)

Keep templates boring and predictable. Reuse partials instead of duplicating loop, summary, or layout markup.

---

## Media

Media support includes Fancybox galleries/lightboxes, caption extraction, image alignment cleanup, media player styling, and lazy-loading support.

Primary files:

- [`assets/js/fancybox.js`](assets/js/fancybox.js)
- [`assets/js/lazy.js`](assets/js/lazy.js)
- [`assets/sass/parent_theme/media.scss`](assets/sass/parent_theme/media.scss)
- [`assets/sass/parent_theme/images.scss`](assets/sass/parent_theme/images.scss)

Fancybox can be toggled through `BP_FANCYBOX_ENABLED` in [`config.php`](config.php).

---

## Search, Archives, and Excerpts

Search/archive behavior is split across normal WordPress templates and reusable post partials.

Primary files:

- [`search.php`](search.php)
- [`searchform.php`](searchform.php)
- [`archive.php`](archive.php)
- [`category.php`](category.php)
- [`tag.php`](tag.php)
- [`author.php`](author.php)
- [`partials/posts/loop.php`](partials/posts/loop.php)
- [`partials/posts/article_summary.php`](partials/posts/article_summary.php)
- [`lib/smart_excerpt.php`](lib/smart_excerpt.php)

Relevant config:

- `BP_MIN_SEARCH_CHARS`
- `BP_SEARCH_POST_TYPE_BADGES_ENABLED`
- `BP_EXCERPT_LENGTH`
- `BP_EXCERPT_ENDING`

---

## Comments

Comment output is split into template partials and helper functions.

Primary files:

- [`comments.php`](comments.php)
- [`lib/comments.php`](lib/comments.php)
- [`partials/comments/form.php`](partials/comments/form.php)
- [`partials/comments/list.php`](partials/comments/list.php)
- [`partials/comments/comment.php`](partials/comments/comment.php)
- [`partials/comments/alert_disabled.php`](partials/comments/alert_disabled.php)
- [`partials/comments/alert_moderation.php`](partials/comments/alert_moderation.php)
- [`assets/js/wordpress.js`](assets/js/wordpress.js)
- [`assets/sass/parent_theme/comments/`](assets/sass/parent_theme/comments/)

Relevant config:

- `BP_COMMENTS_ENABLED`
- `BP_POST_COMMENTS_ENABLED`
- `BP_PAGE_COMMENTS_ENABLED`
- `BP_COMMENT_GRAVATAR_ENABLED`
- `BP_COMMENTS_ALLOWED_TAGS_AND_ATTRS`

---

## Social Sharing

Social sharing is configured in [`config.php`](config.php) through `BP_SHARING_SERVICES`.

Primary files:

- [`lib/sharing.php`](lib/sharing.php)
- [`partials/posts/tools.php`](partials/posts/tools.php)
- [`assets/js/sharing.js`](assets/js/sharing.js)
- [`assets/sass/parent_theme/posts/social_sharing.scss`](assets/sass/parent_theme/posts/social_sharing.scss)

Supported sharing service types:

- `link`
- `email`
- `copy`
- `native`

Platform colors are emitted as scoped CSS custom properties on rendered share links. SASS owns layout, spacing, transition, focus, and responsive behavior.

---

## Performance / Cleanup

Performance and cleanup behavior is handled mostly in PHP setup and the Vite build.

Primary files:

- [`lib/wordpress_setup.php`](lib/wordpress_setup.php)
- [`assets/js/lazy.js`](assets/js/lazy.js)
- [`vite.config.mjs`](vite.config.mjs)
- [`package.json`](package.json)

Relevant behavior:

- WordPress emoji support can be disabled.
- oEmbed behavior can be enabled/disabled.
- unnecessary WordPress head output is removed where configured.
- production JS/CSS is minified by Vite.
- Bootstrap Icons and Open Sans font assets are copied by Vite.
- `.lazy` images use `IntersectionObserver` with fallback behavior.

---

## Header image attribution

Photo by [Olia Bondarenko](https://unsplash.com/photos/green-leaf-lhPLeHgox9Q?utm_source=unsplash&utm_medium=referral&utm_content=creditCopyText)

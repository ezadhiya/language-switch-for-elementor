# Language Switch for Elementor

An Elementor widget that switches a page between languages by showing and hiding sections tagged with CSS classes. Built for bilingual (EN / 中文) sites, works with any number of languages.

## Features

- Two or more languages, fully configurable from the Elementor panel
- Remembers the visitor's choice across pages and visits
- Open a page in a specific language with `?lang=zh`
- Updates the `<html lang>` attribute for correct fonts and screen reader pronunciation
- No flash of other-language content on page load
- Multiple switches on one page stay in sync (e.g. desktop header + mobile menu)
- Style controls for colors (normal / hover / active), typography, padding, radius, border and shadow
- Fires an `lsfe:change` event for integrations

## When to use this plugin

### Pros

**Easy to use**
- **No translation plugin needed.** Tag sections with `lang-en` / `lang-zh` and drop in the widget. No separate pages or WordPress language setup.
- **Full design control per language.** Each language can have its own layout, images and text length, which helps when one language runs much shorter than another (e.g. Chinese vs English).
- **Editor-friendly.** All languages stay visible in the Elementor editor, so they're easy to edit and compare.
- **Configured from the panel.** Button text, colors, sizes and behaviour can all be changed without touching code.

**Visitor experience**
- **Instant switching**, with no page reload.
- **No flash** of other-language content on page load.
- **Remembers the visitor's choice** across pages and return visits.
- **Shareable language links** with `?lang=zh`.

**Technical**
- **Lightweight:** about 6 KB of JavaScript, no external libraries, no database tables, no third-party services.
- **Universal:** supports more than two languages, works with any theme, and multiple switches on one page stay in sync.
- **Integration-ready** through the `lsfe:change` event (e.g. for a section navigation rail).
- **Free and yours to modify** under the GPL, with no subscription fees.

### Cons

**SEO**
- **One URL for all languages.** Non-default languages (e.g. Chinese) are unlikely to rank on their own for searches in that language, and hreflang can't be used.
- **SEO audit tools may flag issues** such as multiple H1s, doubled word counts and mixed languages.
- **Title and meta description stay in one language**, including the browser tab title and search result snippet.

**Maintenance**
- **Content is edited once per language.** Every change has to be repeated in each language copy, so versions can drift out of sync.
- **Class naming takes discipline.** A section without a language class shows in every language.

**Performance**
- **All languages load at once.** The page HTML gets heavier, especially with many languages or large images in each copy.

**Limited scope**
- **Only tagged content switches.** WordPress menus, form messages, popups and WooCommerce pages don't change unless they're built in Elementor and tagged with a language class.
- **Not a full multilingual system.** There's no translation management, machine translation, per-language URLs or per-language sitemaps.
- **Relies on JavaScript.** Optimisation plugins that delay JavaScript need "lsfe" excluded to avoid a flash on load. With JavaScript disabled, all languages show at once.

### Summary

**A good fit for** landing pages, company or personal profiles, event pages and small bilingual sites, where per-language design matters and per-language SEO isn't a priority.

**Not the right tool for** large multi-page sites, blogs, online stores, or any site that needs to rank separately in each language. For those, a multilingual plugin with per-language URLs, such as Polylang or WPML, is a better choice.

## Requirements

- WordPress 5.8+
- PHP 7.4+
- Elementor 3.5+

## Installation

1. Download the latest `.zip` from the [Releases](../../releases) page.
2. In WordPress go to **Plugins → Add New → Upload Plugin**, choose the zip, then **Install** and **Activate**.
3. In Elementor, search for the **Language Switch** widget and drag it into place.

## Usage

Tag each language-specific section or element in **Advanced → CSS Classes**:

| Content | Class |
|---|---|
| English | `lang-en` |
| Chinese | `lang-zh` |

Content without a language class is shown in every language. Place at least one switch in the header: the language is applied where the widget sits, so a switch placed only lower on the page (footer, popup, off-canvas menu) can't prevent a flash of the other language on load. Class names and languages can be changed in the widget's **Content → Languages** settings.

## For developers

```js
document.addEventListener('lsfe:change', function (e) {
  console.log(e.detail.lang, e.detail.previous);
});
```

The active language is also exposed as `<html data-lsfe-lang="zh">` and `window.lsfeCore.current`. The saved choice is stored in `localStorage` under `lsfe_lang`.

## License

GPL-2.0-or-later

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

Content without a language class is shown in every language. Class names and languages can be changed in the widget's **Content → Languages** settings.

## For developers

```js
document.addEventListener('lsfe:change', function (e) {
  console.log(e.detail.lang, e.detail.previous);
});
```

The active language is also exposed as `<html data-lsfe-lang="zh">` and `window.lsfeCore.current`. The saved choice is stored in `localStorage` under `lsfe_lang`.

## License

GPL-2.0-or-later

=== Language Switch for Elementor ===
Contributors: ezadhiya
Tags: elementor, language, bilingual, language switcher, multilingual
Requires at least: 5.8
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

An Elementor widget that switches a page between languages by showing and hiding sections tagged with CSS classes.

== Description ==

Build each language version of a section in Elementor, tag it with a class (lang-en, lang-zh, ...), and drop the Language Switch widget into your header. Clicking a button shows that language and hides the others.

* Two or more languages, fully configurable
* Remembers the visitor's choice across pages and visits
* Open a page in a given language with ?lang=zh
* Updates the <html lang> attribute
* No flash of other-language content on page load
* Multiple switches on one page stay in sync (desktop header + mobile menu)
* Full style controls: colors (normal / hover / active), typography, padding, radius, border, shadow
* Fires an lsfe:change event for integrations

== Installation ==

1. Plugins > Add New > Upload Plugin, choose the .zip file, Install, Activate.
2. In Elementor, search for the "Language Switch" widget and drag it into place.
3. On each language-specific section, add a class in Advanced > CSS Classes:
   English content: lang-en
   Chinese content: lang-zh
   Content without a language class is shown in every language.

== Frequently Asked Questions ==

= Why can I see every language in the Elementor editor? =
By design, so you can edit all versions. Turn on "Apply in editor" in the widget settings to preview a single language.

= Some content flashes in the wrong language when the page loads =
If you use an optimisation plugin that delays JavaScript (e.g. WP Rocket "Delay JavaScript execution"), exclude "lsfe" from delaying.
Also make sure at least one switch is in the header. The language is applied where the widget sits, so a switch placed only in the footer, a popup or an off-canvas menu runs too late to prevent the flash.

= Can I add a third language? =
Yes. Add an item in Content > Languages with its own code and content class.

== For developers ==

document.addEventListener('lsfe:change', function (e) {
  e.detail.lang;      // new language code, e.g. "zh"
  e.detail.previous;  // previous language code
});

The active language is also available as <html data-lsfe-lang="zh"> and window.lsfeCore.current.
The saved choice is stored in localStorage under the key "lsfe_lang".

== Changelog ==

= 1.0.1 =
* Fix: a language opened with ?lang= is now remembered on the next page.
* Fix: switching language on a ?lang= link now updates the link, so a reload keeps the new choice.
* Fix: the active button is correct right away on page load.
* Fix: click handler was attached twice.
* Docs: place at least one switch in the header to avoid a flash on load.

= 1.0.0 =
* Initial release.

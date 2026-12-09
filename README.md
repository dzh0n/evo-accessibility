# Evo Accessibility

A lightweight Evolution CMS plugin for [BVI](https://github.com/veks/button-visually-impaired-javascript).

- Event: `OnWebPagePrerender`
- Injects local CSS and JS into public HTML pages.
- Creates a floating trigger button if `.bvi-open` is not present in the template.
- Initializes `new isvek.Bvi({target: '.bvi-open', lang: 'ru-RU'})`.
- No CDN, jQuery or additional PHP dependencies.

## Layout

```
assets/plugins/evoaccessibility/
  plugin.php
  css/bvi.min.css
  css/evo-accessibility.css
  js/bvi.min.js
  js/init.js
  LICENSE.md
install/assets/plugins/EvoAccessibility.tpl
```

## Installation through Extras

Use the release attachment **evo-accessibility-extras.zip** (NOT GitHub's automatic source archive). Its archive root contains `assets/` and `install/`, and the classic plugin template describes its event subscription.

Import via an Extras installer that supports classic Evolution CMS asset bundles. Verify that `EvoAccessibility` is enabled and subscribed to `OnWebPagePrerender`. Clear site cache.

If the ZIP installer does not support importing plugin templates, copy `assets/plugins/evoaccessibility/` to the site, and create the plugin manually from `install/assets/plugins/EvoAccessibility.tpl` with the same event.

A site template may supply its own trigger with `class="bvi-open"`; if absent, the JS adds a fixed button.

## Notes

The injector only modifies full HTML with `<html>` and `</body>`. It appends CSS to `<head>` and scripts before `</body>`. Strict CSP configurations may require changes. This plugin does not by itself guarantee WCAG conformity of the host site.

## License

MIT. Includes upstream BVI 2.0.0 browser builds from `dist/css/bvi.min.css` and `dist/js/bvi.min.js` (Copyright 2014-2026 bvi.isvek.ru, MIT). See `assets/plugins/evoaccessibility/LICENSE.md`.

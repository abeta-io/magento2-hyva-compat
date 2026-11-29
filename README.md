This repository contains the module that enables Abeta support for Hyvä.
This module has a dependency on the Abeta Magento 2 module.

It only needs the Hyvä theme module: `Hyva_CompatModuleFallback` is not required.
The Hyvä template is only used on websites with a Hyvä theme, so websites with a Luma theme
in the same installation keep the default Abeta template.

## Installation


1. Install the module using composer:

```bash
composer require abeta-io/magento2-hyva
```

2. Enable the module:

```bash
bin/magento module:enable Abeta_HyvaPunchOut 
```

3. Upgrade the database:

```bash
bin/magento setup:upgrade
```

4. Let Hyvä know about the new module:

```bash
php bin/magento hyva:config:generate
```

5. Generate the CSS files:

```bash
npm --prefix app/design/frontend/<Vendor>/<Theme>/web/tailwind ci
npm --prefix app/design/frontend/<Vendor>/<Theme>/web/tailwind run build-prod
```

## Missing styles? (Tailwind v3 themes)

Themes on Tailwind v4 pick up this module through `app/etc/hyva-themes.json` (step 4).
For Tailwind v3 themes:

Make sure that PostCSS uses the `postcssImportHyvaModules` plugin in your theme:

1. Go to your theme folder: `app/design/frontend/<Vendor>/<Theme>/web/tailwind`
2. Install the module:
```bash
npm install --save-dev @hyva-themes/hyva-modules
```
3. Open your `postcss.config.js` and add this as the first line:
```js
const { postcssImportHyvaModules } = require("@hyva-themes/hyva-modules");
```
4. Make sure the plugin is includes in the plugins list:
```js
module.exports = {
    plugins: [
        postcssImportHyvaModules,
        // ...
    ],
};
```

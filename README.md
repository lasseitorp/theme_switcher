# Theme Switcher

A Drupal 11 module with a block that switches the site between a light and a dark theme: a switch, or a round toggle button, in a glass or a flat look.

- Until the visitor chooses, the theme follows their system setting (`prefers-color-scheme`), and changes with it.
- The visitor's choice is stored in their browser (`localStorage`) and applies on every page, before the first paint, so the wrong theme never flashes.
- Choosing the theme the system already has clears the choice, so the site follows the system again.
- The control is a button named "Dark mode". The switch is a `role="switch"` that is checked when dark; the toggle is a toggle button that is pressed when dark.

The module only tells your stylesheets which theme is in use. Your theme supplies the dark colors.

## Install

```sh
composer config repositories.theme_switcher vcs git@github.com:lasseitorp/theme_switcher.git
composer require lasseitorp/theme_switcher
drush en theme_switcher
```

Then place the **Theme switcher** block in any region, or in a layout with Layout Builder. Its title is hidden by default.

## Settings

Configuration › User interface › Theme switcher (`/admin/config/user-interface/theme-switcher`).

| Setting | Values | Default |
| --- | --- | --- |
| Stylesheets (`mode`) | `css` or `tailwind` | `css` |
| Type (`type`) | `switch` or `toggle` | `switch` |
| Look (`style`) | `glass` or `flat` | `glass` |

- **Switch:** a track with the sun and the moon, and a knob that slides over the theme in use.
- **Toggle:** a round button with the sun or the moon, for the theme in use. A click changes the icon in place.
- **Glass:** see-through, with a soft shine. **Flat:** solid colors.

### CSS

`data-theme="dark"` or `data-theme="light"` is set on `<html>` only when the visitor has chosen. Without it, follow the system:

```css
:root[data-theme='dark'] {
  --color-text: #eee;
  --color-background: #111;
}

@media (prefers-color-scheme: dark) {
  :root:not([data-theme='light']) {
    --color-text: #eee;
    --color-background: #111;
  }
}
```

### `color-scheme`

The module doesn't set `color-scheme`: a theme without dark styles would get the browser's dark background behind its dark text. Once your theme has dark styles, declare it, so native controls, scrollbars and `light-dark()` follow the theme in use:

```css
:root {
  color-scheme: light;
}

:root[data-theme-switcher='dark'] {
  color-scheme: dark;
}
```

`data-theme-switcher` is set in both modes, before the first paint.

### Tailwind

The `dark` class is set on `<html>` whenever the theme is dark, whether the visitor chose it or the system did. Tailwind's `dark:` variant follows the system by default, so point it at the class in your main stylesheet:

```css
@import 'tailwindcss';
@custom-variant dark (&:where(.dark, .dark *));
```

## What the module sets on `<html>`

| | When |
| --- | --- |
| `data-theme-switcher="dark"` or `"light"` | Always: the theme in use. Works in both modes. |
| `data-theme="dark"` or `"light"` | CSS mode, when the visitor has chosen. |
| class `dark` | Tailwind mode, whenever the theme is dark. |

None of this happens in the admin theme.

The theme can change after page load without a reload: the visitor clicks, the system setting changes, or another tab makes a choice. Scripts can listen for it:

```js
document.addEventListener('themeswitcher:change', (event) => {
  // event.detail.theme: 'dark' or 'light'
  // event.detail.chosen: true when the visitor chose, false when it follows the system
});
```

## Theming the switch

Override `templates/theme-switcher.html.twig` in your theme. Variables: `type` (`switch` or `toggle`), `style` (`glass` or `flat`) and `attributes`.

- The script relies on the class `theme-switcher` on the button. It sets `aria-checked` on a button with `role="switch"`, and `aria-pressed` on any other.
- The button has the classes `theme-switcher--switch` or `theme-switcher--toggle`, and `theme-switcher--glass` or `theme-switcher--flat`.
- Inside it: `theme-switcher__knob` (switch only), `theme-switcher__icon--sun` and `theme-switcher__icon--moon`.

To render the switch from a template without the block:

```twig
{{ {'#theme': 'theme_switcher'} }}
{{ {'#theme': 'theme_switcher', '#type': 'toggle', '#style': 'flat'} }}
```

`css/theme-switcher.css` takes these custom properties. Set them on `.theme-switcher`, or on `.theme-switcher--glass` / `.theme-switcher--flat` for one style:

| Property | Default |
| --- | --- |
| `--theme-switcher-cell` | `42px`, the width of each half |
| `--theme-switcher-height` | `44px`, the switch |
| `--theme-switcher-size` | `44px`, the toggle's width and height |
| `--theme-switcher-pad` | `4px`, around the knob |
| `--theme-switcher-icon` | `18px` |
| `--theme-switcher-color` | `currentcolor`, the icons |
| `--theme-switcher-focus` | `currentcolor`, the focus ring |
| `--theme-switcher-well`, `--theme-switcher-well-shadow` | The track |
| `--theme-switcher-knob`, `--theme-switcher-knob-hover`, `--theme-switcher-knob-shadow` | The knob, and the toggle button |

For dark values, use `:root[data-theme-switcher='dark'] .theme-switcher`.

## License

GPL-2.0-or-later. See [LICENSE.txt](LICENSE.txt).

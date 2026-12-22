/**
 * @file
 * Light and dark theme switch.
 *
 * The theme follows the system setting until the visitor chooses. The choice
 * is stored in localStorage, and the script in <head> (ThemeSwitcherHooks)
 * applies it before the first paint. Choosing the theme the system already
 * has clears the choice, so the page follows the system again.
 *
 * On <html>:
 * - data-theme-switcher: the theme in use, 'dark' or 'light', always.
 * - style.colorScheme: the visitor's choice, so native controls follow it.
 * - CSS mode: data-theme, the visitor's choice only.
 * - Tailwind mode: the `dark` class whenever the theme is dark.
 *
 * Fires `themeswitcher:change` on document with detail { theme, chosen }.
 */
(function (Drupal, drupalSettings, once) {
  const settings = drupalSettings.themeSwitcher || {};
  const KEY = settings.storageKey || 'theme-switcher';
  const tailwind = settings.mode === 'tailwind';
  const root = document.documentElement;
  const os = window.matchMedia('(prefers-color-scheme: dark)');

  const read = () => {
    try {
      const value = localStorage.getItem(KEY);
      return value === 'dark' || value === 'light' ? value : null;
    } catch (e) {
      return null;
    }
  };

  // Kept here too, so a choice lasts for the page in private mode.
  let choice = read();

  const system = () => (os.matches ? 'dark' : 'light');
  const current = () => choice || system();

  // Keep in step with the script in ThemeSwitcherHooks::headScript().
  const apply = () => {
    const theme = current();
    root.setAttribute('data-theme-switcher', theme);
    root.style.colorScheme = choice || '';
    if (tailwind) {
      root.classList.toggle('dark', theme === 'dark');
    } else if (choice) {
      root.setAttribute('data-theme', choice);
    } else {
      root.removeAttribute('data-theme');
    }
    // A switch is checked when dark, a toggle is pressed.
    document.querySelectorAll('.theme-switcher').forEach((button) => {
      const state = button.getAttribute('role') === 'switch' ? 'aria-checked' : 'aria-pressed';
      button.setAttribute(state, String(theme === 'dark'));
    });
  };

  const changed = () => {
    apply();
    document.dispatchEvent(
      new CustomEvent('themeswitcher:change', {
        detail: { theme: current(), chosen: choice !== null },
      }),
    );
  };

  const choose = (theme) => {
    choice = theme === system() ? null : theme;
    try {
      if (choice) {
        localStorage.setItem(KEY, choice);
      } else {
        localStorage.removeItem(KEY);
      }
    } catch (e) {
      // Private mode: the choice lasts for this page only.
    }
    changed();
  };

  os.addEventListener('change', changed);

  // A choice made in another tab.
  window.addEventListener('storage', (event) => {
    if (event.key === KEY || event.key === null) {
      choice = read();
      changed();
    }
  });

  Drupal.behaviors.themeSwitcher = {
    attach(context) {
      once('theme-switcher', '.theme-switcher', context).forEach((button) => {
        button.addEventListener('click', () => {
          choose(current() === 'dark' ? 'light' : 'dark');
        });
      });
      apply();
    },
  };
})(Drupal, drupalSettings, once);

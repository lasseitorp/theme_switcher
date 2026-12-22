<?php

declare(strict_types=1);

namespace Drupal\theme_switcher\Hook;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Markup;
use Drupal\Core\Theme\ThemeManagerInterface;

/**
 * Applies the visitor's theme before the first paint, and renders the switch.
 */
final class ThemeSwitcherHooks {

  /**
   * The localStorage key that holds the visitor's choice.
   */
  public const STORAGE_KEY = 'theme-switcher';

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly ThemeManagerInterface $themeManager,
  ) {}

  /**
   * Implements hook_theme().
   */
  #[Hook('theme')]
  public function theme(): array {
    return [
      'theme_switcher' => [
        'variables' => [
          'type' => NULL,
          'style' => NULL,
          'attributes' => [],
        ],
      ],
    ];
  }

  /**
   * Implements hook_preprocess_HOOK() for theme_switcher.
   *
   * A theme that renders the switch itself gets the configured type and
   * style, unless it gives its own.
   */
  #[Hook('preprocess_theme_switcher')]
  public function preprocessThemeSwitcher(array &$variables): void {
    $config = $this->configFactory->get('theme_switcher.settings');
    if (!in_array($variables['type'], ['switch', 'toggle'], TRUE)) {
      $variables['type'] = $config->get('type') === 'toggle' ? 'toggle' : 'switch';
    }
    if (!in_array($variables['style'], ['glass', 'flat'], TRUE)) {
      $variables['style'] = $config->get('style') === 'flat' ? 'flat' : 'glass';
    }
    CacheableMetadata::createFromRenderArray($variables)
      ->addCacheableDependency($config)
      ->applyTo($variables);
  }

  /**
   * Implements hook_page_attachments().
   *
   * Adds, outside the admin theme, a script at the top of <head> that applies
   * a stored choice before the first paint, so the wrong theme never flashes,
   * and the library that keeps every switch on the page in step.
   */
  #[Hook('page_attachments')]
  public function pageAttachments(array &$attachments): void {
    $config = $this->configFactory->get('theme_switcher.settings');
    $system = $this->configFactory->get('system.theme');
    CacheableMetadata::createFromRenderArray($attachments)
      ->addCacheableDependency($config)
      ->addCacheableDependency($system)
      ->addCacheContexts(['theme'])
      ->applyTo($attachments);

    $admin = $system->get('admin');
    if ($admin && $this->themeManager->getActiveTheme()->getName() === $admin) {
      return;
    }

    $mode = $config->get('mode') === 'tailwind' ? 'tailwind' : 'css';
    $attachments['#attached']['html_head'][] = [
      [
        '#tag' => 'meta',
        '#attributes' => ['name' => 'color-scheme', 'content' => 'light dark'],
        '#weight' => -1001,
      ],
      'theme_switcher_color_scheme',
    ];
    $attachments['#attached']['html_head'][] = [
      [
        '#tag' => 'script',
        '#value' => Markup::create(self::headScript($mode)),
        '#weight' => -1000,
      ],
      'theme_switcher_head',
    ];
    $attachments['#attached']['library'][] = 'theme_switcher/theme_switcher';
    $attachments['#attached']['drupalSettings']['themeSwitcher'] = [
      'mode' => $mode,
      'storageKey' => self::STORAGE_KEY,
    ];
  }

  /**
   * The script that applies the theme before the first paint.
   *
   * Keep it in step with apply() in js/theme-switcher.js.
   */
  private static function headScript(string $mode): string {
    $args = json_encode([self::STORAGE_KEY, $mode], JSON_HEX_TAG | JSON_THROW_ON_ERROR);
    return <<<JS
      (function(k,m){var d=document.documentElement,c=null;try{c=localStorage.getItem(k)}catch(e){}if(c!=='dark'&&c!=='light'){c=null}var t=c||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');d.setAttribute('data-theme-switcher',t);if(c){d.style.colorScheme=c}if(m==='tailwind'){d.classList.toggle('dark',t==='dark')}else if(c){d.setAttribute('data-theme',c)}}).apply(null,$args);
      JS;
  }

}

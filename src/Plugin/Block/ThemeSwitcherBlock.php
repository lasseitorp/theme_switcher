<?php

declare(strict_types=1);

namespace Drupal\theme_switcher\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * The light and dark theme switch, for any region or layout.
 */
#[Block(
  id: 'theme_switcher',
  admin_label: new TranslatableMarkup('Theme switcher'),
  category: new TranslatableMarkup('Theme switcher'),
)]
final class ThemeSwitcherBlock extends BlockBase {

  /**
   * {@inheritdoc}
   *
   * The switch has its own accessible name, so the title starts hidden.
   */
  protected function baseConfigurationDefaults(): array {
    return ['label_display' => '0'] + parent::baseConfigurationDefaults();
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    return [
      '#theme' => 'theme_switcher',
      '#attached' => ['library' => ['theme_switcher/theme_switcher']],
    ];
  }

}

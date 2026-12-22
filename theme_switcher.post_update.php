<?php

/**
 * @file
 * Post update functions for Theme Switcher.
 */

declare(strict_types=1);

/**
 * Sets the new type setting to switch, the only type before 1.1.0.
 */
function theme_switcher_post_update_type(): void {
  $config = \Drupal::configFactory()->getEditable('theme_switcher.settings');
  if ($config->get('type') === NULL) {
    $config->set('type', 'switch')->save(TRUE);
  }
}

<?php

declare(strict_types=1);

namespace Drupal\theme_switcher\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings: how the theme reaches the stylesheets, and the switch's look.
 */
final class ThemeSwitcherSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'theme_switcher_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['theme_switcher.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['mode'] = [
      '#type' => 'radios',
      '#title' => $this->t('Stylesheets'),
      '#description' => $this->t("Until the visitor chooses, the theme follows their system setting."),
      '#options' => [
        'css' => $this->t('CSS'),
        'tailwind' => $this->t('Tailwind'),
      ],
      '#config_target' => 'theme_switcher.settings:mode',
    ];
    $form['mode']['css']['#description'] = $this->t('Sets <code>data-theme="dark"</code> or <code>data-theme="light"</code> on &lt;html&gt; when the visitor has chosen. Without it, use <code>@media (prefers-color-scheme: dark)</code>.');
    $form['mode']['tailwind']['#description'] = $this->t('Sets the <code>dark</code> class on &lt;html&gt; whenever the theme is dark, chosen or from the system. The theme needs <code>@custom-variant dark (&amp;:where(.dark, .dark *));</code>.');

    $form['style'] = [
      '#type' => 'radios',
      '#title' => $this->t('Look of the switch'),
      '#options' => [
        'glass' => $this->t('Glass'),
        'flat' => $this->t('Flat'),
      ],
      '#config_target' => 'theme_switcher.settings:style',
    ];
    $form['style']['glass']['#description'] = $this->t('See-through, with a soft shine. Suits a switch over images.');
    $form['style']['flat']['#description'] = $this->t('Solid colors.');

    return parent::buildForm($form, $form_state);
  }

}

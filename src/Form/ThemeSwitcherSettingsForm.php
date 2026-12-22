<?php

declare(strict_types=1);

namespace Drupal\theme_switcher\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Settings: the stylesheets, and the control's type and look.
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

    $form['type'] = [
      '#type' => 'radios',
      '#title' => $this->t('Type'),
      '#options' => [
        'switch' => $this->t('Switch'),
        'toggle' => $this->t('Toggle'),
      ],
      '#config_target' => 'theme_switcher.settings:type',
    ];
    $form['type']['switch']['#description'] = $this->t('A track with the sun and the moon, and a knob that slides over the theme in use.');
    $form['type']['toggle']['#description'] = $this->t('A round button with the sun or the moon, for the theme in use. A click changes the icon in place.');

    $form['style'] = [
      '#type' => 'radios',
      '#title' => $this->t('Look'),
      '#options' => [
        'glass' => $this->t('Glass'),
        'flat' => $this->t('Flat'),
      ],
      '#config_target' => 'theme_switcher.settings:style',
    ];
    $form['style']['glass']['#description'] = $this->t('See-through, with a soft shine. Suits a header over an image.');
    $form['style']['flat']['#description'] = $this->t('Solid colors.');

    return parent::buildForm($form, $form_state);
  }

}

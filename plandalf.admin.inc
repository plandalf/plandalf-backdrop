<?php
/**
 * @file
 * Settings and layout forms for Plandalf.
 */

/**
 * Builds the site settings form.
 */
function plandalf_settings_form($form, &$form_state) {
  $config = config('plandalf.settings');
  $form['#config'] = 'plandalf.settings';
  $form['host'] = array(
    '#type' => 'textfield',
    '#title' => t('Plandalf host'),
    '#description' => t('Enter admin.plandalf.dev or your shop host under plandalf.dev without a scheme or path. Deadline timers require your shop’s own host.'),
    '#default_value' => $config->get('host'),
    '#required' => TRUE,
    '#maxlength' => 253,
  );
  $form['mode'] = array(
    '#type' => 'select',
    '#title' => t('Default mode'),
    '#options' => array('live' => t('Live'), 'test' => t('Test')),
    '#default_value' => $config->get('mode'),
  );
  $form['sitewide'] = array(
    '#type' => 'checkbox',
    '#title' => t('Load on every page'),
    '#default_value' => $config->get('sitewide'),
  );
  $form = system_settings_form($form);
  $form['#submit'][] = 'plandalf_clear_caches';
  return $form;
}

/**
 * Validates the Plandalf host.
 */
function plandalf_settings_form_validate($form, &$form_state) {
  if (!plandalf_valid_host($form_state['values']['host'])) {
    form_set_error('host', t('Enter a host such as admin.plandalf.dev without a scheme or path.'));
  }
}

/**
 * Clears rendered content containing the previous mode or script URL.
 */
function plandalf_clear_caches() {
  backdrop_flush_all_caches();
}

/**
 * Builds the fields for a selected block.
 */
function plandalf_block_fields($delta, $settings) {
  $timer = $delta === 'timer';
  $settings += array(
    'slug' => '',
    'label' => 'Buy now',
    'mode' => '',
    'frame' => $timer ? 'inline' : 'modal',
    'size' => '',
    'promo' => '',
    'class' => 'button button-primary',
  );
  $help = t('Deadline timers require your shop’s own host in Plandalf settings.');
  $form['slug'] = array(
    '#type' => 'textfield',
    '#title' => $timer ? t('Deadline timer slug') : t('Checkout slug'),
    '#default_value' => $settings['slug'],
    '#required' => TRUE,
    '#description' => $timer ? $help : '',
  );
  if ($delta === 'checkout') {
    $form['label'] = array(
      '#type' => 'textfield',
      '#title' => t('Button text'),
      '#default_value' => $settings['label'],
    );
  }
  if (!$timer) {
    $form['mode'] = array(
      '#type' => 'select',
      '#title' => t('Mode'),
      '#options' => array(
        '' => t('Site default'),
        'live' => t('Live'),
        'test' => t('Test'),
      ),
      '#default_value' => $settings['mode'],
    );
  }
  if ($delta !== 'embed') {
    $form['frame'] = array(
      '#type' => 'select',
      '#title' => t('Frame'),
      '#options' => plandalf_frames($delta),
      '#default_value' => $settings['frame'],
    );
  }
  if ($delta === 'checkout') {
    $fields = array(
      'size' => t('Checkout size'),
      'promo' => t('Deadline timer slug'),
      'class' => t('Button CSS classes'),
    );
    foreach ($fields as $key => $title) {
      $form[$key] = array(
        '#type' => 'textfield',
        '#title' => $title,
        '#default_value' => $settings[$key],
        '#description' => $key === 'promo' ? $help : '',
      );
    }
  }
  return $form;
}

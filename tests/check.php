<?php
/**
 * @file
 * Run against a local Backdrop installation with Plandalf enabled.
 */

if (PHP_SAPI !== 'cli') {
  exit;
}
$root = getenv('BACKDROP_ROOT') ?: __DIR__ . '/../.sandbox/backdrop';
if (!chdir($root)) {
  exit(1);
}
$_SERVER += array(
  'HTTP_HOST' => '127.0.0.1:18871',
  'REMOTE_ADDR' => '127.0.0.1',
  'REQUEST_METHOD' => 'GET',
  'REQUEST_URI' => '/',
  'SCRIPT_NAME' => '/index.php',
  'SERVER_SOFTWARE' => 'cli',
);
define('BACKDROP_ROOT', getcwd());
require 'core/includes/bootstrap.inc';
backdrop_bootstrap(BACKDROP_BOOTSTRAP_FULL);

/**
 * Stops at the first failed expectation.
 */
function expect_result($pass, $message) {
  if (!$pass) {
    fwrite(STDERR, "Failed: $message\n");
    exit(1);
  }
}

expect_result(module_exists('plandalf'), 'Enable Plandalf first');
foreach (array('module', 'admin.inc', 'install') as $extension) {
  $file = 'plandalf.' . $extension;
  expect_result(hash_file('sha256', __DIR__ . '/../' . $file) === hash_file('sha256', backdrop_get_path('module', 'plandalf') . '/' . $file), $file . ' differs from installed version');
}
foreach (array('shop.plandalf.dev', 'admin.plandalf.dev') as $host) {
  expect_result(plandalf_valid_host($host), $host);
}
foreach (array('plandalf.dev', '.plandalf.dev', 'x.plandalf.dev:80', 'x.plandalf.dev.evil', 'https://x.plandalf.dev', 'a/b.plandalf.dev', 'x@a.plandalf.dev', '-x.plandalf.dev') as $host) {
  expect_result(!plandalf_valid_host($host), $host);
}
expect_result(!menu_get_item('admin/config/services/plandalf')['access'], 'Anonymous settings access');
foreach (plandalf_block_info() as $delta => $block) {
  $fields = plandalf_block_configure($delta, array());
  expect_result($block['description'] && key($fields) === 'slug', $delta);
  foreach ($fields as $field) {
    foreach ($field['#options'] ?? array() as $label) {
      expect_result(trim($label) !== '', 'Missing option label');
    }
  }
  expect_result(plandalf_markup($delta, array()) === '', 'Missing slug');
  foreach (plandalf_frames($delta) as $frame => $label) {
    $html = plandalf_markup($delta, array('slug' => 'course', 'frame' => $frame));
    expect_result($delta === 'embed' || strpos($html, 'data-plandalf-frame="' . $frame . '"') !== FALSE, $frame);
  }
}
$html = plandalf_markup('checkout', array('slug' => 'x" onclick="bad', 'label' => '<img>', 'frame' => 'invalid', 'mode' => 'invalid'));
expect_result(strpos($html, '&lt;img&gt;') && !strpos($html, '" onclick=') && strpos($html, 'frame="modal"') && !strpos($html, 'invalid'), 'Escaping and fallback');
foreach (array('filtered_html', 'full_html') as $format) {
  $input = '<p>[plandalf_checkout slug=“x” label=“A &amp; B”]</p><p>[plandalf_embed slug="x"]</p><p>[plandalf_timer slug=‘y’]</p>';
  $html = check_markup($input, $format, '', TRUE);
  expect_result($html === check_markup($input, $format, '', TRUE), 'Cache');
  foreach (array('present="x"', 'mount="x"', 'promo="y"', 'A &amp; B') as $needle) {
    expect_result(substr_count($html, $needle) === 1, $format . ' ' . $needle);
  }
  expect_result(!strpos($html, '<p><div'), 'Paragraph nesting');
}
$html = plandalf_filter_process('<a title="[plandalf_embed slug=“x”]">link</a><code>[plandalf_timer slug="x"]</code>');
expect_result(strpos($html, 'data-plandalf') === FALSE, 'Attribute or code replacement');
echo "Plandalf checks passed.\n";

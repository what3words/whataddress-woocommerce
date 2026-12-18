<?php
/**
 * PSR-4 Autoloader
 *
 * @package WhatAddress
 */

defined('ABSPATH') || exit;

/**
 * PSR-4 compliant autoloader for whataddress plugin
 */
spl_autoload_register(function ($class) {
  $prefix = 'WhatAddress\\';
  $base_dir = WHATADDRESS_PLUGIN_DIR . 'includes/';
  $len = strlen($prefix);
  if (strncmp($prefix, $class, $len) !== 0) {
    return;
  }
  $relative_class = substr($class, $len);
  $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
  if (file_exists($file)) {
    require $file;
  }
});

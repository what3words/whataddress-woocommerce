<?php
/**
 * Plugin Name: whataddress for WooCommerce
 * Plugin URI: https://swiftcomplete.notion.site/Swiftcomplete-WooCommerce-plugin-for-SwiftLookup-1a466db17f3b8018bc4ce65f85f6c852
* Version: 2.1.0
 * Description: whataddress Plugin for WooCommerce
 * Author: whataddress
 * Author URI: https://www.swiftcomplete.com
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * WC requires at least: 5.7.1
 * WC tested up to: 9.6.2
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package WhatAddress
 */

defined('ABSPATH') || exit;

if (!defined('WHATADDRESS_VERSION')) {
  define('WHATADDRESS_VERSION', '2.1.0');
}

if (!defined('WHATADDRESS_PLUGIN_FILE')) {
  define('WHATADDRESS_PLUGIN_FILE', __FILE__);
}

if (!defined('WHATADDRESS_PLUGIN_DIR')) {
  if (function_exists('plugin_dir_path')) {
    define('WHATADDRESS_PLUGIN_DIR', plugin_dir_path(__FILE__));
  } else {
    define('WHATADDRESS_PLUGIN_DIR', dirname(__FILE__) . '/');
  }
}

if (!defined('WHATADDRESS_PLUGIN_URL')) {
  if (function_exists('plugin_dir_url')) {
    define('WHATADDRESS_PLUGIN_URL', plugin_dir_url(__FILE__));
  } elseif (function_exists('plugins_url')) {
    define('WHATADDRESS_PLUGIN_URL', plugins_url('/', __FILE__));
  } else {
    define('WHATADDRESS_PLUGIN_URL', '');
  }
}

$whataddress_autoloader_file = WHATADDRESS_PLUGIN_DIR . 'includes/autoloader.php';
if (file_exists($whataddress_autoloader_file)) {
  require_once $whataddress_autoloader_file;
}

if (!function_exists('whataddress_init')) {
  /**
   * Initialize the plugin
   * Uses OOP architecture with dependency injection and namespaces
   */
  function whataddress_init()
  {
    if (!class_exists('\WhatAddress\Core\Plugin')) {
      if (function_exists('error_log')) {
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional error logging for corrupted plugin state.
        error_log('whataddress: Main plugin class not found. Plugin may be corrupted.');
      }
      return null;
    }

    try {
      return \WhatAddress\Core\Plugin::get_instance();
    } catch (\Throwable $e) {
      if (function_exists('error_log')) {
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional error logging for initialization failures.
        error_log('whataddress error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine());
      }
      return null;
    }
  }
}

if (function_exists('register_activation_hook')) {
  $whataddress_activator_file = WHATADDRESS_PLUGIN_DIR . 'includes/activator.php';
  if (file_exists($whataddress_activator_file)) {
    require_once $whataddress_activator_file;
  }

  register_activation_hook(WHATADDRESS_PLUGIN_FILE, array('\WhatAddress\Activator', 'activate'));
  register_deactivation_hook(WHATADDRESS_PLUGIN_FILE, array('\WhatAddress\Activator', 'deactivate'));
}

if (function_exists('add_action')) {
  add_action('plugins_loaded', 'whataddress_init', 10);

  // Declare compatibility with WooCommerce features
  add_action('before_woocommerce_init', array('\WhatAddress\Activator', 'declare_wc_compatibility'), 10);
}

<?php
/**
 * Plugin Activation Handler
 *
 * @package WhatAddress
 */

namespace WhatAddress;

defined('ABSPATH') || exit;

/**
 * whataddress Activator class
 */
class Activator
{

  /**
   * Activation hook callback
   */
  public static function activate()
  {
    if (!defined('WHATADDRESS_ACTIVATING')) {
      define('WHATADDRESS_ACTIVATING', true);
    }

    register_shutdown_function(array(__CLASS__, 'shutdown_handler'));

    try {
      if (version_compare(PHP_VERSION, '7.4', '<')) {
        deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
        self::safe_wp_die(
          sprintf(
            /* translators: %s: The current PHP version number. */
            __('whataddress for WooCommerce requires PHP 7.4 or higher. You are running PHP %s. Please upgrade PHP and try again.', 'whataddress'),
            PHP_VERSION
          ),
          __('Plugin Activation Error', 'whataddress'),
          array('back_link' => true)
        );
      }

      global $wp_version;
      if (version_compare($wp_version, '5.7.2', '<')) {
        deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
        self::safe_wp_die(
          sprintf(
            /* translators: %s: The current WordPress version number. */
            __('whataddress for WooCommerce requires WordPress 5.7.2 or higher. You are running WordPress %s. Please upgrade WordPress and try again.', 'whataddress'),
            $wp_version
          ),
          __('Plugin Activation Error', 'whataddress'),
          array('back_link' => true)
        );
      }

      if (!class_exists('WooCommerce')) {
        self::log_error('ACTIVATION_ERROR', 'WooCommerce is not active');
        deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
        self::safe_wp_die(
          __('whataddress for WooCommerce requires WooCommerce to be installed and active. Please install and activate WooCommerce first.', 'whataddress'),
          __('Plugin Activation Error', 'whataddress'),
          array('back_link' => true)
        );
      }

      $required_files = array(
        WHATADDRESS_PLUGIN_DIR . 'includes/autoloader.php',
        WHATADDRESS_PLUGIN_DIR . 'includes/Core/Plugin.php',
        WHATADDRESS_PLUGIN_DIR . 'includes/Core/ServiceContainer.php',
        WHATADDRESS_PLUGIN_DIR . 'includes/Core/HookManager.php',
        WHATADDRESS_PLUGIN_DIR . 'includes/Checkout/CheckoutHandler.php',
        WHATADDRESS_PLUGIN_DIR . 'includes/Order/OrderDisplayManager.php',
        WHATADDRESS_PLUGIN_DIR . 'includes/Assets/AssetEnqueuer.php',
      );

      foreach ($required_files as $file) {
        if (!file_exists($file)) {
          $error_msg = sprintf(
            /* translators: %s: The name of the missing file. */
            __('Required plugin file is missing: %s. Please reinstall the plugin.', 'whataddress'),
            basename($file)
          );
          self::log_error('ACTIVATION_ERROR', $error_msg);
          deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
          self::safe_wp_die(
            $error_msg,
            __('Plugin Activation Error', 'whataddress'),
            array('back_link' => true)
          );
        }
      }

      if (!class_exists('\WhatAddress\Core\Plugin')) {
        $error_msg = __('Failed to load whataddress main plugin class. Plugin may be corrupted.', 'whataddress');
        self::log_error('ACTIVATION_ERROR', $error_msg);
        deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
        self::safe_wp_die(
          $error_msg,
          __('Plugin Activation Error', 'whataddress'),
          array('back_link' => true)
        );
      }

      self::import_swiftcomplete_settings();

      update_option('whataddress_activated', time());
      update_option('whataddress_version', WHATADDRESS_VERSION);
      self::log_error('ACTIVATION_SUCCESS', 'Plugin activated successfully');

    } catch (\Exception $e) {
      $error_msg = sprintf(
        /* translators: %s: The exception error message. */
        __('Plugin activation failed: %s', 'whataddress'),
        $e->getMessage()
      );
      self::log_error('ACTIVATION_EXCEPTION', $error_msg . ' | Trace: ' . $e->getTraceAsString());
      deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
      self::safe_wp_die(
        $error_msg,
        __('Plugin Activation Error', 'whataddress'),
        array('back_link' => true)
      );
    } catch (\Error $e) {
      $error_msg = sprintf(
        /* translators: %s: The fatal error message. */
        __('Plugin activation fatal error: %s', 'whataddress'),
        $e->getMessage()
      );
      self::log_error('ACTIVATION_FATAL', $error_msg . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
      deactivate_plugins(plugin_basename(WHATADDRESS_PLUGIN_FILE));
      self::safe_wp_die(
        $error_msg,
        __('Plugin Activation Fatal Error', 'whataddress'),
        array('back_link' => true)
      );
    }

  }

  /**
   * Copy the Swiftcomplete plugin's settings, so merchants moving over keep their setup.
   * Only runs while whataddress has no settings of its own; the Swiftcomplete option is left as it is.
   * The API key is left out: Swiftcomplete keys don't work with the whataddress API, so merchants enter a new one.
   */
  private static function import_swiftcomplete_settings()
  {
    $settings = get_option('swiftcomplete_settings');
    if (is_array($settings) && false === get_option('whataddress_settings')) {
      unset($settings['api_key']);
      add_option('whataddress_settings', $settings);
    }
  }

  /**
   * Deactivation hook callback
   */
  public static function deactivate()
  {
    delete_option('whataddress_activated');

    if (class_exists('\WhatAddress\Core\ErrorHandler')) {
      \WhatAddress\Core\ErrorHandler::reset_error_count();
    }
    self::log_error('DEACTIVATION', 'Plugin deactivated');
  }

  /**
   * Shutdown handler to catch fatal errors
   */
  public static function shutdown_handler()
  {
    if (defined('WHATADDRESS_ACTIVATING') && WHATADDRESS_ACTIVATING) {
      $error = error_get_last();
      if ($error !== null && in_array($error['type'], array(E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE))) {
        $error_msg = sprintf(
          'Fatal Error: %s in %s on line %d',
          $error['message'],
          $error['file'],
          $error['line']
        );
        self::log_error('ACTIVATION_FATAL_SHUTDOWN', $error_msg);
      }
    }
  }

  /**
   * Declare compatibility with WooCommerce features (HPOS, Blocks, etc.)
   */
  public static function declare_wc_compatibility()
  {
    if (class_exists('\Automattic\WooCommerce\Utilities\FeaturesUtil')) {
      \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
        'custom_order_tables',
        WHATADDRESS_PLUGIN_FILE,
        true
      );
    }
  }

  /**
   * Safely die with error message
   *
   * @param string $message Error message to display.
   * @param string $title   Error title.
   * @param array  $args    Additional arguments for wp_die.
   */
  private static function safe_wp_die($message, $title, $args = array())
  {
    wp_die(wp_kses_post($message), esc_html($title), $args); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $args is a config array for wp_die(), not direct output.
  }

  /**
   * Log error to WordPress debug log
   *
   * @param string $type    Error type.
   * @param string $message Error message.
   */
  private static function log_error($type, $message)
  {
    if (function_exists('error_log')) {
      $log_message = sprintf(
        '[whataddress %s] %s | Time: %s | PHP: %s | WP: %s',
        $type,
        $message,
        current_time('mysql'),
        PHP_VERSION,
        get_bloginfo('version')
      );
      // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional activation/deactivation logging.
      error_log($log_message);
    }
  }
}


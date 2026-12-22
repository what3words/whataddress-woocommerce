<?php
/**
 * Settings page template
 *
 * @package WhatAddress
 */

defined('ABSPATH') || exit;
?>
<form action="options.php" method="post">
    <?php
    settings_fields('whataddress_settings');
    do_settings_sections('whataddress');
    ?>
    <details class="whataddress-advanced">
        <summary><?php esc_html_e('Advanced Settings', 'whataddress'); ?></summary>
        <div class="whataddress-advanced__body">
            <?php do_settings_sections('whataddress_advanced'); ?>
        </div>
    </details>
    <input name="submit" class="button button-primary" type="submit"
        value="<?php esc_attr_e('Save', 'whataddress'); ?>" />
</form>
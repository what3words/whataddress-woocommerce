<?php
/**
 * Settings help text template
 *
 * @package WhatAddress
 */

defined('ABSPATH') || exit;
?>
<div class="whataddress-card whataddress-settings-help">
    <div style="display: grid; column-gap: 50px; max-width: 1200px;">
        <div style="grid-column-start: 1; grid-column-end: 3;">
            <!--- Logo --->
            <img src="<?php echo esc_url(plugins_url('assets/images/whataddress-what3words-logo.svg', WHATADDRESS_PLUGIN_FILE)); ?>"
                alt="whataddress" title="whataddress" width="175px" />
            <h1>whataddress Plugin</h1>
            <p class="whataddress-text-xm">Capture accurate billing and shipping addresses with whataddress plugin
                for
                WooCommerce.</p>
            <p class="whataddress-text-xm">Before you can use the whataddress plugin, you will need to get an API
                key.</p>
            <a href="https://www.swiftcomplete.com/account/register/" target="_blank" class="button button-primary">Get
                an API key</a>
            <div style="display: none;" id="whataddress-existing-integration-instructions">
                <p class="whataddress-text-xm">If you encounter any unexpected behaviour with the plugin, please
                    contact us at <a href="mailto:support@swiftcomplete.com">support@swiftcomplete.com</a> and we'll be
                    happy to help you.</p>
            </div>
        </div>
        <div style="grid-column-start: 3; grid-column-end: 4;">
            <img alt="whataddress"
                src="<?php echo esc_url(plugins_url('assets/images/whataddress-1100-x-825-px.jpg', WHATADDRESS_PLUGIN_FILE)); ?>"
                width="400" />
        </div>
    </div>
</div>
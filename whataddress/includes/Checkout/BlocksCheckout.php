<?php
/**
 * Blocks Checkout Strategy
 *
 * @package WhatAddress
 */

namespace WhatAddress\Checkout;

use WhatAddress\Contracts\CheckoutInterface;
use WhatAddress\Customer\CustomerMeta;
use WhatAddress\Order\OrderMeta;
use WhatAddress\Utilities\CheckoutTypeIdentifier;
use WhatAddress\Utilities\FieldConstants;

defined('ABSPATH') || exit;

/**
 * Strategy for handling blocks-based checkout
 */
class BlocksCheckout implements CheckoutInterface
{
    /**
     * Order meta
     *
     * @var OrderMeta
     */
    private $order_meta;

    /**
     * Customer what3words meta
     *
     * @var CustomerMeta
     */
    private $customer_meta;

    /**
     * Checkout type detector
     *
     * @var CheckoutTypeIdentifier
     */
    private $checkout_type_identifier;

    /**
     * Constructor
     *
     * @param OrderMeta               $order_meta               Order meta
     * @param CustomerMeta  $customer_meta Customer what3words meta
     * @param CheckoutTypeIdentifier  $checkout_type_identifier Checkout type detector
     */
    public function __construct(
        OrderMeta $order_meta,
        CustomerMeta $customer_meta,
        CheckoutTypeIdentifier $checkout_type_identifier
    ) {
        $this->order_meta = $order_meta;
        $this->customer_meta = $customer_meta;
        $this->checkout_type_identifier = $checkout_type_identifier;
    }

    /**
     * Register checkout fields
     *
     * @param array $fields Existing checkout fields
     * @return array Modified checkout fields
     */
    public function register_fields(array $fields): array
    {
        return $fields;
    }

    /**
     * Load whataddress data from request and save to order
     *
     * @param \WC_Order $order Order object
     * @param array     $data  Extension data
     * @return void
     */
    public function save_extension_data_to_order(\WC_Order $order, array $data): void
    {
        if (!isset($data['whataddress']) || !is_array($data['whataddress'])) {
            return;
        }
        $whataddress_data = $data['whataddress'];

        $billing_value = $this->extract_sanitized_value($whataddress_data, 'billing_what3words');
        $shipping_value = $this->extract_sanitized_value($whataddress_data, 'shipping_what3words');

        if ($billing_value) {
            $this->order_meta->save($order->get_id(), FieldConstants::get_billing_what3words_meta_key(), $billing_value);
            $this->order_meta->save($order->get_id(), FieldConstants::get_blocks_billing_what3words_meta_key(), $billing_value);
        }

        if ($shipping_value) {
            $this->order_meta->save($order->get_id(), FieldConstants::get_shipping_what3words_meta_key(), $shipping_value);
            $this->order_meta->save($order->get_id(), FieldConstants::get_blocks_shipping_what3words_meta_key(), $shipping_value);
        }

        $customer_id = $order->get_customer_id();
        $this->customer_meta->save_what3words($customer_id, $billing_value, $shipping_value);
    }

    public function extract_extension_data_from_request(\WP_REST_Request $request): array
    {
        $extension_data = $request->get_param('extensions');
        if (!is_array($extension_data)) {
            $extension_data = array();
        }
        if (!isset($extension_data['whataddress'])) {
            $raw_body = $request->get_body();
            if (!empty($raw_body)) {
                $body_data = json_decode($raw_body, true);
                if ($body_data && isset($body_data['extensions']['whataddress'])) {
                    $extension_data['whataddress'] = $body_data['extensions']['whataddress'];
                    $request->set_param('extensions', $extension_data);
                }
            }
        }
        return $extension_data;
    }

    /**
     * Extract and sanitize a value from whataddress data
     *
     * @param array  $whataddress_data whataddress data array
     * @param string $key              Key to extract
     * @return string Sanitized value or empty string
     */
    private function extract_sanitized_value(array $whataddress_data, string $key): string
    {
        if (empty($whataddress_data) || !isset($whataddress_data[$key])) {
            return '';
        }
        return sanitize_text_field($whataddress_data[$key]);
    }


    /**
     * Check if this strategy applies to current checkout
     *
     * @return bool
     */
    public function applies(): bool
    {
        return $this->checkout_type_identifier->is_blocks_checkout();
    }
}

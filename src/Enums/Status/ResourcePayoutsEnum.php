<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether the funds in this account can be paid out.
 *
 * Used by:
 * - balance_settings_resource_payouts.Status
 * - customer_session_resource_components_resource_customer_sheet_resource_features.Payment_method_remove
 * - customer_session_resource_components_resource_mobile_payment_element_resource_features.Payment_method_redisplay
 * - customer_session_resource_components_resource_mobile_payment_element_resource_features.Payment_method_remove
 * - customer_session_resource_components_resource_mobile_payment_element_resource_features.Payment_method_save
 * - customer_session_resource_components_resource_payment_element_resource_features.Payment_method_redisplay
 * - customer_session_resource_components_resource_payment_element_resource_features.Payment_method_remove
 * - customer_session_resource_components_resource_payment_element_resource_features.Payment_method_save
 * - payment_flows_private_payment_methods_card_details_api_resource_enterprise_features_extended_authorization_extended_authorization.Status
 * - payment_pages_checkout_session_saved_payment_method_options.Payment_method_remove
 * - payment_pages_checkout_session_saved_payment_method_options.Payment_method_save
 * - terminal_reader_reader_resource_toggle.Default_value
 * - and 11 more
 */
enum ResourcePayoutsEnum: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}

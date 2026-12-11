<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * This field indicates whether this payment method can be shown again to its customer in a checkout flow. Stripe products such as Checkout and Elements use this field to determine whether a payment method can be shown as a saved payment method in a checkout flow. The field defaults to “unspecified”.
 *
 * Used by:
 * - card.Allow_redisplay
 * - confirmation_tokens_resource_payment_method_preview.Allow_redisplay
 * - customer_session_resource_components_resource_customer_sheet_resource_features.Payment_method_allow_redisplay_filtersItem
 * - customer_session_resource_components_resource_mobile_payment_element_resource_features.Payment_method_allow_redisplay_filtersItem
 * - customer_session_resource_components_resource_mobile_payment_element_resource_features.Payment_method_save_allow_redisplay_override
 * - customer_session_resource_components_resource_payment_element_resource_features.Payment_method_allow_redisplay_filtersItem
 * - payment_method.Allow_redisplay
 * - payment_pages_checkout_session_saved_payment_method_options.Allow_redisplay_filtersItem
 * - source.Allow_redisplay
 * - V1.Checkout.Sessions.Post.Payment_method_data.Allow_redisplay
 * - V1.Checkout.Sessions.Post.Saved_payment_method_options.Allow_redisplay_filtersItem
 * - V1.CustomerSessions.Post.Components.Customer_sheet.Features.Payment_method_allow_redisplay_filtersItem
 * - and 17 more
 */
enum AllowRedisplayEnum: string
{
    case Always = 'always';
    case Limited = 'limited';
    case Unspecified = 'unspecified';
}

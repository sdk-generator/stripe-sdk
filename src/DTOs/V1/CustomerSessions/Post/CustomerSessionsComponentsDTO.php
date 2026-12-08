<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post;

/**
 * components
 *
 * Configuration for each component. At least 1 component must be enabled.
 */
final class CustomerSessionsComponentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\ActiveEntitlementsDTO $active_entitlements;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\BuyButtonDTO $buy_button;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\CustomerPortalDTO $customer_portal;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\CustomerSheetDTO $customer_sheet;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElementDTO $mobile_payment_element;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PaymentElement\PaymentElementDTO $payment_element;
    public \StripeSDK\DTOs\V1\CustomerSessions\Post\Components\PricingTableDTO $pricing_table;
}

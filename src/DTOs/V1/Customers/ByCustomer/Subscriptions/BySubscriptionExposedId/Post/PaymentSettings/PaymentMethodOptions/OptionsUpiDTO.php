<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;

/**
 * invoice_payment_method_options_param
 */
final class OptionsUpiDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Upi\MandateOptionsDTO $mandate_options;
}

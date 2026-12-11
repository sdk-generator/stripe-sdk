<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;

/**
 * subscription_payment_method_options_param
 */
final class OptionsBillieDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Billie\CompanyDetailsDTO|\SDKGenerator\Runtime\Clear $company_details;
}

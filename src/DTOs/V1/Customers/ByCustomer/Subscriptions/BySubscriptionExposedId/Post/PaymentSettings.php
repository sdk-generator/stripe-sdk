<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettingsSaveDefaultPaymentMethod;

final class PaymentSettings extends DTO
{
    public PaymentMethodOptions $payment_method_options;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public PaymentSettingsSaveDefaultPaymentMethod $save_default_payment_method;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\PaymentSettings\PaymentMethodOptions;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\Post\PaymentSettingsSaveDefaultPaymentMethod;

final class PaymentSettings extends DTO
{
    public PaymentMethodOptions $payment_method_options;

    public PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public PaymentSettingsSaveDefaultPaymentMethod $save_default_payment_method;
}

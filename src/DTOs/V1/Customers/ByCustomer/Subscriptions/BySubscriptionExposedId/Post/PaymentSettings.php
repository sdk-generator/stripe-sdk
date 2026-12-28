<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodTypes;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;
use \StripeSDK\Enums\SubscriptionsResourcePaymentSettingsSaveDefaultPaymentMethod;

final class PaymentSettings extends DTO
{
    public PaymentMethodOptions $payment_method_options;

    public PaymentMethodTypes|string $payment_method_types;

    public SubscriptionsResourcePaymentSettingsSaveDefaultPaymentMethod $save_default_payment_method;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions;
use \StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettingsSaveDefaultPaymentMethod;

final class PaymentSettings extends DTO
{
    public PaymentMethodOptions $payment_method_options;

    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public PaymentSettingsSaveDefaultPaymentMethod $save_default_payment_method;
}

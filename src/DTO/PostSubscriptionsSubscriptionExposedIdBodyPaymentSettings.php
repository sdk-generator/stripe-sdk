<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\Enums\SaveDefaultPaymentMethod;

final class PostSubscriptionsSubscriptionExposedIdBodyPaymentSettings extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptions $payment_method_options;

    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public SaveDefaultPaymentMethod $save_default_payment_method;
}

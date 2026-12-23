<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\Enums\SaveDefaultPaymentMethod;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettings extends DTO
{
    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptions $payment_method_options;

    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public SaveDefaultPaymentMethod $save_default_payment_method;
}

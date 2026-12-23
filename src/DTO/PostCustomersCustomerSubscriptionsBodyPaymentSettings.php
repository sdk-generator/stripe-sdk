<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\Enums\SaveDefaultPaymentMethod;

final class PostCustomersCustomerSubscriptionsBodyPaymentSettings extends DTO
{
    public PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodOptions $payment_method_options;

    public PostCustomersCustomerSubscriptionsBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public SaveDefaultPaymentMethod $save_default_payment_method;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSubscriptionsBodyPaymentSettingsPaymentMethodTypes;
use \StripeSDK\Enums\SaveDefaultPaymentMethod;

final class PostSubscriptionsBodyPaymentSettings extends DTO
{
    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptions $payment_method_options;

    public PostSubscriptionsBodyPaymentSettingsPaymentMethodTypes|string $payment_method_types;

    public SaveDefaultPaymentMethod $save_default_payment_method;
}

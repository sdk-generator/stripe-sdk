<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SubscriptionsResourcePaymentSettingsPaymentMethodTypes;
use \StripeSDK\Enums\SaveDefaultPaymentMethod;

final class SubscriptionsResourcePaymentSettings extends DTO
{
    public ?SubscriptionsResourcePaymentMethodOptions $payment_method_options;

    public ?SubscriptionsResourcePaymentSettingsPaymentMethodTypes $payment_method_types;

    public ?SaveDefaultPaymentMethod $save_default_payment_method;
}

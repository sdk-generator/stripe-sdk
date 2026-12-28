<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SubscriptionsResourcePaymentSettings\PaymentMethodTypes;
use \StripeSDK\Enums\SubscriptionsResourcePaymentSettingsSaveDefaultPaymentMethod;

final class SubscriptionsResourcePaymentSettings extends DTO
{
    public ?SubscriptionsResourcePaymentMethodOptions $payment_method_options;

    public ?PaymentMethodTypes $payment_method_types;

    public ?SubscriptionsResourcePaymentSettingsSaveDefaultPaymentMethod $save_default_payment_method;
}

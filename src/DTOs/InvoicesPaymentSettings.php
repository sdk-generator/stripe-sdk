<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoicesPaymentSettings\PaymentMethodTypes;

final class InvoicesPaymentSettings extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $default_mandate;

    public ?InvoicesPaymentMethodOptions $payment_method_options;

    public ?PaymentMethodTypes $payment_method_types;
}

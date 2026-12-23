<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsFpxBank;

final class PaymentMethodDetailsFpx extends DTO
{
    #[Required]
    public PaymentMethodDetailsFpxBank $bank;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}

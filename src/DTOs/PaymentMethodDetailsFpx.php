<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank2;

final class PaymentMethodDetailsFpx extends DTO
{
    #[Required]
    public Bank2 $bank;

    #[Length(max: 5000), NullableField]
    public ?string $transaction_id;
}

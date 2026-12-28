<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPix extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $bank_transaction_id;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000)]
    public string $mandate;
}

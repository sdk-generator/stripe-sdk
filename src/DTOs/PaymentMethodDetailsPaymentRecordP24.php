<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank4;

final class PaymentMethodDetailsPaymentRecordP24 extends DTO
{
    public ?Bank4 $bank;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    #[Length(max: 5000), NullableField]
    public ?string $verified_name;
}

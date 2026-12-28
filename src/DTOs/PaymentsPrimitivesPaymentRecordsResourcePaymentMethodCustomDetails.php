<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCustomDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $display_name;

    #[Length(max: 5000), NullableField]
    public ?string $type;
}

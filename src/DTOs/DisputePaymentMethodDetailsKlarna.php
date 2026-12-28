<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class DisputePaymentMethodDetailsKlarna extends DTO
{
    #[Length(max: 5000)]
    public string $chargeback_loss_reason_code;

    #[Length(max: 5000), NullableField]
    public ?string $reason_code;
}

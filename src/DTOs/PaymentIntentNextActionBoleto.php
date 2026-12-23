<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionBoleto extends DTO
{
    public ?int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_voucher_url;

    #[Length(max: 5000), NullableField]
    public ?string $number;

    #[Length(max: 5000), NullableField]
    public ?string $pdf;
}

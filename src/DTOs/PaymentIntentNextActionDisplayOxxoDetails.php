<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionDisplayOxxoDetails extends DTO
{
    public ?int $expires_after;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_voucher_url;

    #[Length(max: 5000), NullableField]
    public ?string $number;
}

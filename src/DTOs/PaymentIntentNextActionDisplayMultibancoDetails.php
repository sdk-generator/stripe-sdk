<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionDisplayMultibancoDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $entity;

    public ?int $expires_at;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_voucher_url;

    #[Length(max: 5000), NullableField]
    public ?string $reference;
}

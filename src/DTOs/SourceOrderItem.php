<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class SourceOrderItem extends DTO
{
    public ?int $amount;

    #[Length(max: 5000), NullableField]
    public ?string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $parent;

    public int $quantity;

    #[Length(max: 5000), NullableField]
    public ?string $type;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingTransactionReceiptData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?float $quantity;

    public ?int $total;

    public ?int $unit_cost;
}

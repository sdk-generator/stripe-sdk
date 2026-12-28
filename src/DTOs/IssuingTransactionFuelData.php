<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class IssuingTransactionFuelData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $industry_product_code;

    public ?string $quantity_decimal;

    #[Required, Length(max: 5000)]
    public string $type;

    #[Required, Length(max: 5000)]
    public string $unit;

    #[Required]
    public string $unit_cost_decimal;
}

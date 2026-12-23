<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{IssuingAuthorizationFuelDataType, IssuingAuthorizationFuelDataUnit};

final class IssuingAuthorizationFuelData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $industry_product_code;

    public ?string $quantity_decimal;

    public ?IssuingAuthorizationFuelDataType $type;

    public ?IssuingAuthorizationFuelDataUnit $unit;

    public ?string $unit_cost_decimal;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Type42, Unit};

final class IssuingAuthorizationFuelData extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $industry_product_code;

    public ?string $quantity_decimal;

    public ?Type42 $type;

    public ?Unit $unit;

    public ?string $unit_cost_decimal;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{IssuingAuthorizationFuelDataType, IssuingAuthorizationFuelDataUnit};

final class Fuel extends DTO
{
    #[Length(max: 5000)]
    public string $industry_product_code;

    public string $quantity_decimal;

    #[Length(max: 5000)]
    public IssuingAuthorizationFuelDataType $type;

    #[Length(max: 5000)]
    public IssuingAuthorizationFuelDataUnit $unit;

    public string $unit_cost_decimal;
}

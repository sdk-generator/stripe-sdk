<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class TaxProductTaxDetailsResourceTaxDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $performance_location;

    #[Length(max: 5000), NullableField]
    public ?string $tax_code;
}

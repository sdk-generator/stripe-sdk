<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById\Post\TaxDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $performance_location;

    public string $tax_code;
}

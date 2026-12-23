<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type36;

final class TaxProductResourceCustomerDetailsResourceTaxId extends DTO
{
    #[Required]
    public Type36 $type;

    #[Required, Length(max: 5000)]
    public string $value;
}

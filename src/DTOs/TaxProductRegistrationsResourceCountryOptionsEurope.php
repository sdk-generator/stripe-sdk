<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type80;

final class TaxProductRegistrationsResourceCountryOptionsEurope extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsEuStandard $standard;

    #[Required]
    public Type80 $type;
}

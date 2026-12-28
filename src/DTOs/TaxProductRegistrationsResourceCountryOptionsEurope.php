<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsEuropeType;

final class TaxProductRegistrationsResourceCountryOptionsEurope extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsEuStandard $standard;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsEuropeType $type;
}

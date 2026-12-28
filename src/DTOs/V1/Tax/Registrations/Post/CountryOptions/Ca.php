<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Ca\ProvinceStandard;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsCanadaType;

final class Ca extends DTO
{
    public ProvinceStandard $province_standard;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsCanadaType $type;
}

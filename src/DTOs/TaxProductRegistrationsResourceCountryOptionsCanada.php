<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsCanadaType;

final class TaxProductRegistrationsResourceCountryOptionsCanada extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsCaProvinceStandard $province_standard;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsCanadaType $type;
}

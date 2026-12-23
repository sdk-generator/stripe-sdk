<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type77;

final class TaxProductRegistrationsResourceCountryOptionsCanada extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsCaProvinceStandard $province_standard;

    #[Required]
    public Type77 $type;
}

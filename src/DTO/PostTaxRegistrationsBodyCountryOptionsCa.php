<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type77;

final class PostTaxRegistrationsBodyCountryOptionsCa extends DTO
{
    public PostTaxRegistrationsBodyCountryOptionsCaProvinceStandard $province_standard;

    #[Required]
    public Type77 $type;
}

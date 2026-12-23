<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type78;

final class TaxProductRegistrationsResourceCountryOptionsEurope extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsEuStandard $standard;

    #[Required]
    public Type78 $type;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Gr\Standard;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsEuropeType;

final class Gr extends DTO
{
    public Standard $standard;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsEuropeType $type;
}

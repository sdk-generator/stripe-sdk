<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Si\Standard;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsEuropeType;

final class Si extends DTO
{
    public Standard $standard;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsEuropeType $type;
}

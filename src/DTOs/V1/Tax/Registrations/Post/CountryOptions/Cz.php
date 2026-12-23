<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Cz\Standard;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\CzType;

final class Cz extends DTO
{
    public Standard $standard;

    #[Required]
    public CzType $type;
}

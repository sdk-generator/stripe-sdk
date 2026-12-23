<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Pt\Standard;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\PtType;

final class Pt extends DTO
{
    public Standard $standard;

    #[Required]
    public PtType $type;
}

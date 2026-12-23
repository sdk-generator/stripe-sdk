<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Lt\Standard;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\LtType;

final class Lt extends DTO
{
    public Standard $standard;

    #[Required]
    public LtType $type;
}

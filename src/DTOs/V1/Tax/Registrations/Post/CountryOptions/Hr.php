<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Hr\Standard;
use \StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions\HrType;

final class Hr extends DTO
{
    public Standard $standard;

    #[Required]
    public HrType $type;
}

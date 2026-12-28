<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Gn\Standard;

final class Gn extends DTO
{
    public Standard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}

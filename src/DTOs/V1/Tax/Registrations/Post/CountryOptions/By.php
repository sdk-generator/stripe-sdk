<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class By extends DTO
{
    #[Wire('type')]
    public const string TYPE = 'simplified';
}

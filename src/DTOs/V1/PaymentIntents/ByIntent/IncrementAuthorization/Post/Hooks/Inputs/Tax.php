<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\Hooks\Inputs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Tax extends DTO
{
    #[Required]
    public string $calculation;
}

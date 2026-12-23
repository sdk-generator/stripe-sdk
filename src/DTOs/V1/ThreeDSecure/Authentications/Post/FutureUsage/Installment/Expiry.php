<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FutureUsage\Installment;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FutureUsage\Installment\ExpiryType;

final class Expiry extends DTO
{
    #[Length(max: 5000)]
    public string $date;

    #[Required]
    public ExpiryType $type;
}

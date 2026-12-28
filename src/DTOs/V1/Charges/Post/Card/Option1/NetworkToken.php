<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\Post\Card\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NetworkToken extends DTO
{
    #[Length(max: 5000)]
    public string $number;
}

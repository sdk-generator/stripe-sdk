<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\Post\Destination;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    public int $amount;
}

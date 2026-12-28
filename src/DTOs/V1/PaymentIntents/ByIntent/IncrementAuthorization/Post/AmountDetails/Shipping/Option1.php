<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\Shipping;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public int|string $amount;

    public string $from_postal_code;

    public string $to_postal_code;
}

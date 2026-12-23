<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class CardPresent extends DTO
{
    #[Length(max: 12)]
    public string $commodity_code;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Category3;

final class Paypal extends DTO
{
    public Category3 $category;

    #[Length(max: 127)]
    public string $description;

    #[Length(max: 127)]
    public string $sold_by;
}

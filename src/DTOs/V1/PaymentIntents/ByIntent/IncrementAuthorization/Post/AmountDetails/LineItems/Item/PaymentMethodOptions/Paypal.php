<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\PaymentMethodOptions\PaypalCategory;

final class Paypal extends DTO
{
    public PaypalCategory $category;

    #[Length(max: 127)]
    public string $description;

    #[Length(max: 127)]
    public string $sold_by;
}

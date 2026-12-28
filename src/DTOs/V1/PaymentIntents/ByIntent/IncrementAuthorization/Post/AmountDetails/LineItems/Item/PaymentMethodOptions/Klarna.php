<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails\LineItems\Item\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Klarna extends DTO
{
    #[Length(max: 4096)]
    public string $image_url;

    #[Length(max: 4096)]
    public string $product_url;

    #[Length(max: 255)]
    public string $reference;

    #[Length(max: 255)]
    public string $subscription_reference;
}

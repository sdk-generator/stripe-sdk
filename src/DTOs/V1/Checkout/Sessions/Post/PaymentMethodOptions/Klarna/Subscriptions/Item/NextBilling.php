<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Klarna\Subscriptions\Item;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class NextBilling extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $date;
}

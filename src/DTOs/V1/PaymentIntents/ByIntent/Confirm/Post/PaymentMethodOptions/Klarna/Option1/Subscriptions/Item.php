<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\Subscriptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\Subscriptions\Item\NextBilling;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\Subscriptions\ItemInterval;

final class Item extends DTO
{
    #[Required]
    public ItemInterval $interval;

    public int $interval_count;

    #[Length(max: 255)]
    public string $name;

    public NextBilling $next_billing;

    #[Required, Length(max: 255)]
    public string $reference;
}

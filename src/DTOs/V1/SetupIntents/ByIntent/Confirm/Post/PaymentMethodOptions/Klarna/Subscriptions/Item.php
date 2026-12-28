<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Subscriptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Subscriptions\Item\NextBilling;
use \StripeSDK\Enums\PlanInterval;

final class Item extends DTO
{
    #[Required]
    public PlanInterval $interval;

    public int $interval_count;

    #[Length(max: 255)]
    public string $name;

    #[Required]
    public NextBilling $next_billing;

    #[Required, Length(max: 255)]
    public string $reference;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\OnDemandPurchaseInterval;

final class OnDemand extends DTO
{
    public int $average_amount;

    public int $maximum_amount;

    public int $minimum_amount;

    public OnDemandPurchaseInterval $purchase_interval;

    public int $purchase_interval_count;
}

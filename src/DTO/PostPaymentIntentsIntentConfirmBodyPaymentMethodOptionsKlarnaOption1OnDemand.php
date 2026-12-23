<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PurchaseInterval;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaOption1OnDemand extends DTO
{
    public int $average_amount;

    public int $maximum_amount;

    public int $minimum_amount;

    public PurchaseInterval $purchase_interval;

    public int $purchase_interval_count;
}

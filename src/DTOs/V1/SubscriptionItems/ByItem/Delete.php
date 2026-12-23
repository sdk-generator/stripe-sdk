<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentBehavior2, ProrationBehavior};

final class Delete extends DTO
{
    public bool $clear_usage;

    public PaymentBehavior2 $payment_behavior;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionItems\ByItem\{DeletePaymentBehavior, DeleteProrationBehavior};

final class Delete extends DTO
{
    public bool $clear_usage;

    public DeletePaymentBehavior $payment_behavior;

    public DeleteProrationBehavior $proration_behavior;

    public int $proration_date;
}

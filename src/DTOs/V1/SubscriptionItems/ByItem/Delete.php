<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PortalSubscriptionCancelProrationBehavior;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\PostPaymentBehavior;

final class Delete extends DTO
{
    public bool $clear_usage;

    public PostPaymentBehavior $payment_behavior;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    public int $proration_date;
}

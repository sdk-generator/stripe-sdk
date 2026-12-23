<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PendingInvoiceItemInterval;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PendingInvoiceItemInterval\Option1Interval;

final class Option1 extends DTO
{
    #[Required]
    public Option1Interval $interval;

    public int $interval_count;
}

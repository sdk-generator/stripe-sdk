<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PendingInvoiceItemInterval;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Interval5;

final class Option1 extends DTO
{
    #[Required]
    public Interval5 $interval;

    public int $interval_count;
}

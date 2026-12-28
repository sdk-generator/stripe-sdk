<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlanInterval;

final class PendingInvoiceItemInterval extends DTO
{
    #[Required]
    public PlanInterval $interval;

    public int $interval_count;
}

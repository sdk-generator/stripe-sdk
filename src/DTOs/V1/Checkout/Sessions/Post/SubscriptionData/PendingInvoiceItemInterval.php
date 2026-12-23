<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\SubscriptionData\PendingInvoiceItemIntervalInterval;

final class PendingInvoiceItemInterval extends DTO
{
    #[Required]
    public PendingInvoiceItemIntervalInterval $interval;

    public int $interval_count;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionPendingInvoiceItemIntervalInterval;

final class SubscriptionPendingInvoiceItemInterval extends DTO
{
    #[Required]
    public SubscriptionPendingInvoiceItemIntervalInterval $interval;

    #[Required]
    public int $interval_count;
}

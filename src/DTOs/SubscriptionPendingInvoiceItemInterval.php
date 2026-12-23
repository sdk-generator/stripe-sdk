<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Interval5;

final class SubscriptionPendingInvoiceItemInterval extends DTO
{
    #[Required]
    public Interval5 $interval;

    #[Required]
    public int $interval_count;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\QuotesResourceRecurringInterval;

final class QuotesResourceRecurring extends DTO
{
    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;

    #[Required]
    public QuotesResourceRecurringInterval $interval;

    #[Required]
    public int $interval_count;

    #[Required]
    public QuotesResourceTotalDetails $total_details;
}

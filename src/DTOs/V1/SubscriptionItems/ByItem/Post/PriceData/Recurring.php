<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post\PriceData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionItems\ByItem\Post\PriceData\RecurringInterval;

final class Recurring extends DTO
{
    #[Required]
    public RecurringInterval $interval;

    public int $interval_count;
}

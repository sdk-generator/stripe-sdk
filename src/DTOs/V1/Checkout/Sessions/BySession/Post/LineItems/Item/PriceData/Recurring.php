<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item\PriceData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlanInterval;

final class Recurring extends DTO
{
    #[Required]
    public PlanInterval $interval;

    public int $interval_count;
}

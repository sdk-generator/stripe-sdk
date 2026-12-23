<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodySubscriptionDataBillingCycleAnchorConfig extends DTO
{
    #[Required]
    public int $day_of_month;

    public int $hour;

    public int $minute;

    public int $month;

    public int $second;
}

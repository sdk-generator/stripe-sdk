<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type75;

final class PostSubscriptionsBodyBillingSchedulesItemBillUntil extends DTO
{
    public PostSubscriptionsBodyBillingSchedulesItemBillUntilDuration $duration;

    public int $timestamp;

    #[Required]
    public Type75 $type;
}

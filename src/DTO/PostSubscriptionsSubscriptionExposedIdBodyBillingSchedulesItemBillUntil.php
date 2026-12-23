<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type73;

final class PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemBillUntil extends DTO
{
    public PostSubscriptionsSubscriptionExposedIdBodyBillingSchedulesItemBillUntilDuration $duration;

    public int $timestamp;

    #[Required]
    public Type73 $type;
}

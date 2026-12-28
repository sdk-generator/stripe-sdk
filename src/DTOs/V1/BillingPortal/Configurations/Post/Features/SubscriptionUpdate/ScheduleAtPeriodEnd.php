<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd\Conditions;

final class ScheduleAtPeriodEnd extends DTO
{
    public Conditions $conditions;
}

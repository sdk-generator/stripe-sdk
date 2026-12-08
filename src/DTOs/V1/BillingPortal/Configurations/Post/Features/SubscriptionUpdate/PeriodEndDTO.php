<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate;

/**
 * schedule_update_at_period_end_creating_param
 */
final class PeriodEndDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd\EndConditionsCollection $conditions;
}

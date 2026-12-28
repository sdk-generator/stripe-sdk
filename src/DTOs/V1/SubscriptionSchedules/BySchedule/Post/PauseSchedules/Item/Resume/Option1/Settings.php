<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PortalSubscriptionCancelProrationBehavior,
    SubscriptionSchedulesResourcePauseScheduleResumeSettingsBillingCycleAnchor,
    SubscriptionSchedulesResourcePauseScheduleResumeSettingsPaymentBehavior
};

final class Settings extends DTO
{
    public SubscriptionSchedulesResourcePauseScheduleResumeSettingsBillingCycleAnchor $billing_cycle_anchor;

    public SubscriptionSchedulesResourcePauseScheduleResumeSettingsPaymentBehavior $payment_behavior;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;
}

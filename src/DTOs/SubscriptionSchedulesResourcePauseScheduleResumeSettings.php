<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SubscriptionSchedulesResourcePauseScheduleResumeSettingsBillingCycleAnchor,
    SubscriptionSchedulesResourcePauseScheduleResumeSettingsPaymentBehavior,
    SubscriptionSchedulesResourcePauseScheduleResumeSettingsProrationBehavior
};

final class SubscriptionSchedulesResourcePauseScheduleResumeSettings extends DTO
{
    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleResumeSettingsBillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleResumeSettingsPaymentBehavior $payment_behavior;

    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleResumeSettingsProrationBehavior $proration_behavior;
}

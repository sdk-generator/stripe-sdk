<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1\{
    SettingsBillingCycleAnchor, SettingsPaymentBehavior, SettingsProrationBehavior
};

final class Settings extends DTO
{
    public SettingsBillingCycleAnchor $billing_cycle_anchor;

    public SettingsPaymentBehavior $payment_behavior;

    public SettingsProrationBehavior $proration_behavior;
}

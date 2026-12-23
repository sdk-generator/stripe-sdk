<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item\Resume;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\Post\PauseSchedules\Item\Resume\{
    SettingsBillingCycleAnchor, SettingsPaymentBehavior, SettingsProrationBehavior
};

final class Settings extends DTO
{
    public SettingsBillingCycleAnchor $billing_cycle_anchor;

    public SettingsPaymentBehavior $payment_behavior;

    public SettingsProrationBehavior $proration_behavior;
}

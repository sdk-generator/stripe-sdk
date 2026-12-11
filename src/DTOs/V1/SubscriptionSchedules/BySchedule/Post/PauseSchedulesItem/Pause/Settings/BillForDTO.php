<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\Settings;

/**
 * pause_settings_bill_for_params
 */
final class BillForDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\Settings\BillFor\UsageThroughDTO $outstanding_usage_through;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\Settings\BillFor\TimeFromDTO $unused_time_from;
}

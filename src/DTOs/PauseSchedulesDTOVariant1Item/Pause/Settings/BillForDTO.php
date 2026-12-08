<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause\Settings;

/**
 * pause_settings_bill_for_params
 */
final class BillForDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause\Settings\BillFor\UsageThroughDTO $outstanding_usage_through;
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\Pause\Settings\BillFor\TimeFromDTO $unused_time_from;
}

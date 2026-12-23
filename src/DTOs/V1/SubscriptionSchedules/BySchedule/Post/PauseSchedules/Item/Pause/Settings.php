<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings\BillFor;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\{
    SettingsInvoicingBehavior, SettingsType
};

final class Settings extends DTO
{
    public BillFor $bill_for;

    public SettingsInvoicingBehavior $invoicing_behavior;

    public SettingsType $type;
}

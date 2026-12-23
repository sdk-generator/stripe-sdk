<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings\BillFor;
use \StripeSDK\Enums\{InvoicingBehavior, Type105};

final class Settings extends DTO
{
    public BillFor $bill_for;

    public InvoicingBehavior $invoicing_behavior;

    public Type105 $type;
}

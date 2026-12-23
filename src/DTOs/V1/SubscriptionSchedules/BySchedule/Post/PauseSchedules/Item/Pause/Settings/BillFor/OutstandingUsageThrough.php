<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings\BillFor;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type71;

final class OutstandingUsageThrough extends DTO
{
    public Type71 $type;
}

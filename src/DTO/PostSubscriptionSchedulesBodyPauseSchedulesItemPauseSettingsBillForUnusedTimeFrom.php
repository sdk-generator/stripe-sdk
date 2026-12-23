<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type72;

final class PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettingsBillForUnusedTimeFrom extends DTO
{
    public Type72 $type;
}

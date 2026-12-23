<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type120;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPausePauseAt extends DTO
{
    public int $timestamp;

    #[Required]
    public Type120 $type;
}

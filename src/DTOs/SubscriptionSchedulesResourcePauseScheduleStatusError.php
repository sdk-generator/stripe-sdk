<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SubscriptionSchedulesResourcePauseScheduleStatusError extends DTO
{
    #[Length(max: 5000)]
    public string $code;

    #[Required, Length(max: 5000)]
    public string $message;
}

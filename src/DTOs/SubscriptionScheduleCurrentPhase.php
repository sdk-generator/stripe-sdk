<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionScheduleCurrentPhase extends DTO
{
    #[Required]
    public int $end_date;

    #[Required]
    public int $start_date;
}

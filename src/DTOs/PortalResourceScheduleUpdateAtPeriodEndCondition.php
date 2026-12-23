<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type61;

final class PortalResourceScheduleUpdateAtPeriodEndCondition extends DTO
{
    #[Required]
    public Type61 $type;
}

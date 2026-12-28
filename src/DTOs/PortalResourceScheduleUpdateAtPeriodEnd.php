<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PortalResourceScheduleUpdateAtPeriodEndConditionArray;

final class PortalResourceScheduleUpdateAtPeriodEnd extends DTO
{
    #[Required]
    public PortalResourceScheduleUpdateAtPeriodEndConditionArray $conditions;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PortalResourceScheduleUpdateAtPeriodEndConditions;

final class PortalResourceScheduleUpdateAtPeriodEnd extends DTO
{
    #[Required]
    public PortalResourceScheduleUpdateAtPeriodEndConditions $conditions;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingClocksResourceStatusDetailsAdvancingStatusDetails extends DTO
{
    #[Required]
    public int $target_frozen_time;
}

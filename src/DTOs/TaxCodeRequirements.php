<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PerformanceLocation;

final class TaxCodeRequirements extends DTO
{
    #[Required]
    public PerformanceLocation $performance_location;
}

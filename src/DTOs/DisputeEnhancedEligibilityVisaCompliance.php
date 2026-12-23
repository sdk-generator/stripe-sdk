<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisputeEnhancedEligibilityVisaComplianceStatus;

final class DisputeEnhancedEligibilityVisaCompliance extends DTO
{
    #[Required]
    public DisputeEnhancedEligibilityVisaComplianceStatus $status;
}

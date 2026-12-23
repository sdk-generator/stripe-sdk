<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DisputeEnhancedEligibility extends DTO
{
    public DisputeEnhancedEligibilityMastercardCompliance $mastercard_compliance;

    public DisputeEnhancedEligibilityVisaCompellingEvidence3 $visa_compelling_evidence_3;

    public DisputeEnhancedEligibilityVisaCompliance $visa_compliance;
}

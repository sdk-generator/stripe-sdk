<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DisputeEnhancedEvidence extends DTO
{
    public DisputeEnhancedEvidenceMastercardCompliance $mastercard_compliance;

    public DisputeEnhancedEvidenceVisaCompellingEvidence3 $visa_compelling_evidence_3;

    public DisputeEnhancedEvidenceVisaCompliance $visa_compliance;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1 extends DTO
{
    public PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1MastercardCompliance $mastercard_compliance;

    public PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompellingEvidence3 $visa_compelling_evidence_3;

    public PostChargesChargeDisputeBodyEvidenceEnhancedEvidenceOption1VisaCompliance $visa_compliance;
}

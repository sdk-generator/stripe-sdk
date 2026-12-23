<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\{
    MastercardCompliance, VisaCompellingEvidence3, VisaCompliance
};

final class Option1 extends DTO
{
    public MastercardCompliance $mastercard_compliance;

    public VisaCompellingEvidence3 $visa_compelling_evidence_3;

    public VisaCompliance $visa_compliance;
}

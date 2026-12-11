<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence;

/**
 * enhanced_evidence
 */
final class EnhancedEvidenceDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\MastercardComplianceDTO $mastercard_compliance;
    public \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Evidence3DTO $visa_compelling_evidence_3;
    public \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\VisaComplianceDTO $visa_compliance;
}

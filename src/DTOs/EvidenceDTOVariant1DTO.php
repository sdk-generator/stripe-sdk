<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * enhanced_evidence
 */
final class EvidenceDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\EnhancedEvidenceDTOVariant1\MastercardComplianceDTO $mastercard_compliance;
    public \StripeSDK\DTOs\EnhancedEvidenceDTOVariant1\Evidence3DTO $visa_compelling_evidence_3;
    public \StripeSDK\DTOs\EnhancedEvidenceDTOVariant1\VisaComplianceDTO $visa_compliance;
}

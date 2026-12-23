<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DisputeEnhancedEligibilityVisaComplianceStatus: string
{
    case FeeAcknowledged = 'fee_acknowledged';
    case RequiresFeeAcknowledgement = 'requires_fee_acknowledgement';
}

<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DisputeEnhancedEligibilityMastercardComplianceStatus: string
{
    case FeeAcknowledged = 'fee_acknowledged';
    case RequiresFeeAcknowledgement = 'requires_fee_acknowledgement';
}

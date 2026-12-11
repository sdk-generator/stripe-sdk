<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Mastercard compliance eligibility status.
 *
 * Used by:
 * - dispute_enhanced_eligibility_mastercard_compliance.Status
 * - dispute_enhanced_eligibility_visa_compliance.Status
 */
enum MastercardComplianceEnum: string
{
    case FeeAcknowledged = 'fee_acknowledged';
    case RequiresFeeAcknowledgement = 'requires_fee_acknowledgement';
}

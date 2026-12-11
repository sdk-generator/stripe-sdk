<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Visa Compelling Evidence 3.0 eligibility status.
 *
 * Used by:
 * - dispute_enhanced_eligibility_visa_compelling_evidence3.Status
 */
enum CompellingEvidence3Enum: string
{
    case NotQualified = 'not_qualified';
    case Qualified = 'qualified';
    case RequiresAction = 'requires_action';
}

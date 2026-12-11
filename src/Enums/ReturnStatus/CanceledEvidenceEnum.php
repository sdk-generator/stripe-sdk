<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ReturnStatus;

/**
 * Result of cardholder's attempt to return the product.
 *
 * Used by:
 * - issuing_dispute_canceled_evidence.Return_status
 * - issuing_dispute_merchandise_not_as_described_evidence.Return_status
 */
enum CanceledEvidenceEnum: string
{
    case MerchantRejected = 'merchant_rejected';
    case Successful = 'successful';
}

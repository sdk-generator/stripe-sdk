<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Categorization of disputed payment.
 *
 * Used by:
 * - dispute_visa_compelling_evidence3_disputed_transaction.Merchandise_or_services
 * - V1.Charges.ByCharge.Dispute.Post.Evidence.Enhanced_evidence.Visa_compelling_evidence_3.Disputed_transaction.Merchandise_or_services
 * - V1.Disputes.ByDispute.Post.Evidence.Enhanced_evidence.Visa_compelling_evidence_3.Disputed_transaction.Merchandise_or_services
 */
enum MerchandiseOrServicesEnum: string
{
    case Merchandise = 'merchandise';
    case Services = 'services';
}

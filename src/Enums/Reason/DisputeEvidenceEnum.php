<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * The reason for filing the dispute. Its value will match the field containing the evidence.
 *
 * Used by:
 * - issuing_dispute_evidence.Reason
 * - V1.Issuing.Disputes.Post.Evidence.Reason
 * - V1.Issuing.Disputes.ByDispute.Post.Evidence.Reason
 */
enum DisputeEvidenceEnum: string
{
    case Canceled = 'canceled';
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case MerchandiseNotAsDescribed = 'merchandise_not_as_described';
    case NoValidAuthorization = 'no_valid_authorization';
    case NotReceived = 'not_received';
    case Other = 'other';
    case ServiceNotAsDescribed = 'service_not_as_described';
}

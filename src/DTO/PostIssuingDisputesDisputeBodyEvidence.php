<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Reason9;

final class PostIssuingDisputesDisputeBodyEvidence extends DTO
{
    public string|PostIssuingDisputesDisputeBodyEvidenceCanceledOption1 $canceled;

    public string|PostIssuingDisputesDisputeBodyEvidenceDuplicateOption1 $duplicate;

    public string|PostIssuingDisputesDisputeBodyEvidenceFraudulentOption1 $fraudulent;

    public string|PostIssuingDisputesDisputeBodyEvidenceMerchandiseNotAsDescribedOption1 $merchandise_not_as_described;

    public string|PostIssuingDisputesDisputeBodyEvidenceNoValidAuthorizationOption1 $no_valid_authorization;

    public string|PostIssuingDisputesDisputeBodyEvidenceNotReceivedOption1 $not_received;

    public string|PostIssuingDisputesDisputeBodyEvidenceOtherOption1 $other;

    public Reason9 $reason;

    public string|PostIssuingDisputesDisputeBodyEvidenceServiceNotAsDescribedOption1 $service_not_as_described;
}

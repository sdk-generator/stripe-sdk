<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Reason9;

final class PostIssuingDisputesBodyEvidence extends DTO
{
    public string|PostIssuingDisputesBodyEvidenceCanceledOption1 $canceled;

    public string|PostIssuingDisputesBodyEvidenceDuplicateOption1 $duplicate;

    public string|PostIssuingDisputesBodyEvidenceFraudulentOption1 $fraudulent;

    public string|PostIssuingDisputesBodyEvidenceMerchandiseNotAsDescribedOption1 $merchandise_not_as_described;

    public string|PostIssuingDisputesBodyEvidenceNoValidAuthorizationOption1 $no_valid_authorization;

    public string|PostIssuingDisputesBodyEvidenceNotReceivedOption1 $not_received;

    public string|PostIssuingDisputesBodyEvidenceOtherOption1 $other;

    public Reason9 $reason;

    public string|PostIssuingDisputesBodyEvidenceServiceNotAsDescribedOption1 $service_not_as_described;
}

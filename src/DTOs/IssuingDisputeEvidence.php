<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Reason9;

final class IssuingDisputeEvidence extends DTO
{
    public IssuingDisputeCanceledEvidence $canceled;

    public IssuingDisputeDuplicateEvidence $duplicate;

    public IssuingDisputeFraudulentEvidence $fraudulent;

    public IssuingDisputeMerchandiseNotAsDescribedEvidence $merchandise_not_as_described;

    public IssuingDisputeNoValidAuthorizationEvidence $no_valid_authorization;

    public IssuingDisputeNotReceivedEvidence $not_received;

    public IssuingDisputeOtherEvidence $other;

    #[Required]
    public Reason9 $reason;

    public IssuingDisputeServiceNotAsDescribedEvidence $service_not_as_described;
}

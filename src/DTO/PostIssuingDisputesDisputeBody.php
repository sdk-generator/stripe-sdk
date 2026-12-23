<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostIssuingDisputesDisputeBody extends DTO
{
    public int $amount;

    public PostIssuingDisputesDisputeBodyEvidence $evidence;

    public StringMap $expand;

    public string|stdClass $metadata;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostChargesChargeDisputeBody extends DTO
{
    public PostChargesChargeDisputeBodyEvidence $evidence;

    public StringMap $expand;

    public string|stdClass $metadata;

    public bool $submit;
}

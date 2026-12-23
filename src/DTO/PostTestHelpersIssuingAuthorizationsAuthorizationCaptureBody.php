<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBody extends DTO
{
    public int $capture_amount;

    public bool $close_authorization;

    public StringMap $expand;

    public PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetails $purchase_details;
}

<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Result;

final class PostTestHelpersIssuingAuthorizationsBodyVerificationDataThreeDSecure extends DTO
{
    #[Required]
    public Result $result;
}

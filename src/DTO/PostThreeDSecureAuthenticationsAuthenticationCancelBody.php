<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostThreeDSecureAuthenticationsAuthenticationCancelBody extends DTO
{
    public StringMap $expand;

    public string|stdClass $metadata;
}

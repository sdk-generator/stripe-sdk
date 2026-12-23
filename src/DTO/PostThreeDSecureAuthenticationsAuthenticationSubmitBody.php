<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostThreeDSecureAuthenticationsAuthenticationSubmitBody extends DTO
{
    public StringMap $expand;

    #[Length(max: 5000)]
    public string $fingerprinting_result;

    public string|stdClass $metadata;
}

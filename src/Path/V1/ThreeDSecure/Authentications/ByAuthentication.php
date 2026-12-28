<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\ThreeDSecure\Authentications;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByAuthentication extends UriParams
{
    #[Length(max: 5000)]
    public string $authentication;
}

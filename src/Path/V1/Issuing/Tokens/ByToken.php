<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\Tokens;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByToken extends UriParams
{
    #[Length(max: 5000)]
    public string $token;
}

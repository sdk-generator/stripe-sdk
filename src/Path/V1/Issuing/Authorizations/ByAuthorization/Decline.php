<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\Authorizations\ByAuthorization;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Decline extends UriParams
{
    #[Length(max: 5000)]
    public string $authorization;
}

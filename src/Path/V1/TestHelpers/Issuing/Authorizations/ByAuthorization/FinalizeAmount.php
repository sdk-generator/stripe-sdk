<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Issuing\Authorizations\ByAuthorization;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class FinalizeAmount extends UriParams
{
    #[Length(max: 5000)]
    public string $authorization;
}

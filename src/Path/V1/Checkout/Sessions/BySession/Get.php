<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Checkout\Sessions\BySession;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Get extends UriParams
{
    #[Length(max: 66)]
    public string $session;
}

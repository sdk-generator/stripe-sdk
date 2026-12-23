<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class SessionPath7465e03c extends UriParams
{
    #[Required, Length(max: 66)]
    public string $session;
}

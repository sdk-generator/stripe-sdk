<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class IdPath88cfcd1d extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $id;
}

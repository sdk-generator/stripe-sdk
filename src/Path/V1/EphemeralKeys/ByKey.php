<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\EphemeralKeys;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByKey extends UriParams
{
    #[Length(max: 5000)]
    public string $key;
}

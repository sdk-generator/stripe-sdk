<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Sources\BySource;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Verify extends UriParams
{
    #[Length(max: 5000)]
    public string $source;
}

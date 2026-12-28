<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Sources;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class BySource extends UriParams
{
    #[Length(max: 5000)]
    public string $source;
}

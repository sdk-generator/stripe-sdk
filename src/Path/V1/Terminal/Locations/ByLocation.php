<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Terminal\Locations;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByLocation extends UriParams
{
    #[Length(max: 5000)]
    public string $location;
}

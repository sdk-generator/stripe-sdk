<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class PhysicalBundlePath extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $physical_bundle;
}

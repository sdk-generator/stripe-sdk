<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\PhysicalBundles;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPhysicalBundle extends UriParams
{
    #[Length(max: 5000)]
    public string $physical_bundle;
}

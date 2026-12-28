<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Charges;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCharge extends UriParams
{
    #[Length(max: 5000)]
    public string $charge;
}

<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Prices;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPrice extends UriParams
{
    #[Length(max: 5000)]
    public string $price;
}

<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\ShippingRates;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByShippingRateToken extends UriParams
{
    #[Length(max: 5000)]
    public string $shipping_rate_token;
}

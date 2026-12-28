<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\ExchangeRates;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByRateId extends UriParams
{
    #[Length(max: 5000)]
    public string $rate_id;
}
